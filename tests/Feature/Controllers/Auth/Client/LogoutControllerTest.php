<?php

use App\Enums\Flash\Type;
use App\Enums\User\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('client logout redirects to login with success flash', function () {
    $user = User::create([
        'display_name' => 'Test Client',
        'email' => 'client@example.com',
        'password' => bcrypt('password'),
        'role' => Role::CLIENT,
        'is_active' => true,
    ]);

    $response = $this
        ->actingAs($user, 'web')
        ->delete(route('client.auth.logout.delete'));

    $response
        ->assertRedirect(route('client.auth.login.index'))
        ->assertSessionHas('flash', Type::LOGOUT->withMessage());

    $this->assertGuest('web');
});

test('guest cannot access client logout', function () {
    $response = $this->delete(route('client.auth.logout.delete'));

    $response->assertRedirect(route('client.auth.login.index'));
});
