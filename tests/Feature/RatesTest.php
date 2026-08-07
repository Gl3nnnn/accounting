<?php

namespace Tests\Feature;

use App\Models\Rate;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class RatesTest extends TestCase
{
    use DatabaseTransactions;

    public function test_authenticated_user_can_view_rates_index(): void
    {
        $admin = User::where('login_name', 'jetus')->firstOrFail();

        // Use a distinctive date so the row is findable via the search filter.
        $rate = Rate::create([
            'id' => (string) Str::uuid(),
            'as_of' => '2099-01-01',
            'dollar_rate' => 57.5,
        ]);

        $this->actingAs($admin)
            ->get('/rates')
            ->assertOk();

        $this->actingAs($admin)
            ->get('/rates?search_text=2099-01-01')
            ->assertOk()
            ->assertSee('57.50');
    }
}
