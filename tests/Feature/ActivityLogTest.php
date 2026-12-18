<?php

use App\Models\ActivityLog;
use App\Models\User;

it('records actor, action, subject, ip and user agent on an admin action', function () {
    $admin = User::factory()->admin()->create();
    $customer = User::factory()->create();

    $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.5'])
        ->withHeader('User-Agent', 'PestAgent/1.0')
        ->actingAs($admin)
        ->patch(route('admin.users.toggle-active', $customer));

    $log = ActivityLog::query()->latest('id')->firstOrFail();

    expect($log->user_id)->toBe($admin->id)
        ->and($log->action)->toBe('user.deactivated')
        ->and($log->subject_type)->toBe($customer->getMorphClass())
        ->and($log->subject_id)->toBe($customer->id)
        ->and($log->ip)->toBe('10.0.0.5')
        ->and($log->user_agent)->toBe('PestAgent/1.0');
});

it('filters activity logs by action, actor, ip and date', function () {
    $admin = User::factory()->admin()->create();
    $other = User::factory()->admin()->create();

    ActivityLog::create(['user_id' => $admin->id, 'action' => 'template.created', 'ip' => '10.0.0.1']);
    ActivityLog::create(['user_id' => $other->id, 'action' => 'quota.topup', 'ip' => '10.0.0.2']);

    $this->actingAs($admin)
        ->get(route('admin.activity-logs.index', ['action' => 'template.created']))
        ->assertOk()
        ->assertSee('template.created')
        ->assertDontSee('quota.topup');

    $this->actingAs($admin)
        ->get(route('admin.activity-logs.index', ['user_id' => $other->id]))
        ->assertOk()
        ->assertSee('quota.topup')
        ->assertDontSee('template.created');

    $this->actingAs($admin)
        ->get(route('admin.activity-logs.index', ['ip' => '10.0.0.2']))
        ->assertOk()
        ->assertSee('quota.topup')
        ->assertDontSee('template.created');

    $this->actingAs($admin)
        ->get(route('admin.activity-logs.index', ['date_from' => now()->addDay()->toDateString()]))
        ->assertOk()
        ->assertDontSee('quota.topup');
});

it('forbids customers from viewing activity logs', function () {
    $customer = User::factory()->create();

    $this->actingAs($customer)->get(route('admin.activity-logs.index'))->assertForbidden();
});
