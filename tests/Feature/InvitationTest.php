<?php

use App\Enums\InvitationStatus;
use App\Models\Invitation;
use App\Models\InvitationGallery;
use App\Models\Template;
use App\Models\User;
use App\Services\ImageService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

function invitationCreatePayload(Template $template, array $overrides = []): array
{
    return array_merge([
        'template_id' => $template->id,
        'groom_name' => 'Raka Pratama',
        'groom_nickname' => 'Raka',
        'groom_parents' => 'Bapak Surya & Ibu Dewi',
        'bride_name' => 'Nadia Putri',
        'bride_nickname' => 'Nadia',
        'bride_parents' => 'Bapak Ahmad & Ibu Sari',
    ], $overrides);
}

it('creates an invitation for a customer, deducts one quota, and sets a 4 month expiry', function () {
    Carbon::setTestNow(Carbon::parse('2026-06-01 10:00:00'));

    $customer = User::factory()->withQuota(2)->create();
    $template = Template::factory()->create();

    $this->actingAs($customer)
        ->post(route('customer.invitations.store'), invitationCreatePayload($template))
        ->assertRedirect();

    $invitation = Invitation::query()->where('user_id', $customer->id)->firstOrFail();

    expect($customer->fresh()->quota)->toBe(1)
        ->and($invitation->status)->toBe(InvitationStatus::Draft)
        ->and($invitation->slug)->toBe('raka-nadia')
        ->and($invitation->expires_at->toDateTimeString())->toBe('2026-10-01 10:00:00');

    $this->assertDatabaseHas('quota_histories', [
        'user_id' => $customer->id,
        'type' => 'deduct',
        'amount' => -1,
        'balance_after' => 1,
    ]);

    Carbon::setTestNow();
});

it('refuses to create an invitation when the customer has no quota', function () {
    $customer = User::factory()->create();
    $template = Template::factory()->create();

    $this->actingAs($customer)
        ->from(route('customer.invitations.create'))
        ->post(route('customer.invitations.store'), invitationCreatePayload($template))
        ->assertRedirect(route('customer.invitations.create'))
        ->assertSessionHas('error');

    expect(Invitation::query()->count())->toBe(0)
        ->and($customer->fresh()->quota)->toBe(0);
});

it('refuses creating an invitation with an inactive template', function () {
    $customer = User::factory()->withQuota(1)->create();
    $template = Template::factory()->inactive()->create();

    $this->actingAs($customer)
        ->post(route('customer.invitations.store'), invitationCreatePayload($template))
        ->assertSessionHasErrors('template_id');

    expect($customer->fresh()->quota)->toBe(1);
});

it('keeps the slug permanent even when names change', function () {
    $customer = User::factory()->withQuota(1)->create();
    $template = Template::factory()->create();

    $this->actingAs($customer)->post(route('customer.invitations.store'), invitationCreatePayload($template));

    $invitation = Invitation::query()->firstOrFail();

    $this->actingAs($customer)
        ->put(route('invitations.update', $invitation), invitationCreatePayload($template, [
            'groom_name' => 'Raka Pratama Wijaya',
            'groom_nickname' => 'Raka W',
        ]))
        ->assertSessionHasNoErrors();

    expect($invitation->fresh()->slug)->toBe('raka-nadia')
        ->and($invitation->fresh()->groom_nickname)->toBe('Raka W');
});

it('validates the youtube music url', function () {
    $customer = User::factory()->create();
    $invitation = Invitation::factory()->for($customer)->create();

    $this->actingAs($customer)
        ->put(route('invitations.update', $invitation), invitationCreatePayload($invitation->template, [
            'music_url' => 'https://contoh.com/lagu.mp3',
        ]))
        ->assertSessionHasErrors('music_url');

    $this->actingAs($customer)
        ->put(route('invitations.update', $invitation), invitationCreatePayload($invitation->template, [
            'music_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
        ]))
        ->assertSessionHasNoErrors();
});

