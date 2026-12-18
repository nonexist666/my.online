<?php

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

it('shows the login and register pages to guests', function () {
    $this->get(route('login'))->assertOk()->assertSee('Masuk');
    $this->get(route('register'))->assertOk()->assertSee('Daftar');
});

it('registers a new customer with zero quota and logs them in', function () {
    $response = $this->post(route('register'), [
        'name' => 'Siti Aminah',
        'email' => 'siti@example.com',
        'phone' => '081234567890',
        'password' => 'rahasia123',
        'password_confirmation' => 'rahasia123',
    ]);

    $response->assertRedirect(route('customer.dashboard'));

    $user = User::query()->where('email', 'siti@example.com')->firstOrFail();

    expect($user->role)->toBe(UserRole::Customer)
        ->and($user->quota)->toBe(0)
        ->and($user->is_active)->toBeTrue()
        ->and($user->phone)->toBe('081234567890')
        ->and(Hash::check('rahasia123', $user->password))->toBeTrue();

    $this->assertAuthenticatedAs($user);
});

it('cannot register with an existing email', function () {
    User::factory()->create(['email' => 'dipake@example.com']);

    $this->post(route('register'), [
        'name' => 'Orang Lain',
        'email' => 'dipake@example.com',
        'password' => 'rahasia123',
        'password_confirmation' => 'rahasia123',
    ])->assertSessionHasErrors('email');

    expect(User::query()->where('email', 'dipake@example.com')->count())->toBe(1);
});

it('rejects a registration with mismatched password confirmation', function () {
    $this->post(route('register'), [
        'name' => 'Budi',
        'email' => 'budi@example.com',
        'password' => 'rahasia123',
        'password_confirmation' => 'beda12345',
    ])->assertSessionHasErrors('password');

    $this->assertGuest();
});

it('logs in a customer and redirects to the customer dashboard', function () {
    $user = User::factory()->create(['password' => 'rahasia123']);

    $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'rahasia123',
    ])->assertRedirect(route('customer.dashboard'));

    $this->assertAuthenticatedAs($user);
});

it('redirects an admin to the admin dashboard after login', function () {
    $admin = User::factory()->admin()->create(['password' => 'rahasia123']);

    $this->post(route('login'), [
        'email' => $admin->email,
        'password' => 'rahasia123',
    ])->assertRedirect(route('admin.dashboard'));
});

it('rejects a wrong password', function () {
    $user = User::factory()->create(['password' => 'rahasia123']);

    $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'salah-password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('blocks an inactive account from logging in', function () {
    $user = User::factory()->create([
        'password' => 'rahasia123',
        'is_active' => false,
    ]);

    $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'rahasia123',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('logs out an authenticated user', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('logout'))
        ->assertRedirect(route('home'));

    $this->assertGuest();
});

it('redirects guests from protected pages to login', function () {
    $this->get(route('customer.dashboard'))->assertRedirect(route('login'));
    $this->get(route('profile.edit'))->assertRedirect(route('login'));
    $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
});
