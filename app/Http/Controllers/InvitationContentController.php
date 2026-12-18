<?php

namespace App\Http\Controllers;

use App\Concerns\LogsActivity;
use App\Enums\InvitationEventType;
use App\Models\Invitation;
use App\Models\InvitationGallery;
use App\Models\Template;
use App\Services\ImageService;
use App\Services\InvitationService;
use App\Support\InvitationCache;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InvitationContentController extends Controller
{
    use LogsActivity;

    public function __construct(
        private readonly ImageService $imageService,
        private readonly InvitationService $invitationService,
    ) {}

    public function edit(Invitation $invitation): View
    {
        $this->authorize('update', $invitation);

        $invitation->load(['events', 'galleries', 'loveStories', 'digitalWallets', 'template', 'user']);

        return view('invitations.edit', [
            'invitation' => $invitation,
            'templates' => Template::query()->active()->with('catalog')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Invitation $invitation): RedirectResponse
    {
        $this->authorize('update', $invitation);

        $validated = $request->validate([
            'template_id' => ['required', 'integer', Rule::exists('templates', 'id')->where('is_active', true)->whereNull('deleted_at')],
            'groom_name' => ['required', 'string', 'max:100'],
            'groom_nickname' => ['required', 'string', 'max:50'],
            'groom_parents' => ['required', 'string', 'max:150'],
            'bride_name' => ['required', 'string', 'max:100'],
            'bride_nickname' => ['required', 'string', 'max:50'],
            'bride_parents' => ['required', 'string', 'max:150'],
            'music_url' => [
                'nullable',
                'url',
                'max:255',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if (preg_match('/^https?:\/\/(www\.|m\.)?(youtube\.com|youtu\.be)\//i', (string) $value) !== 1) {
                        $fail('URL musik harus berupa tautan YouTube.');
                    }
                },
            ],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'cover_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $thumbnail = $invitation->thumbnail;

        if ($request->hasFile('thumbnail')) {
            $old = $invitation->thumbnail;
            $thumbnail = $this->imageService->store($request->file('thumbnail'), "invitations/{$invitation->id}");
            if ($old !== null) {
                $this->imageService->delete($old);
            }
        }

        $coverPhoto = $invitation->cover_photo;

        if ($request->hasFile('cover_photo')) {
            $old = $invitation->cover_photo;
            $coverPhoto = $this->imageService->store($request->file('cover_photo'), "invitations/{$invitation->id}");
            if ($old !== null) {
                $this->imageService->delete($old);
            }
        }

        $invitation->update([
            'template_id' => (int) $validated['template_id'],
            'groom_name' => $validated['groom_name'],
            'groom_nickname' => $validated['groom_nickname'],
            'groom_parents' => $validated['groom_parents'],
            'bride_name' => $validated['bride_name'],
            'bride_nickname' => $validated['bride_nickname'],
            'bride_parents' => $validated['bride_parents'],
            'music_url' => $validated['music_url'] ?? null,
            'thumbnail' => $thumbnail,
            'cover_photo' => $coverPhoto,
        ]);

        if ($request->hasFile('thumbnail') && $invitation->published_at !== null) {
            $this->invitationService->refreshOgImage($invitation);
        }

        InvitationCache::forget($invitation->slug);

        $this->logActivity('invitation.updated', $invitation, "Memperbarui data undangan {$invitation->slug}.");

        return redirect()->route('invitations.edit', $invitation)->with('status', 'Data undangan disimpan.');
    }

    public function updateEvents(Request $request, Invitation $invitation): RedirectResponse
    {
        $this->authorize('update', $invitation);

        $deadline = now()->addMonths(4)->toDateTimeString();

        $rules = [];

        foreach (InvitationEventType::cases() as $type) {
            $rules["events.{$type->value}.starts_at"] = ['required', 'date', 'before_or_equal:'.$deadline];
            $rules["events.{$type->value}.ends_at"] = ['nullable', 'date'];
            $rules["events.{$type->value}.location"] = ['required', 'string', 'max:255'];
            $rules["events.{$type->value}.maps_url"] = ['nullable', 'url', 'max:2048'];
        }

        $rules['events'] = ['required', 'array'];

        $validated = $request->validate($rules, [
            'events.*.starts_at.before_or_equal' => 'Tanggal acara tidak boleh lebih dari 4 bulan dari sekarang.',
        ]);

        DB::transaction(function () use ($invitation, $validated): void {
            $invitation->events()->delete();

            foreach (InvitationEventType::cases() as $type) {
                $event = $validated['events'][$type->value];

                $invitation->events()->create([
                    'type' => $type->value,
                    'starts_at' => $event['starts_at'],
                    'ends_at' => $event['ends_at'] ?? null,
                    'location' => $event['location'],
                    'maps_url' => $event['maps_url'] ?? null,
                ]);
            }
        });

        InvitationCache::forget($invitation->slug);

        $this->logActivity('invitation.events_updated', $invitation, "Memperbarui acara undangan {$invitation->slug}.");

        return back()->with('status', 'Acara berhasil disimpan.');
    }

    public function updateStories(Request $request, Invitation $invitation): RedirectResponse
    {
        $this->authorize('update', $invitation);

        $validated = $request->validate([
            'stories' => ['present', 'array', 'max:20'],
            'stories.*.title' => ['nullable', 'string', 'max:150'],
            'stories.*.story' => ['nullable', 'string', 'max:2000'],
            'stories.*.happened_at' => ['nullable', 'date'],
        ]);

        $rows = collect($validated['stories'] ?? [])
            ->filter(fn (array $story): bool => filled($story['title'] ?? null) && filled($story['story'] ?? null))
            ->values();

        DB::transaction(function () use ($invitation, $rows): void {
            $invitation->loveStories()->delete();

            foreach ($rows as $index => $story) {
                $invitation->loveStories()->create([
                    'title' => $story['title'],
                    'story' => $story['story'],
                    'happened_at' => $story['happened_at'] ?? null,
                    'sort_order' => $index,
                ]);
            }
        });

        InvitationCache::forget($invitation->slug);

        $this->logActivity('invitation.stories_updated', $invitation, "Memperbarui cerita cinta undangan {$invitation->slug}.");

        return back()->with('status', 'Cerita cinta berhasil disimpan.');
    }

    public function updateWallets(Request $request, Invitation $invitation): RedirectResponse
    {
        $this->authorize('update', $invitation);

        $validated = $request->validate([
            'wallets' => ['present', 'array', 'max:10'],
            'wallets.*.provider' => ['nullable', 'string', 'max:50'],
            'wallets.*.account_number' => ['nullable', 'string', 'max:50'],
            'wallets.*.account_name' => ['nullable', 'string', 'max:100'],
        ]);

        $rows = collect($validated['wallets'] ?? [])
            ->filter(fn (array $wallet): bool => filled($wallet['provider'] ?? null)
                && filled($wallet['account_number'] ?? null)
                && filled($wallet['account_name'] ?? null))
            ->values();

        DB::transaction(function () use ($invitation, $rows): void {
            $invitation->digitalWallets()->delete();

            foreach ($rows as $index => $wallet) {
                $invitation->digitalWallets()->create([
                    'provider' => $wallet['provider'],
                    'account_number' => $wallet['account_number'],
                    'account_name' => $wallet['account_name'],
                    'sort_order' => $index,
                ]);
            }
        });

        InvitationCache::forget($invitation->slug);

        $this->logActivity('invitation.wallets_updated', $invitation, "Memperbarui dompet digital undangan {$invitation->slug}.");

        return back()->with('status', 'Dompet digital berhasil disimpan.');
    }

    public function storeGallery(Request $request, Invitation $invitation): RedirectResponse
    {
        $this->authorize('update', $invitation);

        $validated = $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'caption' => ['nullable', 'string', 'max:150'],
        ]);

        if ($invitation->galleries()->count() >= 10) {
            return back()->with('error', 'Galeri maksimal 10 foto.');
        }

        $base = $this->imageService->store($request->file('photo'), "invitations/{$invitation->id}/gallery");

        $invitation->galleries()->create([
            'path' => $base,
            'caption' => $validated['caption'] ?? null,
            'sort_order' => ((int) $invitation->galleries()->max('sort_order')) + 1,
        ]);

        InvitationCache::forget($invitation->slug);

        $this->logActivity('invitation.gallery_added', $invitation, "Menambah foto galeri undangan {$invitation->slug}.");

        return back()->with('status', 'Foto galeri ditambahkan.');
    }

    public function destroyGallery(Invitation $invitation, InvitationGallery $gallery): RedirectResponse
    {
        $this->authorize('update', $invitation);

        if ($gallery->invitation_id !== $invitation->id) {
            abort(404);
        }

        $this->imageService->delete($gallery->path);
        $gallery->delete();

        InvitationCache::forget($invitation->slug);

        $this->logActivity('invitation.gallery_removed', $invitation, "Menghapus foto galeri undangan {$invitation->slug}.");

        return back()->with('status', 'Foto galeri dihapus.');
    }
}
