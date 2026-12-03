<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('client login redirects with success flash for the auth modal', function () {
    $user = User::factory()->create([
        'email' => 'client@example.com',
        'password' => bcrypt('password'),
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
