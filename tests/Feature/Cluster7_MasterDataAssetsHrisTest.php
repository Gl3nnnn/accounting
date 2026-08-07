<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\FixedAsset;
use App\Models\FixedAssetLocation;
use App\Models\Position;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class Cluster7_MasterDataAssetsHrisTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::where('login_name', 'jetus')->firstOrFail();
    }

    // ---- Fixed Asset Locations ----

    public function test_fixed_asset_location_store_works(): void
    {
        $this->actingAs($this->admin);

        $name = 'Main Office ' . substr(uniqid(), -6);

        $response = $this->post('/fixed-asset-locations', [
            'name_fixed_asset_location' => $name,
            'desc_fixed_asset_location' => 'Head office location',
        ]);

        $response->assertRedirect('/fixed-asset-locations');
        $this->assertDatabaseHas('fixed_asset_location', [
            'name_fixed_asset_location' => $name,
        ]);
    }

    public function test_fixed_asset_location_show_route_not_registered(): void
    {
        $this->actingAs($this->admin);

        $this->get('/fixed-asset-locations/some-unknown-id')->assertStatus(404);
    }

    // ---- Fixed Assets ----

    public function test_fixed_asset_store_works(): void
    {
        $this->actingAs($this->admin);

        $code = 'FA' . substr(uniqid(), -8);

        $response = $this->post('/fixed-assets', [
            'code_fixed_asset' => $code,
            'desc_fixed_asset' => 'Office desk asset',
            'status' => 'Active',
            'date_acquired' => '2026-01-15',
            'acquisition_cost' => 12500,
            'useful_life' => 5,
            'depreciation_method' => 'Straight-line',
            'depreciation_rate' => 20,
            'remarks' => 'Purchased new',
        ]);

        $response->assertRedirect('/fixed-assets');
        $this->assertDatabaseHas('fixed_asset', [
            'code_fixed_asset' => $code,
            'status' => 'Active',
            'acquisition_cost' => 12500,
        ]);
    }

    public function test_fixed_asset_show_route_not_registered(): void
    {
        $this->actingAs($this->admin);

        $this->get('/fixed-assets/some-unknown-id')->assertStatus(404);
    }

    // ---- Positions ----

    public function test_position_store_with_rate_works(): void
    {
        $this->actingAs($this->admin);

        $code = 'POS' . substr(uniqid(), -5);

        $response = $this->post('/positions', [
            'code_position' => $code,
            'name_position' => 'Staff ' . substr(uniqid(), -5),
            'rate' => 850,
        ]);

        $response->assertRedirect('/positions');
        $this->assertDatabaseHas('position', [
            'code_position' => $code,
            'rate' => 850,
        ]);
    }

    // ---- Departments ----

    public function test_department_store_works(): void
    {
        $this->actingAs($this->admin);

        $code = 'DEPT' . substr(uniqid(), -5);

        $response = $this->post('/departments', [
            'code_department' => $code,
            'name_department' => 'Operations ' . substr(uniqid(), -5),
        ]);

        $response->assertRedirect('/departments');
        $this->assertDatabaseHas('department', [
            'code_department' => $code,
        ]);
    }

    // ---- Employees ----

    public function test_employee_store_with_legacy_fields_works(): void
    {
        $this->actingAs($this->admin);

        $empNo = 'EMP' . substr(uniqid(), -7);

        $response = $this->post('/employees', [
            'emp_no' => $empNo,
            'fname' => 'Juan',
            'mname' => 'Dela',
            'lname' => 'Cruz',
            'st_address' => '88 Mabini St',
            'bdate' => '1990-05-20',
            'sex' => 'M',
            'contact_nos' => '09171234567',
            'tax_type' => 'S',
            'reg_rate' => 1250,
            'date_hired' => '2025-03-01',
            'sss_no' => '12-3456789',
            'tin_no' => '123-456-789',
            'philhealth_no' => 'PH12345',
            'pagibig_no' => 'PB0001',
            'active' => 'Y',
        ]);

        $response->assertRedirect('/employees');
        $this->assertDatabaseHas('employee', [
            'emp_no' => $empNo,
            'lname' => 'Cruz',
            'st_address' => '88 Mabini St',
            'bdate' => '1990-05-20',
            'sex' => 'M',
            'contact_nos' => '09171234567',
            'tax_type' => 'S',
        ]);
    }

    public function test_employee_show_route_not_registered(): void
    {
        $this->actingAs($this->admin);

        $this->get('/employees/some-unknown-id')->assertStatus(404);
    }
}
