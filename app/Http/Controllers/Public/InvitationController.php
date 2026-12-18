<?php

namespace App\Http\Controllers\Public;

use App\Enums\InvitationStatus;
use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\Invitation;
use App\Services\VisitService;
use App\Support\InvitationCache;
use App\Support\MathCaptcha;
use App\Support\TemplateConfig;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class InvitationController extends Controller
{
    public function __construct(private readonly VisitService $visitService) {}

    public function show(Request $request, string $slug): View|Response
    {
        /** @var array{invitation: Invitation, config: array<string, mixed>, wishes: Collection<int, Model>}|null $data */
        $data = InvitationCache::remember($slug, function () use ($slug): ?array {
            /** @var Invitation|null $invitation */
            $invitation = Invitation::query()
                ->where('slug', $slug)
                ->with(['template.catalog', 'events', 'galleries', 'loveStories', 'digitalWallets'])
                ->first();

            if ($invitation === null) {
                return null;
            }

            return [
                'invitation' => $invitation,
                'config' => $invitation->template?->config ?? TemplateConfig::defaults(),
                'wishes' => $invitation->wishes()->visible()->latest('id')->limit(50)->get(),
            ];
        });

        if ($data === null) {
            abort(404);
        }

        $invitation = $data['invitation'];

        if ($invitation->status === InvitationStatus::Draft) {
            abort(404);
        }

        if ($invitation->isExpired()) {
            return response()->view('invitations.expired', ['invitation' => $invitation]);
        }

        $visitorNumber = $this->visitService->record($request, $invitation);

        return view('invitations.public', [
            ...$data,
            'guest' => $this->resolveGuest($request, $invitation),
            'captchaQuestion' => MathCaptcha::ensure($invitation->id),
            'visitorNumber' => $visitorNumber,
            'visitorCount' => $invitation->visitor_count,
            'isPreview' => false,
        ]);
    }

    public function preview(Request $request, Invitation $invitation): View
    {
        $invitation->load(['template.catalog', 'events', 'galleries', 'loveStories', 'digitalWallets']);

        return view('invitations.public', [
            'invitation' => $invitation,
            'config' => $invitation->template?->config ?? TemplateConfig::defaults(),
            'wishes' => $invitation->wishes()->visible()->latest('id')->limit(50)->get(),
            'guest' => $this->resolveGuest($request, $invitation),
            'captchaQuestion' => MathCaptcha::ensure($invitation->id),
            'visitorNumber' => null,
            'visitorCount' => $invitation->visitor_count,
            'isPreview' => true,
        ]);
    }

    private function resolveGuest(Request $request, Invitation $invitation): ?Guest
    {
        $token = $request->query('g');

        if (! is_string($token) || $token === '') {
            return null;
        }

        return $invitation->guests()->where('token', $token)->first();
    }
}
