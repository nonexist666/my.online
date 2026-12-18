<?php

namespace App\Http\Controllers;

use App\Concerns\LogsActivity;
use App\Models\Guest;
use App\Models\Invitation;
use App\Services\GuestService;
use App\Support\PhoneNumber;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class GuestController extends Controller
{
    use LogsActivity;

    public function __construct(private readonly GuestService $guestService) {}

    public function index(Request $request, Invitation $invitation): View
    {
        $this->authorize('viewAny', [Guest::class, $invitation]);

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'group' => ['nullable', 'string', 'max:100'],
        ]);

        $search = trim((string) ($filters['search'] ?? ''));
        $group = trim((string) ($filters['group'] ?? ''));

        $guests = $invitation->guests()
            ->with(['rsvp', 'wish'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('group_name', 'like', "%{$search}%");
                });
            })
            ->when($group !== '', fn (Builder $query) => $query->where('group_name', $group))
            ->orderBy('name')
            ->paginate(25)
            ->withQueryString();

        $groups = $invitation->guests()
            ->whereNotNull('group_name')
            ->distinct()
            ->orderBy('group_name')
            ->pluck('group_name');

        return view('guests.index', [
            'invitation' => $invitation,
            'guests' => $guests,
            'groups' => $groups,
            'search' => $search,
            'group' => $group,
            'totalGuests' => $invitation->guests()->count(),
            'waSentCount' => $invitation->guests()->whereNotNull('wa_sent_at')->count(),
        ]);
    }

    public function store(Request $request, Invitation $invitation): RedirectResponse
    {
        $this->authorize('create', [Guest::class, $invitation]);

        $validated = $this->validateGuest($request);

        $guest = $this->guestService->create($invitation, $validated);

        $this->logActivity('guest.created', $guest, "Menambah tamu {$guest->name} pada undangan {$invitation->slug}.");

        return back()->with('status', "Tamu {$guest->name} ditambahkan.");
    }

    public function update(Request $request, Invitation $invitation, Guest $guest): RedirectResponse
    {
        $this->assertGuestBelongsTo($invitation, $guest);
        $this->authorize('update', $guest);

        $validated = $this->validateGuest($request);
        $guest = $this->guestService->update($guest, $validated);

        $this->logActivity('guest.updated', $guest, "Memperbarui tamu {$guest->name} pada undangan {$invitation->slug}.");

        return back()->with('status', "Tamu {$guest->name} diperbarui.");
    }

    public function destroy(Request $request, Invitation $invitation, Guest $guest): RedirectResponse
    {
        $this->assertGuestBelongsTo($invitation, $guest);
        $this->authorize('delete', $guest);

        $name = $guest->name;
        $this->guestService->delete($guest);

        $this->logActivity('guest.deleted', null, "Menghapus tamu {$name} pada undangan {$invitation->slug}.");

        return back()->with('status', "Tamu {$name} dihapus.");
    }

    public function sampleCsv(Invitation $invitation): Response
    {
        $this->authorize('viewAny', [Guest::class, $invitation]);

        return response($this->guestService->sampleCsv(), 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="contoh-tamu.csv"',
        ]);
    }

    public function import(Request $request, Invitation $invitation): RedirectResponse
    {
        $this->authorize('create', [Guest::class, $invitation]);

        $request->validate([
            'file' => ['required', 'file', 'max:2048', 'extensions:csv,txt,xlsx'],
        ], [
            'file.extensions' => 'Format file harus CSV atau XLSX.',
        ]);

        $file = $request->file('file');
        $extension = strtolower($file->getClientOriginalExtension());
        $result = $this->guestService->import($invitation, $file->getRealPath(), $extension);

        if ($result['imported'] === 0 && $result['errors'] !== [] && $result['skipped'] === 0) {
            throw ValidationException::withMessages(['file' => $result['errors'][0]]);
        }

        $this->logActivity(
            'guest.imported',
            $invitation,
            "Impor tamu {$invitation->slug}: {$result['imported']} berhasil, {$result['skipped']} dilewati.",
        );

        $message = "{$result['imported']} tamu berhasil diimpor, {$result['skipped']} baris dilewati.";

        if ($result['errors'] !== []) {
            $message .= ' '.implode(' ', array_slice($result['errors'], 0, 5));
        }

        return back()->with('status', $message);
    }

    public function whatsapp(Invitation $invitation, Guest $guest): RedirectResponse
    {
        $this->assertGuestBelongsTo($invitation, $guest);
        $this->authorize('update', $guest);

        $url = $this->guestService->whatsappUrl($invitation, $guest);

        if ($url === null) {
            return back()->with('error', 'Nomor WhatsApp tamu belum valid.');
        }

        $this->guestService->markWhatsappSent($guest);

        $this->logActivity('guest.wa_sent', $guest, "Membuka tautan WhatsApp untuk tamu {$guest->name} pada undangan {$invitation->slug}.");

        return redirect()->away($url);
    }

    /**
     * @return array{name: string, phone?: string|null, group_name?: string|null, notes?: string|null}
     */
    private function validateGuest(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => [
                'nullable',
                'string',
                'max:32',
                function (string $attribute, mixed $value, Closure $fail): void {
                    $normalized = PhoneNumber::normalize((string) $value);

                    if ($normalized !== null && ! PhoneNumber::isValid($normalized)) {
                        $fail('Nomor WhatsApp tidak valid. Gunakan format 08xx atau 628xx.');
                    }
                },
            ],
            'group_name' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);
    }

    private function assertGuestBelongsTo(Invitation $invitation, Guest $guest): void
    {
        if ($guest->invitation_id !== $invitation->id) {
            abort(404);
        }
    }
}
