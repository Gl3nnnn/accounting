<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;
use App\Models\User;
use App\Models\LoginType;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class LegacyAuthTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        // Reuse the seeded admin account (jetus). Tests run inside transactions,
        // so the password upgrade performed by the login flow is rolled back.
        $this->admin = User::where('login_name', 'jetus')->firstOrFail();
        $this->regAsstType = LoginType::where('code_login_type', 'REGASST')->firstOrFail();
    }

    public function test_user_can_login_with_legacy_password_and_gets_upgraded()
    {
        $response = $this->post('/login', [
            'login_name' => 'jetus',
            'password' => 'patola123',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticatedAs($this->admin);

        // Verify password upgrade (or existing hash) is in place.
        $this->admin->refresh();
        $this->assertNotNull($this->admin->password);
        $this->assertTrue(Hash::check('patola123', $this->admin->password));
        $this->assertNotNull($this->admin->password_upgraded_at);
    }

    public function test_user_can_login_with_upgraded_password()
    {
        // First login to upgrade
        $this->post('/login', [
            'login_name' => 'jetus',
            'password' => 'patola123',
        ]);
        $this->post('/logout');

        // Login again with hashed password
        $response = $this->post('/login', [
            'login_name' => 'jetus',
            'password' => 'patola123',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticatedAs($this->admin);
    }

    public function test_session_mapping_compatibility()
    {
        $this->post('/login', [
            'login_name' => 'jetus',
            'password' => 'patola123',
        ]);

        $this->assertEquals($this->admin->id, session('login_id'));
        $this->assertEquals('jetus', session('login_name'));
        $this->assertEquals('ACCTNG', session('dept'));
        $this->assertEquals('ACCTNG', session('login_type'));
        $this->assertTrue(session('is_logged'));
    }

    public function test_login_does_not_log_plaintext_password_or_sensitive_details()
    {
        Log::spy();

        $response = $this->post('/login', [
            'login_name' => 'jetus',
            'password' => 'patola123',
        ]);

        $response->assertRedirect('/');
        Log::shouldNotHaveReceived('info', function ($message) {
            return is_string($message) && str_contains($message, 'patola123');
        });
        Log::shouldNotHaveReceived('info', function ($message) {
            return is_string($message) && str_contains($message, 'login_pass');
        });
    }

    public function test_middleware_restricts_access_by_login_type()
    {
        // User with admin permission
        $this->actingAs($this->admin);
        $response = $this->get('/gl-accounts');
        $response->assertStatus(200);

        // User without accounting permission
        $regUser = User::create([
            'id' => (string) Str::uuid(),
            'login_name' => 'ft_norole_' . substr(uniqid(), -4),
            'login_pass' => 'x123456',
            'is_admin' => 'N',
            'login_type_id' => $this->regAsstType->id,
        ]);

        $this->actingAs($regUser);
        $response = $this->get('/gl-accounts');
        $response->assertStatus(403);
    }

    public function test_admin_has_full_access()
    {
        $adminUser = User::create([
            'id' => (string) Str::uuid(),
            'login_name' => 'ft_admin_' . substr(uniqid(), -4),
            'login_pass' => 'x123456',
            'is_admin' => 'Y',
            'login_type_id' => $this->regAsstType->id, // Even if type says no
        ]);

        $this->actingAs($adminUser);
        $response = $this->get('/gl-accounts');
        $response->assertStatus(200);
    }
}
