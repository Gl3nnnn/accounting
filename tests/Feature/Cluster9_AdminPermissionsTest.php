<?php

namespace Tests\Feature;

use App\Models\LoginType;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Cluster9_AdminPermissionsTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::where('login_name', 'jetus')->firstOrFail();
    }

    private function makeLoginType(string $code, array $flags): LoginType
    {
        $base = [
            'accounting' => 'N',
            'documents' => 'N',
            'fixed_assets' => 'N',
            'hris' => 'N',
            'manufacturing' => 'N',
            'project' => 'N',
            'purchasing' => 'N',
            'scheduling' => 'N',
            'services' => 'N',
            'trading' => 'N',
            'is_admin' => 'N',
        ];

        return LoginType::create(array_merge($base, $flags, [
            'code_login_type' => $code . substr(uniqid(), -5),
            'desc_login_type' => 'Test ' . $code,
        ]));
    }

    private function makeUser(LoginType $loginType, string $loginName): User
    {
        return User::create([
            'login_name' => $loginName . substr(uniqid(), -6),
            'login_pass' => '',
            'password' => 'secret1',
            'is_admin' => 'N',
            'login_type_id' => $loginType->id,
        ]);
    }

    public function test_admin_bypasses_permission_enforcement(): void
    {
        $this->actingAs($this->admin);

        $this->get('/customers')->assertOk();
        $this->get('/fixed-assets')->assertOk();
        $this->get('/employees')->assertOk();
        $this->get('/courses')->assertOk();
        $this->get('/gl-accounts')->assertOk();
    }

    public function test_trading_user_gets_trading_modules_but_not_accounting(): void
    {
        $loginType = $this->makeLoginType('TRADING', ['trading' => 'Y']);
        $user = $this->makeUser($loginType, 'trade');

        $this->actingAs($user);

        $this->get('/customers')->assertOk();
        $this->get('/items')->assertOk();
        $this->get('/gl-accounts')->assertForbidden();
        $this->get('/employees')->assertForbidden();
    }

    public function test_user_without_flags_is_blocked_from_all_modules(): void
    {
        $loginType = $this->makeLoginType('NORIGHTS', []);
        $user = $this->makeUser($loginType, 'norights');

        $this->actingAs($user);

        $this->get('/customers')->assertForbidden();
        $this->get('/items')->assertForbidden();
        $this->get('/fixed-assets')->assertForbidden();
        $this->get('/employees')->assertForbidden();
        $this->get('/courses')->assertForbidden();
    }

    public function test_fixed_assets_user_is_limited_to_that_group(): void
    {
        $loginType = $this->makeLoginType('FIXEDONLY', ['fixed_assets' => 'Y']);
        $user = $this->makeUser($loginType, 'fixed');

        $this->actingAs($user);

        $this->get('/fixed-assets')->assertOk();
        $this->get('/fixed-asset-locations')->assertOk();
        $this->get('/customers')->assertForbidden();
        $this->get('/courses')->assertForbidden();
    }

    public function test_hris_user_is_limited_to_that_group(): void
    {
        $loginType = $this->makeLoginType('HRISONLY', ['hris' => 'Y']);
        $user = $this->makeUser($loginType, 'hris');

        $this->actingAs($user);

        $this->get('/employees')->assertOk();
        $this->get('/positions')->assertOk();
        $this->get('/customers')->assertForbidden();
    }

    public function test_scheduling_user_is_limited_to_that_group(): void
    {
        $loginType = $this->makeLoginType('SCHEDONLY', ['scheduling' => 'Y']);
        $user = $this->makeUser($loginType, 'sched');

        $this->actingAs($user);

        $this->get('/courses')->assertOk();
        $this->get('/books')->assertOk();
        $this->get('/employees')->assertForbidden();
    }

    public function test_navigation_is_gated_by_login_type_flags(): void
    {
        $loginType = $this->makeLoginType('NAVONLY', ['trading' => 'Y']);
        $user = $this->makeUser($loginType, 'nav');

        $this->actingAs($user);

        $response = $this->get('/customers');
        $response->assertOk();

        $response->assertSee('Trading Masters');
        $response->assertDontSee('Accounting Configuration');
        $response->assertDontSee('Academic & Training');
        $response->assertDontSee('Organization');
        $response->assertDontSee('Roles & Permissions');
    }

    public function test_non_admin_cannot_manage_users(): void
    {
        $loginType = $this->makeLoginType('NONADMIN', ['accounting' => 'Y']);
        $user = $this->makeUser($loginType, 'plain');

        $this->actingAs($user);

        $this->get('/users')->assertForbidden();
        $this->get('/users/create')->assertForbidden();
    }

    public function test_user_store_hashes_password_without_plaintext(): void
    {
        $this->actingAs($this->admin);

        $loginType = $this->makeLoginType('USERTYPE', ['accounting' => 'Y']);
        $loginName = 'hashi' . substr(uniqid(), -6);

        $response = $this->post('/users', [
            'login_name' => $loginName,
            'password' => 'secret1',
            'password_confirmation' => 'secret1',
            'login_type_id' => $loginType->id,
            'is_admin' => 'N',
        ]);

        $response->assertRedirect('/users');

        $user = User::where('login_name', $loginName)->firstOrFail();

        $this->assertNull($user->login_pass);
        $this->assertNotEquals('secret1', $user->password);
        $this->assertTrue(Hash::check('secret1', $user->password));
    }
}
