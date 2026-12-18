<?php

use App\Enums\AttendanceStatus;
use App\Enums\WishStatus;
use App\Models\Guest;
use App\Models\Invitation;
use App\Models\Rsvp;
use App\Models\User;
use App\Models\Wish;
use App\Services\RecapService;
use OpenSpout\Reader\XLSX\Reader as XlsxReader;

/**
 * @return array<string, array<int, array<int, mixed>>>
 */
function readXlsxSheets(string $path): array
{
    $reader = new XlsxReader;
    $reader->open($path);
    $sheets = [];

    foreach ($reader->getSheetIterator() as $sheet) {
        $rows = [];

        foreach ($sheet->getRowIterator() as $row) {
            $rows[] = $row->toArray();
        }

        $sheets[$sheet->getName()] = $rows;
    }

    $reader->close();

    return $sheets;
}

it('shows recap counts and marks general link submissions as tamu umum', function () {
    $owner = User::factory()->create();
    $invitation = Invitation::factory()->active()->for($owner)->create();
    $guest = Guest::factory()->create(['invitation_id' => $invitation->id, 'name' => 'Budi Santoso']);

    Rsvp::factory()->create([
        'invitation_id' => $invitation->id,
        'guest_id' => $guest->id,
        'name' => 'Budi Santoso',
        'attendance' => AttendanceStatus::Attending,
        'guest_count' => 2,
    ]);
    Rsvp::factory()->create([
        'invitation_id' => $invitation->id,
        'guest_id' => null,
        'name' => 'Tamu Liar',
        'attendance' => AttendanceStatus::Maybe,
        'guest_count' => 3,
    ]);
    Rsvp::factory()->create([
        'invitation_id' => $invitation->id,
        'guest_id' => null,
        'name' => 'Tamu Tidak Datang',
        'attendance' => AttendanceStatus::NotAttending,
        'guest_count' => 1,
    ]);
    Wish::factory()->create([
        'invitation_id' => $invitation->id,
        'guest_id' => $guest->id,
        'name' => 'Budi Santoso',
        'message' => 'Selamat berbahagia',
        'status' => WishStatus::Visible,
    ]);
    Wish::factory()->create([
        'invitation_id' => $invitation->id,
        'guest_id' => null,
        'name' => 'Pengunjung',
        'message' => 'Semoga lancar',
        'status' => WishStatus::Pending,
    ]);

    $this->actingAs($owner)
        ->get(route('invitations.recap', $invitation))
        ->assertOk()
        ->assertSee('Hadir: 1 tamu (2 jiwa)')
        ->assertSee('Tidak hadir: 1')
        ->assertSee('Ragu: 1 tamu (3 jiwa)')
        ->assertSee('Total RSVP: 3 (2 dari tamu umum)')
        ->assertSee('Total jiwa (hadir + ragu): 5')
        ->assertSee('Tamu Umum')
        ->assertSee('Tamu Liar')
        ->assertSee('Selamat berbahagia')
        ->assertSee('Semoga lancar');
});

it('lets admins view the recap and forbids other customers', function () {
    $owner = User::factory()->create();
    $stranger = User::factory()->create();
    $admin = User::factory()->admin()->create();
    $invitation = Invitation::factory()->for($owner)->create();

    $this->actingAs($stranger)->get(route('invitations.recap', $invitation))->assertForbidden();
    $this->actingAs($stranger)->get(route('invitations.recap.xlsx', $invitation))->assertForbidden();
    $this->actingAs($stranger)->get(route('invitations.recap.pdf', $invitation))->assertForbidden();
    $this->actingAs($admin)->get(route('invitations.recap', $invitation))->assertOk();
    $this->actingAs($admin)->get(route('invitations.recap.xlsx', $invitation))->assertOk();
    $this->actingAs($admin)->get(route('invitations.recap.pdf', $invitation))->assertOk();

    auth()->logout();
    $this->get(route('invitations.recap', $invitation))->assertRedirect(route('login'));
});

