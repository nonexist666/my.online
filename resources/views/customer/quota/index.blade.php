@extends('layouts.app')

@section('title', 'Kuota')
@section('window_title', 'Kuota Saya')
@section('window_icon', 'quota')

@section('content')
    <h1>Kuota Saya</h1>

    <div class="dash-top">
        <div class="visitor-box">
            <span class="visitor-box-label">Kuota tersisa</span>
            <strong class="visitor-box-value">{{ $user->quota }}</strong>
        </div>
        <div>
            <p>1 kuota = 1 undangan. Masa tayang undangan 4 bulan sejak dibuat.</p>
            @if ($hasPendingRequest && $whatsappLink)
                <p>
                    <a href="{{ $whatsappLink }}" target="_blank" rel="noopener" class="btn btn-wa btn-sm">
                        <x-icon name="whatsapp" class="h-4 w-4" />
                        Hubungi admin via WhatsApp
                    </a>
                </p>
            @elseif ($whatsappNumber)
                <p>Nomor WhatsApp admin: <strong>{{ $whatsappNumber }}</strong></p>
            @endif
        </div>
    </div>

    <section class="aero-panel">
        <h2>Ajukan permintaan kuota</h2>
        @if ($hasPendingRequest)
            <p>Permintaan kuota sedang menunggu diproses admin.</p>
        @else
            <form method="POST" action="{{ route('customer.quota-requests.store') }}">
                @csrf
                <div class="form-grid">
                    <div>
                        <label for="quantity">Jumlah kuota</label>
                        <input id="quantity" name="quantity" type="number" min="1" max="50" value="1" required>
                    </div>
                    <div>
                        <label for="note">Catatan (opsional)</label>
                        <input id="note" name="note" type="text" maxlength="255">
                    </div>
                </div>

                <button type="submit">Ajukan</button>
            </form>
        @endif
    </section>

    <h2>Riwayat permintaan</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Jumlah</th>
                    <th scope="col">Status</th>
                    <th scope="col">Waktu</th>
                    <th scope="col">Catatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($quotaRequests as $quotaRequest)
                    <tr>
                        <td>#{{ $quotaRequest->id }}</td>
                        <td>{{ $quotaRequest->quantity }}</td>
                        <td>{{ $quotaRequest->status->label() }}</td>
                        <td>{{ $quotaRequest->created_at?->format('d-m-Y H:i') }}</td>
                        <td>{{ $quotaRequest->note }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center">Belum ada permintaan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $quotaRequests->links() }}
@endsection