it('stores thumbnail and cover variants and replaces old files on update', function () {
    Storage::fake('public');
    $customer = User::factory()->create();
    $invitation = Invitation::factory()->for($customer)->create();

    $this->actingAs($customer)
        ->put(route('invitations.update', $invitation), invitationCreatePayload($invitation->template, [
            'thumbnail' => UploadedFile::fake()->image('thumb.jpg', 1000, 1000),
            'cover_photo' => UploadedFile::fake()->image('cover.jpg', 1400, 900),
        ]))
        ->assertSessionHasNoErrors();

    $invitation->refresh();

    expect($invitation->thumbnail)->not->toBeNull()
        ->and($invitation->cover_photo)->not->toBeNull();

    Storage::disk('public')->assertExists("{$invitation->thumbnail}-400.webp");
    Storage::disk('public')->assertExists("{$invitation->thumbnail}-blur.webp");

    $oldThumb = $invitation->thumbnail;

    $this->actingAs($customer)
        ->put(route('invitations.update', $invitation), invitationCreatePayload($invitation->template, [
            'thumbnail' => UploadedFile::fake()->image('thumb-baru.jpg', 1000, 1000),
        ]))
        ->assertSessionHasNoErrors();

    $invitation->refresh();

    expect($invitation->thumbnail)->not->toBe($oldThumb);
    Storage::disk('public')->assertMissing("{$oldThumb}-400.webp");
    Storage::disk('public')->assertExists("{$invitation->thumbnail}-400.webp");
});

it('saves akad and resepsi and rejects event dates beyond 4 months', function () {
    $customer = User::factory()->create();
    $invitation = Invitation::factory()->for($customer)->create();

    $farFuture = now()->addMonths(5)->format('Y-m-d\TH:i');

    $this->actingAs($customer)
        ->put(route('invitations.events.update', $invitation), [
            'events' => [
                'akad' => ['starts_at' => $farFuture, 'location' => 'Masjid'],
                'resepsi' => ['starts_at' => now()->addMonth()->format('Y-m-d\TH:i'), 'location' => 'Gedung'],
            ],
        ])
        ->assertSessionHasErrors('events.akad.starts_at');

    expect($invitation->events()->count())->toBe(0);

    $this->actingAs($customer)
        ->put(route('invitations.events.update', $invitation), [
            'events' => [
                'akad' => ['starts_at' => now()->addWeeks(2)->format('Y-m-d\TH:i'), 'location' => 'Masjid Al-Ikhlas'],
                'resepsi' => [
                    'starts_at' => now()->addWeeks(2)->addHours(3)->format('Y-m-d\TH:i'),
                    'location' => 'Gedung Serbaguna',
                    'maps_url' => 'https://maps.google.com/?q=gedung',
                ],
            ],
        ])
        ->assertSessionHasNoErrors();

    expect($invitation->events()->count())->toBe(2);
});

it('requires thumbnail, akad, and resepsi before publishing', function () {
    Storage::fake('public');
    $customer = User::factory()->create();
    $invitation = Invitation::factory()->for($customer)->create();
    $images = app(ImageService::class);

    $this->actingAs($customer)
        ->post(route('customer.invitations.publish', $invitation))
        ->assertSessionHas('error');

    expect($invitation->fresh()->status)->toBe(InvitationStatus::Draft);

    $invitation->forceFill(['thumbnail' => $images->store(UploadedFile::fake()->image('t.jpg', 800, 800), "invitations/{$invitation->id}")])->save();

    $this->actingAs($customer)->put(route('invitations.events.update', $invitation), [
        'events' => [
            'akad' => ['starts_at' => now()->addWeek()->format('Y-m-d\TH:i'), 'location' => 'Masjid'],
            'resepsi' => ['starts_at' => now()->addWeek()->addHours(2)->format('Y-m-d\TH:i'), 'location' => 'Gedung'],
        ],
    ]);

    $this->actingAs($customer)
        ->post(route('customer.invitations.publish', $invitation))
        ->assertSessionHasNoErrors();

    $invitation->refresh();

    expect($invitation->status)->toBe(InvitationStatus::Active)
        ->and($invitation->published_at)->not->toBeNull()
        ->and($invitation->og_image)->toBe("og/{$invitation->slug}.jpg");

    Storage::disk('public')->assertExists("og/{$invitation->slug}.jpg");

    $size = getimagesize(Storage::disk('public')->path("og/{$invitation->slug}.jpg"));

    expect($size[0])->toBe(1200)
        ->and($size[1])->toBe(630);
});

