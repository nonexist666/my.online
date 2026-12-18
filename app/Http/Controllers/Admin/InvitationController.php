<?php

namespace App\Http\Controllers\Admin;

use App\Concerns\LogsActivity;
use App\Enums\InvitationStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\Template;
use App\Models\User;
use App\Services\InvitationService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InvitationController extends Controller
{
    use LogsActivity;

    public function __construct(private readonly InvitationService $invitationService) {}

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::enum(InvitationStatus::class)],
        ]);

        $search = trim((string) ($filters['search'] ?? ''));
        $status = $filters['status'] ?? null;

        $invitations = Invitation::query()
            ->with(['user', 'template'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('slug', 'like', "%{$search}%")
                        ->orWhere('groom_name', 'like', "%{$search}%")
                        ->orWhere('bride_name', 'like', "%{$search}%")
                        ->orWhereHas('user', function (Builder $query) use ($search): void {
                            $query->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            })
            ->when($status !== null, fn (Builder $query) => $query->where('status', InvitationStatus::from($status)))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.invitations.index', [
            'invitations' => $invitations,
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        return view('admin.invitations.create', [
            'customers' => User::query()
                ->where('role', UserRole::Customer)
                ->orderBy('name')
                ->get(['id', 'name', 'email', 'quota']),
            'templates' => Template::query()->active()->with('catalog')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', Rule::exists('users', 'id')
                ->where('role', UserRole::Customer->value)
                ->where('is_active', true)
                ->whereNull('deleted_at')],
            'template_id' => ['required', 'integer', Rule::exists('templates', 'id')->where('is_active', true)->whereNull('deleted_at')],
            'groom_name' => ['required', 'string', 'max:100'],
            'groom_nickname' => ['required', 'string', 'max:50'],
            'groom_parents' => ['required', 'string', 'max:150'],
            'bride_name' => ['required', 'string', 'max:100'],
            'bride_nickname' => ['required', 'string', 'max:50'],
            'bride_parents' => ['required', 'string', 'max:150'],
        ]);

        /** @var User $customer */
        $customer = User::query()->findOrFail($validated['user_id']);

        $invitation = $this->invitationService->createByAdmin($customer, $validated);

        $this->logActivity(
            'invitation.created_by_admin',
            $invitation,
            "Membuat undangan {$invitation->slug} untuk {$customer->email} tanpa memotong kuota.",
        );

        return redirect()
            ->route('admin.invitations.show', $invitation)
            ->with('status', 'Undangan berhasil dibuat untuk customer. Bagikan tautan undangan dan tautan kelola tamu.');
    }

    public function show(Invitation $invitation): View
    {
        $invitation->load([
            'user',
            'template',
            'events',
            'galleries',
            'loveStories',
            'digitalWallets',
            'guests',
            'wishes',
            'rsvps',
        ]);

        return view('admin.invitations.show', [
            'invitation' => $invitation,
            'manageUrl' => $invitation->manage_token !== null && Route::has('guests.manage')
                ? route('guests.manage', $invitation->manage_token)
                : null,
            'invitationUrl' => route('invitations.public', $invitation->slug),
        ]);
    }

    public function extend(Request $request, Invitation $invitation): RedirectResponse
    {
        $this->authorize('extend', $invitation);

        $minimum = $invitation->expires_at !== null && $invitation->expires_at->isFuture()
            ? $invitation->expires_at
            : now();

        $validated = $request->validate([
            'expires_at' => [
                'required',
                'date',
                'after:'.$minimum->toDateTimeString(),
                'before_or_equal:'.now()->addYear()->toDateTimeString(),
            ],
        ], [
            'expires_at.after' => 'Tanggal perpanjangan harus setelah masa tayang saat ini.',
            'expires_at.before_or_equal' => 'Perpanjangan maksimal 1 tahun dari sekarang.',
        ]);

        $wasExpired = $invitation->isExpired();

        $invitation->forceFill([
            'expires_at' => Carbon::parse($validated['expires_at']),
            'status' => $wasExpired && $invitation->published_at !== null
                ? InvitationStatus::Active
                : $invitation->status,
        ])->save();

        $this->logActivity(
            'invitation.extended',
            $invitation,
            "Memperpanjang masa tayang {$invitation->slug} sampai {$invitation->expires_at->format('d-m-Y H:i')} tanpa memotong kuota.",
        );

        return back()->with('status', 'Masa tayang undangan diperpanjang.');
    }

    public function destroy(Invitation $invitation): RedirectResponse
    {
        $this->authorize('delete', $invitation);

        $slug = $invitation->slug;
        $invitation->delete();

        $this->logActivity('invitation.deleted', null, "Menghapus undangan {$slug} (soft delete).");

        return redirect()->route('admin.invitations.index')->with('status', 'Undangan berhasil dihapus. Data tamu tetap tersimpan.');
    }
}
