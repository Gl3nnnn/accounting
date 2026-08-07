<?php

namespace App\Services;

use App\Models\GlAccount;
use Illuminate\Support\Facades\DB;

class CashFlowService
{
    /**
     * Generate cash-flow report grouped into Operating, Investing, Financing
     * and Cash & Bank sections using ledger totals.
     */
    public function generateCashFlow(int $month, int $year): array
    {
        $startDate = sprintf('%04d-%02d-01', $year, $month);
        $endDate = date('Y-m-d', strtotime($startDate . ' +1 month'));

        $rows = DB::table('ledger')
            ->where('trans_date', '>=', $startDate)
            ->where('trans_date', '<', $endDate)
            ->selectRaw('gl_account_id, SUM(deb_amount) as total_debit, SUM(cred_amount) as total_credit')
            ->groupBy('gl_account_id')
            ->get();

        $accountIds = $rows->pluck('gl_account_id')->filter()->unique();
        $accounts = GlAccount::whereIn('id', $accountIds)->get()->keyBy('id');

        $sections = [
            'operating' => ['section' => 'Operating Activities', 'rows' => []],
            'investing' => ['section' => 'Investing Activities', 'rows' => []],
            'financing' => ['section' => 'Financing Activities', 'rows' => []],
            'cash' => ['section' => 'Cash & Bank', 'rows' => []],
        ];

        foreach ($rows as $r) {
            $debit = (float) ($r->total_debit ?? 0);
            $credit = (float) ($r->total_credit ?? 0);

            if ($debit == 0 && $credit == 0) {
                continue;
            }

            $account = $accounts->get($r->gl_account_id);
            $accountName = $account
                ? "{$account->code_gl_account} - {$account->title_gl_account}"
                : ($r->gl_account_id ?? 'Unassigned Account');

            $classification = $this->classify($account);

            // Cash accounts report the actual movement (debit = inflow).
            // Non-cash accounts report their contribution to cash (credit = source).
            $net = $classification === 'cash'
                ? $debit - $credit
                : $credit - $debit;

            $sections[$classification]['rows'][] = [
                'gl_account_id' => $r->gl_account_id,
                'account_name' => $accountName,
                'debit' => $debit,
                'credit' => $credit,
                'net' => $net,
            ];
        }

        foreach ($sections as $key => &$section) {
            usort($section['rows'], fn ($a, $b) => strnatcmp($a['account_name'], $b['account_name']));
            $section['total'] = array_sum(array_column($section['rows'], 'net'));
        }
        unset($section);

        $activities = ['operating', 'investing', 'financing'];
        $activitiesTotal = 0;
        foreach ($activities as $key) {
            $activitiesTotal += $sections[$key]['total'];
        }

        return [
            'sections' => array_values($sections),
            'net_cash_change' => $sections['cash']['total'],
            'net_activities' => $activitiesTotal,
            'period' => ['month' => $month, 'year' => $year],
        ];
    }

    private function classify(?GlAccount $account): string
    {
        if (! $account) {
            return 'operating';
        }

        $code = (string) $account->code_gl_account;
        if (preg_match('/^1001/', $code) || in_array($code, ['1003', '1004', '1005'], true)) {
            return 'cash';
        }

        $type = (string) $account->gl_account_type;
        if (in_array($type, ['AL'], true) || str_contains($type, 'Fixed') || str_contains($type, 'Asset-Fixed')) {
            return 'investing';
        }
        if (in_array($type, ['AO'], true) || str_contains($type, 'Asset-Other') || str_contains($type, 'Other Asset')) {
            return 'investing';
        }
        if (in_array($type, ['EC'], true) || str_contains($type, 'Equity')) {
            return 'financing';
        }
        if (in_array($type, ['LL'], true) || str_contains($type, 'Liability-Long') || str_contains($type, 'Long')) {
            return 'financing';
        }

        return 'operating';
    }
}
