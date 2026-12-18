<?php

use App\Enums\WishStatus;
use App\Models\Invitation;
use App\Models\Template;
use App\Models\User;
use App\Models\Wish;
use App\Support\InvitationCache;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

function prepareSqliteBackupEnvironment(): array
{
    $directory = storage_path('framework/testing/backups-'.Str::random(6));
    $databaseFile = tempnam(sys_get_temp_dir(), 'aero-db-');

    file_put_contents($databaseFile, 'SQLITE-DUMP-CONTENT');

    config([
        'database.default' => 'sqlite',
        'database.connections.sqlite.database' => $databaseFile,
    ]);

    return [$directory, $databaseFile];
}

it('creates a zip backup containing the sqlite database, manifest, and public media', function () {
    Storage::fake('public');
    Storage::disk('public')->put('invitations/foto.txt', 'media-content');

    [$directory, $databaseFile] = prepareSqliteBackupEnvironment();
    Carbon::setTestNow(Carbon::parse('2026-12-17 02:00:00'));

    try {
        $this->artisan('app:backup', ['--path' => $directory])->assertSuccessful();

        $archivePath = $directory.DIRECTORY_SEPARATOR.'backup-20261217-020000.zip';

        expect(is_file($archivePath))->toBeTrue();

        $zip = new ZipArchive;
        expect($zip->open($archivePath))->toBeTrue();

        expect($zip->getFromName('database.sqlite'))->toBe('SQLITE-DUMP-CONTENT');

        $manifest = json_decode((string) $zip->getFromName('manifest.json'), true);

        expect($manifest['driver'] ?? null)->toBe('sqlite')
            ->and($manifest['database'] ?? null)->toBe('database.sqlite')
            ->and($zip->getFromName('storage/invitations/foto.txt'))->toBe('media-content');

        $zip->close();
    } finally {
        Carbon::setTestNow();
        File::deleteDirectory($directory);
        @unlink($databaseFile);
    }
});

it('prunes old backups according to the keep option', function () {
    [$directory, $databaseFile] = prepareSqliteBackupEnvironment();

    try {
        $dates = ['2026-12-01 02:00:00', '2026-12-02 02:00:00', '2026-12-03 02:00:00'];

        foreach ($dates as $date) {
            Carbon::setTestNow(Carbon::parse($date));
            $this->artisan('app:backup', ['--path' => $directory, '--keep' => 2])->assertSuccessful();
        }

        $archives = glob($directory.DIRECTORY_SEPARATOR.'backup-*.zip') ?: [];

        expect($archives)->toHaveCount(2);

        $names = array_map('basename', $archives);

        expect($names)->toContain('backup-20261202-020000.zip')
            ->and($names)->toContain('backup-20261203-020000.zip')
            ->and($names)->not->toContain('backup-20261201-020000.zip');
    } finally {
        Carbon::setTestNow();
        File::deleteDirectory($directory);
        @unlink($databaseFile);
    }
});

it('fails with a clear message when the sqlite database is unavailable', function () {
    config([
        'database.default' => 'sqlite',
        'database.connections.sqlite.database' => ':memory:',
    ]);

    $directory = storage_path('framework/testing/backups-'.Str::random(6));

    try {
        $this->artisan('app:backup', ['--path' => $directory])
            ->expectsOutputToContain('Backup gagal')
            ->assertFailed();

        expect(glob($directory.DIRECTORY_SEPARATOR.'backup-*.zip') ?: [])->toBeEmpty();
    } finally {
        File::deleteDirectory($directory);
    }
});

it('registers the backup and expiry schedules', function () {
    Artisan::call('schedule:list');
    $output = Artisan::output();

    expect($output)->toContain('app:backup')
        ->and($output)->toContain('invitations:expire');
});

