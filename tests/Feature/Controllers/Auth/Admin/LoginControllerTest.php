
<?php

use App\Enums\User\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('admin login redirects to dashboard after successful authentication', function () {
    $admin = User::create([
        'display_name' => 'Test Admin',
        'email' => 'admin@example.com',
        'password' => bcrypt('password'),
        'role' => Role::ADMIN,
        'is_active' => true,
    ]);

    $response = $this->post(route('admin.auth.login.store'), [
        'email' => $admin->email,
        'password' => 'password',
        'remember' => false,
    ]);

    $response
        ->assertRedirect(route('admin.dashboard'));

    $this->assertAuthenticatedAs($admin, 'web');
});

test('authenticated admin is redirected to dashboard when accessing login page', function () {
    $admin = User::create([
        'display_name' => 'Test Admin',
        'email' => 'admin@example.com',
        'password' => bcrypt('password'),
        'role' => Role::ADMIN,
        'is_active' => true,
    ]);

    $response = $this
        ->actingAs($admin, 'web')
        ->get(route('admin.auth.login.index'));

    $response->assertRedirect(route('admin.dashboard'));
});
