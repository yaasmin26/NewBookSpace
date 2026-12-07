<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\Member;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\BookSeeder;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class JwtAuthTest extends TestCase
{
    use RefreshDatabase;

    private function createTestUsers(): array
    {
        $admin = User::factory()->create([
            'name' => 'Test Admin',
            'username' => 'test_admin',
            'email' => 'admin@bookspace.test',
            'password' => Hash::make('secret-admin-pass'),
            'role' => User::ROLE_ADMIN,
        ]);

        $user = User::factory()->create([
            'name' => 'Test User',
            'username' => 'test_user',
            'email' => 'user@bookspace.test',
            'password' => Hash::make('secret-user-pass'),
            'role' => User::ROLE_USER,
        ]);

        Member::create([
            'user_id' => $user->id,
            'member_code' => 'MBR-TEST-0001',
            'name' => $user->name,
            'email' => $user->email,
        ]);

        return [$admin, $user];
    }

    public function test_category_and_book_seeders_populate_catalog_data(): void
    {
        $this->seed([
            CategorySeeder::class,
            BookSeeder::class,
        ]);

        $this->assertDatabaseCount('categories', 6);
        $this->assertDatabaseCount('books', 20);
        $this->assertSame(6, Category::count());
        $this->assertSame(20, Book::count());
    }

    public function test_admin_seeder_skips_when_credentials_missing_and_creates_admin_from_config(): void
    {
        config()->set('bookspace.admin.email', null);
        config()->set('bookspace.admin.password', null);

        $this->seed(AdminSeeder::class);
        $this->assertSame(0, User::where('role', User::ROLE_ADMIN)->count());

        config()->set('bookspace.admin.name', 'First Admin');
        config()->set('bookspace.admin.username', 'firstadmin');
        config()->set('bookspace.admin.email', 'first.admin@bookspace.test');
        config()->set('bookspace.admin.password', 'StrongPass#2026');

        $this->seed(AdminSeeder::class);

        $admin = User::where('email', 'first.admin@bookspace.test')->firstOrFail();
        $this->assertSame(User::ROLE_ADMIN, $admin->role);
        $this->assertTrue(Hash::check('StrongPass#2026', $admin->password));
    }

    public function test_cli_command_creates_admin_securely(): void
    {
        $this->artisan('bookspace:create-admin')
            ->expectsQuestion('Nama administrator', 'CLI Admin')
            ->expectsQuestion('Email administrator', 'cli.admin@bookspace.test')
            ->expectsQuestion('Password administrator (minimal 8 karakter)', 'CliSecure#123')
            ->expectsQuestion('Konfirmasi password administrator', 'CliSecure#123')
            ->assertExitCode(0);

        $admin = User::where('email', 'cli.admin@bookspace.test')->firstOrFail();
        $this->assertSame(User::ROLE_ADMIN, $admin->role);
        $this->assertTrue(Hash::check('CliSecure#123', $admin->password));
    }

    public function test_scenario_1_register_with_valid_data_defaults_to_user_role(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.token_type', 'bearer')
            ->assertJsonPath('data.user.name', 'Budi Santoso')
            ->assertJsonPath('data.user.email', 'budi@example.com')
            ->assertJsonPath('data.user.role', User::ROLE_USER);

        $user = User::where('email', 'budi@example.com')->firstOrFail();
        $this->assertSame(User::ROLE_USER, $user->role);
        $this->assertNotNull(Member::where('user_id', $user->id)->first());
    }

    public function test_register_blocks_selecting_admin_role(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'name' => 'Attacker',
            'email' => 'attacker@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'role' => 'admin',
        ]);

        $response->assertUnprocessable()
            ->assertJsonPath('success', false)
            ->assertJsonValidationErrors(['role']);

        $this->assertDatabaseMissing('users', ['email' => 'attacker@example.com']);
    }

    public function test_scenario_2_register_with_existing_email_fails(): void
    {
        $this->createTestUsers();

        $response = $this->postJson('/api/auth/register', [
            'name' => 'Duplicate User',
            'email' => 'user@bookspace.test',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertUnprocessable()
            ->assertJsonPath('success', false)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_scenario_3_register_with_invalid_password_fails(): void
    {
        $shortPassword = $this->postJson('/api/auth/register', [
            'name' => 'Short Pass',
            'email' => 'short@example.com',
            'password' => '123',
            'password_confirmation' => '123',
        ]);

        $shortPassword->assertUnprocessable()
            ->assertJsonPath('success', false)
            ->assertJsonValidationErrors(['password']);

        $mismatchPassword = $this->postJson('/api/auth/register', [
            'name' => 'Mismatch Pass',
            'email' => 'mismatch@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'different123',
        ]);

        $mismatchPassword->assertUnprocessable()
            ->assertJsonPath('success', false)
            ->assertJsonValidationErrors(['password']);
    }

    public function test_scenario_4_and_7_login_valid_and_access_profile_with_token(): void
    {
        $this->createTestUsers();

        $login = $this->postJson('/api/auth/login', [
            'email' => 'admin@bookspace.test',
            'password' => 'secret-admin-pass',
        ]);

        $login->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.token_type', 'bearer')
            ->assertJsonPath('data.user.email', 'admin@bookspace.test')
            ->assertJsonPath('data.user.role', User::ROLE_ADMIN);

        $token = $login->json('data.access_token');
        $this->assertNotEmpty($token);

        $profile = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/auth/profile');

        $profile->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.email', 'admin@bookspace.test');
    }

    public function test_scenario_5_login_with_wrong_password_fails(): void
    {
        $this->createTestUsers();

        $response = $this->postJson('/api/auth/login', [
            'email' => 'admin@bookspace.test',
            'password' => 'wrong-password',
        ]);

        $response->assertUnauthorized()
            ->assertJsonPath('success', false);
    }

    public function test_scenario_6_login_with_unregistered_email_fails(): void
    {
        $this->createTestUsers();

        $response = $this->postJson('/api/auth/login', [
            'email' => 'tidakada@bookspace.test',
            'password' => 'secret-admin-pass',
        ]);

        $response->assertUnauthorized()
            ->assertJsonPath('success', false);
    }

    public function test_scenario_8_access_profile_without_token_fails(): void
    {
        $this->getJson('/api/auth/profile')
            ->assertUnauthorized()
            ->assertJsonPath('success', false);
    }

    public function test_scenario_9_and_10_logout_and_reuse_invalidated_token(): void
    {
        $this->createTestUsers();

        $login = $this->postJson('/api/auth/login', [
            'email' => 'user@bookspace.test',
            'password' => 'secret-user-pass',
        ]);

        $token = $login->json('data.access_token');

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/auth/logout')
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->resetJwtGuard();

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/auth/profile')
            ->assertUnauthorized()
            ->assertJsonPath('success', false);
    }

    public function test_role_access_control_enforces_admin_and_user_boundaries(): void
    {
        $this->createTestUsers();

        // Guest access must return 401
        $this->getJson('/api/admin/access')->assertUnauthorized();
        $this->getJson('/api/user/access')->assertUnauthorized();

        // User login
        $userLogin = $this->postJson('/api/auth/login', [
            'email' => 'user@bookspace.test',
            'password' => 'secret-user-pass',
        ]);
        $userToken = $userLogin->json('data.access_token');

        // User forbidden from admin route
        $this->withHeader('Authorization', 'Bearer ' . $userToken)
            ->getJson('/api/admin/access')
            ->assertForbidden()
            ->assertJsonPath('success', false);

        $this->resetJwtGuard();

        // User allowed on user route, manage_books gate is false
        $this->withHeader('Authorization', 'Bearer ' . $userToken)
            ->getJson('/api/user/access')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.role', User::ROLE_USER)
            ->assertJsonPath('data.permissions.access_user', true)
            ->assertJsonPath('data.permissions.manage_books', false);

        $this->resetJwtGuard();

        // Admin login
        $adminLogin = $this->postJson('/api/auth/login', [
            'email' => 'admin@bookspace.test',
            'password' => 'secret-admin-pass',
        ]);
        $adminToken = $adminLogin->json('data.access_token');

        // Admin allowed on admin route, all management gates true
        $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->getJson('/api/admin/access')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.role', User::ROLE_ADMIN)
            ->assertJsonPath('data.permissions.manage_books', true)
            ->assertJsonPath('data.permissions.manage_categories', true)
            ->assertJsonPath('data.permissions.manage_members', true)
            ->assertJsonPath('data.permissions.manage_loans', true);

        $this->resetJwtGuard();

        // Admin blocked from user-only endpoint (role separation)
        $this->withHeader('Authorization', 'Bearer ' . $adminToken)
            ->getJson('/api/user/access')
            ->assertForbidden()
            ->assertJsonPath('success', false);
    }

    private function resetJwtGuard(): void
    {
        auth('api')->unsetToken();
        $this->app['auth']->forgetGuards();
    }
}