it('caches the public invitation payload and invalidates it on content changes', function () {
    $customer = User::factory()->create();
    $invitation = Invitation::factory()->for($customer)->active()->create();

    $this->get(route('invitations.public', $invitation->slug))
        ->assertOk()
        ->assertSee($invitation->groom_nickname);

    expect(Cache::has(InvitationCache::key($invitation->slug)))->toBeTrue();

    DB::table('invitations')->where('id', $invitation->id)->update(['groom_nickname' => 'Nama Cache']);

    $this->get(route('invitations.public', $invitation->slug))
        ->assertOk()
        ->assertSee($invitation->groom_nickname)
        ->assertDontSee('Nama Cache');

    $this->actingAs($customer)
        ->put(route('invitations.update', $invitation), [
            'template_id' => $invitation->template_id,
            'groom_name' => $invitation->groom_name,
            'groom_nickname' => 'Nama Baru',
            'groom_parents' => $invitation->groom_parents,
            'bride_name' => $invitation->bride_name,
            'bride_nickname' => $invitation->bride_nickname,
            'bride_parents' => $invitation->bride_parents,
        ])
        ->assertSessionHasNoErrors();

    expect(Cache::has(InvitationCache::key($invitation->slug)))->toBeFalse();

    $this->get(route('invitations.public', $invitation->slug))
        ->assertOk()
        ->assertSee('Nama Baru');
});

it('invalidates cached invitations when a wish is added or moderated and when the template changes', function () {
    $customer = User::factory()->create();
    $invitation = Invitation::factory()->for($customer)->active()->create();

    $this->get(route('invitations.public', $invitation->slug))->assertOk();
    expect(Cache::has(InvitationCache::key($invitation->slug)))->toBeTrue();

    $pending = Wish::factory()->create([
        'invitation_id' => $invitation->id,
        'message' => 'Ucapan masih menunggu moderasi',
        'status' => WishStatus::Pending,
    ]);

    expect(Cache::has(InvitationCache::key($invitation->slug)))->toBeFalse();

    $this->get(route('invitations.public', $invitation->slug))
        ->assertOk()
        ->assertDontSee('Ucapan masih menunggu moderasi');

    $this->actingAs($customer)
        ->patch(route('invitations.wishes.approve', [$invitation, $pending]))
        ->assertSessionHasNoErrors();

    expect(Cache::has(InvitationCache::key($invitation->slug)))->toBeFalse();

    $this->get(route('invitations.public', $invitation->slug))
        ->assertOk()
        ->assertSee('Ucapan masih menunggu moderasi');

    $this->actingAs($customer)
        ->patch(route('invitations.wishes.hide', [$invitation, $pending]))
        ->assertSessionHasNoErrors();

    $this->get(route('invitations.public', $invitation->slug))
        ->assertOk()
        ->assertDontSee('Ucapan masih menunggu moderasi');

    expect(Cache::has(InvitationCache::key($invitation->slug)))->toBeTrue();

    /** @var Template $template */
    $template = $invitation->template;
    $template->update(['name' => 'Template Ganti Nama']);

    expect(Cache::has(InvitationCache::key($invitation->slug)))->toBeFalse();
});

it('keeps showing the live visitor number and count even with a cached payload', function () {
    $invitation = Invitation::factory()->active()->create();

    $this->withHeader('User-Agent', 'Browser Satu')
        ->get(route('invitations.public', $invitation->slug))
        ->assertOk()
        ->assertSee('Anda pengunjung ke-1')
        ->assertSee('Total kunjungan: 1');

    expect(Cache::has(InvitationCache::key($invitation->slug)))->toBeTrue();

    $this->withHeader('User-Agent', 'Browser Satu')
        ->get(route('invitations.public', $invitation->slug))
        ->assertOk()
        ->assertSee('Anda pengunjung ke-1')
        ->assertSee('Total kunjungan: 1');

    $this->withHeader('User-Agent', 'Browser Dua')
        ->get(route('invitations.public', $invitation->slug))
        ->assertOk()
        ->assertSee('Anda pengunjung ke-2')
        ->assertSee('Total kunjungan: 2');

    expect($invitation->fresh()->visitor_count)->toBe(2);
});

it('rate limits public invitation page requests', function () {
    $invitation = Invitation::factory()->active()->create();

    for ($i = 1; $i <= 60; $i++) {
        $this->get(route('invitations.public', $invitation->slug))->assertOk();
    }

    $this->get(route('invitations.public', $invitation->slug))->assertStatus(429);
});
