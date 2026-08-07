<?php

namespace Tests\Feature;

use App\Models\GlAccount;
use App\Models\JournalD;
use App\Models\JournalH;
use App\Models\LoginType;
use App\Models\User;
use App\Services\PostingService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class Cluster4_LedgerTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::where('login_name', 'jetus')->firstOrFail();
        $this->assetAcct = GlAccount::where('code_gl_account', '10012')->firstOrFail();
        $this->liabAcct = GlAccount::where('code_gl_account', '4001')->firstOrFail();
    }

    private function makeJournal(array $overrides = []): JournalH
    {
        $journal = JournalH::create([
            'id' => (string) Str::uuid(),
            'jv_no' => $overrides['jv_no'] ?? 'JV-FT-' . uniqid(),
            'trans_date' => '2026-07-15',
            'remarks' => 'FT test journal',
            'is_posted' => 'N',
            'login_id' => $this->admin->id,
            'last_update' => now()->format('Y-m-d H:i:s'),
        ]);

        return $journal;
    }

    private function addBalancedLines(JournalH $journal): void
    {
        JournalD::create([
            'journal_h_id' => $journal->id,
            'deb_gl_account_id' => $this->assetAcct->id,
            'deb_amount' => 100,
            'cred_amount' => 0,
        ]);
        JournalD::create([
            'journal_h_id' => $journal->id,
            'deb_gl_account_id' => null,
            'deb_amount' => 0,
            'cred_gl_account_id' => $this->liabAcct->id,
            'cred_amount' => 100,
        ]);
    }

    // ---- Pages render ----

    public function test_journal_index_and_create_render(): void
    {
        $this->actingAs($this->admin);
        $this->get('/journal-h')->assertOk();
        $this->get('/journal-h/create')->assertOk();
    }

    public function test_general_ledger_report_renders(): void
    {
        $this->actingAs($this->admin);
        $this->get('/reports/general-ledger')->assertOk();
    }

    public function test_non_accounting_user_denied_journal_pages(): void
    {
        $loginType = LoginType::create([
            'id' => (string) Str::uuid(),
            'code_login_type' => 'FT-NOACC',
            'desc_login_type' => 'No accounting access',
            'is_admin' => 'N',
            'accounting' => 'N',
        ]);

        $user = User::create([
            'id' => (string) Str::uuid(),
            'login_name' => 'ft_norole_' . substr(uniqid(), -4),
            'login_pass' => 'x123456',
            'is_admin' => 'N',
            'login_type_id' => $loginType->id,
        ]);

        $this->actingAs($user);
        $this->get('/journal-h')->assertForbidden();
    }

    public function test_non_accounting_user_denied_gl_report_and_posting(): void
    {
        $loginType = LoginType::create([
            'id' => (string) Str::uuid(),
            'code_login_type' => 'FT-NOACC',
            'desc_login_type' => 'No accounting access',
            'is_admin' => 'N',
            'accounting' => 'N',
        ]);

        $user = User::create([
            'id' => (string) Str::uuid(),
            'login_name' => 'ft_norole_' . substr(uniqid(), -4),
            'login_pass' => 'x123456',
            'is_admin' => 'N',
            'login_type_id' => $loginType->id,
        ]);

        $this->actingAs($user);

        // FIXED: /reports/* and /posting now require legacy.permission:accounting,
        // so non-accounting users are denied instead of silently allowed.
        $this->get('/reports/general-ledger')->assertForbidden();
        $this->get('/posting')->assertForbidden();
        $this->get('/reports/trial-balance')->assertForbidden();
        $this->get('/reports/income-statement')->assertForbidden();
    }

    public function test_non_accounting_user_allowed_on_unprotected_module(): void
    {
        $loginType = LoginType::create([
            'id' => (string) Str::uuid(),
            'code_login_type' => 'FT-NOACC',
            'desc_login_type' => 'No accounting access',
            'is_admin' => 'N',
            'accounting' => 'N',
        ]);

        $user = User::create([
            'id' => (string) Str::uuid(),
            'login_name' => 'ft_norole_' . substr(uniqid(), -4),
            'login_pass' => 'x123456',
            'is_admin' => 'N',
            'login_type_id' => $loginType->id,
        ]);

        $this->actingAs($user);
        $this->get('/statements')->assertOk();
    }

    public function test_guest_redirected_to_login(): void
    {
        $this->get('/journal-h')->assertRedirect('/login');
    }

    // ---- Journal CRUD ----

    public function test_journal_store_auto_generates_jv_number(): void
    {
        $this->actingAs($this->admin);

        $this->post('/journal-h', [
            'trans_date' => '2026-07-15',
            'remarks' => 'FT auto number',
        ])->assertRedirect('/journal-h');

        $journal = JournalH::where('remarks', 'FT auto number')->firstOrFail();
        $this->assertStringStartsWith('JV-', $journal->jv_no);
    }

    public function test_journal_details_and_edit_render(): void
    {
        $this->actingAs($this->admin);

        $journal = $this->makeJournal();
        $this->get("/journal-h/{$journal->id}/details")->assertOk();
        $this->get("/journal-h/{$journal->id}/edit")->assertOk();
    }

    // ---- Posting lifecycle ----

    public function test_post_balanced_journal_writes_ledger_and_flags_posted(): void
    {
        $this->actingAs($this->admin);

        $journal = $this->makeJournal();
        $this->addBalancedLines($journal);

        $this->post("/journal-h/{$journal->id}/post")->assertRedirect('/journal-h');

        $journal->refresh();
        $this->assertEquals('Y', $journal->is_posted);

        $this->assertDatabaseHas('ledger', [
            'journal_h_id' => $journal->id,
            'gl_account_id' => $this->assetAcct->id,
            'deb_amount' => 100,
        ]);
        $this->assertDatabaseHas('ledger', [
            'journal_h_id' => $journal->id,
            'gl_account_id' => $this->liabAcct->id,
            'cred_amount' => 100,
        ]);
    }

    public function test_post_unbalanced_journal_is_rejected(): void
    {
        $this->actingAs($this->admin);

        $journal = $this->makeJournal();
        JournalD::create([
            'journal_h_id' => $journal->id,
            'deb_gl_account_id' => $this->assetAcct->id,
            'deb_amount' => 500,
            'cred_amount' => 0,
        ]);

        $this->post("/journal-h/{$journal->id}/post")
            ->assertRedirect('/journal-h')
            ->assertSessionHas('error');

        $journal->refresh();
        $this->assertEquals('N', $journal->is_posted);
        $this->assertDatabaseMissing('ledger', ['journal_h_id' => $journal->id]);
    }

    public function test_post_twice_is_rejected(): void
    {
        $this->actingAs($this->admin);

        $journal = $this->makeJournal();
        $this->addBalancedLines($journal);

        $this->post("/journal-h/{$journal->id}/post")->assertSessionHas('success');
        $this->post("/journal-h/{$journal->id}/post")->assertSessionHas('error');

        $this->assertEquals(2, \Illuminate\Support\Facades\DB::table('ledger')->where('journal_h_id', $journal->id)->count());
    }

    public function test_unpost_removes_ledger_rows(): void
    {
        $this->actingAs($this->admin);

        $journal = $this->makeJournal();
        $this->addBalancedLines($journal);

        $this->post("/journal-h/{$journal->id}/post")->assertSessionHas('success');
        $this->post("/journal-h/{$journal->id}/unpost")->assertSessionHas('success');

        $journal->refresh();
        $this->assertEquals('N', $journal->is_posted);
        $this->assertDatabaseMissing('ledger', ['journal_h_id' => $journal->id]);
    }

    public function test_destroy_posted_journal_is_blocked(): void
    {
        $this->actingAs($this->admin);

        $journal = $this->makeJournal();
        $this->addBalancedLines($journal);

        $this->post("/journal-h/{$journal->id}/post")->assertSessionHas('success');

        // FIXED: deleting a posted journal is blocked (must be unposted first),
        // preventing orphaned ledger rows and silent GL corruption.
        $this->delete("/journal-h/{$journal->id}")
            ->assertRedirect('/journal-h')
            ->assertSessionHas('error');

        $this->assertDatabaseHas('journal_h', ['id' => $journal->id]);
        $this->assertDatabaseHas('ledger', ['journal_h_id' => $journal->id]);
    }

    public function test_destroy_unposted_journal_removes_header_and_lines(): void
    {
        $this->actingAs($this->admin);

        $journal = $this->makeJournal();
        $this->addBalancedLines($journal);

        $this->delete("/journal-h/{$journal->id}")->assertRedirect('/journal-h');

        $this->assertDatabaseMissing('journal_h', ['id' => $journal->id]);
        $this->assertDatabaseMissing('journal_d', ['journal_h_id' => $journal->id]);
    }

    // ---- PostingService internals ----

    public function test_batch_post_rejects_unbalanced_journal(): void
    {
        $this->actingAs($this->admin);

        $unbalanced = $this->makeJournal();
        JournalD::create([
            'journal_h_id' => $unbalanced->id,
            'deb_gl_account_id' => $this->assetAcct->id,
            'deb_amount' => 500,
            'cred_amount' => 0,
        ]);

        $service = $this->app->make(PostingService::class);

        // FIXED: postJournalVouchers() now verifies debits == credits and skips
        // unbalanced journals instead of posting them.
        $results = $service->postJournalVouchers(7, 2026);

        $this->assertNotEmpty($results['errors']);

        $unbalanced->refresh();
        $this->assertEquals('N', $unbalanced->is_posted);
        $this->assertDatabaseMissing('ledger', ['journal_h_id' => $unbalanced->id]);
    }

    public function test_repost_period_preserves_non_journal_ledger_rows(): void
    {
        $this->actingAs($this->admin);

        // Insert a ledger row that is NOT journal-sourced (e.g. a CV voucher row).
        \Illuminate\Support\Facades\DB::table('ledger')->insert([
            'id' => (string) Str::uuid(),
            'trans_date' => '2026-07-10',
            'c_voucher_h_id' => '00000000-0000-0000-0000-000000000000',
            'gl_account_id' => $this->assetAcct->id,
            'deb_amount' => 999,
            'cred_amount' => 0,
        ]);

        $service = $this->app->make(PostingService::class);
        $service->repostPeriod(7, 2026);

        // FIXED: repostPeriod only clears journal-sourced ledger rows before
        // re-posting, so CV/AR/payment entries are preserved.
        $this->assertDatabaseHas('ledger', [
            'trans_date' => '2026-07-10',
            'c_voucher_h_id' => '00000000-0000-0000-0000-000000000000',
        ]);
    }
}
