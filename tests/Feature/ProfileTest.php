<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

it('shows the profile page', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('profile.edit'))
        ->assertOk()
        ->assertSee($user->name);
});

it('updates profile data', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->put(route('profile.update'), [
            'name' => 'Nama Baru',
            'email' => 'baru@example.com',
            'phone' => '089999999999',
        ])
        ->assertSessionHasNoErrors();

    $user->refresh();

    expect($user->name)->toBe('Nama Baru')
        ->and($user->email)->toBe('baru@example.com')
        ->and($user->phone)->toBe('089999999999');
});

it('does not allow changing email to one that is already used', function () {
    User::factory()->create(['email' => 'dipake@example.com']);
    $user = User::factory()->create();

    $this->actingAs($user)
        ->put(route('profile.update'), [
            'name' => $user->name,
            'email' => 'dipake@example.com',
        ])
        ->assertSessionHasErrors('email');
});

it('changes the password when the current password is correct', function () {
    $user = User::factory()->create(['password' => 'lama12345']);

    $this->actingAs($user)
        ->put(route('profile.password'), [
            'current_password' => 'lama12345',
            'password' => 'baru123456',
            'password_confirmation' => 'baru123456',
        ])
        ->assertSessionHasNoErrors();

    expect(Hash::check('baru123456', $user->fresh()->password))->toBeTrue();
});

it('rejects a password change when the current password is wrong', function () {
    $user = User::factory()->create(['password' => 'lama12345']);

    $this->actingAs($user)
        ->put(route('profile.password'), [
            'current_password' => 'salah12345',
            'password' => 'baru123456',
            'password_confirmation' => 'baru123456',
        ])
        ->assertSessionHasErrors('current_password');

    expect(Hash::check('lama12345', $user->fresh()->password))->toBeTrue();
});
