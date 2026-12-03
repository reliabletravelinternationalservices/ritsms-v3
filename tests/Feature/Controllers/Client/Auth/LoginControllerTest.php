<?php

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
        ->assertSessionHas('flash', [
            'message' => 'Welcome back!',
            'type' => 'success',
        ]);

    $this->assertAuthenticatedAs($user, 'web');
});
