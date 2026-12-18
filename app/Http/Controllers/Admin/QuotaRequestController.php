<?php

namespace App\Http\Controllers\Admin;

use App\Concerns\LogsActivity;
use App\Enums\QuotaRequestStatus;
use App\Http\Controllers\Controller;
use App\Models\QuotaRequest;
use App\Services\QuotaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class QuotaRequestController extends Controller
{
    use LogsActivity;

    public function __construct(private readonly QuotaService $quotaService) {}

    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');

        $requests = QuotaRequest::query()
            ->with('user')
            ->when(
                QuotaRequestStatus::tryFrom($status) !== null,
                fn ($query) => $query->where('status', QuotaRequestStatus::from($status)),
            )
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.quota-requests.index', [
            'requests' => $requests,
            'status' => $status,
        ]);
    }

    public function approve(Request $request, QuotaRequest $quotaRequest): RedirectResponse
    {
        if ($quotaRequest->status !== QuotaRequestStatus::Pending) {
            return back()->with('error', 'Permintaan ini sudah diproses.');
        }

        $admin = $request->user();

        DB::transaction(function () use ($quotaRequest, $admin): void {
            $this->quotaService->topUp(
                $quotaRequest->user,
                $quotaRequest->quantity,
                $admin,
                "Permintaan kuota #{$quotaRequest->id} disetujui.",
            );

            $quotaRequest->forceFill([
                'status' => QuotaRequestStatus::Approved,
                'handled_by' => $admin->id,
                'handled_at' => now(),
            ])->save();
        });

        $this->logActivity(
            'quota.request_approved',
            $quotaRequest,
            "Menyetujui permintaan #{$quotaRequest->id} ({$quotaRequest->quantity} kuota) untuk {$quotaRequest->user->email}.",
        );

        return back()->with('status', 'Permintaan kuota disetujui dan kuota customer ditambahkan.');
    }

    public function reject(Request $request, QuotaRequest $quotaRequest): RedirectResponse
    {
        if ($quotaRequest->status !== QuotaRequestStatus::Pending) {
            return back()->with('error', 'Permintaan ini sudah diproses.');
        }

        $quotaRequest->forceFill([
            'status' => QuotaRequestStatus::Rejected,
            'handled_by' => $request->user()->id,
            'handled_at' => now(),
        ])->save();

        $this->logActivity('quota.request_rejected', $quotaRequest, "Menolak permintaan #{$quotaRequest->id}.");

        return back()->with('status', 'Permintaan kuota ditolak.');
    }
}
