<?php

namespace Tests\Feature;

use App\Models\ARReceipt;
use App\Models\ARReceiptDetail;
use App\Models\AcknowledgementReceipt;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\PaymentDetail;
use App\Models\StatementOfAccount;
use App\Models\StatementOfAccountDetail;
use App\Models\Supplier;
use App\Models\SupplierInvoice;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class Cluster1_ReceivablesTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::where('login_name', 'jetus')->firstOrFail();
        $this->customer = Customer::firstOrFail();
        $this->supplier = Supplier::firstOrFail();
    }

    // ---- Statements of Account (SOA) ----

    public function test_soa_index_and_create_render(): void
    {
        $this->actingAs($this->admin);
        $this->get('/statements')->assertOk();
        $this->get('/statements/create')->assertOk();
    }

    public function test_soa_store_auto_generates_soa_number(): void
    {
        $this->actingAs($this->admin);

        $response = $this->post('/statements', [
            'customer_h_id' => $this->customer->id,
            'soa_date' => '2026-07-01',
            'total_charges' => 1000,
            'total_credits' => 200,
            'total_amount_due' => 800,
            'status' => 'Draft',
        ]);

        $response->assertRedirect('/statements');

        $this->assertDatabaseHas('soa_h', [
            'customer_h_id' => $this->customer->id,
            'soa_date' => '2026-07-01',
            'status' => 'Draft',
        ]);

        $soa = StatementOfAccount::where('customer_h_id', $this->customer->id)->where('soa_date', '2026-07-01')->firstOrFail();
        $this->assertStringStartsWith('SOA-', $soa->soa_no);
    }

    public function test_soa_store_validates_customer_required(): void
    {
        $this->actingAs($this->admin);

        $response = $this->from('/statements/create')->post('/statements', [
            'soa_date' => '2026-07-01',
        ]);

        $response->assertSessionHasErrors('customer_h_id');
    }

    public function test_soa_store_detail_creates_ledger_line(): void
    {
        $this->actingAs($this->admin);

        $soa = StatementOfAccount::create([
            'customer_h_id' => $this->customer->id,
            'soa_no' => 'SOA-TEST-' . uniqid(),
            'soa_date' => '2026-07-01',
            'total_charges' => 0,
            'total_credits' => 0,
            'total_amount_due' => 0,
            'status' => 'Draft',
            'login_id' => $this->admin->id,
            'last_update' => now()->format('Y-m-d H:i:s'),
        ]);

        $this->post("/statements/{$soa->id}/details", [
            'trans_type' => 'SI',
            'trans_no' => 'SI-0001',
            'trans_date' => '2026-07-01',
            'charges' => 500,
            'credits' => 0,
        ])->assertSessionHas('success');

        $detail = StatementOfAccountDetail::where('soa_h_id', $soa->id)->firstOrFail();
        $this->assertEquals(500, (float) $detail->charges);
        $this->assertEquals(500, (float) $detail->balance);
    }

    public function test_soa_store_detail_recalculates_header_totals(): void
    {
        $this->actingAs($this->admin);

        $soa = StatementOfAccount::create([
            'customer_h_id' => $this->customer->id,
            'soa_no' => 'SOA-TEST-' . uniqid(),
            'soa_date' => '2026-07-01',
            'total_charges' => 0,
            'total_credits' => 0,
            'total_amount_due' => 0,
            'status' => 'Draft',
            'login_id' => $this->admin->id,
            'last_update' => now()->format('Y-m-d H:i:s'),
        ]);

        $this->post("/statements/{$soa->id}/details", [
            'trans_type' => 'SI',
            'charges' => 500,
            'credits' => 0,
        ]);

        $soa->refresh();
        $this->assertEquals(500, (float) $soa->total_charges);
        $this->assertEquals(0, (float) $soa->total_credits);
        $this->assertEquals(500, (float) $soa->total_amount_due);
    }

    public function test_soa_delete_detail_recalculates_header_totals(): void
    {
        $this->actingAs($this->admin);

        $soa = StatementOfAccount::create([
            'customer_h_id' => $this->customer->id,
            'soa_no' => 'SOA-TEST-' . uniqid(),
            'soa_date' => '2026-07-01',
            'total_charges' => 500,
            'total_credits' => 100,
            'total_amount_due' => 400,
            'status' => 'Draft',
            'login_id' => $this->admin->id,
            'last_update' => now()->format('Y-m-d H:i:s'),
        ]);

        $detail = StatementOfAccountDetail::create([
            'soa_h_id' => $soa->id,
            'trans_type' => 'SI',
            'charges' => 500,
            'credits' => 100,
            'balance' => 400,
        ]);

        $this->delete("/statements/{$soa->id}/details/{$detail->id}")->assertSessionHas('success');

        $soa->refresh();
        $this->assertEquals(0, (float) $soa->total_charges);
        $this->assertEquals(0, (float) $soa->total_credits);
        $this->assertEquals(0, (float) $soa->total_amount_due);
    }

    public function test_soa_search_by_allowed_fields_works(): void
    {
        $this->actingAs($this->admin);
        $this->get('/statements?search_text=' . rawurlencode('x'))->assertOk();
    }

    public function test_soa_destroy_cascades_detail_rows(): void
    {
        $this->actingAs($this->admin);

        $soa = StatementOfAccount::create([
            'customer_h_id' => $this->customer->id,
            'soa_no' => 'SOA-TEST-' . substr(uniqid(), -8),
            'soa_date' => '2026-07-01',
            'status' => 'Draft',
            'login_id' => $this->admin->id,
            'last_update' => now()->format('Y-m-d H:i:s'),
        ]);

        StatementOfAccountDetail::create([
            'soa_h_id' => $soa->id,
            'trans_type' => 'SI',
            'charges' => 100,
            'credits' => 0,
            'balance' => 100,
        ]);

        $this->delete("/statements/{$soa->id}")->assertRedirect('/statements');
        $this->assertDatabaseMissing('soa_h', ['id' => $soa->id]);

        // Cascade: deleting the header must also remove its detail rows.
        $this->assertDatabaseMissing('soa_d', ['soa_h_id' => $soa->id]);
    }

    // ---- Payments ----

    public function test_payment_index_and_create_render(): void
    {
        $this->actingAs($this->admin);
        $this->get('/payments')->assertOk();
        $this->get('/payments/create')->assertOk();
    }

    public function test_payment_store_and_invoice_allocation(): void
    {
        $this->actingAs($this->admin);

        $invoice = SupplierInvoice::create([
            'invoice_no' => 'SI-FT-' . substr(uniqid(), -8),
            'supplier_id' => $this->supplier->id,
            'invoice_date' => '2026-07-01',
            'total_amount' => 500,
            'status' => 'Posted',
            'login_id' => $this->admin->id,
            'last_update' => now()->format('Y-m-d H:i:s'),
        ]);

        $this->post('/payments', [
            'supplier_id' => $this->supplier->id,
            'payment_date' => '2026-07-05',
            'total_amount' => 500,
            'status' => 'Paid',
        ])->assertRedirect('/payments');

        $payment = Payment::where('supplier_id', $this->supplier->id)->where('payment_date', '2026-07-05')->firstOrFail();
        $this->assertStringStartsWith('PAY-', $payment->pay_no);

        $this->post("/payments/{$payment->id}/details", [
            'p_invoice_h_id' => $invoice->id,
            'amount' => 500,
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('payment_d', [
            'payment_h_id' => $payment->id,
            'p_invoice_h_id' => $invoice->id,
            'amount' => 500,
        ]);
    }

    public function test_payment_store_detail_recalculates_header_total(): void
    {
        $this->actingAs($this->admin);

        $invoice = SupplierInvoice::create([
            'invoice_no' => 'SI-FT-' . substr(uniqid(), -8),
            'supplier_id' => $this->supplier->id,
            'invoice_date' => '2026-07-01',
            'total_amount' => 500,
            'status' => 'Posted',
            'login_id' => $this->admin->id,
            'last_update' => now()->format('Y-m-d H:i:s'),
        ]);

        $payment = Payment::create([
            'pay_no' => 'PAY-FT-' . substr(uniqid(), -8),
            'supplier_id' => $this->supplier->id,
            'or_no' => 'PAY-FT-' . substr(uniqid(), -8),
            'total_amount' => 0,
            'status' => 'Pending',
            'login_id' => $this->admin->id,
            'last_update' => now()->format('Y-m-d H:i:s'),
        ]);

        $this->post("/payments/{$payment->id}/details", [
            'p_invoice_h_id' => $invoice->id,
            'amount' => 500,
        ])->assertSessionHas('success');

        $payment->refresh();
        $this->assertEquals(500, (float) $payment->total_amount);
    }

    public function test_payment_destroy_cascades_allocations(): void
    {
        $this->actingAs($this->admin);

        $payment = Payment::create([
            'pay_no' => 'PAY-FT-' . substr(uniqid(), -8),
            'supplier_id' => $this->supplier->id,
            'or_no' => 'PAY-FT-' . substr(uniqid(), -8),
            'total_amount' => 0,
            'status' => 'Pending',
            'login_id' => $this->admin->id,
            'last_update' => now()->format('Y-m-d H:i:s'),
        ]);

        PaymentDetail::create([
            'payment_h_id' => $payment->id,
            'p_invoice_h_id' => '0', // FK not enforced; allocation row only
            'amount' => 10,
        ]);

        $this->delete("/payments/{$payment->id}")->assertRedirect('/payments');
        $this->assertDatabaseMissing('payment_h', ['id' => $payment->id]);

        // Cascade: deleting the header must also remove its allocations.
        $this->assertDatabaseMissing('payment_d', ['payment_h_id' => $payment->id]);
    }

    // ---- AR Receipts ----

    public function test_ar_receipt_store_and_details(): void
    {
        $this->actingAs($this->admin);

        $this->post('/ar-receipts', [
            'customer_id' => $this->customer->id,
            'receipt_date' => '2026-07-10',
            'total_amount' => 300,
            'status' => 'Open',
        ])->assertRedirect('/ar-receipts');

        $receipt = ARReceipt::where('customer_id', $this->customer->id)->where('receipt_date', '2026-07-10')->firstOrFail();
        $this->assertStringStartsWith('AR-', $receipt->ar_no);

        $soa = StatementOfAccount::create([
            'customer_h_id' => $this->customer->id,
            'soa_no' => 'SOA-TEST-' . uniqid(),
            'soa_date' => '2026-07-01',
            'status' => 'Draft',
            'login_id' => $this->admin->id,
            'last_update' => now()->format('Y-m-d H:i:s'),
        ]);

        $this->post("/ar-receipts/{$receipt->id}/details", [
            'soa_h_id' => $soa->id,
            'amountApplied' => 300,
        ])->assertSessionHas('success');

        $detail = ARReceiptDetail::where('a_receipt_h_id', $receipt->id)->firstOrFail();
        $this->assertEquals(300, (float) $detail->amountApplied);
    }

    public function test_ar_receipt_store_detail_recalculates_header_total(): void
    {
        $this->actingAs($this->admin);

        $receipt = ARReceipt::create([
            'ar_no' => 'AR-TEST-' . substr(uniqid(), -8),
            'customer_id' => $this->customer->id,
            'receipt_date' => '2026-07-10',
            'total_amount' => 0,
            'status' => 'Open',
            'login_id' => $this->admin->id,
            'last_update' => now()->format('Y-m-d H:i:s'),
        ]);

        $soa = StatementOfAccount::create([
            'customer_h_id' => $this->customer->id,
            'soa_no' => 'SOA-TEST-' . uniqid(),
            'soa_date' => '2026-07-01',
            'status' => 'Draft',
            'login_id' => $this->admin->id,
            'last_update' => now()->format('Y-m-d H:i:s'),
        ]);

        $this->post("/ar-receipts/{$receipt->id}/details", [
            'soa_h_id' => $soa->id,
            'amountApplied' => 300,
        ])->assertSessionHas('success');

        $receipt->refresh();
        $this->assertEquals(300, (float) $receipt->total_amount);
    }

    public function test_ar_receipt_details_route_renders(): void
    {
        $this->actingAs($this->admin);
        $receipt = ARReceipt::firstOrFail();
        $this->get("/ar-receipts/{$receipt->id}/details")->assertOk();
    }

    // ---- Acknowledgement Receipts ----

    public function test_ack_receipt_index_renders_and_auto_numbers(): void
    {
        $this->actingAs($this->admin);
        $this->get('/acknowledgement-receipts')->assertOk();

        $this->post('/acknowledgement-receipts', [
            'date_ack_rec' => '2026-07-12',
            'vatable_amt' => 100,
            'input_vat' => 12,
        ])->assertRedirect('/acknowledgement-receipts');

        $receipt = AcknowledgementReceipt::where('date_ack_rec', '2026-07-12')->firstOrFail();
        $this->assertStringStartsWith('AR-', $receipt->ack_rec_no);
    }

    public function test_ack_receipt_index_search_does_not_crash(): void
    {
        $this->actingAs($this->admin);

        // FIXED: index search used the non-existent column `supplier.name_supplier`
        // (actual column is `company`) which returned HTTP 500. Now resolved.
        $this->get('/acknowledgement-receipts?search_text=' . rawurlencode('a'))
            ->assertOk();
    }

    public function test_ack_receipt_edit_and_update(): void
    {
        $this->actingAs($this->admin);

        $receipt = AcknowledgementReceipt::create([
            'ack_rec_no' => 'AR-TEST-' . substr(uniqid(), -8),
            'date_ack_rec' => '2026-07-12',
            'vatable_amt' => 100,
            'input_vat' => 12,
            'prepared_by_id' => $this->admin->id,
            'received_by_id' => $this->admin->id,
            'noted_by_id' => $this->admin->id,
        ]);

        $this->get("/acknowledgement-receipts/{$receipt->id}/edit")->assertOk();

        $this->put("/acknowledgement-receipts/{$receipt->id}", [
            'ack_rec_no' => 'AR-TEST-' . uniqid(),
            'date_ack_rec' => '2026-07-13',
            'vatable_amt' => 200,
            'input_vat' => 24,
        ])->assertRedirect('/acknowledgement-receipts');

        $this->assertDatabaseHas('ack_rec', [
            'id' => $receipt->id,
            'date_ack_rec' => '2026-07-13',
            'vatable_amt' => 200,
        ]);
    }
}
