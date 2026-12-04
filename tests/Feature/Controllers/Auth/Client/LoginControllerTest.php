<?php

use App\Enums\Flash\Type;
use App\Enums\User\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('client login redirects with success flash for the auth modal', function () {
    $user = User::create([
        'display_name' => 'Test Client',
        'email' => 'client@example.com',
        'password' => bcrypt('password'),
        'role' => Role::CLIENT,
        'is_active' => true,
    ]);

    $response = $this->post(route('client.auth.login.store'), [
        'email' => $user->email,
        'password' => 'password',
        'remember' => false,
    ]);

    $response
        ->assertRedirect(route('client.landing'))
        ->assertSessionHas('flash', Type::LOGIN->withMessage());

    $this->assertAuthenticatedAs($user, 'web');
});

test('authenticated client is redirected to landing page when accessing login page', function () {
    $user = User::create([
        'display_name' => 'Test Client',
        'email' => 'client@example.com',
        'password' => bcrypt('password'),
        'role' => Role::CLIENT,
        'is_active' => true,
    ]);

    $response = $this
        ->actingAs($user, 'web')
        ->get(route('client.auth.login.index'));

    $response->assertRedirect(route('client.landing'));
});
