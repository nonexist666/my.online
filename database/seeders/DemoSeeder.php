<?php

namespace Database\Seeders;

use App\Enums\AttendanceStatus;
use App\Enums\InvitationEventType;
use App\Enums\InvitationStatus;
use App\Enums\WishStatus;
use App\Models\Guest;
use App\Models\Invitation;
use App\Models\Rsvp;
use App\Models\Template;
use App\Models\User;
use App\Models\Wish;
use App\Services\ImageService;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $customer = User::query()->where('email', 'customer@aerondangan.test')->first();
        $template = Template::query()->where('slug', 'aqua-bening')->first();

        if ($customer === null || $template === null) {
            return;
        }

        $invitation = Invitation::query()->firstOrCreate(
            ['slug' => 'raka-nadia'],
            [
                'user_id' => $customer->id,
                'template_id' => $template->id,
                'status' => InvitationStatus::Active,
                'groom_name' => 'Raka Pratama',
                'groom_nickname' => 'Raka',
                'groom_parents' => 'Bapak Surya Pratama & Ibu Dewi Lestari',
                'bride_name' => 'Nadia Putri',
                'bride_nickname' => 'Nadia',
                'bride_parents' => 'Bapak Ahmad Fauzi & Ibu Sari Wulandari',
                'music_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'published_at' => now(),
                'expires_at' => now()->addMonths(4),
                'manage_token' => Str::random(48),
                'manage_token_expires_at' => now()->addMonths(4),
                'visitor_count' => 0,
            ],
        );

        $this->seedMedia($invitation);
        $this->seedEvents($invitation);
        $this->seedStories($invitation);
        $this->seedWallets($invitation);
        $this->seedInteractions($invitation);
        $this->seedVisits($invitation);
    }

    private function seedMedia(Invitation $invitation): void
    {
        $images = app(ImageService::class);

        if ($invitation->thumbnail === null) {
            $thumbnail = $this->gradientUpload(1200, 1200, [143, 208, 255], [255, 255, 255], 'demo-thumbnail.jpg');
            $base = $images->store($thumbnail, "invitations/{$invitation->id}");

            $invitation->forceFill(['thumbnail' => $base])->save();
        }

        if ($invitation->cover_photo === null) {
            $cover = $this->gradientUpload(1600, 900, [111, 195, 255], [214, 246, 230], 'demo-cover.jpg');
            $base = $images->store($cover, "invitations/{$invitation->id}");

            $invitation->forceFill(['cover_photo' => $base])->save();
        }

        $ogPath = "og/{$invitation->slug}.jpg";

        if ($invitation->thumbnail !== null && ! is_file(Storage::disk('public')->path($ogPath))) {
            $path = $images->generateOg($invitation->thumbnail, $ogPath);

            if ($path !== null) {
                $invitation->forceFill(['og_image' => $path])->save();
            }
        }

        if ($invitation->galleries()->count() === 0 && $invitation->thumbnail !== null) {
            $captions = ['Momen lamaran', 'Pre-wedding di tepi pantai', 'Kebersamaan keluarga'];
            $palettes = [
                [[143, 208, 255], [255, 255, 255]],
                [[255, 205, 160], [120, 190, 240]],
                [[190, 240, 210], [110, 180, 250]],
            ];

            foreach ($captions as $index => $caption) {
                $upload = $this->gradientUpload(1200, 800, $palettes[$index][0], $palettes[$index][1], "demo-gallery-{$index}.jpg");
                $base = $images->store($upload, "invitations/{$invitation->id}/gallery");

                $invitation->galleries()->create([
                    'path' => $base,
                    'caption' => $caption,
                    'sort_order' => $index,
                ]);
            }
        }
    }

    private function seedEvents(Invitation $invitation): void
    {
        if ($invitation->events()->count() > 0) {
            return;
        }

        $akadStart = now()->addWeeks(3)->setTime(9, 0);

        $invitation->events()->create([
            'type' => InvitationEventType::Akad->value,
            'starts_at' => $akadStart,
            'ends_at' => $akadStart->copy()->addHours(2),
            'location' => 'Masjid Al-Ikhlas, Jl. Melati No. 10, Bandung',
            'maps_url' => 'https://maps.google.com/?q=Masjid+Al-Ikhlas+Bandung',
        ]);

        $resepsiStart = now()->addWeeks(3)->setTime(13, 0);

        $invitation->events()->create([
            'type' => InvitationEventType::Resepsi->value,
            'starts_at' => $resepsiStart,
            'ends_at' => $resepsiStart->copy()->addHours(4),
            'location' => 'Gedung Serbaguna Melati, Jl. Melati No. 20, Bandung',
            'maps_url' => 'https://maps.google.com/?q=Gedung+Serbaguna+Melati+Bandung',
        ]);
    }

    private function seedStories(Invitation $invitation): void
    {
        if ($invitation->loveStories()->count() > 0) {
            return;
        }

        $invitation->loveStories()->create([
            'title' => 'Pertama Bertemu',
            'story' => 'Kami pertama kali bertemu di acara kampus saat menjadi panitia. Satu proyek bersama ternyata berlanjut sampai sekarang.',
            'happened_at' => '2021-09-12',
            'sort_order' => 0,
        ]);

        $invitation->loveStories()->create([
            'title' => 'Hari Lamaran',
            'story' => 'Dengan doa restu kedua keluarga, Raka melamar Nadia di hadapan orang-orang terdekat.',
            'happened_at' => '2026-01-18',
            'sort_order' => 1,
        ]);
    }

    private function seedWallets(Invitation $invitation): void
    {
        if ($invitation->digitalWallets()->count() > 0) {
            return;
        }

        $invitation->digitalWallets()->create([
            'provider' => 'BCA',
            'account_number' => '1234567890',
            'account_name' => 'Raka Pratama',
            'sort_order' => 0,
        ]);

        $invitation->digitalWallets()->create([
            'provider' => 'GoPay',
            'account_number' => '081200000001',
            'account_name' => 'Nadia Putri',
            'sort_order' => 1,
        ]);
    }

    private function seedInteractions(Invitation $invitation): void
    {
        if ($invitation->guests()->count() > 0) {
            return;
        }

        $guests = [
            ['name' => 'Budi Santoso', 'phone' => '081200000002', 'group_name' => 'Teman', 'notes' => 'Sahabat kampus'],
            ['name' => 'Siti Aminah', 'phone' => '081200000003', 'group_name' => 'Keluarga', 'notes' => null],
            ['name' => 'Andi Wijaya', 'phone' => '081200000004', 'group_name' => 'Kantor', 'notes' => null],
            ['name' => 'Rina Kartika', 'phone' => '081200000005', 'group_name' => 'Teman', 'notes' => 'Titip ucapan'],
        ];

        $createdGuests = [];

        foreach ($guests as $index => $data) {
            $guest = new Guest([
                'name' => $data['name'],
                'phone' => $data['phone'],
                'group_name' => $data['group_name'],
                'notes' => $data['notes'],
            ]);

            $guest->forceFill([
                'invitation_id' => $invitation->id,
                'token' => Str::random(40),
                'wa_sent_at' => $index < 2 ? now()->subDay() : null,
            ])->save();

            $createdGuests[] = $guest;
        }

        if ($invitation->rsvps()->count() === 0) {
            Rsvp::factory()->create([
                'invitation_id' => $invitation->id,
                'guest_id' => $createdGuests[0]->id,
                'name' => $createdGuests[0]->name,
                'phone' => $createdGuests[0]->phone,
                'attendance' => AttendanceStatus::Attending,
                'guest_count' => 2,
            ]);

            Rsvp::factory()->create([
                'invitation_id' => $invitation->id,
                'guest_id' => $createdGuests[1]->id,
                'name' => $createdGuests[1]->name,
                'phone' => $createdGuests[1]->phone,
                'attendance' => AttendanceStatus::Maybe,
                'guest_count' => 1,
            ]);

            Rsvp::factory()->create([
                'invitation_id' => $invitation->id,
                'guest_id' => null,
                'name' => 'Tamu Umum',
                'phone' => '081200000099',
                'attendance' => AttendanceStatus::NotAttending,
                'guest_count' => 1,
            ]);
        }

        if ($invitation->wishes()->count() === 0) {
            Wish::factory()->create([
                'invitation_id' => $invitation->id,
                'guest_id' => $createdGuests[0]->id,
                'name' => $createdGuests[0]->name,
                'message' => 'Selamat menempuh hidup baru, semoga sakinah mawaddah warahmah.',
                'status' => WishStatus::Visible,
            ]);

            Wish::factory()->create([
                'invitation_id' => $invitation->id,
                'guest_id' => null,
                'name' => 'Dimas',
                'message' => 'Barakallahu lakuma wa baraka alaikuma. Sampai jumpa di hari H!',
                'status' => WishStatus::Visible,
            ]);

            Wish::factory()->create([
                'invitation_id' => $invitation->id,
                'guest_id' => $createdGuests[2]->id,
                'name' => $createdGuests[2]->name,
                'message' => 'Semoga lancar sampai hari H.',
                'status' => WishStatus::Pending,
            ]);
        }
    }

    private function seedVisits(Invitation $invitation): void
    {
        if ($invitation->visits()->count() > 0) {
            return;
        }

        $rows = [];

        for ($i = 1; $i <= 5; $i++) {
            $rows[] = [
                'invitation_id' => $invitation->id,
                'visitor_hash' => hash('sha256', "demo-visitor-{$i}"),
                'visited_on' => now()->toDateString(),
                'created_at' => now()->subHours(6 - $i),
            ];
        }

        DB::table('invitation_visits')->insert($rows);
        $invitation->forceFill(['visitor_count' => 5])->save();
    }

    /**
     * Build a simple vertical gradient JPEG as an UploadedFile for demo seeding.
     *
     * @param  array{0: int, 1: int, 2: int}  $from
     * @param  array{0: int, 1: int, 2: int}  $to
     */
    private function gradientUpload(int $width, int $height, array $from, array $to, string $name): UploadedFile
    {
        $image = imagecreatetruecolor($width, $height);

        for ($y = 0; $y < $height; $y++) {
            $ratio = $height > 1 ? $y / ($height - 1) : 0;
            $red = (int) round($from[0] + ($to[0] - $from[0]) * $ratio);
            $green = (int) round($from[1] + ($to[1] - $from[1]) * $ratio);
            $blue = (int) round($from[2] + ($to[2] - $from[2]) * $ratio);
            $color = imagecolorallocate($image, $red, $green, $blue);
            imageline($image, 0, $y, $width, $y, $color);
        }

        $path = tempnam(sys_get_temp_dir(), 'aero-demo-');

        if ($path === false) {
            throw new RuntimeException('Tidak dapat membuat berkas gambar demo sementara.');
        }

        imagejpeg($image, $path, 88);
        imagedestroy($image);

        return new UploadedFile($path, $name, 'image/jpeg', null, true);
    }
}
