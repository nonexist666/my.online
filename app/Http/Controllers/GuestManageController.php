<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Invitation;
use App\Services\GuestService;
use App\Support\PhoneNumber;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GuestManageController extends Controller
{
    public function __construct(private readonly GuestService $guestService) {}

    public function show(string $token): View
    {
        $invitation = $this->resolveInvitation($token);

        return view('guests.manage', [
            'invitation' => $invitation,
            'token' => $token,
            'guests' => $invitation->guests()->with('rsvp')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, string $token): RedirectResponse
    {
        $invitation = $this->resolveInvitation($token);
        $validated = $this->validateGuest($request);

        $guest = $this->guestService->create($invitation, $validated);

        return redirect()
            ->route('guests.manage', $token)
            ->with('status', "Tamu {$guest->name} ditambahkan.");
    }

    public function update(Request $request, string $token, Guest $guest): RedirectResponse
    {
        $invitation = $this->resolveInvitation($token);
        $this->assertGuestBelongsTo($invitation, $guest);

        $validated = $this->validateGuest($request);
        $guest = $this->guestService->update($guest, $validated);

        return redirect()
            ->route('guests.manage', $token)
            ->with('status', "Tamu {$guest->name} diperbarui.");
    }

    public function destroy(string $token, Guest $guest): RedirectResponse
    {
        $invitation = $this->resolveInvitation($token);
        $this->assertGuestBelongsTo($invitation, $guest);

        $name = $guest->name;
        $this->guestService->delete($guest);

        return redirect()
            ->route('guests.manage', $token)
            ->with('status', "Tamu {$name} dihapus.");
    }

    public function whatsapp(string $token, Guest $guest): RedirectResponse
    {
        $invitation = $this->resolveInvitation($token);
        $this->assertGuestBelongsTo($invitation, $guest);

        $url = $this->guestService->whatsappUrl($invitation, $guest);

        if ($url === null) {
            return redirect()->route('guests.manage', $token)->with('error', 'Nomor WhatsApp tamu belum valid.');
        }

        $this->guestService->markWhatsappSent($guest);

        return redirect()->away($url);
    }

    private function resolveInvitation(string $token): Invitation
    {
        return Invitation::query()
            ->where('manage_token', $token)
            ->whereNotNull('manage_token_expires_at')
            ->where('manage_token_expires_at', '>', now())
            ->firstOrFail();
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
