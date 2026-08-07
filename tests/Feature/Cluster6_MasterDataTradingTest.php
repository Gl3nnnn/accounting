<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Item;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class Cluster6_MasterDataTradingTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::where('login_name', 'jetus')->firstOrFail();
    }

    // ---- Customers ----

    public function test_customer_store_works(): void
    {
        $this->actingAs($this->admin);

        $company = 'Acme Trading ' . substr(uniqid(), -8);

        $response = $this->post('/customers', [
            'code_customer_h' => 'C' . substr(uniqid(), -8),
            'company' => $company,
            'address' => '123 Main Street',
            'tin_no' => '123456789',
            'terms' => 30,
            'wtax_mult' => '0.02',
            'active' => 'Y',
        ]);

        $response->assertRedirect('/customers');
        $this->assertDatabaseHas('customer_h', [
            'company' => $company,
        ]);
    }

    public function test_customer_tin_accepts_up_to_twenty_chars(): void
    {
        $this->actingAs($this->admin);

        $tin = str_pad('', 20, '9');

        $response = $this->post('/customers', [
            'code_customer_h' => 'C' . substr(uniqid(), -8),
            'company' => 'Tin Test Co ' . uniqid(),
            'address' => '456 Second Street',
            'tin_no' => $tin,
            'terms' => 30,
            'wtax_mult' => '0.02',
            'active' => 'Y',
        ]);

        $response->assertRedirect('/customers');
        $this->assertDatabaseHas('customer_h', [
            'tin_no' => $tin,
        ]);
    }

    public function test_customer_show_route_not_registered(): void
    {
        $this->actingAs($this->admin);

        $this->get('/customers/some-unknown-id')->assertStatus(404);
    }

    // ---- Suppliers ----

    public function test_supplier_store_works(): void
    {
        $this->actingAs($this->admin);

        $company = 'Vendor Supply ' . substr(uniqid(), -8);

        $response = $this->post('/suppliers', [
            'supplier_no' => 'S' . substr(uniqid(), -8),
            'company' => $company,
            'st_address' => '789 Industrial Rd',
            'type' => 'Private',
            'terms' => 60,
            'contact_lname' => 'Doe',
            'accredited' => 'Y',
        ]);

        $response->assertRedirect('/suppliers');
        $this->assertDatabaseHas('supplier', [
            'company' => $company,
        ]);
    }

    public function test_supplier_show_route_not_registered(): void
    {
        $this->actingAs($this->admin);

        $this->get('/suppliers/some-unknown-id')->assertStatus(404);
    }

    // ---- Items & Categories ----

    public function test_item_category_store_with_description(): void
    {
        $this->actingAs($this->admin);

        $name = 'Trading Cat ' . substr(uniqid(), -8);

        $response = $this->post('/item-categories', [
            'name_item_category' => $name,
            'desc_item_category' => 'A trading test category description',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('item_category', [
            'name_item_category' => $name,
            'desc_item_category' => 'A trading test category description',
        ]);
    }

    public function test_item_store_and_index_render(): void
    {
        $this->actingAs($this->admin);

        $response = $this->post('/items', [
            'code_item' => 'ITM' . substr(uniqid(), -8),
            'desc_item' => 'Test inventory item',
            'unit' => 'pcs',
            'unit_cost' => 15,
            'on_hand' => 0,
            'active' => 'Y',
        ]);

        $response->assertRedirect('/items');
        $this->get('/items')->assertOk();
    }

    public function test_items_search_view_renders(): void
    {
        $this->actingAs($this->admin);

        $this->get('/items/search?search_text=zzz')->assertOk();
    }

    public function test_items_details_view_renders(): void
    {
        $this->actingAs($this->admin);

        $item = Item::create([
            'code_item' => 'ITM' . substr(uniqid(), -8),
            'desc_item' => 'Details test item',
            'unit' => 'pcs',
            'unit_cost' => 5,
            'on_hand' => 2,
            'active' => 'Y',
            'login_id' => $this->admin->id,
            'last_update' => now()->format('Y-m-d H:i:s'),
        ]);

        $this->get("/items/{$item->id}")->assertOk();
    }

    public function test_item_update_preserves_stock_levels(): void
    {
        $this->actingAs($this->admin);

        $item = Item::create([
            'code_item' => 'ITM' . substr(uniqid(), -8),
            'desc_item' => 'Stock item',
            'unit' => 'pcs',
            'unit_cost' => 10,
            'on_hand' => 9,
            'overstock' => 4,
            'reorder' => 3,
            'active' => 'Y',
            'login_id' => $this->admin->id,
            'last_update' => now()->format('Y-m-d H:i:s'),
        ]);

        $this->put("/items/{$item->id}", [
            'code_item' => $item->code_item,
            'desc_item' => 'Updated description only',
        ]);

        $this->assertDatabaseHas('item', [
            'id' => $item->id,
            'on_hand' => 9,
            'overstock' => 4,
            'reorder' => 3,
        ]);
    }
}