it('serves published invitations publicly, hides drafts, and allows signed draft previews', function () {
    $draft = Invitation::factory()->create();
    $active = Invitation::factory()->active()->create();

    $this->get(route('invitations.public', $draft->slug))->assertNotFound();

    $this->get(route('invitations.public', $active->slug))
        ->assertOk()
        ->assertSee($active->groom_nickname);

    $signed = URL::temporarySignedRoute('invitations.preview', now()->addHour(), ['invitation' => $draft->id]);

    $this->get($signed)->assertOk()->assertSee($draft->groom_nickname);

    $this->get(route('invitations.preview', $draft))->assertForbidden();
});

it('syncs love stories and wallets, ignoring blank rows', function () {
    $customer = User::factory()->create();
    $invitation = Invitation::factory()->for($customer)->create();

    $this->actingAs($customer)
        ->put(route('invitations.stories.update', $invitation), [
            'stories' => [
                ['title' => 'Awal Bertemu', 'story' => 'Kami bertemu di kampus.', 'happened_at' => '2022-09-01'],
                ['title' => '', 'story' => '', 'happened_at' => ''],
            ],
        ])
        ->assertSessionHasNoErrors();

    expect($invitation->loveStories()->count())->toBe(1);

    $this->actingAs($customer)
        ->put(route('invitations.wallets.update', $invitation), [
            'wallets' => [
                ['provider' => 'BCA', 'account_number' => '1234567890', 'account_name' => 'Raka Pratama'],
                ['provider' => '', 'account_number' => '', 'account_name' => ''],
            ],
        ])
        ->assertSessionHasNoErrors();

    expect($invitation->digitalWallets()->count())->toBe(1);
});

it('limits the gallery to 10 photos and deletes photo files', function () {
    Storage::fake('public');
    $customer = User::factory()->create();
    $invitation = Invitation::factory()->for($customer)->create();

    for ($i = 1; $i <= 10; $i++) {
        $this->actingAs($customer)
            ->post(route('invitations.gallery.store', $invitation), [
                'photo' => UploadedFile::fake()->image("foto-{$i}.jpg", 600, 600),
                'caption' => "Foto {$i}",
            ])
            ->assertSessionHasNoErrors();
    }

    expect($invitation->galleries()->count())->toBe(10);

    $this->actingAs($customer)
        ->post(route('invitations.gallery.store', $invitation), [
            'photo' => UploadedFile::fake()->image('foto-11.jpg', 600, 600),
        ])
        ->assertSessionHas('error');

    expect($invitation->galleries()->count())->toBe(10);

    /** @var InvitationGallery $gallery */
    $gallery = $invitation->galleries()->firstOrFail();
    $path = $gallery->path;

    $this->actingAs($customer)
        ->delete(route('invitations.gallery.destroy', [$invitation, $gallery]))
        ->assertSessionHasNoErrors();

    expect($invitation->galleries()->count())->toBe(9);
    Storage::disk('public')->assertMissing("{$path}-400.webp");
});

