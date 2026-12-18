<?php

use App\Models\Catalog;
use App\Models\Guest;
use App\Models\Invitation;
use App\Models\Template;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

it('forbids customers from accessing admin pages', function () {
    $customer = User::factory()->create();

    $this->actingAs($customer)->get(route('admin.dashboard'))->assertForbidden();
    $this->actingAs($customer)->get(route('admin.users.index'))->assertForbidden();
});

it('lets admins manage users and toggle customer active state', function () {
    $admin = User::factory()->admin()->create();
    $customer = User::factory()->create();

    $this->actingAs($admin)
        ->get(route('admin.users.index'))
        ->assertOk()
        ->assertSee($customer->name);

    $this->actingAs($admin)
        ->patch(route('admin.users.toggle-active', $customer))
        ->assertSessionHasNoErrors();

    expect($customer->fresh()->is_active)->toBeFalse();
});

it('never allows deactivating an admin account', function () {
    $admin = User::factory()->admin()->create();
    $otherAdmin = User::factory()->admin()->create();

    $this->actingAs($admin)->patch(route('admin.users.toggle-active', $otherAdmin));

    expect($otherAdmin->fresh()->is_active)->toBeTrue();
});

it('enforces invitation ownership in the policy', function () {
    $owner = User::factory()->create();
    $stranger = User::factory()->create();
    $admin = User::factory()->admin()->create();
    $invitation = Invitation::factory()->for($owner)->create();

    expect(Gate::forUser($owner)->allows('update', $invitation))->toBeTrue()
        ->and(Gate::forUser($stranger)->allows('update', $invitation))->toBeFalse()
        ->and(Gate::forUser($owner)->allows('delete', $invitation))->toBeFalse()
        ->and(Gate::forUser($admin)->allows('delete', $invitation))->toBeTrue()
        ->and(Gate::forUser($admin)->allows('extend', $invitation))->toBeTrue()
        ->and(Gate::forUser($owner)->allows('extend', $invitation))->toBeFalse();
});

it('allows guest management for owners and admins only', function () {
    $owner = User::factory()->create();
    $stranger = User::factory()->create();
    $invitation = Invitation::factory()->for($owner)->create();
    $guest = Guest::factory()->for($invitation)->create();

    expect(Gate::forUser($owner)->allows('delete', $guest))->toBeTrue()
        ->and(Gate::forUser($stranger)->allows('delete', $guest))->toBeFalse();
});

it('restricts template and catalog management to admins', function () {
    $customer = User::factory()->create();
    $admin = User::factory()->admin()->create();
    $template = Template::factory()->create();
    $catalog = Catalog::factory()->create();

    expect(Gate::forUser($customer)->allows('create', Template::class))->toBeFalse()
        ->and(Gate::forUser($customer)->allows('update', $template))->toBeFalse()
        ->and(Gate::forUser($customer)->allows('delete', $catalog))->toBeFalse()
        ->and(Gate::forUser($admin)->allows('create', Template::class))->toBeTrue()
        ->and(Gate::forUser($admin)->allows('update', $template))->toBeTrue();
});
