<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\QuotaRequest;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'customerCount' => User::query()->where('role', UserRole::Customer)->count(),
            'invitationCount' => Invitation::query()->count(),
            'activeInvitationCount' => Invitation::query()->active()->count(),
            'pendingQuotaRequestCount' => QuotaRequest::query()->pending()->count(),
        ]);
    }
}