it('lets an admin create an invitation without deducting quota and generates a manage token', function () {
    $admin = User::factory()->admin()->create();
    $customer = User::factory()->withQuota(1)->create();
    $template = Template::factory()->create();

    $this->actingAs($admin)
        ->post(route('admin.invitations.store'), invitationCreatePayload($template, [
            'user_id' => $customer->id,
        ]))
        ->assertRedirect();

    $invitation = Invitation::query()->firstOrFail();

    expect($invitation->user_id)->toBe($customer->id)
        ->and($customer->fresh()->quota)->toBe(1)
        ->and($invitation->manage_token)->not->toBeNull()
        ->and($invitation->manage_token_expires_at?->toDateTimeString())->toBe($invitation->expires_at->toDateTimeString());
});

it('requires an existing active customer when an admin creates an invitation', function () {
    $admin = User::factory()->admin()->create();
    $template = Template::factory()->create();

    $this->actingAs($admin)
        ->post(route('admin.invitations.store'), invitationCreatePayload($template, [
            'user_id' => 99999,
        ]))
        ->assertSessionHasErrors('user_id');

    $otherAdmin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('admin.invitations.store'), invitationCreatePayload($template, [
            'user_id' => $otherAdmin->id,
        ]))
        ->assertSessionHasErrors('user_id');
});

it('lets an admin extend an expired invitation without deducting quota and revives it', function () {
    $admin = User::factory()->admin()->create();
    $invitation = Invitation::factory()->expired()->create();

    $this->actingAs($admin)
        ->post(route('admin.invitations.extend', $invitation), [
            'expires_at' => now()->addMonths(2)->format('Y-m-d\TH:i'),
        ])
        ->assertSessionHasNoErrors();

    $invitation->refresh();

    expect($invitation->expires_at->isFuture())->toBeTrue()
        ->and($invitation->status)->toBe(InvitationStatus::Active)
        ->and($invitation->user->fresh()->quota)->toBe(0);
});

it('rejects an extension date earlier than the current expiry', function () {
    $admin = User::factory()->admin()->create();
    $invitation = Invitation::factory()->active()->create();

    $this->actingAs($admin)
        ->post(route('admin.invitations.extend', $invitation), [
            'expires_at' => now()->addWeek()->format('Y-m-d\TH:i'),
        ])
        ->assertSessionHasErrors('expires_at');
});

it('forbids customers from admin invitation actions and other customers\' invitations', function () {
    $owner = User::factory()->create();
    $stranger = User::factory()->create();
    $invitation = Invitation::factory()->for($owner)->create();

    $this->actingAs($stranger)->get(route('customer.invitations.show', $invitation))->assertForbidden();
    $this->actingAs($stranger)->get(route('invitations.edit', $invitation))->assertForbidden();
    $this->actingAs($stranger)->post(route('customer.invitations.publish', $invitation))->assertForbidden();
    $this->actingAs($owner)->post(route('admin.invitations.extend', $invitation), ['expires_at' => now()->addMonth()->format('Y-m-d\TH:i')])->assertForbidden();
    $this->actingAs($owner)->delete(route('admin.invitations.destroy', $invitation))->assertForbidden();
});

it('soft deletes an invitation from the admin panel', function () {
    $admin = User::factory()->admin()->create();
    $invitation = Invitation::factory()->create();

    $this->actingAs($admin)
        ->delete(route('admin.invitations.destroy', $invitation))
        ->assertRedirect(route('admin.invitations.index'));

    expect(Invitation::query()->find($invitation->id))->toBeNull()
        ->and(Invitation::withTrashed()->find($invitation->id))->not->toBeNull();
});

it('marks active invitations as expired with the scheduled command', function () {
    $expired = Invitation::factory()->active()->create(['expires_at' => now()->subMinute()]);
    $stillActive = Invitation::factory()->active()->create(['expires_at' => now()->addDay()]);

    $this->artisan('invitations:expire')->assertSuccessful();

    expect($expired->fresh()->status)->toBe(InvitationStatus::Expired)
        ->and($stillActive->fresh()->status)->toBe(InvitationStatus::Active);

    $this->get(route('invitations.public', $expired->slug))
        ->assertOk()
        ->assertSee('Undangan Telah Berakhir');
});
