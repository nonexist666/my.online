<?php

use App\Models\Setting;
use App\Models\User;

it('lets an admin view and update the global WhatsApp number', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('admin.settings.edit'))
        ->assertOk();

    $this->actingAs($admin)
        ->put(route('admin.settings.update'), [
            'admin_whatsapp' => '0812-3456-7890',
        ])
        ->assertSessionHasNoErrors();

    expect(Setting::adminWhatsapp())->toBe('6281234567890');
});

it('accepts the 62 prefixed format as is', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->put(route('admin.settings.update'), [
            'admin_whatsapp' => '+62 812 3456 7890',
        ])
        ->assertSessionHasNoErrors();

    expect(Setting::adminWhatsapp())->toBe('6281234567890');
});

it('rejects an invalid WhatsApp number', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->put(route('admin.settings.update'), [
            'admin_whatsapp' => 'bukan-nomor',
        ])
        ->assertSessionHasErrors('admin_whatsapp');
});

it('forbids customers from changing settings', function () {
    $customer = User::factory()->create();

    $this->actingAs($customer)->get(route('admin.settings.edit'))->assertForbidden();
    $this->actingAs($customer)->put(route('admin.settings.update'), ['admin_whatsapp' => '08123456789'])->assertForbidden();
});

it('records an activity log when settings change', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->put(route('admin.settings.update'), [
        'admin_whatsapp' => '081234567890',
    ]);

    $this->assertDatabaseHas('activity_logs', [
        'user_id' => $admin->id,
        'action' => 'setting.updated',
    ]);
});