it('exports an xlsx recap with summary, rsvp, and wishes sheets and marks general guests', function () {
    $owner = User::factory()->create();
    $invitation = Invitation::factory()->active()->for($owner)->create();
    $guest = Guest::factory()->create(['invitation_id' => $invitation->id, 'name' => 'Siti Aminah']);

    Rsvp::factory()->create([
        'invitation_id' => $invitation->id,
        'guest_id' => $guest->id,
        'name' => 'Siti Aminah',
        'attendance' => AttendanceStatus::Attending,
        'guest_count' => 2,
    ]);
    Rsvp::factory()->create([
        'invitation_id' => $invitation->id,
        'guest_id' => null,
        'name' => 'Tamu Liar',
        'attendance' => AttendanceStatus::NotAttending,
        'guest_count' => 1,
    ]);
    Wish::factory()->create([
        'invitation_id' => $invitation->id,
        'guest_id' => $guest->id,
        'name' => 'Siti Aminah',
        'message' => 'Barakallahu lakuma',
        'status' => WishStatus::Visible,
    ]);

    $response = $this->actingAs($owner)->get(route('invitations.recap.xlsx', $invitation));

    $response->assertOk();
    expect($response->headers->get('Content-Type'))->toContain('spreadsheetml.sheet')
        ->and($response->headers->get('Content-Disposition'))->toContain("rekap-{$invitation->slug}.xlsx");

    $path = tempnam(sys_get_temp_dir(), 'rekap').'.xlsx';
    file_put_contents($path, $response->getContent());

    $sheets = readXlsxSheets($path);
    unlink($path);

    expect(array_keys($sheets))->toBe(['Ringkasan', 'RSVP', 'Ucapan']);

    $summary = collect($sheets['Ringkasan']);
    expect($summary->firstWhere(0, 'Hadir (tamu)'))->toBe(['Hadir (tamu)', 1])
        ->and($summary->firstWhere(0, 'Total RSVP'))->toBe(['Total RSVP', 2]);

    $rsvpRows = collect($sheets['RSVP']);
    expect($rsvpRows->first())->toBe(['No', 'Nama', 'Asal', 'Kehadiran', 'Jumlah Orang', 'Telepon', 'Waktu']);
    expect($rsvpRows->contains(fn (array $row): bool => ($row[1] ?? null) === 'Siti Aminah' && ($row[2] ?? null) === 'Tamu Undangan'))->toBeTrue();
    expect($rsvpRows->contains(fn (array $row): bool => ($row[1] ?? null) === 'Tamu Liar' && ($row[2] ?? null) === 'Tamu Umum'))->toBeTrue();

    $wishRows = collect($sheets['Ucapan']);
    expect($wishRows->contains(fn (array $row): bool => ($row[3] ?? null) === 'Barakallahu lakuma'))->toBeTrue();
});

it('exports a pdf recap that renders summary and tamu umum markers', function () {
    $owner = User::factory()->create();
    $invitation = Invitation::factory()->active()->for($owner)->create();

    Rsvp::factory()->create([
        'invitation_id' => $invitation->id,
        'guest_id' => null,
        'name' => 'Tamu Liar',
        'attendance' => AttendanceStatus::Attending,
        'guest_count' => 4,
    ]);
    Wish::factory()->create([
        'invitation_id' => $invitation->id,
        'guest_id' => null,
        'name' => 'Pengunjung',
        'message' => 'Semoga sakinah',
        'status' => WishStatus::Pending,
    ]);

    $response = $this->actingAs($owner)->get(route('invitations.recap.pdf', $invitation));

    $response->assertOk();
    expect($response->headers->get('Content-Type'))->toContain('application/pdf')
        ->and($response->headers->get('Content-Disposition'))->toContain("rekap-{$invitation->slug}.pdf")
        ->and($response->getContent())->toStartWith('%PDF-');

    $html = view('invitations.recap-pdf', app(RecapService::class)->build($invitation))->render();

    expect($html)->toContain('Tamu Umum')
        ->and($html)->toContain('Tamu Liar')
        ->and($html)->toContain('Semoga sakinah');
});
