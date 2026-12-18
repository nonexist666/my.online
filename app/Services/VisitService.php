<?php

namespace App\Services;

use App\Models\Invitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VisitService
{
    /**
     * Record a visit once per day per visitor hash and increment the invitation counter.
     *
     * @return int the visitor number (updated visit counter)
     */
    public function record(Request $request, Invitation $invitation): int
    {
        $hash = $this->visitorHash($request);
        $today = now()->toDateString();

        $inserted = DB::table('invitation_visits')->insertOrIgnore([
            'invitation_id' => $invitation->id,
            'visitor_hash' => $hash,
            'visited_on' => $today,
            'created_at' => now(),
        ]);

        if ($inserted > 0) {
            Invitation::query()->whereKey($invitation->id)->increment('visitor_count');
        }

        $visitorCount = (int) Invitation::query()->whereKey($invitation->id)->value('visitor_count');

        $invitation->forceFill([
            'visitor_count' => $visitorCount,
        ])->syncOriginalAttribute('visitor_count');

        return $visitorCount;
    }

    public function visitorHash(Request $request): string
    {
        $ip = (string) $request->ip();
        $agent = (string) $request->userAgent();

        return hash('sha256', $ip.'|'.$agent);
    }
}
