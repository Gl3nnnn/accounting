<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Item;
use App\Models\ItemBal;
use App\Models\StockIssuance;
use App\Models\StockIssuanceDetail;
use App\Models\StockRequisition;
use App\Models\StockRequisitionDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class Cluster3_InventoryTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::where('login_name', 'jetus')->firstOrFail();
        $this->item = Item::firstOrFail();
        $this->department = Department::firstOrFail();
    }

    // ---- Stock Requisitions ----

    public function test_stock_requisition_index_create_and_details_render(): void
    {
        $this->actingAs($this->admin);
        $this->get('/stock-requisitions')->assertOk();
        $this->get('/stock-requisitions/create')->assertOk();

        $sr = StockRequisition::firstOrFail();
        $this->get("/stock-requisitions/{$sr->id}/details")->assertOk();
    }

    public function test_stock_requisition_store_and_item_lifecycle(): void
    {
        $this->actingAs($this->admin);

        $this->post('/stock-requisitions', [
            'department_id' => $this->department->id,
            'req_date' => '2026-07-07',
            'status' => 'Pending',
        ])->assertRedirect('/stock-requisitions');

        $sr = StockRequisition::where('department_id', $this->department->id)->where('req_date', '2026-07-07')->firstOrFail();
        $this->assertStringStartsWith('SR-', $sr->sr_no);

        $this->post("/stock-requisitions/{$sr->id}/items", [
            'item_id' => $this->item->id,
            'quantity' => 8,
            'remarks' => 'FT line',
        ])->assertSessionHas('success');

        $detail = StockRequisitionDetail::where('stock_requisition_h_id', $sr->id)->firstOrFail();
        $this->assertEquals(8, (float) $detail->quantity);

        $this->put("/stock-requisitions/{$sr->id}/items/{$detail->id}", [
            'item_id' => $this->item->id,
            'quantity' => 10,
            'remarks' => 'FT line updated',
        ])->assertSessionHas('success');

        $detail->refresh();
        $this->assertEquals(10, (float) $detail->quantity);
        $this->assertEquals('FT line updated', $detail->remarks);

        $this->delete("/stock-requisitions/{$sr->id}/items/{$detail->id}")->assertSessionHas('success');
        $this->assertDatabaseMissing('stock_requisition_d', ['id' => $detail->id]);
    }

    // ---- Stock Issuances ----

    public function test_stock_issuance_store_and_item_lifecycle(): void
    {
        $this->actingAs($this->admin);

        $this->item->on_hand = 10;
        $this->item->save();

        $this->post('/stock-issuances', [
            'department_id' => $this->department->id,
            'issuance_date' => '2026-07-08',
            'status' => 'Issued',
        ])->assertRedirect('/stock-issuances');

        $si = StockIssuance::where('department_id', $this->department->id)->where('issuance_date', '2026-07-08')->firstOrFail();
        $this->assertStringStartsWith('SI-', $si->si_no);

        $this->post("/stock-issuances/{$si->id}/items", [
            'item_id' => $this->item->id,
            'quantity' => 3,
            'unit_cost' => 100,
        ])->assertSessionHas('success');

        $detail = StockIssuanceDetail::where('stock_issuance_h_id', $si->id)->firstOrFail();
        $this->assertEquals(300, (float) $detail->total_cost);

        // Correct behavior: header total recomputed after item add.
        $si->refresh();
        $this->assertEquals(300, (float) $si->total_amount);

        // Issued quantity is deducted from on-hand stock.
        $this->item->refresh();
        $this->assertEquals(7, (float) $this->item->on_hand);

        // Removing the line restores the stock.
        $this->delete("/stock-issuances/{$si->id}/items/{$detail->id}")->assertSessionHas('success');
        $this->item->refresh();
        $this->assertEquals(10, (float) $this->item->on_hand);
    }

    public function test_stock_issuance_rejects_quantity_over_on_hand(): void
    {
        $this->actingAs($this->admin);

        // Give the item a small on-hand quantity.
        $this->item->on_hand = 2;
        $this->item->save();

        $si = StockIssuance::create([
            'si_no' => 'SI-FT-' . uniqid(),
            'department_id' => $this->department->id,
            'issuance_date' => '2026-07-08',
            'total_amount' => 0,
            'status' => 'Issued',
            'login_id' => $this->admin->id,
            'last_update' => now()->format('Y-m-d H:i:s'),
        ]);

        // FIXED: controller now rejects quantity > on-hand with an error and
        // persists no detail line.
        $this->post("/stock-issuances/{$si->id}/items", [
            'item_id' => $this->item->id,
            'quantity' => 99,
            'unit_cost' => 100,
        ])->assertSessionHas('error');

        $this->assertDatabaseMissing('stock_issuance_d', ['stock_issuance_h_id' => $si->id]);

        $this->item->refresh();
        $this->assertEquals(2, (float) $this->item->on_hand);
    }

    public function test_stock_issuance_details_route_renders(): void
    {
        $this->actingAs($this->admin);
        $si = StockIssuance::firstOrFail();
        $this->get("/stock-issuances/{$si->id}/details")->assertOk();
    }

    // ---- Beginning Inventory ----

    public function test_beginning_inventory_index_renders_empty_without_filters(): void
    {
        $this->actingAs($this->admin);
        $this->get('/beginning-inventory')->assertOk();
    }

    public function test_beginning_inventory_index_renders_with_filters(): void
    {
        $this->actingAs($this->admin);

        $this->get('/beginning-inventory?as_of=' . date('Y-m-d') . '&item_category_id=' . $this->item->item_category_id)
            ->assertOk();
    }

    public function test_beginning_inventory_store_saves_balances(): void
    {
        $this->actingAs($this->admin);

        $bal = ItemBal::create([
            'id' => (string) Str::uuid(),
            'item_id' => $this->item->id,
            'item_category_id' => $this->item->item_category_id,
            'as_of' => '2026-07-01',
            'unit' => 'PC',
            'bal' => 10,
            'active' => 'Y',
        ]);

        $this->from('/beginning-inventory')
            ->post('/beginning-inventory', [
                'as_of' => '2026-07-01',
                'item_category_id' => $this->item->item_category_id,
                'bal_' . $bal->id => '25',
            ])
            ->assertRedirect();

        $bal->refresh();
        $this->assertEquals(25, (float) $bal->bal);

        $this->item->refresh();
        $this->assertEquals(25, (float) $this->item->on_hand);
    }

    public function test_beginning_inventory_rejects_non_numeric_balance(): void
    {
        $this->actingAs($this->admin);

        $bal = ItemBal::create([
            'id' => (string) Str::uuid(),
            'item_id' => $this->item->id,
            'item_category_id' => $this->item->item_category_id,
            'as_of' => '2026-07-01',
            'unit' => 'PC',
            'bal' => 10,
            'active' => 'Y',
        ]);

        // FIXED: non-numeric bal_* input now fails validation (redirect with
        // errors) instead of throwing QueryException -> HTTP 500.
        $this->post('/beginning-inventory', [
            'as_of' => '2026-07-01',
            'item_category_id' => $this->item->item_category_id,
            'bal_' . $bal->id => 'abc',
        ])->assertRedirect()->assertSessionHasErrors('bal_' . $bal->id);
    }

    public function test_beginning_inventory_store_without_filters_shows_error(): void
    {
        $this->actingAs($this->admin);

        $this->from('/beginning-inventory')
            ->post('/beginning-inventory', [])
            ->assertRedirect('/beginning-inventory')
            ->assertSessionHas('error');
    }
}
