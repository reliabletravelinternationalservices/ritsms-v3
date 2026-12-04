<?php

use App\Enums\User\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('authenticated admin can access the dashboard', function () {
    $admin = User::create([
        'display_name' => 'Test Admin',
        'email' => 'admin@example.com',
        'password' => bcrypt('password'),
        'role' => Role::ADMIN,
        'is_active' => true,
    ]);

    $response = $this
        ->actingAs($admin, 'web')
        ->get(route('admin.dashboard'));

    $response
        ->assertOk()
        ->assertInertia(
            fn($page) => $page
                ->component('admin/dashboard/Dashboard')
        );
});

test('unauthenticated user is redirected to admin login', function () {
    $this->withoutExceptionHandling();
    $response = $this->get(route('admin.dashboard'));
    $response->assertRedirect(route('admin.auth.login.index'));
});
