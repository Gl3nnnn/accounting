<?php

namespace Tests\Feature;

use App\Models\LoginType;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class Cluster5_ReportsTest extends TestCase
{
    use DatabaseTransactions;

    /** Current populated period in the E2E/seed data (admin sees these by default). */
    private const MONTH = 8;
    private const YEAR = 2026;

    /** Legacy period with rich GL-classified c_voucher data. */
    private const CV_MONTH = 6;
    private const CV_YEAR = 2021;

    /** Legacy period with rev_fund_h (sales refunds) data. */
    private const RF_MONTH = 2;
    private const RF_YEAR = 2017;

    private const REPORT_URLS = [
        '/reports',
        '/reports/trial-balance',
        '/reports/income-statement',
        '/reports/balance-sheet',
        '/reports/general-ledger',
        '/reports/ar-company-charge',
        '/reports/ar-personal-accounts',
        '/reports/customer-ledger',
        '/reports/collections',
        '/reports/purchases',
        '/reports/accounts-payable',
        '/reports/inventory-summary',
        '/reports/inventory',
        '/reports/expense-summary',
        '/reports/ae-expenses',
        '/reports/transportation-expenses',
        '/reports/vat-relief',
        '/reports/summary-lists',
        '/reports/sales-refunds-summary',
        '/reports/disbursement-journal',
        '/reports/custom-writer',
        '/reports/retained-earnings',
        '/reports/cash-flow',
        '/posting',
        '/posting/trial-balance',
    ];

    private const CSV_URLS = [
        '/reports/trial-balance/csv',
        '/reports/income-statement/csv',
        '/reports/balance-sheet/csv',
        '/reports/ar-company-charge/csv',
        '/reports/retained-earnings/csv',
        '/reports/cash-flow/csv',
        '/reports/general-ledger/csv', // new endpoint added in this module
    ];

    private const XLSX_URLS = [
        '/reports/trial-balance/xlsx',
        '/reports/income-statement/xlsx',
        '/reports/balance-sheet/xlsx',
        '/reports/general-ledger/xlsx',
        '/reports/ar-company-charge/xlsx',
        '/reports/ar-personal-accounts/xlsx',
        '/reports/customer-ledger/xlsx',
        '/reports/collections/xlsx',
        '/reports/purchases/xlsx',
        '/reports/accounts-payable/xlsx',
        '/reports/inventory-summary/xlsx',
        '/reports/inventory/xlsx',
        '/reports/expense-summary/xlsx',
        '/reports/ae-expenses/xlsx',
        '/reports/transportation-expenses/xlsx',
        '/reports/vat-relief/xlsx',
        '/reports/summary-lists/xlsx',
        '/reports/sales-refunds-summary/xlsx',
        '/reports/disbursement-journal/xlsx',
        '/reports/custom-writer/xlsx',
        '/reports/retained-earnings/xlsx',
        '/reports/cash-flow/xlsx',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::where('login_name', 'jetus')->firstOrFail();

        $loginType = LoginType::create([
            'id' => (string) Str::uuid(),
            'code_login_type' => 'FT-NOACC',
            'desc_login_type' => 'No accounting access',
            'is_admin' => 'N',
            'accounting' => 'N',
        ]);

        $this->guest = User::create([
            'id' => (string) Str::uuid(),
            'login_name' => 'ft_norole_' . substr(uniqid(), -4),
            'login_pass' => 'x123456',
            'is_admin' => 'N',
            'login_type_id' => $loginType->id,
        ]);
    }

    private function periodUrl(string $path): string
    {
        return $path . '?' . http_build_query(['month' => self::MONTH, 'year' => self::YEAR]);
    }

    public function test_all_report_pages_render_for_accounting_user(): void
    {
        $this->actingAs($this->admin);

        foreach (self::REPORT_URLS as $url) {
            $response = $this->get($this->periodUrl($url));
            $this->assertTrue(
                $response->getStatusCode() === 200,
                "Report page [{$url}] returned status {$response->getStatusCode()}"
            );
        }
    }

    public function test_all_csv_endpoints_stream_csv(): void
    {
        $this->actingAs($this->admin);

        foreach (self::CSV_URLS as $url) {
            $response = $this->get($this->periodUrl($url));
            $this->assertTrue(
                $response->getStatusCode() === 200,
                "CSV endpoint [{$url}] returned status {$response->getStatusCode()}"
            );
            $this->assertStringContainsString(
                'text/csv',
                $response->headers->get('Content-Type') ?? '',
                "CSV endpoint [{$url}] did not return a CSV content type"
            );
            $this->assertStringContainsString(
                'attachment',
                $response->headers->get('Content-Disposition') ?? '',
                "CSV endpoint [{$url}] did not stream as an attachment"
            );
        }
    }

    public function test_guests_are_redirected_to_login(): void
    {
        foreach (self::REPORT_URLS as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_all_xlsx_endpoints_stream_formatted_workbook(): void
    {
        $this->actingAs($this->admin);

        foreach (self::XLSX_URLS as $url) {
            $response = $this->get($this->periodUrl($url));
            $this->assertTrue(
                $response->getStatusCode() === 200,
                "XLSX endpoint [{$url}] returned status {$response->getStatusCode()}"
            );
            $this->assertStringContainsString(
                'spreadsheetml',
                $response->headers->get('Content-Type') ?? '',
                "XLSX endpoint [{$url}] did not return an xlsx content type"
            );
            $this->assertStringContainsString(
                'attachment',
                $response->headers->get('Content-Disposition') ?? '',
                "XLSX endpoint [{$url}] did not stream as an attachment"
            );
            $body = $response->streamedContent();
            $this->assertStringStartsWith(
                'PK',
                $body,
                "XLSX endpoint [{$url}] did not return a valid zip/xlsx stream"
            );
        }
    }

    public function test_non_accounting_user_is_denied(): void
    {
        $this->actingAs($this->guest);

        foreach (self::REPORT_URLS as $url) {
            $response = $this->get($this->periodUrl($url));
            $this->assertTrue(
                $response->getStatusCode() === 403,
                "Report page [{$url}] returned status {$response->getStatusCode()} for a non-accounting user (expected 403)"
            );
        }
    }

    public function test_invalid_periods_are_rejected_not_crashed(): void
    {
        $this->actingAs($this->admin);

        $badPeriods = [
            ['month' => 0, 'year' => self::YEAR],
            ['month' => 13, 'year' => self::YEAR],
            ['month' => self::MONTH, 'year' => 1999],
            ['month' => self::MONTH, 'year' => 2101],
        ];

        foreach ($badPeriods as $bad) {
            foreach (['/reports/trial-balance', '/reports/expense-summary', '/reports/ar-company-charge'] as $url) {
                $response = $this->get($url . '?' . http_build_query($bad));
                $this->assertTrue(
                    $response->getStatusCode() === 302,
                    "URL [{$url}] with " . json_encode($bad) . " returned {$response->getStatusCode()} (expected 302 validation redirect)"
                );
                $response->assertSessionHasErrors();
            }
        }
    }

    public function test_invalid_account_id_for_general_ledger_is_rejected(): void
    {
        $this->actingAs($this->admin);

        $this->get('/reports/general-ledger?month=' . self::MONTH . '&year=' . self::YEAR . '&account_id=not-a-uuid')
            ->assertRedirect()
            ->assertSessionHasErrors();
    }

    public function test_purchases_report_reads_supplier_invoices(): void
    {
        $invoiceNo = DB::table('supplier_invoice')
            ->where('invoice_date', '>=', self::YEAR . '-08-01')
            ->where('invoice_date', '<', self::YEAR . '-09-01')
            ->orderBy('invoice_no')
            ->value('invoice_no');
        $this->assertNotNull($invoiceNo, 'Expected seeded supplier invoices in 2026-08.');

        $this->actingAs($this->admin)
            ->get('/reports/purchases?month=8&year=' . self::YEAR)
            ->assertOk()
            ->assertSee($invoiceNo);
    }

    public function test_accounts_payable_report_lists_invoices(): void
    {
        $invoiceNo = DB::table('supplier_invoice')
            ->where('invoice_date', '>=', self::YEAR . '-08-01')
            ->where('invoice_date', '<', self::YEAR . '-09-01')
            ->orderBy('invoice_no')
            ->value('invoice_no');

        $this->actingAs($this->admin)
            ->get('/reports/accounts-payable?month=8&year=' . self::YEAR)
            ->assertOk()
            ->assertSee($invoiceNo);
    }

    public function test_expense_summary_reads_cvoucher_gl_classified_rows(): void
    {
        $title = DB::table('c_voucher_d as d')
            ->join('c_voucher_h as h', 'd.c_voucher_h_id', '=', 'h.id')
            ->join('gl_account as a', 'a.id', '=', 'd.debit_gl_account_id')
            ->where('h.cv_date', '>=', self::CV_YEAR . '-06-01')
            ->where('h.cv_date', '<', self::CV_YEAR . '-07-01')
            ->whereNotNull('d.debit_gl_account_id')
            ->where('d.debit_gl_account_id', '<>', '')
            ->orderBy('a.title_gl_account')
            ->value('a.title_gl_account');
        $this->assertNotNull($title, 'Expected GL-classified c_voucher rows in 2021-06.');

        $this->actingAs($this->admin)
            ->get('/reports/expense-summary?month=6&year=' . self::CV_YEAR)
            ->assertOk()
            ->assertSee($title);
    }

    public function test_sales_refunds_summary_renders_rows(): void
    {
        $cvNo = DB::table('rev_fund_h')
            ->where('rev_fund_h_date', '>=', self::RF_YEAR . '-02-01')
            ->where('rev_fund_h_date', '<', self::RF_YEAR . '-03-01')
            ->orderBy('cv_no')
            ->value('cv_no');
        $this->assertNotNull($cvNo, 'Expected rev_fund_h rows in 2017-02.');

        $this->actingAs($this->admin)
            ->get('/reports/sales-refunds-summary?month=2&year=' . self::RF_YEAR)
            ->assertOk()
            ->assertSee('Refund')
            ->assertSee($cvNo);
    }

    public function test_disbursement_journal_renders_payments(): void
    {
        $payNo = DB::table('payment_h')
            ->where('payment_date', '>=', self::YEAR . '-08-01')
            ->where('payment_date', '<', self::YEAR . '-09-01')
            ->orderBy('pay_no')
            ->value('pay_no');
        $this->assertNotNull($payNo, 'Expected seeded payments in 2026-08.');

        $this->actingAs($this->admin)
            ->get('/reports/disbursement-journal?month=8&year=' . self::YEAR)
            ->assertOk()
            ->assertSee($payNo);
    }

    public function test_vat_relief_renders_ack_records(): void
    {
        $ackNo = DB::table('ack_rec')
            ->where('date_ack_rec', '>=', self::YEAR . '-08-01')
            ->where('date_ack_rec', '<', self::YEAR . '-09-01')
            ->orderBy('ack_rec_no')
            ->value('ack_rec_no');
        $this->assertNotNull($ackNo, 'Expected ack_rec rows in 2026-08.');

        $this->actingAs($this->admin)
            ->get('/reports/vat-relief?month=8&year=' . self::YEAR)
            ->assertOk()
            ->assertSee($ackNo);
    }

    public function test_summary_lists_renders_customers_and_suppliers(): void
    {
        $customer = DB::table('customer_h')->orderBy('company')->value('company');
        $this->assertNotNull($customer);

        $this->actingAs($this->admin)
            ->get('/reports/summary-lists?month=8&year=' . self::YEAR)
            ->assertOk()
            ->assertSee($customer);
    }

    public function test_custom_writer_renders_saved_report_definitions(): void
    {
        $reportCode = DB::table('report_xls_h')->orderBy('report_title')->value('report_code');
        $this->assertNotNull($reportCode);

        $this->actingAs($this->admin)
            ->get('/reports/custom-writer?month=8&year=' . self::YEAR)
            ->assertOk()
            ->assertSee($reportCode);
    }

    public function test_ar_company_charge_groups_transactions_by_customer(): void
    {
        $customers = DB::table('soa_h as s')
            ->join('customer_h as c', 'c.id', '=', 's.customer_h_id')
            ->where('s.soa_date', '>=', self::YEAR . '-08-01')
            ->where('s.soa_date', '<', self::YEAR . '-09-01')
            ->whereNotNull('c.company')
            ->where('c.company', '<>', '')
            ->orderBy('c.company')
            ->pluck('c.company')
            ->values();
        $this->assertGreaterThan(0, $customers->count(), 'Expected seeded SOA customers in 2026-08.');

        $response = $this->actingAs($this->admin)
            ->get('/reports/ar-company-charge?month=8&year=' . self::YEAR)
            ->assertOk();

        foreach ($customers->take(2) as $company) {
            $response->assertSee($company);
        }
    }

    public function test_ar_customer_ledger_lists_customers_with_activity(): void
    {
        $customer = DB::table('soa_d as d')
            ->join('soa_h as s', 'd.soa_h_id', '=', 's.id')
            ->join('customer_h as c', 'c.id', '=', 's.customer_h_id')
            ->whereNotNull('c.company')
            ->where('c.company', '<>', '')
            ->orderBy('c.company')
            ->value('c.company');
        $this->assertNotNull($customer, 'Expected SOA detail rows joined to customers.');

        $this->actingAs($this->admin)
            ->get('/reports/customer-ledger?month=8&year=' . self::YEAR)
            ->assertOk()
            ->assertSee($customer);
    }

    public function test_ar_collections_renders_receipts(): void
    {
        $arNo = DB::table('a_receipt_h')
            ->where('receipt_date', '>=', self::YEAR . '-08-01')
            ->where('receipt_date', '<', self::YEAR . '-09-01')
            ->orderBy('ar_no')
            ->value('ar_no');
        $this->assertNotNull($arNo, 'Expected a_receipt_h rows in 2026-08.');

        $this->actingAs($this->admin)
            ->get('/reports/collections?month=8&year=' . self::YEAR)
            ->assertOk()
            ->assertSee($arNo);
    }

    public function test_ar_personal_accounts_renders_without_error(): void
    {
        $this->actingAs($this->admin)
            ->get('/reports/ar-personal-accounts?month=8&year=' . self::YEAR)
            ->assertOk();
    }

    public function test_reports_with_no_data_render_empty_state(): void
    {
        // 2026-03 has no ledger, no SOA, no payments in the seeded data.
        $this->actingAs($this->admin)
            ->get('/reports/trial-balance?month=3&year=2026')
            ->assertOk();
        $this->actingAs($this->admin)
            ->get('/reports/expense-summary?month=3&year=2026')
            ->assertOk();
    }
}
