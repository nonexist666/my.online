<?php

namespace App\Http\Controllers\Customer;

use App\Concerns\LogsActivity;
use App\Enums\QuotaRequestStatus;
use App\Http\Controllers\Controller;
use App\Models\QuotaRequest;
use App\Models\Setting;
use App\Support\WhatsApp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuotaController extends Controller
{
    use LogsActivity;

    public function index(Request $request): View
    {
        $user = $request->user();

        $quotaRequests = $user->quotaRequests()
            ->latest('id')
            ->paginate(10);

        $whatsappNumber = Setting::adminWhatsapp();

        $latestPending = $user->quotaRequests()
            ->where('status', QuotaRequestStatus::Pending)
            ->latest('id')
            ->first();

        $whatsappLink = $latestPending !== null
            ? WhatsApp::link($whatsappNumber, $this->requestMessage($latestPending))
            : null;

        return view('customer.quota.index', [
            'user' => $user,
            'quotaRequests' => $quotaRequests,
            'whatsappNumber' => $whatsappNumber,
            'whatsappLink' => $whatsappLink,
            'hasPendingRequest' => $latestPending !== null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:50'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $user = $request->user();

        $hasPending = $user->quotaRequests()
            ->where('status', QuotaRequestStatus::Pending)
            ->exists();

        if ($hasPending) {
            return back()->with('error', 'Masih ada permintaan kuota yang menunggu diproses admin.');
        }

        /** @var QuotaRequest $quotaRequest */
        $quotaRequest = $user->quotaRequests()->create([
            'quantity' => (int) $validated['quantity'],
            'note' => $validated['note'] ?? null,
        ]);

        $this->logActivity('quota.requested', $quotaRequest, "Mengajukan {$quotaRequest->quantity} kuota.");

        return redirect()
            ->route('customer.quota.index')
            ->with('status', "Permintaan kuota #{$quotaRequest->id} tercatat. Klik tombol WhatsApp untuk menghubungi admin.");
    }

    private function requestMessage(QuotaRequest $quotaRequest): string
    {
        $user = $quotaRequest->user;

        return "Halo Admin, saya {$user->name} ({$user->email}). "
            ."Saya mengajukan pembelian {$quotaRequest->quantity} kuota undangan. "
            ."ID Permintaan: #{$quotaRequest->id}.";
    }
}
