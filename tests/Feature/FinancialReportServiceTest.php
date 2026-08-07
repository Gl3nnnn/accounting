<?php

namespace Tests\Feature;

use App\Models\GlAccount;
use App\Models\JournalD;
use App\Models\JournalH;
use App\Models\User;
use App\Services\FinancialReportService;
use App\Services\PostingService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class FinancialReportServiceTest extends TestCase
{
    use DatabaseTransactions;

    /** Clean period that has no existing ledger rows in the test DB. */
    private const TEST_MONTH = 5;
    private const TEST_YEAR = 2026;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::where('login_name', 'jetus')->firstOrFail();
        $this->asset = GlAccount::where('code_gl_account', '10012')->firstOrFail();
        $this->liab = GlAccount::where('code_gl_account', '4001')->firstOrFail();
        $this->equity = GlAccount::where('gl_account_type', 'EC')->firstOrFail();
        $this->rev = GlAccount::where('code_gl_account', '7001')->firstOrFail();
        $this->exp = GlAccount::where('code_gl_account', '8001')->firstOrFail();

        $this->service = app(FinancialReportService::class);

        Cache::flush();
    }

    /**
     * Create a balanced journal header with the given [account, side, amount] lines
     * and post it through PostingService so it reaches the ledger.
     */
    private function postJournal(string $date, array $lines): void
    {
        $journal = JournalH::create([
            'id' => (string) Str::uuid(),
            'jv_no' => 'JV-FT-' . uniqid(),
            'trans_date' => $date,
            'remarks' => 'FinancialReportServiceTest',
            'is_posted' => 'N',
            'login_id' => $this->admin->id,
            'last_update' => now()->format('Y-m-d H:i:s'),
        ]);

        foreach ($lines as [$account, $side, $amount]) {
            JournalD::create([
                'journal_h_id' => $journal->id,
                'deb_gl_account_id' => $side === 'debit' ? $account->id : null,
                'deb_amount' => $side === 'debit' ? $amount : 0,
                'cred_gl_account_id' => $side === 'credit' ? $account->id : null,
                'cred_amount' => $side === 'credit' ? $amount : 0,
            ]);
        }

        app(PostingService::class)->postJournal($journal->id);
    }

    /** Post a standard, balanced fixture set for the clean test period. */
    private function seedStandardFixture(): void
    {
        // J1: DR Cash 1000 / CR AP 300 / CR Equity 700
        $this->postJournal(sprintf('%04d-%02d-02', self::TEST_YEAR, self::TEST_MONTH), [
            [$this->asset, 'debit', 1000],
            [$this->liab, 'credit', 300],
            [$this->equity, 'credit', 700],
        ]);

        // J2: DR Expense 100 / CR Cash 100
        $this->postJournal(sprintf('%04d-%02d-10', self::TEST_YEAR, self::TEST_MONTH), [
            [$this->exp, 'debit', 100],
            [$this->asset, 'credit', 100],
        ]);

        // J3: DR Cash 200 / CR Revenue 200
        $this->postJournal(sprintf('%04d-%02d-20', self::TEST_YEAR, self::TEST_MONTH), [
            [$this->asset, 'debit', 200],
            [$this->rev, 'credit', 200],
        ]);
    }

    public function test_trial_balance_totals_balance_and_match_recomputed_ledger(): void
    {
        $this->seedStandardFixture();

        $tb = $this->service->generateTrialBalance(self::TEST_MONTH, self::TEST_YEAR);

        // Debits (1300) must equal credits (1300).
        $this->assertEquals(1300, $tb['totals']['debit']);
        $this->assertEquals(1300, $tb['totals']['credit']);

        // Recomputed from the ledger directly.
        $expected = DB::table('ledger')
            ->where('trans_date', '>=', sprintf('%04d-%02d-01', self::TEST_YEAR, self::TEST_MONTH))
            ->where('trans_date', '<', sprintf('%04d-%02d-01', self::TEST_YEAR, self::TEST_MONTH + 1))
            ->selectRaw('gl_account_id, SUM(deb_amount) as d, SUM(cred_amount) as c')
            ->groupBy('gl_account_id')
            ->get()
            ->keyBy('gl_account_id');

        foreach ($tb['accounts'] as $row) {
            $recomputed = $expected->get($row['account']->id);
            if (!$recomputed) {
                continue;
            }
            $this->assertEqualsWithDelta((float) $recomputed->d, $row['debit'], 0.001, 'debit mismatch for ' . $row['account']->code_gl_account);
            $this->assertEqualsWithDelta((float) $recomputed->c, $row['credit'], 0.001, 'credit mismatch for ' . $row['account']->code_gl_account);
        }

        // Cash 10012: debit-normal balance 1100 (1000 + 200 - 100).
        $cashRow = collect($tb['accounts'])->first(fn ($r) => $r['account']->id === $this->asset->id);
        $this->assertNotNull($cashRow);
        $this->assertEqualsWithDelta(1100, $cashRow['balance'], 0.001);
    }

    public function test_income_statement_net_income_matches_ledger(): void
    {
        $this->seedStandardFixture();

        $is = $this->service->generateIncomeStatement(self::TEST_MONTH, self::TEST_YEAR);

        $this->assertEqualsWithDelta(200, $is['total_revenue'], 0.001);
        $this->assertEqualsWithDelta(100, $is['total_expense'], 0.001);
        $this->assertEqualsWithDelta(100, $is['net_income'], 0.001);
    }

    public function test_balance_sheet_identity_holds(): void
    {
        $this->seedStandardFixture();

        $bs = $this->service->generateBalanceSheet(self::TEST_MONTH, self::TEST_YEAR);

        // Assets = 1100 (cash), Liabilities = 300 (AP), Equity = 700 + RE(100).
        $this->assertEqualsWithDelta(1100, $bs['total_assets'], 0.001);
        $this->assertEqualsWithDelta(300, $bs['total_liabilities'], 0.001);
        $this->assertEqualsWithDelta(100, $bs['retained_earnings'], 0.001);
        $this->assertEqualsWithDelta(800, $bs['total_equity'], 0.001);
        $this->assertEqualsWithDelta($bs['total_assets'], $bs['total_liabilities'] + $bs['total_equity'], 0.001);

        // Cash must be listed under assets.
        $cashAsset = collect($bs['assets'])->first(fn ($a) => $a['account']->id === $this->asset->id);
        $this->assertNotNull($cashAsset);
        $this->assertEqualsWithDelta(1100, $cashAsset['balance'], 0.001);
    }

    public function test_retained_earnings_equals_income_statement_net_income(): void
    {
        $this->seedStandardFixture();

        $re = $this->service->generateRetainedEarnings(self::TEST_MONTH, self::TEST_YEAR);
        $is = $this->service->generateIncomeStatement(self::TEST_MONTH, self::TEST_YEAR);

        $this->assertEqualsWithDelta($is['net_income'], $re['net_income'], 0.001);
    }

    public function test_general_ledger_matches_ledger_rows_and_totals(): void
    {
        $this->seedStandardFixture();

        $gl = $this->service->generateLedger(self::TEST_MONTH, self::TEST_YEAR);

        $distinctAccounts = DB::table('ledger')
            ->where('trans_date', '>=', sprintf('%04d-%02d-01', self::TEST_YEAR, self::TEST_MONTH))
            ->where('trans_date', '<', sprintf('%04d-%02d-01', self::TEST_YEAR, self::TEST_MONTH + 1))
            ->distinct()
            ->count('gl_account_id');
        $this->assertEquals($distinctAccounts, count($gl));

        $ledgerRowCount = DB::table('ledger')
            ->where('trans_date', '>=', sprintf('%04d-%02d-01', self::TEST_YEAR, self::TEST_MONTH))
            ->where('trans_date', '<', sprintf('%04d-%02d-01', self::TEST_YEAR, self::TEST_MONTH + 1))
            ->count();
        $this->assertEquals($ledgerRowCount, collect($gl)->sum(fn ($g) => $g['entries']->count()));
    }

    public function test_report_cache_is_invalidated_after_posting(): void
    {
        $this->seedStandardFixture();

        // Populate the report cache.
        $first = $this->service->generateTrialBalance(self::TEST_MONTH, self::TEST_YEAR);
        $this->assertEquals(1300, $first['totals']['debit']);

        // Post an additional balanced journal in the same period.
        $this->postJournal(sprintf('%04d-%02d-25', self::TEST_YEAR, self::TEST_MONTH), [
            [$this->asset, 'debit', 50],
            [$this->rev, 'credit', 50],
        ]);

        // A fresh read must reflect the new posting (cache was flushed).
        $second = $this->service->generateTrialBalance(self::TEST_MONTH, self::TEST_YEAR);
        $this->assertEquals(1350, $second['totals']['debit']);
    }

    public function test_empty_period_returns_empty_structures_not_exceptions(): void
    {
        $tb = $this->service->generateTrialBalance(3, 2026);
        $is = $this->service->generateIncomeStatement(3, 2026);
        $bs = $this->service->generateBalanceSheet(3, 2026);
        $gl = $this->service->generateLedger(3, 2026);

        $this->assertEquals(0, $tb['totals']['debit']);
        $this->assertEquals(0, $tb['totals']['credit']);
        $this->assertEquals(0, $is['total_revenue']);
        $this->assertEquals(0, $is['total_expense']);
        $this->assertEquals(0, $bs['total_assets']);
        $this->assertCount(0, $gl);
    }
}
