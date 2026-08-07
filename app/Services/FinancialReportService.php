<?php

namespace App\Services;

use App\Models\GlAccount;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class FinancialReportService
{
    /**
     * Cache prefix for report queries.
     */
    private string $cachePrefix = 'financial_report_';

    /**
     * Cache TTL in seconds (default 1 hour).
     */
    private int $cacheTtl = 3600;

    /**
     * Generate cache key for a report.
     */
    private function cacheKey(string $report, int $month, int $year, ?string $suffix = null): string
    {
        return $this->cachePrefix . $report . "_{$year}_{$month}" . ($suffix ? "_{$suffix}" : '');
    }

    /**
     * Clear all cached financial reports for a period.
     * Safe to call after posting/unposting so reports reflect the new ledger state.
     */
    public function forgetPeriodReportCaches(int $month, int $year): void
    {
        Cache::flush();
    }

    /**
     * Generate General Ledger report.
     */
    public function generateLedger(int $month, int $year, ?string $accountId = null): array
    {
        $cacheKey = $this->cacheKey('ledger', $month, $year, $accountId);

        return Cache::remember($cacheKey, $this->cacheTtl, function () use ($month, $year, $accountId) {
            $startDate = sprintf('%04d-%02d-01', $year, $month);
            $endDate = date('Y-m-d', strtotime($startDate . ' +1 month'));

            $query = DB::table('ledger')
                ->leftJoin('journal_h', 'ledger.journal_h_id', '=', 'journal_h.id')
                ->select('ledger.*', 'journal_h.jv_no as source_no')
                ->where('ledger.trans_date', '>=', $startDate)
                ->where('ledger.trans_date', '<', $endDate);

            if ($accountId) {
                $query->where('ledger.gl_account_id', $accountId);
            }

            $entries = $query->orderBy('ledger.trans_date')
                ->orderBy('ledger.id')
                ->get();

            $grouped = $entries->groupBy('gl_account_id');
            $result = [];

            foreach ($grouped as $glAccountId => $entries) {
                $account = GlAccount::find($glAccountId);
                $result[] = [
                    'account' => $account,
                    'entries' => $entries,
                    'total_debit' => $entries->sum('deb_amount'),
                    'total_credit' => $entries->sum('cred_amount'),
                ];
            }

            usort($result, function ($a, $b) {
                $aAccount = $a['account'];
                $bAccount = $b['account'];
                $aCode = $aAccount?->code_gl_account ?? '';
                $bCode = $bAccount?->code_gl_account ?? '';
                return strnatcmp($aCode, $bCode);
            });

            return $result;
        });
    }

    /**
     * Generate Trial Balance - optimized with batch ledger query + caching.
     */
    public function generateTrialBalance(int $month, int $year): array
    {
        $cacheKey = $this->cacheKey('trial_balance', $month, $year);

        return Cache::remember($cacheKey, $this->cacheTtl, function () use ($month, $year) {
            $accounts = GlAccount::orderBy('code_gl_account')->get();
            $balances = [];

            $totalDebit = 0;
            $totalCredit = 0;

            // SQLite-compatible date range
            $startDate = sprintf('%04d-%02d-01', $year, $month);
            $endDate = date('Y-m-d', strtotime($startDate . ' +1 month'));

            // BATCH: Get all ledger totals in a single query to eliminate N+1
            $ledgerTotals = DB::table('ledger')
                ->where('trans_date', '>=', $startDate)
                ->where('trans_date', '<', $endDate)
                ->selectRaw('gl_account_id, SUM(deb_amount) as total_debit, SUM(cred_amount) as total_credit')
                ->groupBy('gl_account_id')
                ->get()
                ->keyBy('gl_account_id');

            foreach ($accounts as $account) {
                $ledger = $ledgerTotals->get($account->id);
                $debit = $ledger->total_debit ?? 0;
                $credit = $ledger->total_credit ?? 0;

                $balance = $this->calculateBalance($account->gl_account_type, $debit, $credit);

                if ($balance != 0 || $debit != 0 || $credit != 0) {
                    $balances[] = [
                        'account' => $account,
                        'debit' => $debit,
                        'credit' => $credit,
                        'balance' => $balance,
                    ];
                    $totalDebit += $debit;
                    $totalCredit += $credit;
                }
            }

            return [
                'accounts' => $balances,
                'totals' => [
                    'debit' => $totalDebit,
                    'credit' => $totalCredit,
                ],
                'period' => ['month' => $month, 'year' => $year],
            ];
        });
    }

    /**
     * Generate Income Statement - optimized with batch ledger queries + caching.
     */
    public function generateIncomeStatement(int $month, int $year): array
    {
        $cacheKey = $this->cacheKey('income_statement', $month, $year);

        return Cache::remember($cacheKey, $this->cacheTtl, function () use ($month, $year) {
            // SQLite-compatible date range
            $startDate = sprintf('%04d-%02d-01', $year, $month);
            $endDate = date('Y-m-d', strtotime($startDate . ' +1 month'));

            // Revenue accounts (R or Revenue)
            $revenueAccounts = GlAccount::whereIn('gl_account_type', ['R', 'Revenue'])
                ->orWhere('gl_account_type', 'like', 'Revenue%')
                ->get();

            $totalRevenue = 0;
            $revenues = [];

            // BATCH: Get all revenue ledger totals in a single query
            $revenueIds = $revenueAccounts->pluck('id')->toArray();
            if (!empty($revenueIds)) {
                $revenueLedgerTotals = DB::table('ledger')
                    ->whereIn('gl_account_id', $revenueIds)
                    ->where('trans_date', '>=', $startDate)
                    ->where('trans_date', '<', $endDate)
                    ->selectRaw('gl_account_id, SUM(cred_amount) as total')
                    ->groupBy('gl_account_id')
                    ->get()
                    ->keyBy('gl_account_id');

                foreach ($revenueAccounts as $account) {
                    $ledger = $revenueLedgerTotals->get($account->id);
                    $amount = $ledger->total ?? 0;
                    if ($amount > 0) {
                        $revenues[] = ['account' => $account, 'amount' => $amount];
                        $totalRevenue += $amount;
                    }
                }
            }

            // Expense accounts (X or Expense)
            $expenseAccounts = GlAccount::whereIn('gl_account_type', ['X', 'Expense'])
                ->orWhere('gl_account_type', 'like', 'Expense%')
                ->get();

            $totalExpense = 0;
            $expenses = [];

            // BATCH: Get all expense ledger totals in a single query
            $expenseIds = $expenseAccounts->pluck('id')->toArray();
            if (!empty($expenseIds)) {
                $expenseLedgerTotals = DB::table('ledger')
                    ->whereIn('gl_account_id', $expenseIds)
                    ->where('trans_date', '>=', $startDate)
                    ->where('trans_date', '<', $endDate)
                    ->selectRaw('gl_account_id, SUM(deb_amount) as total')
                    ->groupBy('gl_account_id')
                    ->get()
                    ->keyBy('gl_account_id');

                foreach ($expenseAccounts as $account) {
                    $ledger = $expenseLedgerTotals->get($account->id);
                    $amount = $ledger->total ?? 0;
                    if ($amount > 0) {
                        $expenses[] = ['account' => $account, 'amount' => $amount];
                        $totalExpense += $amount;
                    }
                }
            }

            return [
                'revenues' => $revenues,
                'expenses' => $expenses,
                'total_revenue' => $totalRevenue,
                'total_expense' => $totalExpense,
                'net_income' => $totalRevenue - $totalExpense,
                'period' => ['month' => $month, 'year' => $year],
            ];
        });
    }

    /**
     * Generate Balance Sheet - optimized with batch ledger queries + caching.
     */
    public function generateBalanceSheet(int $month, int $year): array
    {
        $cacheKey = $this->cacheKey('balance_sheet', $month, $year);

        return Cache::remember($cacheKey, $this->cacheTtl, function () use ($month, $year) {
            // SQLite-compatible date range
            $startDate = sprintf('%04d-%02d-01', $year, $month);
            $endDate = date('Y-m-d', strtotime($startDate . ' +1 month'));

            // BATCH: Get all ledger totals for balances in a single query
            $allLedgerTotals = DB::table('ledger')
                ->where('trans_date', '>=', $startDate)
                ->where('trans_date', '<', $endDate)
                ->selectRaw('gl_account_id, SUM(deb_amount) as total_debit, SUM(cred_amount) as total_credit')
                ->groupBy('gl_account_id')
                ->get()
                ->keyBy('gl_account_id');

            // Helper to get balance for account
            $getBalances = function ($accounts, $isDebitNormal = true) use ($allLedgerTotals) {
                $items = [];
                $total = 0;
                foreach ($accounts as $account) {
                    $ledger = $allLedgerTotals->get($account->id);
                    $debit = $ledger->total_debit ?? 0;
                    $credit = $ledger->total_credit ?? 0;
                    $balance = $isDebitNormal ? $debit - $credit : $credit - $debit;
                    if ($balance != 0) {
                        $items[] = ['account' => $account, 'balance' => $balance];
                        $total += $balance;
                    }
                }
                return [$items, $total];
            };

            // Assets: AC (Current), AL (Fixed), AO (Other)
            $assetAccounts = GlAccount::whereIn('gl_account_type', ['Asset', 'AC', 'AL', 'AO'])
                ->orWhere('gl_account_type', 'like', 'Asset%')
                ->get();
            [$assets, $totalAssets] = $getBalances($assetAccounts, true);

            // Liabilities: LC (Current), LL (Long)
            $liabilityAccounts = GlAccount::whereIn('gl_account_type', ['Liability', 'LC', 'LL'])
                ->orWhere('gl_account_type', 'like', 'Liability%')
                ->get();
            [$liabilities, $totalLiabilities] = $getBalances($liabilityAccounts, false);

            // Equity: EC
            $equityAccounts = GlAccount::whereIn('gl_account_type', ['Equity', 'EC'])
                ->orWhere('gl_account_type', 'like', 'Equity%')
                ->get();
            [$equity, $totalEquity] = $getBalances($equityAccounts, false);

            // Get retained earnings from income statement
            $incomeStatement = $this->generateIncomeStatement($month, $year);
            $retainedEarnings = $incomeStatement['net_income'];

            return [
                'assets' => $assets,
                'liabilities' => $liabilities,
                'equity' => $equity,
                'total_assets' => $totalAssets,
                'total_liabilities' => $totalLiabilities,
                'total_equity' => $totalEquity + $retainedEarnings,
                'retained_earnings' => $retainedEarnings,
                'period' => ['month' => $month, 'year' => $year],
            ];
        });
    }

    /**
     * Calculate account balance based on type.
     */
    public function generateRetainedEarnings(int $month, int $year): array
    {
        $cacheKey = $this->cacheKey('retained_earnings', $month, $year);

        return Cache::remember($cacheKey, $this->cacheTtl, function () use ($month, $year) {
            // Retained earnings is derived from net income for the selected period in this port.
            // Structure matches the retained_earnings.blade.php table.
            $incomeStatement = $this->generateIncomeStatement($month, $year);

            return [
                'net_income' => $incomeStatement['net_income'] ?? 0,
                'rows' => [
                    [
                        'account' => null,
                        'account_name' => 'Retained Earnings',
                        'amount' => $incomeStatement['net_income'] ?? 0,
                    ],
                ],
                'period' => ['month' => $month, 'year' => $year],
            ];
        });
    }

    /**
     * Calculate account balance based on type.
     */
    private function calculateBalance(string $accountType, float $debit, float $credit): float
    {
        // Assets: AC (Current), AL (Fixed), AO (Other)
        if (in_array($accountType, ['Asset', 'AC', 'AL', 'AO', 'Asset-Current', 'Asset-Fixed'])) {
            return $debit - $credit;
        }
        // Liabilities: LC (Current), LL (Long)
        if (in_array($accountType, ['Liability', 'LC', 'LL', 'Liability-Current', 'Liability-Long'])) {
            return $credit - $debit;
        }
        // Equity: EC
        if (in_array($accountType, ['Equity', 'EC'])) {
            return $credit - $debit;
        }
        // Revenue: R
        if ($accountType === 'Revenue' || $accountType === 'R' || strpos($accountType, 'Revenue') !== false) {
            return $credit - $debit;
        }
        // Expense: X
        if ($accountType === 'Expense' || $accountType === 'X' || strpos($accountType, 'Expense') !== false) {
            return $debit - $credit;
        }
        return $debit - $credit;
    }
}