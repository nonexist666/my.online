<?php

use App\Models\User;

it('renders the window manager shell for authenticated app pages', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('customer.dashboard'))
        ->assertOk()
        ->assertSee('data-wm-enabled="1"', false)
        ->assertSee('data-wm-stage', false)
        ->assertSee('data-window-main', false)
        ->assertSee('data-window-minimize', false)
        ->assertSee('data-window-maximize', false)
        ->assertSee('data-window-close', false)
        ->assertSee('data-taskbar-windows', false)
        ->assertSee('class="desktop-icons"', false)
        ->assertSee('data-wm-restore-icon', false);
});

it('renders only window content when the frame flag is set', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('customer.dashboard').'?_win=1')
        ->assertOk()
        ->assertSee('class="win-frame-body"', false)
        ->assertSee('data-window-meta', false)
        ->assertSee('win-frame-content', false)
        ->assertSee('Dasbor')
        ->assertDontSee('class="taskbar"', false)
        ->assertDontSee('data-start-menu', false)
        ->assertDontSee('desktop-scene', false)
        ->assertDontSee('data-wm-stage', false);
});

it('renders guest auth pages as window content when the frame flag is set', function () {
    $this->get(route('login').'?_win=1')
        ->assertOk()
        ->assertSee('class="win-frame-body"', false)
        ->assertSee('data-window-meta', false)
        ->assertDontSee('guest-main', false)
        ->assertDontSee('desktop-scene', false);
});

it('keeps the window flag when a guest is redirected to login', function () {
    $this->get(route('customer.dashboard').'?_win=1')
        ->assertRedirect(route('login').'?_win=1');
});

it('keeps the window flag when an authenticated user is redirected away from login', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('login').'?_win=1')
        ->assertRedirect(route('customer.dashboard').'?_win=1');
});

it('keeps the window flag on validation redirects from frame forms', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->from(route('profile.edit'))
        ->put(route('profile.update'), [
            'name' => '',
            'email' => 'bukan-email',
            '_win' => '1',
        ])
        ->assertSessionHasErrors(['name', 'email'])
        ->assertRedirect(route('profile.edit').'?_win=1');
});
