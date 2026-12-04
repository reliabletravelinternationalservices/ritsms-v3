
<?php

use App\Enums\User\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('admin logout redirects to admin login and clears authentication', function () {
    $admin = User::create([
        'display_name' => 'Test Admin',
        'email' => 'admin@example.com',
        'password' => bcrypt('password'),
        'role' => Role::ADMIN,
        'is_active' => true,
    ]);

    $response = $this
        ->actingAs($admin, 'web')
        ->delete(route('admin.auth.logout.delete'));

    $response
        ->assertRedirect(route('admin.auth.login.index'));

    $this->assertGuest('web');
});

test('guest cannot access admin logout', function () {
    $response = $this->delete(route('admin.auth.logout.delete'));

    $response->assertRedirect(route('admin.auth.login.index'));
});
