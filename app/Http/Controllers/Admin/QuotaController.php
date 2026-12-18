<?php

namespace App\Http\Controllers\Admin;

use App\Concerns\LogsActivity;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\QuotaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuotaController extends Controller
{
    use LogsActivity;

    public function __construct(private readonly QuotaService $quotaService) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $customers = User::query()
            ->where('role', UserRole::Customer)
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.quotas.index', [
            'customers' => $customers,
            'search' => $search,
        ]);
    }

    public function show(User $user): View
    {
        abort_unless($user->role === UserRole::Customer, 404);

        return view('admin.quotas.show', [
            'customer' => $user,
            'histories' => $user->quotaHistories()->with('actor')->latest('id')->paginate(15),
        ]);
    }

    public function topUp(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->role === UserRole::Customer, 404);

        $validated = $request->validate([
            'amount' => ['required', 'integer', 'min:1', 'max:100'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $this->quotaService->topUp($user, (int) $validated['amount'], $request->user(), $validated['note'] ?? null);

        $this->logActivity('quota.topup', $user, "Menambah {$validated['amount']} kuota untuk {$user->email}.");

        return back()->with('status', "Kuota {$user->name} ditambah {$validated['amount']}.");
    }

    public function adjust(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->role === UserRole::Customer, 404);

        $validated = $request->validate([
            'quota' => ['required', 'integer', 'min:0', 'max:1000'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $this->quotaService->adjust($user, (int) $validated['quota'], $request->user(), $validated['note'] ?? null);

        $this->logActivity('quota.adjusted', $user, "Mengoreksi kuota {$user->email} menjadi {$validated['quota']}.");

        return back()->with('status', "Kuota {$user->name} disetel ke {$validated['quota']}.");
    }
}
