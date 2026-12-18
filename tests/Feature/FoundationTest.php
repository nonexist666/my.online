<?php

use App\Enums\AttendanceStatus;
use App\Enums\InvitationStatus;
use App\Enums\QuotaEntryType;
use App\Enums\UserRole;
use App\Enums\WishStatus;
use App\Models\Catalog;
use App\Models\Guest;
use App\Models\Invitation;
use App\Models\QuotaHistory;
use App\Models\Rsvp;
use App\Models\Setting;
use App\Models\Template;
use App\Models\User;
use App\Models\Wish;
use App\Support\TemplateConfig;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Schema;

it('creates every schema table', function () {
    $tables = [
        'users', 'settings', 'activity_logs', 'catalogs', 'templates',
        'quota_histories', 'quota_requests', 'invitations', 'invitation_events',
        'invitation_galleries', 'love_stories', 'digital_wallets', 'guests',
        'rsvps', 'wishes', 'invitation_visits',
    ];

    foreach ($tables as $table) {
        expect(Schema::hasTable($table))->toBeTrue("Table [{$table}] is missing.");
    }

    expect(Schema::hasColumns('users', ['phone', 'role', 'quota', 'is_active', 'deleted_at']))->toBeTrue();
});

it('casts user roles and quota to enums and integers', function () {
    $admin = User::factory()->admin()->withQuota(3)->create();

    expect($admin->role)->toBe(UserRole::Admin)
        ->and($admin->isAdmin())->toBeTrue()
        ->and($admin->quota)->toBe(3);

    $customer = User::factory()->create();

    expect($customer->role)->toBe(UserRole::Customer)
        ->and($customer->isAdmin())->toBeFalse()
        ->and($customer->hasQuota())->toBeFalse();
});

it('connects an invitation to its related records', function () {
    $invitation = Invitation::factory()->active()->create();

    Guest::factory()->for($invitation)->create();
    Wish::factory()->for($invitation)->create();
    Rsvp::factory()->for($invitation)->create();

    expect($invitation->guests()->count())->toBe(1)
        ->and($invitation->wishes()->visible()->count())->toBe(1)
        ->and($invitation->rsvps()->count())->toBe(1)
        ->and($invitation->status)->toBe(InvitationStatus::Active)
        ->and($invitation->isPubliclyVisible())->toBeTrue()
        ->and($invitation->user)->toBeInstanceOf(User::class)
        ->and($invitation->template)->toBeInstanceOf(Template::class);
});

it('treats past-expiry invitations as expired', function () {
    $invitation = Invitation::factory()->expired()->create();

    expect($invitation->isExpired())->toBeTrue()
        ->and($invitation->isPubliclyVisible())->toBeFalse();
});

it('stores template config as an array', function () {
    $template = Template::factory()->create();

    expect($template->config)->toBeArray()
        ->and($template->config['palette'])->toHaveKeys(array_keys(TemplateConfig::DEFAULT_PALETTE))
        ->and($template->catalog)->toBeInstanceOf(Catalog::class);
});

it('records quota history with typed entries', function () {
    $history = QuotaHistory::factory()->create(['type' => QuotaEntryType::TopUp, 'amount' => 2, 'balance_after' => 2]);

    expect($history->type)->toBe(QuotaEntryType::TopUp)
        ->and($history->amount)->toBe(2);
});

it('runs the demo seeders', function () {
    $this->seed(DatabaseSeeder::class);

    expect(User::query()->where('email', 'admin@aerondangan.test')->first()->isAdmin())->toBeTrue()
        ->and(Catalog::query()->count())->toBe(5)
        ->and(Template::query()->count())->toBe(3)
        ->and(Setting::adminWhatsapp())->toBe('6281234567890')
        ->and(WishStatus::Visible->value)->toBe('visible')
        ->and(AttendanceStatus::Attending->value)->toBe('attending');
});
