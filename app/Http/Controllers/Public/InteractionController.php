<?php

namespace App\Http\Controllers\Public;

use App\Enums\AttendanceStatus;
use App\Enums\InvitationStatus;
use App\Enums\WishStatus;
use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\Invitation;
use App\Support\MathCaptcha;
use App\Support\PhoneNumber;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;

class InteractionController extends Controller
{
    public function storeRsvp(Request $request, string $slug): RedirectResponse
    {
        $invitation = $this->resolveInvitation($slug);

        if ($invitation->isExpired()) {
            return back()->with('error', 'Undangan sudah berakhir.');
        }

        $guest = $this->resolveGuest($request, $invitation);

        $validated = $request->validate([
            'guest_token' => ['nullable', 'string', 'max:40'],
            'name' => [$guest !== null ? 'nullable' : 'required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:32'],
            'attendance' => ['required', Rule::enum(AttendanceStatus::class)],
            'guest_count' => ['nullable', 'integer', 'min:1', 'max:10'],
            'website' => [$this->honeypotRule()],
            'captcha_answer' => $this->captchaRules($invitation),
        ], $this->messages());

        if (! $this->reserveSubmission('rsvp', $invitation, $request)) {
            return back()->withInput()->with('error', 'Terlalu cepat. Coba lagi sebentar lagi.');
        }

        if ($guest !== null && $guest->rsvp()->exists()) {
            return back()->withInput()->with('error', 'Anda sudah mengirim konfirmasi kehadiran.');
        }

        $attendance = AttendanceStatus::from($validated['attendance']);
        $guestCount = $attendance === AttendanceStatus::Attending
            ? (int) ($validated['guest_count'] ?? 1)
            : 1;

        $invitation->rsvps()->create([
            'guest_id' => $guest?->id,
            'name' => $guest !== null ? $guest->name : trim($validated['name']),
            'phone' => $guest !== null
                ? $guest->phone
                : PhoneNumber::normalize($validated['phone'] ?? null),
            'attendance' => $attendance,
            'guest_count' => $guestCount,
            'ip' => $request->ip(),
        ]);

        MathCaptcha::forget($invitation->id);

        return back()->with('status', 'Konfirmasi kehadiran terkirim. Terima kasih.');
    }

    public function storeWish(Request $request, string $slug): RedirectResponse
    {
        $invitation = $this->resolveInvitation($slug);

        if ($invitation->isExpired()) {
            return back()->with('error', 'Undangan sudah berakhir.');
        }

        $guest = $this->resolveGuest($request, $invitation);

        $validated = $request->validate([
            'guest_token' => ['nullable', 'string', 'max:40'],
            'name' => [$guest !== null ? 'nullable' : 'required', 'string', 'max:100'],
            'message' => ['required', 'string', 'min:2', 'max:500'],
            'website' => [$this->honeypotRule()],
            'captcha_answer' => $this->captchaRules($invitation),
        ], $this->messages());

        if (! $this->reserveSubmission('wish', $invitation, $request)) {
            return back()->withInput()->with('error', 'Terlalu cepat. Coba lagi sebentar lagi.');
        }

        if ($guest !== null && $guest->wish()->exists()) {
            return back()->withInput()->with('error', 'Anda sudah mengirim ucapan.');
        }

        $wish = $invitation->wishes()->create([
            'guest_id' => $guest?->id,
            'name' => $guest !== null ? $guest->name : trim($validated['name']),
            'message' => trim($validated['message']),
            'ip' => $request->ip(),
        ]);

        $wish->forceFill(['status' => WishStatus::Pending])->save();
        MathCaptcha::forget($invitation->id);

        return back()->with('status', 'Ucapan terkirim dan menunggu moderasi pemilik undangan.');
    }

    private function resolveInvitation(string $slug): Invitation
    {
        $invitation = Invitation::query()->where('slug', $slug)->first();

        if ($invitation === null || $invitation->status === InvitationStatus::Draft) {
            abort(404);
        }

        return $invitation;
    }

    private function resolveGuest(Request $request, Invitation $invitation): ?Guest
    {
        $token = $request->input('guest_token');

        if (! is_string($token) || $token === '') {
            return null;
        }

        return $invitation->guests()->where('token', $token)->first();
    }

    private function honeypotRule(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            if (filled($value)) {
                $fail('Formulir terdeteksi sebagai spam.');
            }
        };
    }

    /**
     * @return list<mixed>
     */
    private function captchaRules(Invitation $invitation): array
    {
        return [
            'required',
            function (string $attribute, mixed $value, Closure $fail) use ($invitation): void {
                if (! MathCaptcha::verify($invitation->id, $value)) {
                    $fail('Jawaban captcha salah.');
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    private function messages(): array
    {
        return [
            'captcha_answer.required' => 'Jawaban captcha wajib diisi.',
            'message.min' => 'Ucapan minimal 2 karakter.',
        ];
    }

    private function reserveSubmission(string $type, Invitation $invitation, Request $request): bool
    {
        $key = "{$type}:{$invitation->id}:".($request->ip() ?? 'unknown');

        return Cache::add($key, true, now()->addSeconds(60));
    }
}
