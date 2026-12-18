<?php

use App\Enums\AttendanceStatus;
use App\Enums\WishStatus;
use App\Models\Guest;
use App\Models\Invitation;
use App\Models\Rsvp;
use App\Models\User;
use App\Models\Wish;
use App\Support\MathCaptcha;

function submitRsvp($test, Invitation $invitation, array $payload)
{
    return $test->withSession([MathCaptcha::answerKey($invitation->id) => $payload['_expected'] ?? 7])
        ->post(route('invitations.rsvp.store', $invitation->slug), array_merge([
            'name' => 'Tamu Umum',
            'phone' => '081234567890',
            'attendance' => 'attending',
            'guest_count' => 2,
            'captcha_answer' => $payload['_answer'] ?? 7,
        ], array_diff_key($payload, ['_expected' => true, '_answer' => true])));
}

function submitWish($test, Invitation $invitation, array $payload)
{
    return $test->withSession([MathCaptcha::answerKey($invitation->id) => $payload['_expected'] ?? 7])
        ->post(route('invitations.wishes.store', $invitation->slug), array_merge([
            'name' => 'Tamu Umum',
            'message' => 'Selamat menempuh hidup baru.',
            'captcha_answer' => $payload['_answer'] ?? 7,
        ], array_diff_key($payload, ['_expected' => true, '_answer' => true])));
}

it('accepts a general-link rsvp with guest_id null and stores the guest marker', function () {
    $invitation = Invitation::factory()->active()->create();

    submitRsvp($this, $invitation, [
        'phone' => '0812-3456-7890',
        'attendance' => 'attending',
        'guest_count' => 3,
    ])->assertSessionHasNoErrors();

    $rsvp = Rsvp::query()->firstOrFail();

    expect($rsvp->invitation_id)->toBe($invitation->id)
        ->and($rsvp->guest_id)->toBeNull()
        ->and($rsvp->name)->toBe('Tamu Umum')
        ->and($rsvp->phone)->toBe('6281234567890')
        ->and($rsvp->attendance)->toBe(AttendanceStatus::Attending)
        ->and($rsvp->guest_count)->toBe(3);
});

it('resolves a personal rsvp from the guest token and blocks a second submission', function () {
    $invitation = Invitation::factory()->active()->create();
    $guest = Guest::factory()->for($invitation)->create(['name' => 'Tamu Undangan', 'phone' => '6281111111111']);

    submitRsvp($this, $invitation, [
        'guest_token' => $guest->token,
        'name' => null,
        'phone' => null,
        'attendance' => 'not_attending',
        'guest_count' => 5,
    ])->assertSessionHasNoErrors();

    $rsvp = Rsvp::query()->firstOrFail();

    expect($rsvp->guest_id)->toBe($guest->id)
        ->and($rsvp->name)->toBe('Tamu Undangan')
        ->and($rsvp->phone)->toBe('6281111111111')
        ->and($rsvp->guest_count)->toBe(1);

    $this->travel(2)->minutes();

    submitRsvp($this, $invitation, [
        'guest_token' => $guest->token,
        'attendance' => 'attending',
    ])->assertSessionHas('error');

    expect(Rsvp::query()->count())->toBe(1);
});

it('rejects wrong captcha, honeypot submissions, and rapid duplicate submissions', function () {
    $invitation = Invitation::factory()->active()->create();

    submitRsvp($this, $invitation, ['_answer' => 9])
        ->assertSessionHasErrors('captcha_answer');

    expect(Rsvp::query()->count())->toBe(0);

    submitRsvp($this, $invitation, ['website' => 'https://spam.example'])
        ->assertSessionHasErrors('website');

    expect(Rsvp::query()->count())->toBe(0);

    submitRsvp($this, $invitation, [])->assertSessionHasNoErrors();
    submitRsvp($this, $invitation, [])->assertSessionHas('error', 'Terlalu cepat. Coba lagi sebentar lagi.');

    expect(Rsvp::query()->count())->toBe(1);

    $this->travel(61)->seconds();

    submitRsvp($this, $invitation, [])->assertSessionHasNoErrors();

    expect(Rsvp::query()->count())->toBe(2);
});

