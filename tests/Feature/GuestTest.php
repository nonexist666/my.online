<?php

use App\Models\Guest;
use App\Models\Invitation;
use App\Models\User;
use App\Services\GuestService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer as XlsxWriter;

function makeGuestFile(string $name, string $content): UploadedFile
{
    $path = sys_get_temp_dir().DIRECTORY_SEPARATOR.$name;
    file_put_contents($path, $content);

    return new UploadedFile($path, $name, null, null, true);
}

it('lets an owner add a guest with normalized phone and generates a personal link', function () {
    $owner = User::factory()->create();
    $invitation = Invitation::factory()->for($owner)->active()->create();

    $this->actingAs($owner)
        ->post(route('guests.store', $invitation), [
            'name' => 'Budi Santoso',
            'phone' => '0812-3456-7890',
            'group_name' => 'Teman',
            'notes' => 'Teman kuliah',
        ])
        ->assertSessionHasNoErrors();

    $guest = $invitation->guests()->firstOrFail();

    expect($guest->phone)->toBe('6281234567890')
        ->and($guest->token)->toHaveLength(40);

    $url = app(GuestService::class)->personalUrl($invitation, $guest);

    expect($url)->toContain('/u/'.$invitation->slug)
        ->and($url)->toContain('g='.$guest->token);

    $this->get($url)
        ->assertOk()
        ->assertSee('Kepada Yth. Budi Santoso');
});

it('updates and soft deletes a guest', function () {
    $owner = User::factory()->create();
    $invitation = Invitation::factory()->for($owner)->create();
    $guest = Guest::factory()->for($invitation)->create(['name' => 'Lama']);

    $this->actingAs($owner)
        ->put(route('guests.update', [$invitation, $guest]), [
            'name' => 'Baru',
            'phone' => '628111222333',
            'group_name' => 'Kantor',
        ])
        ->assertSessionHasNoErrors();

    expect($guest->fresh()->name)->toBe('Baru')
        ->and($guest->fresh()->phone)->toBe('628111222333');

    $this->actingAs($owner)
        ->delete(route('guests.destroy', [$invitation, $guest]))
        ->assertSessionHasNoErrors();

    expect(Guest::query()->find($guest->id))->toBeNull()
        ->and(Guest::withTrashed()->find($guest->id))->not->toBeNull();
});

it('rejects an invalid whatsapp number', function () {
    $owner = User::factory()->create();
    $invitation = Invitation::factory()->for($owner)->create();

    $this->actingAs($owner)
        ->post(route('guests.store', $invitation), [
            'name' => 'Tamu',
            'phone' => '12345',
        ])
        ->assertSessionHasErrors('phone');

    expect($invitation->guests()->count())->toBe(0);
});

it('forbids other customers and lets admins manage guests', function () {
    $owner = User::factory()->create();
    $stranger = User::factory()->create();
    $admin = User::factory()->admin()->create();
    $invitation = Invitation::factory()->for($owner)->create();
    $guest = Guest::factory()->for($invitation)->create();

    $this->actingAs($stranger)->get(route('guests.index', $invitation))->assertForbidden();
    $this->actingAs($stranger)->post(route('guests.store', $invitation), ['name' => 'X'])->assertForbidden();
    $this->actingAs($stranger)->delete(route('guests.destroy', [$invitation, $guest]))->assertForbidden();

    $this->actingAs($admin)->get(route('guests.index', $invitation))->assertOk();

    $otherInvitation = Invitation::factory()->for($owner)->create();

    $this->actingAs($owner)
        ->delete(route('guests.destroy', [$otherInvitation, $guest]))
        ->assertNotFound();
});

it('imports guests from csv and skips duplicates and invalid rows', function () {
    $owner = User::factory()->create();
    $invitation = Invitation::factory()->for($owner)->create();
    Guest::factory()->for($invitation)->create(['phone' => '6281234567890']);

    $csv = "nama;telepon;grup;catatan\n"
        ."Ani;08111111111;Keluarga;Ibu\n"
        ."Ani Duplikat;081234567890;Teman;\n"
        ."Budi;12345;Teman;\n"
        .";08122222222;Kantor;\n"
        ."Citra;;Kantor;Tanpa nomor\n";

    $this->actingAs($owner)
        ->post(route('guests.import', $invitation), [
            'file' => makeGuestFile('tamu.csv', $csv),
        ])
        ->assertSessionHasNoErrors();

    $names = $invitation->guests()->pluck('name')->sort()->values()->all();

    expect($invitation->guests()->count())->toBe(3)
        ->and($names)->toContain('Ani', 'Citra')
        ->and($invitation->guests()->where('name', 'Ani')->first()->phone)->toBe('628111111111')
        ->and($invitation->guests()->where('name', 'Citra')->first()->phone)->toBeNull();
});

