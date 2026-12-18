<?php

namespace App\Http\Controllers\Customer;

use App\Concerns\LogsActivity;
use App\Enums\InvitationEventType;
use App\Enums\InvitationStatus;
use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\Template;
use App\Services\InvitationService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InvitationController extends Controller
{
    use LogsActivity;

    public function __construct(private readonly InvitationService $invitationService) {}

    public function index(Request $request): View
    {
        return view('customer.invitations.index', [
            'invitations' => $request->user()->invitations()->with('template')->latest('id')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('customer.invitations.create', [
            'templates' => $this->activeTemplates(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Invitation::class);

        $validated = $request->validate([
            'template_id' => ['required', 'integer', Rule::exists('templates', 'id')->where('is_active', true)->whereNull('deleted_at')],
            'groom_name' => ['required', 'string', 'max:100'],
            'groom_nickname' => ['required', 'string', 'max:50'],
            'groom_parents' => ['required', 'string', 'max:150'],
            'bride_name' => ['required', 'string', 'max:100'],
            'bride_nickname' => ['required', 'string', 'max:50'],
            'bride_parents' => ['required', 'string', 'max:150'],
        ]);

        $invitation = $this->invitationService->createForCustomer($request->user(), $validated, $request->user());

        $this->logActivity('invitation.created', $invitation, "Membuat undangan {$invitation->slug}.");

        return redirect()
            ->route('invitations.edit', $invitation)
            ->with('status', 'Undangan dibuat dan kuota berkurang 1. Lengkapi data lalu terbitkan.');
    }

    public function show(Invitation $invitation): View
    {
        $this->authorize('view', $invitation);

        $invitation->load(['template', 'events', 'galleries', 'loveStories', 'digitalWallets']);

        return view('customer.invitations.show', [
            'invitation' => $invitation,
            'previewUrl' => URL::temporarySignedRoute('invitations.preview', now()->addDay(), ['invitation' => $invitation->id]),
            'publicUrl' => route('invitations.public', $invitation->slug),
        ]);
    }

    public function publish(Request $request, Invitation $invitation): RedirectResponse
    {
        $this->authorize('update', $invitation);

        if ($invitation->status === InvitationStatus::Expired || $invitation->isExpired()) {
            return back()->with('error', 'Undangan sudah kedaluwarsa. Hubungi admin untuk memperpanjang masa tayang.');
        }

        $missing = $this->missingRequirements($invitation);

        if ($missing !== []) {
            return back()->with('error', 'Belum bisa diterbitkan. Lengkapi: '.implode(', ', $missing).'.');
        }

        $this->invitationService->publish($invitation);

        $this->logActivity('invitation.published', $invitation, "Menerbitkan undangan {$invitation->slug}.");

        return back()->with('status', 'Undangan berhasil diterbitkan.');
    }

    /**
     * @return list<string>
     */
    private function missingRequirements(Invitation $invitation): array
    {
        $missing = [];

        if ($invitation->thumbnail === null) {
            $missing[] = 'foto thumbnail';
        }

        if (! $invitation->events()->where('type', InvitationEventType::Akad)->exists()) {
            $missing[] = 'acara akad';
        }

        if (! $invitation->events()->where('type', InvitationEventType::Resepsi)->exists()) {
            $missing[] = 'acara resepsi';
        }

        return $missing;
    }

    /**
     * @return Collection<int, Template>
     */
    private function activeTemplates(): Collection
    {
        return Template::query()
            ->active()
            ->whereHas('catalog', fn ($query) => $query->where('is_active', true))
            ->with('catalog')
            ->orderBy('name')
            ->get();
    }
}