it('rejects submissions to draft or expired invitations', function () {
    $draft = Invitation::factory()->create();

    submitRsvp($this, $draft, [])->assertNotFound();

    $expired = Invitation::factory()->active()->create(['expires_at' => now()->subDay()]);

    submitRsvp($this, $expired, [])->assertSessionHas('error', 'Undangan sudah berakhir.');
    submitWish($this, $expired, [])->assertSessionHas('error', 'Undangan sudah berakhir.');

    expect(Rsvp::query()->count())->toBe(0)
        ->and(Wish::query()->count())->toBe(0);
});

it('stores wishes as pending, hides them publicly until moderated, and lets the owner toggle visibility', function () {
    $owner = User::factory()->create();
    $invitation = Invitation::factory()->for($owner)->active()->create();

    submitWish($this, $invitation, ['name' => 'Sahabat', 'message' => 'Semoga sakinah mawaddah warahmah.'])
        ->assertSessionHasNoErrors();

    $wish = Wish::query()->firstOrFail();

    expect($wish->status)->toBe(WishStatus::Pending)
        ->and($wish->guest_id)->toBeNull();

    $this->get(route('invitations.public', $invitation->slug))
        ->assertOk()
        ->assertDontSee('Semoga sakinah mawaddah warahmah.');

    $this->actingAs($owner)
        ->patch(route('invitations.wishes.approve', [$invitation, $wish]))
        ->assertSessionHasNoErrors();

    expect($wish->fresh()->status)->toBe(WishStatus::Visible);

    $this->get(route('invitations.public', $invitation->slug))
        ->assertOk()
        ->assertSee('Semoga sakinah mawaddah warahmah.');

    $this->actingAs($owner)
        ->patch(route('invitations.wishes.hide', [$invitation, $wish]))
        ->assertSessionHasNoErrors();

    expect($wish->fresh()->status)->toBe(WishStatus::Hidden);

    $this->get(route('invitations.public', $invitation->slug))
        ->assertOk()
        ->assertDontSee('Semoga sakinah mawaddah warahmah.');
});

it('allows only one wish per personal guest', function () {
    $invitation = Invitation::factory()->active()->create();
    $guest = Guest::factory()->for($invitation)->create(['name' => 'Tamu Setia']);

    submitWish($this, $invitation, [
        'guest_token' => $guest->token,
        'name' => null,
        'message' => 'Ucapan pertama.',
    ])->assertSessionHasNoErrors();

    expect(Wish::query()->firstOrFail()->guest_id)->toBe($guest->id);

    $this->travel(2)->minutes();

    submitWish($this, $invitation, [
        'guest_token' => $guest->token,
        'name' => null,
        'message' => 'Ucapan kedua.',
    ])->assertSessionHas('error');

    expect(Wish::query()->count())->toBe(1);
});

it('restricts wish moderation to the owner and admin', function () {
    $owner = User::factory()->create();
    $stranger = User::factory()->create();
    $admin = User::factory()->admin()->create();
    $invitation = Invitation::factory()->for($owner)->active()->create();
    $wish = Wish::factory()->for($invitation)->create(['status' => WishStatus::Pending]);
    $otherInvitation = Invitation::factory()->for($owner)->active()->create();

    $this->actingAs($stranger)->get(route('invitations.wishes.index', $invitation))->assertForbidden();
    $this->actingAs($stranger)->patch(route('invitations.wishes.approve', [$invitation, $wish]))->assertForbidden();

    $this->actingAs($owner)
        ->patch(route('invitations.wishes.approve', [$otherInvitation, $wish]))
        ->assertNotFound();

    $this->actingAs($admin)
        ->patch(route('invitations.wishes.approve', [$invitation, $wish]))
        ->assertSessionHasNoErrors();

    expect($wish->fresh()->status)->toBe(WishStatus::Visible);
});
