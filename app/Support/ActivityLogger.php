<?php

namespace App\Support;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class ActivityLogger
{
    public function log(string $action, ?Model $subject = null, ?string $description = null, ?User $actor = null): ActivityLog
    {
        $request = request();

        return ActivityLog::create([
            'user_id' => $actor?->id ?? $request->user()?->id,
            'action' => $action,
            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),
            'description' => $description,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);
    }
}
