<?php

namespace App\Services;

use App\Models\JournalH;
use App\Models\JournalD;
use App\Models\GlAccount;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PostingService
{
    public function __construct(
        private FinancialReportService $financialReportService
    ) {}

    /**
     * Post a journal voucher to the General Ledger.
     * Writes entries to the ledger table.
     */
    public function postJournal(string $journalId): array
    {
        $journal = JournalH::with('details')->findOrFail($journalId);

        if ($journal->is_posted === 'Y') {
            return ['success' => false, 'message' => 'Journal already posted'];
        }

        // Validate all entries balance
        $debitTotal = $journal->details->sum('deb_amount');
        $creditTotal = $journal->details->sum('cred_amount');

        if (bccomp((string)$debitTotal, (string)$creditTotal, 2) !== 0) {
            return ['success' => false, 'message' => 'Journal does not balance. Debits: ' . $debitTotal . ', Credits: ' . $creditTotal];
        }

        // Validate all GL accounts exist
        foreach ($journal->details as $item) {
            if (!$item->deb_gl_account_id && !$item->cred_gl_account_id) {
                return ['success' => false, 'message' => 'Missing GL account on line ' . $item->line_no];
            }
        }

        try {
            DB::beginTransaction();

            // Write each journal line to the ledger
            foreach ($journal->details as $detail) {
                if ((float)$detail->deb_amount > 0) {
                    $this->writeToLedger(
                        $journal->trans_date,
                        $detail->deb_gl_account_id,
                        (float)$detail->deb_amount,
                        0,
                        $journal->id
                    );
                }

                if ((float)$detail->cred_amount > 0) {
                    $this->writeToLedger(
                        $journal->trans_date,
                        $detail->cred_gl_account_id,
                        0,
                        (float)$detail->cred_amount,
                        $journal->id
                    );
                }
            }

            // Mark journal as posted
            $journal->update([
                'is_posted' => 'Y',
                'last_update' => now()->format('Y-m-d H:i:s'),
            ]);

            DB::commit();

            Log::info('Journal posted: ' . $journal->jv_no);

            $this->forgetReportCacheFor($journal->trans_date);

            return ['success' => true, 'message' => 'Journal posted successfully'];
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Posting failed: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Posting failed: ' . $e->getMessage()];
        }
    }

    /**
     * Unpost a journal voucher - removes ledger entries.
     */
    public function unpostJournal(string $journalId): array
    {
        $journal = JournalH::with('details')->findOrFail($journalId);

        if ($journal->is_posted !== 'Y') {
            return ['success' => false, 'message' => 'Journal is not posted'];
        }

        try {
            DB::beginTransaction();

            // Remove ledger entries for this journal
            DB::table('ledger')
                ->where('journal_h_id', $journal->id)
                ->delete();

            // Mark journal as unposted
            $journal->update([
                'is_posted' => 'N',
                'last_update' => now()->format('Y-m-d H:i:s'),
            ]);

            DB::commit();

            Log::info('Journal unposted: ' . $journal->jv_no);

            $this->forgetReportCacheFor($journal->trans_date);

            return ['success' => true, 'message' => 'Journal unposted successfully'];
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Unposting failed: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Unposting failed: ' . $e->getMessage()];
        }
    }

    /**
     * Post journal entries for a given month and year (batch mode).
     */
    public function postJournalVouchers(int $month, int $year): array
    {
        $results = [
            'posted' => 0,
            'errors' => [],
        ];

        $startDate = sprintf('%04d-%02d-01', $year, $month);
        $endDate = date('Y-m-d', strtotime($startDate . ' +1 month'));

        $journalHeaders = JournalH::where('trans_date', '>=', $startDate)
            ->where('trans_date', '<', $endDate)
            ->where('is_posted', '!=', 'Y')
            ->get();

        foreach ($journalHeaders as $header) {
            try {
                DB::transaction(function () use ($header) {
                    $this->postJournalHeader($header);
                });
                $results['posted']++;
            } catch (\Exception $e) {
                $results['errors'][] = "Journal {$header->jv_no}: " . $e->getMessage();
            }
        }

        return $results;
    }

    /**
     * Post a single journal header (used by batch mode).
     */
    private function postJournalHeader(JournalH $journalH): void
    {
        $details = JournalD::where('journal_h_id', (string)$journalH->id)->get();

        // Verify the journal balances before writing anything to the ledger,
        // matching the check performed by postJournal().
        $debitTotal = $details->sum('deb_amount');
        $creditTotal = $details->sum('cred_amount');

        if (bccomp((string)$debitTotal, (string)$creditTotal, 2) !== 0) {
            throw new \RuntimeException(
                "Journal {$journalH->jv_no} does not balance. Debits: {$debitTotal}, Credits: {$creditTotal}"
            );
        }

        foreach ($details as $detail) {
            if ((float)$detail->deb_amount > 0) {
                $this->writeToLedger(
                    $journalH->trans_date,
                    $detail->deb_gl_account_id,
                    (float)$detail->deb_amount,
                    0,
                    $journalH->id
                );
            }

            if ((float)$detail->cred_amount > 0) {
                $this->writeToLedger(
                    $journalH->trans_date,
                    $detail->cred_gl_account_id,
                    0,
                    (float)$detail->cred_amount,
                    $journalH->id
                );
            }
        }

        $journalH->update(['is_posted' => 'Y']);
    }

    /**
     * Write a single entry to the ledger table.
     */
    private function writeToLedger(
        ?string $transDate,
        string $glAccountId,
        float $debitAmount,
        float $creditAmount,
        string $journalId
    ): void {
        DB::table('ledger')->insert([
            'id' => Str::uuid()->toString(),
            'trans_date' => $transDate,
            'gl_account_id' => $glAccountId,
            'deb_amount' => $debitAmount,
            'cred_amount' => $creditAmount,
            'journal_h_id' => $journalId,
        ]);
    }

    /**
     * Clear and repost for a period.
     */
    public function repostPeriod(int $month, int $year): array
    {
        $startDate = sprintf('%04d-%02d-01', $year, $month);
        $endDate = date('Y-m-d', strtotime($startDate . ' +1 month'));

        // Only remove journal-sourced ledger rows. Other entries (e.g. CV /
        // AR / payment postings) belong to periods too but are not regenerated
        // here; deleting them would silently destroy those records.
        DB::table('ledger')
            ->where('trans_date', '>=', $startDate)
            ->where('trans_date', '<', $endDate)
            ->whereNotNull('journal_h_id')
            ->delete();

        // Reset journals for the period to unposted
        JournalH::where('trans_date', '>=', $startDate)
            ->where('trans_date', '<', $endDate)
            ->update(['is_posted' => 'N']);

        // Post journals
        $results = $this->postJournalVouchers($month, $year);

        $this->financialReportService->forgetPeriodReportCaches($month, $year);

        return $results;
    }

    /**
     * Clear cached financial reports for the month/year of a transaction date.
     */
    private function forgetReportCacheFor(?string $transDate): void
    {
        if (empty($transDate)) {
            return;
        }

        $this->financialReportService->forgetPeriodReportCaches(
            (int) date('n', strtotime($transDate)),
            (int) date('Y', strtotime($transDate))
        );
    }

    /**
     * Generate trial balance for a period.
     */
    public function generateTrialBalance(int $month, int $year): array
    {
        $accounts = GlAccount::orderBy('code_gl_account')->get();
        $balances = [];

        $startDate = sprintf('%04d-%02d-01', $year, $month);
        $endDate = date('Y-m-d', strtotime($startDate . ' +1 month'));

        foreach ($accounts as $account) {
            $ledger = DB::table('ledger')
                ->where('gl_account_id', $account->id)
                ->where('trans_date', '>=', $startDate)
                ->where('trans_date', '<', $endDate)
                ->selectRaw('SUM(deb_amount) as total_debit, SUM(cred_amount) as total_credit')
                ->first();

            $debitBalance = (float)($ledger->total_debit ?? 0);
            $creditBalance = (float)($ledger->total_credit ?? 0);

            $balance = $this->calculateAccountBalance($account->gl_account_type, $debitBalance, $creditBalance);

            if ($balance != 0 || $debitBalance != 0 || $creditBalance != 0) {
                $balances[] = [
                    'account' => $account,
                    'debit' => $debitBalance,
                    'credit' => $creditBalance,
                    'balance' => $balance,
                ];
            }
        }

        return $balances;
    }

    /**
     * Calculate account balance based on type.
     */
    public function calculateAccountBalance(string $accountType, float $debit, float $credit): float
    {
        if (in_array($accountType, ['Asset', 'Asset-Current', 'Asset-Fixed', 'AC', 'AL', 'AO'])) {
            return $debit - $credit;
        }

        if (in_array($accountType, ['Liability', 'Liability-Current', 'Liability-Long', 'LC', 'LL', 'Equity', 'Equity-Capital', 'Equity-Retained', 'EC'])) {
            return $credit - $debit;
        }

        if ($accountType === 'Revenue' || $accountType === 'R' || strpos($accountType, 'Revenue') !== false) {
            return $credit - $debit;
        }

        if ($accountType === 'Expense' || $accountType === 'X' || strpos($accountType, 'Expense') !== false) {
            return $debit - $credit;
        }

        return $debit - $credit;
    }
}

