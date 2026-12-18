<?php

use App\Enums\QuotaEntryType;
use App\Enums\QuotaRequestStatus;
use App\Exceptions\QuotaException;
use App\Models\QuotaHistory;
use App\Models\QuotaRequest;
use App\Models\Setting;
use App\Models\User;
use App\Services\QuotaService;

it('lets an admin top up customer quota and records history', function () {
    $admin = User::factory()->admin()->create();
    $customer = User::factory()->withQuota(1)->create();

    $this->actingAs($admin)
        ->post(route('admin.quotas.topup', $customer), [
            'amount' => 3,
            'note' => 'Transfer BCA',
        ])
        ->assertSessionHasNoErrors();

    expect($customer->fresh()->quota)->toBe(4);

    $history = QuotaHistory::query()->where('user_id', $customer->id)->latest('id')->firstOrFail();

    expect($history->type)->toBe(QuotaEntryType::TopUp)
        ->and($history->amount)->toBe(3)
        ->and($history->balance_after)->toBe(4)
        ->and($history->actor_id)->toBe($admin->id)
        ->and($history->note)->toBe('Transfer BCA');
});

it('lets an admin correct quota to a new balance', function () {
    $admin = User::factory()->admin()->create();
    $customer = User::factory()->withQuota(5)->create();

    $this->actingAs($admin)
        ->post(route('admin.quotas.adjust', $customer), [
            'quota' => 2,
            'note' => 'Salah input',
        ])
        ->assertSessionHasNoErrors();

    expect($customer->fresh()->quota)->toBe(2);

    $history = QuotaHistory::query()->where('user_id', $customer->id)->latest('id')->firstOrFail();

    expect($history->type)->toBe(QuotaEntryType::Adjust)
        ->and($history->amount)->toBe(-3)
        ->and($history->balance_after)->toBe(2);
});

it('rejects a quota correction when the balance does not change', function () {
    $admin = User::factory()->admin()->create();
    $customer = User::factory()->withQuota(2)->create();

    $this->actingAs($admin)
        ->from(route('admin.quotas.show', $customer))
        ->post(route('admin.quotas.adjust', $customer), ['quota' => 2])
        ->assertRedirect(route('admin.quotas.show', $customer))
        ->assertSessionHas('error');

    expect(QuotaHistory::query()->where('user_id', $customer->id)->count())->toBe(0);
});

it('rejects invalid top-up amounts', function () {
    $admin = User::factory()->admin()->create();
    $customer = User::factory()->create();

    $this->actingAs($admin)
        ->post(route('admin.quotas.topup', $customer), ['amount' => 0])
        ->assertSessionHasErrors('amount');
});

it('forbids customers from touching admin quota routes', function () {
    $customer = User::factory()->create();
    $other = User::factory()->create();

    $this->actingAs($customer)->get(route('admin.quotas.index'))->assertForbidden();
    $this->actingAs($customer)->post(route('admin.quotas.topup', $other), ['amount' => 5])->assertForbidden();
});

it('lets a customer request quota and shows a WhatsApp link with the request ID', function () {
    Setting::put(Setting::ADMIN_WHATSAPP, '6281234567890');
    $customer = User::factory()->create();

    $this->actingAs($customer)
        ->post(route('customer.quota-requests.store'), [
            'quantity' => 2,
            'note' => 'Untuk 2 acara',
        ])
        ->assertRedirect(route('customer.quota.index'));

    $quotaRequest = QuotaRequest::query()->where('user_id', $customer->id)->firstOrFail();

    expect($quotaRequest->status)->toBe(QuotaRequestStatus::Pending)
        ->and($quotaRequest->quantity)->toBe(2)
        ->and($quotaRequest->note)->toBe('Untuk 2 acara');

    $this->actingAs($customer)
        ->get(route('customer.quota.index'))
        ->assertOk()
        ->assertSee('wa.me/6281234567890', false)
        ->assertSee('#'.$quotaRequest->id);
});

it('blocks a second request while one is still pending', function () {
    $customer = User::factory()->create();

    QuotaRequest::factory()->for($customer)->create();

    $this->actingAs($customer)
        ->post(route('customer.quota-requests.store'), ['quantity' => 1])
        ->assertSessionHas('error');

    expect(QuotaRequest::query()->where('user_id', $customer->id)->count())->toBe(1);
});

it('adds quota and marks the request approved when an admin approves', function () {
    $admin = User::factory()->admin()->create();
    $customer = User::factory()->create();
    $quotaRequest = QuotaRequest::factory()->for($customer)->create(['quantity' => 3]);

    $this->actingAs($admin)
        ->post(route('admin.quota-requests.approve', $quotaRequest))
        ->assertSessionHasNoErrors();

    $quotaRequest->refresh();

    expect($quotaRequest->status)->toBe(QuotaRequestStatus::Approved)
        ->and($quotaRequest->handled_by)->toBe($admin->id)
        ->and($quotaRequest->handled_at)->not->toBeNull()
        ->and($customer->fresh()->quota)->toBe(3);

    // Approving twice must not add quota again.
    $this->actingAs($admin)->post(route('admin.quota-requests.approve', $quotaRequest));

    expect($customer->fresh()->quota)->toBe(3);
});

it('rejects a request without changing quota', function () {
    $admin = User::factory()->admin()->create();
    $customer = User::factory()->create();
    $quotaRequest = QuotaRequest::factory()->for($customer)->create(['quantity' => 3]);

    $this->actingAs($admin)->post(route('admin.quota-requests.reject', $quotaRequest));

    expect($quotaRequest->fresh()->status)->toBe(QuotaRequestStatus::Rejected)
        ->and($customer->fresh()->quota)->toBe(0);
});

it('deducts quota through the service and refuses when insufficient', function () {
    $service = app(QuotaService::class);
    $actor = User::factory()->admin()->create();
    $customer = User::factory()->withQuota(1)->create();

    $service->deduct($customer, 1, $actor, 'Buat undangan');

    expect($customer->fresh()->quota)->toBe(0);

    expect(fn () => $service->deduct($customer, 1, $actor))
        ->toThrow(QuotaException::class);
});
