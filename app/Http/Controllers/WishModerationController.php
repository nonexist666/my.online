<?php

namespace App\Http\Controllers;

use App\Concerns\LogsActivity;
use App\Enums\WishStatus;
use App\Models\Invitation;
use App\Models\Wish;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WishModerationController extends Controller
{
    use LogsActivity;

    public function index(Request $request, Invitation $invitation): View
    {
        $this->authorize('viewRecap', $invitation);

        $filters = $request->validate([
            'status' => ['nullable', Rule::enum(WishStatus::class)],
        ]);

        $status = $filters['status'] ?? null;

        $wishes = $invitation->wishes()
            ->with(['guest' => fn ($query) => $query->withTrashed()])
            ->when($status !== null, fn ($query) => $query->where('status', WishStatus::from($status)))
            ->latest('id')
            ->paginate(25)
            ->withQueryString();

        $counts = [
            'all' => $invitation->wishes()->count(),
            'pending' => $invitation->wishes()->where('status', WishStatus::Pending)->count(),
            'visible' => $invitation->wishes()->where('status', WishStatus::Visible)->count(),
            'hidden' => $invitation->wishes()->where('status', WishStatus::Hidden)->count(),
        ];

        return view('invitations.wishes', [
            'invitation' => $invitation,
            'wishes' => $wishes,
            'status' => $status,
            'counts' => $counts,
        ]);
    }

    public function approve(Request $request, Invitation $invitation, Wish $wish): RedirectResponse
    {
        $this->authorize('update', $invitation);
        $this->assertWishBelongsTo($invitation, $wish);

        $wish->forceFill(['status' => WishStatus::Visible])->save();

        $this->logActivity('wish.approved', $wish, "Menampilkan ucapan dari {$wish->name} pada undangan {$invitation->slug}.");

        return back()->with('status', 'Ucapan ditampilkan.');
    }

    public function hide(Request $request, Invitation $invitation, Wish $wish): RedirectResponse
    {
        $this->authorize('update', $invitation);
        $this->assertWishBelongsTo($invitation, $wish);

        $wish->forceFill(['status' => WishStatus::Hidden])->save();

        $this->logActivity('wish.hidden', $wish, "Menyembunyikan ucapan dari {$wish->name} pada undangan {$invitation->slug}.");

        return back()->with('status', 'Ucapan disembunyikan.');
    }

    private function assertWishBelongsTo(Invitation $invitation, Wish $wish): void
    {
        if ($wish->invitation_id !== $invitation->id) {
            abort(404);
        }
    }
}
