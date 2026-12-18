<?php

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;

it('shows the forgot password page', function () {
    $this->get(route('password.request'))->assertOk();
});

it('sends a reset link notification to an existing user', function () {
    Notification::fake();

    $user = User::factory()->create();

    $this->post(route('password.email'), ['email' => $user->email])
        ->assertSessionHasNoErrors();

    Notification::assertSentTo($user, ResetPassword::class);
});

it('fails validation for an unknown email', function () {
    Notification::fake();

    $this->post(route('password.email'), ['email' => 'tidak-ada@example.com'])
        ->assertSessionHasErrors('email');

    Notification::assertNothingSent();
});

it('resets the password with a valid token', function () {
    Notification::fake();

    $user = User::factory()->create(['password' => 'lama12345']);

    $this->post(route('password.email'), ['email' => $user->email]);

    $token = null;

    Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use (&$token): bool {
        $token = $notification->token;

        return true;
    });

    $this->post(route('password.store'), [
        'token' => $token,
        'email' => $user->email,
        'password' => 'baru123456',
        'password_confirmation' => 'baru123456',
    ])->assertRedirect(route('login'));

    expect(Hash::check('baru123456', $user->fresh()->password))->toBeTrue();
});

it('rejects a password reset with an invalid token', function () {
    $user = User::factory()->create();

    $this->post(route('password.store'), [
        'token' => 'token-palsu',
        'email' => $user->email,
        'password' => 'baru123456',
        'password_confirmation' => 'baru123456',
    ])->assertSessionHasErrors('email');
});
