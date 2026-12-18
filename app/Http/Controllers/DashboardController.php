<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        return view('dashboard', [
            'user' => $user,
            'invitations' => $user->invitations()
                ->with('template')
                ->withCount(['guests', 'rsvps', 'wishes'])
                ->latest()
                ->limit(6)
                ->get(),
            'latestInvitation' => $user->invitations()->latest()->first(),
        ]);
    }
}
