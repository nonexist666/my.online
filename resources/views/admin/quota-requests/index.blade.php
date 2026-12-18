@extends('layouts.app')

@section('title', 'Permintaan Kuota')
@section('window_title', 'Permintaan Kuota')
@section('window_icon', 'quota')

@php
    $currentStatus = request('status', '');
    $statusTabs = [
        '' => ['label' => 'Semua', 'url' => route('admin.quota-requests.index')],
        'pending' => ['label' => 'Menunggu', 'url' => route('admin.quota-requests.index', ['status' => 'pending'])],
        'approved' => ['label' => 'Disetujui', 'url' => route('admin.quota-requests.index', ['status' => 'approved'])],
        'rejected' => ['label' => 'Ditolak', 'url' => route('admin.quota-requests.index', ['status' => 'rejected'])],
    ];
@endphp

@section('content')
    <h1>Permintaan Kuota</h1>

    <nav class="status-tabs" aria-label="Saring status">
        @foreach ($statusTabs as $value => $tab)
            <a
                href="{{ $tab['url'] }}"
                class="status-tab {{ $currentStatus === $value ? 'is-active' : '' }}"
                @if ($currentStatus === $value) aria-current="page" @endif
            >
                {{ $tab['label'] }}
            </a>
        @endforeach
    </nav>

    @if ($requests->isEmpty())
        <x-empty icon="quota" title="Belum ada permintaan." />
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Customer</th>
                        <th scope="col">Jumlah</th>
                        <th scope="col">Catatan</th>
                        <th scope="col">Status</th>
                        <th scope="col">Waktu</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($requests as $quotaRequest)
                        @php
                            $requestTone = match ($quotaRequest->status->value) {
                                'approved' => 'lime',
                                'rejected' => 'red',
                                default => 'sun',
                            };
                        @endphp
                        <tr>
                            <td>#{{ $quotaRequest->id }}</td>
                            <td>
                                <strong>{{ $quotaRequest->user->name }}</strong>
                                <br><small style="overflow-wrap:anywhere">{{ $quotaRequest->user->email }}</small>
                            </td>
                            <td>{{ $quotaRequest->quantity }}</td>
                            <td>{{ $quotaRequest->note ?? '—' }}</td>
                            <td><x-badge :tone="$requestTone">{{ $quotaRequest->status->label() }}</x-badge></td>
                            <td style="white-space:nowrap">{{ $quotaRequest->created_at?->format('d-m-Y H:i') }}</td>
                            <td>
                                @if ($quotaRequest->status->value === 'pending')
                                    <div class="guest-actions">
                                        <form method="POST" action="{{ route('admin.quota-requests.approve', $quotaRequest) }}" style="display:inline">
                                            @csrf
                                            <button type="submit" class="btn btn-lime btn-sm">Setujui</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.quota-requests.reject', $quotaRequest) }}" style="display:inline">
                                            @csrf
                                            <button type="submit" class="btn btn-red btn-sm">Tolak</button>
                                        </form>
                                    </div>
                                @else
                                    <span aria-label="Tidak ada aksi">&mdash;</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center">Belum ada permintaan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $requests->links() }}
    @endif
@endsection
