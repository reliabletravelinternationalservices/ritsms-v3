
<?php

use App\Enums\Flash\Type;
use App\Enums\User\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('client signup creates an account, logs in, and redirects with success flash for the auth modal', function () {
    $response = $this->post(route('client.auth.signup.store'), [
        'name' => 'Test Client',
        'email' => 'client@example.com',
        'password' => 'password',
        'password_confirm' => 'password',
    ]);

    $user = User::where('email', 'client@example.com')->first();

    expect($user)->not->toBeNull()
        ->and($user->display_name)->toBe('Test Client')
        ->and($user->role)->toBe(Role::CLIENT)
        ->and($user->is_active)->toBeTrue()
        ->and(Hash::check('password', $user->password))->toBeTrue();

    $response
        ->assertRedirect(route('client.landing'))
        ->assertSessionHas('flash', Type::REGISTER->withMessage());

    $this->assertAuthenticatedAs($user, 'web');
});


test('authenticated client is redirected to landing page when accessing signup page', function () {
    $user = User::create([
        'display_name' => 'Test Client',
        'email' => 'client@example.com',
        'password' => bcrypt('password'),
        'role' => Role::CLIENT,
        'is_active' => true,
    ]);

    $response = $this
        ->actingAs($user, 'web')
        ->get(route('client.auth.signup.index'));

    $response->assertRedirect(route('client.landing'));
});