it('imports guests from xlsx', function () {
    $owner = User::factory()->create();
    $invitation = Invitation::factory()->for($owner)->create();

    $path = sys_get_temp_dir().DIRECTORY_SEPARATOR.'tamu-'.Str::random(6).'.xlsx';
    $writer = new XlsxWriter;
    $writer->openToFile($path);
    $writer->addRow(Row::fromValues(['name', 'phone', 'group_name', 'notes']));
    $writer->addRow(Row::fromValues(['Dewi', '081333333333', 'Keluarga', null]));
    $writer->close();

    $file = new UploadedFile($path, 'tamu.xlsx', null, null, true);

    $this->actingAs($owner)
        ->post(route('guests.import', $invitation), ['file' => $file])
        ->assertSessionHasNoErrors();

    $guest = $invitation->guests()->firstOrFail();

    expect($guest->name)->toBe('Dewi')
        ->and($guest->phone)->toBe('6281333333333')
        ->and($guest->group_name)->toBe('Keluarga');

    @unlink($path);
});

it('downloads a sample csv and rejects unsupported import files', function () {
    $owner = User::factory()->create();
    $invitation = Invitation::factory()->for($owner)->create();

    $response = $this->actingAs($owner)->get(route('guests.sample-csv', $invitation));

    $response->assertOk();
    expect($response->headers->get('content-disposition'))->toContain('contoh-tamu.csv')
        ->and($response->getContent())->toContain('name,phone,group_name,notes');

    $this->actingAs($owner)
        ->post(route('guests.import', $invitation), [
            'file' => UploadedFile::fake()->create('tamu.pdf', 10, 'application/pdf'),
        ])
        ->assertSessionHasErrors('file');
});

it('marks wa_sent_at and redirects to a wa.me link with the personal url', function () {
    $owner = User::factory()->create();
    $invitation = Invitation::factory()->for($owner)->create();
    $guest = Guest::factory()->for($invitation)->create([
        'name' => 'Eka',
        'phone' => '6281234567891',
    ]);

    $response = $this->actingAs($owner)->get(route('guests.whatsapp', [$invitation, $guest]));

    $location = $response->headers->get('location');

    expect($location)->toStartWith('https://wa.me/6281234567891?text=')
        ->and(urldecode((string) $location))->toContain($guest->token)
        ->and($guest->fresh()->wa_sent_at)->not->toBeNull();

    $withoutPhone = Guest::factory()->for($invitation)->create(['phone' => null]);

    $this->actingAs($owner)
        ->get(route('guests.whatsapp', [$invitation, $withoutPhone]))
        ->assertSessionHas('error');
});

it('manages guests through a no-login token with limited fields until it expires', function () {
    $invitation = Invitation::factory()->active()->create([
        'manage_token' => Str::random(48),
        'manage_token_expires_at' => now()->addDays(30),
    ]);
    $guest = Guest::factory()->for($invitation)->create(['name' => 'Fajar']);
    $strangerGuest = Guest::factory()->create();

    $this->get(route('guests.manage', $invitation->manage_token))
        ->assertOk()
        ->assertSee('Fajar')
        ->assertDontSee($invitation->user->email);

    $this->post(route('guests.manage.store', $invitation->manage_token), [
        'name' => 'Gita',
        'phone' => '081444444444',
    ])->assertRedirect(route('guests.manage', $invitation->manage_token));

    $added = $invitation->guests()->where('name', 'Gita')->firstOrFail();

    expect($added->phone)->toBe('6281444444444');

    $this->put(route('guests.manage.update', [$invitation->manage_token, $guest]), [
        'name' => 'Fajar Baru',
        'phone' => '6281555555555',
    ])->assertRedirect(route('guests.manage', $invitation->manage_token));

    expect($guest->fresh()->name)->toBe('Fajar Baru');

    $this->put(route('guests.manage.update', [$invitation->manage_token, $strangerGuest]), [
        'name' => 'Bajak',
    ])->assertNotFound();

    $this->get(route('guests.manage', 'token-tidak-ada'))->assertNotFound();

    $invitation->forceFill(['manage_token_expires_at' => now()->subMinute()])->save();

    $this->get(route('guests.manage', $invitation->manage_token))->assertNotFound();
});
