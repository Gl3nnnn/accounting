<?php

namespace Tests\Feature;

use App\Models\CVoucher;
use App\Models\CVoucherDetail;
use App\Models\Item;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderDetail;
use App\Models\PurchaseRequisition;
use App\Models\PurchaseRequisitionDetail;
use App\Models\Supplier;
use App\Models\SupplierInvoice;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class Cluster2_PayablesTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::where('login_name', 'jetus')->firstOrFail();
        $this->supplier = Supplier::firstOrFail();
        $this->item = Item::firstOrFail();
    }

    // ---- Supplier Invoices ----

    public function test_supplier_invoice_index_and_create_render(): void
    {
        $this->actingAs($this->admin);
        $this->get('/supplier-invoices')->assertOk();
        $this->get('/supplier-invoices/create')->assertOk();
    }

    public function test_supplier_invoice_store_and_unique_validation(): void
    {
        $this->actingAs($this->admin);

        $this->post('/supplier-invoices', [
            'invoice_no' => 'SI-FT-' . uniqid(),
            'supplier_id' => $this->supplier->id,
            'invoice_date' => '2026-07-01',
            'total_amount' => 1000,
            'status' => 'Open',
        ])->assertRedirect('/supplier-invoices');

        $this->assertDatabaseHas('supplier_invoice', [
            'supplier_id' => $this->supplier->id,
            'total_amount' => 1000,
        ]);

        // Duplicate invoice_no must be rejected.
        $invoice = SupplierInvoice::where('supplier_id', $this->supplier->id)->where('total_amount', 1000)->firstOrFail();
        $this->from('/supplier-invoices/create')->post('/supplier-invoices', [
            'invoice_no' => $invoice->invoice_no,
            'supplier_id' => $this->supplier->id,
        ])->assertSessionHasErrors('invoice_no');
    }

    public function test_supplier_invoice_store_with_discount_amount_does_not_crash(): void
    {
        $this->actingAs($this->admin);

        // FIXED: controller validates + fills `discount_amount`, and the DB column
        // now exists (migration 2026_08_06_000100). Previously the INSERT referenced
        // a non-existent column -> HTTP 500 / QueryException.
        $response = $this->post('/supplier-invoices', [
            'invoice_no' => 'SI-FT-' . uniqid(),
            'supplier_id' => $this->supplier->id,
            'invoice_date' => '2026-07-01',
            'total_amount' => 1000,
            'discount_amount' => 50,
            'status' => 'Open',
        ]);

        $response->assertRedirect('/supplier-invoices');
    }

    public function test_supplier_invoice_add_item_recalculates_total(): void
    {
        $this->actingAs($this->admin);

        $invoice = SupplierInvoice::create([
            'invoice_no' => 'SI-FT-' . uniqid(),
            'supplier_id' => $this->supplier->id,
            'invoice_date' => '2026-07-01',
            'total_amount' => 0,
            'status' => 'Open',
            'login_id' => $this->admin->id,
            'last_update' => now()->format('Y-m-d H:i:s'),
        ]);

        $this->post("/supplier-invoices/{$invoice->id}/items", [
            'item_id' => $this->item->id,
            'quantity' => 5,
            'unit_price' => 100,
        ])->assertSessionHas('success');

        $invoice->refresh();
        $this->assertEquals(500, (float) $invoice->total_amount);
    }

    public function test_supplier_invoice_delete_item_recalculates_total(): void
    {
        $this->actingAs($this->admin);

        $invoice = SupplierInvoice::create([
            'invoice_no' => 'SI-FT-' . uniqid(),
            'supplier_id' => $this->supplier->id,
            'invoice_date' => '2026-07-01',
            'total_amount' => 0,
            'status' => 'Open',
            'login_id' => $this->admin->id,
            'last_update' => now()->format('Y-m-d H:i:s'),
        ]);

        $detail = \App\Models\SupplierInvoiceDetail::create([
            'supplier_invoice_id' => $invoice->id,
            'item_id' => $this->item->id,
            'quantity' => 3,
            'unit_price' => 100,
            'total_price' => 300,
        ]);
        $invoice->refresh();
        $invoice->total_amount = 300;
        $invoice->save();

        $this->delete("/supplier-invoices/{$invoice->id}/items/{$detail->id}")
            ->assertSessionHas('success');

        $invoice->refresh();
        $this->assertEquals(0, (float) $invoice->total_amount);
    }

    public function test_supplier_invoice_details_route_renders(): void
    {
        $this->actingAs($this->admin);
        $invoice = SupplierInvoice::firstOrFail();
        $this->get("/supplier-invoices/{$invoice->id}/details")->assertOk();
    }

    // ---- Purchase Requisitions ----

    public function test_purchase_requisition_store_auto_numbers(): void
    {
        $this->actingAs($this->admin);

        $this->post('/purchase-requisitions', [
            'req_date' => '2026-07-03',
            'remarks' => 'FT test requisition',
        ])->assertRedirect('/purchase-requisitions');

        $this->assertDatabaseHas('p_requisition_h', [
            'pr_date' => '2026-07-03',
            'remarks' => 'FT test requisition',
        ]);

        $pr = PurchaseRequisition::where('pr_date', '2026-07-03')->where('remarks', 'FT test requisition')->firstOrFail();
        $this->assertStringStartsWith('PR-', $pr->pr_no);
    }

    public function test_purchase_requisition_add_item_persists_line(): void
    {
        $this->actingAs($this->admin);

        $pr = PurchaseRequisition::create([
            'pr_no' => 'PR-FT-' . substr(uniqid(), -8),
            'pr_date' => '2026-07-03',
            'login_id' => $this->admin->id,
            'last_update' => now()->format('Y-m-d H:i:s'),
        ]);

        // FIXED: `status` was validated in addItem()/updateItem() but was NOT in the
        // PurchaseRequisitionDetail $fillable -> MassAssignmentException (HTTP 500).
        // It is now dropped from the persisted line data.
        $response = $this->post("/purchase-requisitions/{$pr->id}/items", [
            'item_id' => $this->item->id,
            'quantity' => 10,
            'estimated_price' => 25,
            'status' => 'Pending',
        ]);

        $response->assertSessionHas('success');

        $detail = PurchaseRequisitionDetail::where('p_requisition_h_id', $pr->id)->firstOrFail();
        $this->assertEquals(10, (float) $detail->quantity);
        $this->assertEquals(25, (float) $detail->estimated_price);
    }

    public function test_purchase_requisition_update_item(): void
    {
        $this->actingAs($this->admin);

        $pr = PurchaseRequisition::create([
            'pr_no' => 'PR-FT-' . uniqid(),
            'pr_date' => '2026-07-03',
            'login_id' => $this->admin->id,
            'last_update' => now()->format('Y-m-d H:i:s'),
        ]);

        $detail = PurchaseRequisitionDetail::create([
            'p_requisition_h_id' => $pr->id,
            'item_id' => $this->item->id,
            'quantity' => 10,
            'estimated_price' => 25,
        ]);

        $this->put("/purchase-requisitions/{$pr->id}/items/{$detail->id}", [
            'item_id' => $this->item->id,
            'quantity' => 12,
            'estimated_price' => 30,
        ])->assertSessionHas('success');

        $detail->refresh();
        $this->assertEquals(12, (float) $detail->quantity);
        $this->assertEquals(30, (float) $detail->estimated_price);
    }

    // ---- Purchase Orders ----

    public function test_purchase_order_store_and_auto_number(): void
    {
        $this->actingAs($this->admin);

        $this->post('/purchase-orders', [
            'supplier_id' => $this->supplier->id,
            'po_date' => '2026-07-04',
            'total_amount' => 0,
            'status' => 'Draft',
        ])->assertRedirect('/purchase-orders');

        $po = PurchaseOrder::where('supplier_id', $this->supplier->id)->where('po_date', '2026-07-04')->firstOrFail();
        $this->assertStringStartsWith('PO-', $po->po_no);
    }

    public function test_purchase_order_add_item_recalculates_total(): void
    {
        $this->actingAs($this->admin);

        $po = PurchaseOrder::create([
            'po_no' => 'PO-FT-' . uniqid(),
            'supplier_id' => $this->supplier->id,
            'po_date' => '2026-07-04',
            'total_amount' => 0,
            'status' => 'Draft',
            'login_id' => $this->admin->id,
            'last_update' => now()->format('Y-m-d H:i:s'),
        ]);

        $this->post("/purchase-orders/{$po->id}/items", [
            'item_id' => $this->item->id,
            'quantity' => 4,
            'unit_price' => 250,
        ])->assertSessionHas('success');

        $po->refresh();
        $this->assertEquals(1000, (float) $po->total_amount);

        $detail = PurchaseOrderDetail::where('p_order_h_id', $po->id)->firstOrFail();
        $this->assertNotNull($detail);
    }

    public function test_purchase_order_delete_item_recalculates_total(): void
    {
        $this->actingAs($this->admin);

        $po = PurchaseOrder::create([
            'po_no' => 'PO-FT-' . uniqid(),
            'supplier_id' => $this->supplier->id,
            'po_date' => '2026-07-04',
            'total_amount' => 1000,
            'status' => 'Draft',
            'login_id' => $this->admin->id,
            'last_update' => now()->format('Y-m-d H:i:s'),
        ]);

        $detail = PurchaseOrderDetail::create([
            'p_order_h_id' => $po->id,
            'item_id' => $this->item->id,
            'quantity' => 4,
            'unit_price' => 250,
        ]);

        $this->delete("/purchase-orders/{$po->id}/items/{$detail->id}")->assertSessionHas('success');

        $po->refresh();
        $this->assertEquals(0, (float) $po->total_amount);
    }

    // ---- CVouchers ----

    public function test_cvoucher_store_and_auto_number(): void
    {
        $this->actingAs($this->admin);

        $this->post('/cvouchers', [
            'supplier_id' => $this->supplier->id,
            'cv_date' => '2026-07-06',
            'total_amount' => 750,
            'net_payment' => 750,
        ])->assertRedirect('/cvouchers');

        $cv = CVoucher::where('supplier_id', $this->supplier->id)->where('cv_date', '2026-07-06')->firstOrFail();
        $this->assertStringStartsWith('PS', $cv->cv_no);
        $this->assertEquals('Pending', $cv->status);
        $this->assertEquals('N', $cv->void);
    }

    public function test_cvoucher_update_status_rejects_arbitrary_value(): void
    {
        $this->actingAs($this->admin);

        $cv = CVoucher::create([
            'cv_no' => 'PS-FT-' . uniqid(),
            'cv_date' => '2026-07-06',
            'supplier_id' => $this->supplier->id,
            'net_payment' => 100,
            'total_amount' => 100,
            'status' => 'Pending',
            'login_id' => $this->admin->id,
            'last_update' => now()->format('Y-m-d H:i:s'),
        ]);

        // FIXED: status is now whitelisted to Pending/Posted/Cancelled.
        $this->put("/cvouchers/{$cv->id}/status", ['status' => 'BOGUS-STATE'])
            ->assertSessionHasErrors('status');

        $cv->refresh();
        $this->assertEquals('Pending', $cv->status);
    }

    public function test_cvoucher_update_status_accepts_valid_value(): void
    {
        $this->actingAs($this->admin);

        $cv = CVoucher::create([
            'cv_no' => 'PS-FT-' . uniqid(),
            'cv_date' => '2026-07-06',
            'supplier_id' => $this->supplier->id,
            'net_payment' => 100,
            'total_amount' => 100,
            'status' => 'Pending',
            'login_id' => $this->admin->id,
            'last_update' => now()->format('Y-m-d H:i:s'),
        ]);

        $this->put("/cvouchers/{$cv->id}/status", ['status' => 'Posted'])
            ->assertSessionHas('success');

        $cv->refresh();
        $this->assertEquals('Posted', $cv->status);
    }

    public function test_cvoucher_add_item_recalculates_total(): void
    {
        $this->actingAs($this->admin);

        $cv = CVoucher::create([
            'cv_no' => 'PS-FT-' . uniqid(),
            'cv_date' => '2026-07-06',
            'supplier_id' => $this->supplier->id,
            'net_payment' => 0,
            'total_amount' => 0,
            'status' => 'Pending',
            'login_id' => $this->admin->id,
            'last_update' => now()->format('Y-m-d H:i:s'),
        ]);

        $invoice = SupplierInvoice::create([
            'invoice_no' => 'SI-FT-' . uniqid(),
            'supplier_id' => $this->supplier->id,
            'invoice_date' => '2026-07-01',
            'total_amount' => 600,
            'status' => 'Open',
            'login_id' => $this->admin->id,
            'last_update' => now()->format('Y-m-d H:i:s'),
        ]);

        $this->post("/cvouchers/{$cv->id}/items", [
            'invoice_id' => $invoice->id,
            'amount' => 600,
        ])->assertSessionHas('success');

        $detail = CVoucherDetail::where('c_voucher_h_id', $cv->id)->firstOrFail();
        $this->assertEquals(600, (float) $detail->total_amount);

        $cv->refresh();
        $this->assertEquals(600, (float) $cv->total_amount);
        $this->assertEquals(600, (float) $cv->net_payment);
    }
}
