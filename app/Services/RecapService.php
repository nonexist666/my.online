<?php

namespace App\Services;

use App\Enums\AttendanceStatus;
use App\Enums\WishStatus;
use App\Models\Invitation;
use App\Models\Rsvp;
use App\Models\Wish;
use Illuminate\Database\Eloquent\Collection;

class RecapService
{
    /**
     * Build the recap data for an invitation (RSVP, wishes, and summary counts).
     *
     * @return array{invitation: Invitation, rsvps: Collection<int, Rsvp>, wishes: Collection<int, Wish>, summary: array<string, int>}
     */
    public function build(Invitation $invitation): array
    {
        $rsvps = $invitation->rsvps()
            ->with(['guest' => fn ($query) => $query->withTrashed()])
            ->latest('id')
            ->get();

        $wishes = $invitation->wishes()
            ->with(['guest' => fn ($query) => $query->withTrashed()])
            ->latest('id')
            ->get();

        $attending = $rsvps->where('attendance', AttendanceStatus::Attending);
        $maybe = $rsvps->where('attendance', AttendanceStatus::Maybe);
        $notAttending = $rsvps->where('attendance', AttendanceStatus::NotAttending);

        $attendingGuests = (int) $attending->sum('guest_count');
        $maybeGuests = (int) $maybe->sum('guest_count');

        return [
            'invitation' => $invitation,
            'rsvps' => $rsvps,
            'wishes' => $wishes,
            'summary' => [
                'attending' => $attending->count(),
                'attending_guests' => $attendingGuests,
                'not_attending' => $notAttending->count(),
                'maybe' => $maybe->count(),
                'maybe_guests' => $maybeGuests,
                'total_rsvps' => $rsvps->count(),
                'total_guests' => $attendingGuests + $maybeGuests,
                'general_rsvps' => $rsvps->whereNull('guest_id')->count(),
                'wishes_total' => $wishes->count(),
                'wishes_visible' => $wishes->where('status', WishStatus::Visible)->count(),
                'wishes_pending' => $wishes->where('status', WishStatus::Pending)->count(),
                'wishes_hidden' => $wishes->where('status', WishStatus::Hidden)->count(),
                'visitor_count' => $invitation->visitor_count,
            ],
        ];
    }
}
