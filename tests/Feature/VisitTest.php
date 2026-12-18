<?php

use App\Models\Invitation;
use App\Models\InvitationVisit;
use App\Services\VisitService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\URL;

it('records a unique visit per day and shows the visitor number', function () {
    $invitation = Invitation::factory()->active()->create();

    $this->withHeader('User-Agent', 'Browser-A')
        ->get(route('invitations.public', $invitation->slug))
        ->assertOk()
        ->assertSee('Anda pengunjung ke-1')
        ->assertSee('Total kunjungan: 1');

    expect($invitation->fresh()->visitor_count)->toBe(1)
        ->and(InvitationVisit::query()->where('invitation_id', $invitation->id)->count())->toBe(1);

    $visit = InvitationVisit::query()->firstOrFail();

    expect($visit->visited_on->toDateString())->toBe(now()->toDateString());
});

it('deduplicates visits from the same visitor on the same day', function () {
    $invitation = Invitation::factory()->active()->create();

    $this->withHeader('User-Agent', 'Browser-A')->get(route('invitations.public', $invitation->slug))->assertOk();
    $this->withHeader('User-Agent', 'Browser-A')->get(route('invitations.public', $invitation->slug))->assertOk();

    expect($invitation->fresh()->visitor_count)->toBe(1)
        ->and(InvitationVisit::query()->count())->toBe(1);
});

it('counts different visitors and the same visitor on another day', function () {
    Carbon::setTestNow(Carbon::parse('2026-07-01 09:00:00'));
    $invitation = Invitation::factory()->active()->create();

    $this->withHeader('User-Agent', 'Browser-A')->get(route('invitations.public', $invitation->slug))->assertSee('Anda pengunjung ke-1');
    $this->withHeader('User-Agent', 'Browser-B')->get(route('invitations.public', $invitation->slug))->assertSee('Anda pengunjung ke-2');

    Carbon::setTestNow(Carbon::parse('2026-07-02 09:00:00'));
    $this->withHeader('User-Agent', 'Browser-A')->get(route('invitations.public', $invitation->slug))->assertSee('Anda pengunjung ke-3');

    expect($invitation->fresh()->visitor_count)->toBe(3)
        ->and(InvitationVisit::query()->count())->toBe(3);

    Carbon::setTestNow();
});

it('hashes the visitor by ip and user agent', function () {
    $service = app(VisitService::class);
    $invitation = Invitation::factory()->active()->create();

    $requestA = request()->create(route('invitations.public', $invitation->slug), 'GET', [], [], [], [
        'REMOTE_ADDR' => '10.0.0.1',
        'HTTP_USER_AGENT' => 'Browser-A',
    ]);
    $requestB = request()->create(route('invitations.public', $invitation->slug), 'GET', [], [], [], [
        'REMOTE_ADDR' => '10.0.0.2',
        'HTTP_USER_AGENT' => 'Browser-A',
    ]);

    expect($service->visitorHash($requestA))->toBe(hash('sha256', '10.0.0.1|Browser-A'))
        ->and($service->visitorHash($requestA))->not->toBe($service->visitorHash($requestB));
});

it('does not record visits for signed previews or expired invitations', function () {
    $draft = Invitation::factory()->create();
    $expired = Invitation::factory()->active()->create(['expires_at' => now()->subDay()]);

    $signed = URL::temporarySignedRoute('invitations.preview', now()->addHour(), ['invitation' => $draft->id]);

    $this->get($signed)->assertOk();

    $this->get(route('invitations.public', $expired->slug))
        ->assertOk()
        ->assertSee('Undangan Telah Berakhir');

    expect(InvitationVisit::query()->count())->toBe(0)
        ->and($draft->fresh()->visitor_count)->toBe(0)
        ->and($expired->fresh()->visitor_count)->toBe(0);
});
