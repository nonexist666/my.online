<?php

namespace App\Concerns;

use App\Models\ActivityLog;
use App\Models\User;
use App\Support\ActivityLogger;
use Illuminate\Database\Eloquent\Model;

trait LogsActivity
{
    protected function logActivity(string $action, ?Model $subject = null, ?string $description = null, ?User $actor = null): ActivityLog
    {
        return app(ActivityLogger::class)->log($action, $subject, $description, $actor);
    }
}
