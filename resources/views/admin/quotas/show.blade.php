@extends('layouts.app')

@section('title', 'Kelola Kuota')
@section('window_title', 'Kuota — '.$customer->name)
@section('window_icon', 'quota')

@section('content')
    <h1>Kuota {{ $customer->name }}</h1>

    <div class="detail-meta">
        <div class="detail-meta-item">
            <div class="detail-meta-label">Email</div>
            <div class="detail-meta-value">{{ $customer->email }}</div>
        </div>
        <div class="detail-meta-item">
            <div class="detail-meta-label">Kuota saat ini</div>
            <div class="detail-meta-value"><strong>{{ $customer->quota }}</strong></div>
        </div>
    </div>

    <div class="guest-tools">
        <section class="aero-panel">
            <h2>Tambah kuota</h2>
            <form method="POST" action="{{ route('admin.quotas.topup', $customer) }}">
                @csrf
                <div class="form-grid">
                    <div>
                        <label for="amount">Jumlah</label>
                        <input id="amount" name="amount" type="number" min="1" max="100" value="1" required>
                    </div>
                    <div>
                        <label for="topup_note">Catatan</label>
                        <input id="topup_note" name="note" type="text" maxlength="255">
                    </div>
                </div>
                <button type="submit" class="btn btn-lime">Tambah</button>
            </form>
        </section>

        <section class="aero-panel">
            <h2>Koreksi kuota</h2>
            <form method="POST" action="{{ route('admin.quotas.adjust', $customer) }}">
                @csrf
                <div class="form-grid">
                    <div>
                        <label for="quota">Kuota baru</label>
                        <input id="quota" name="quota" type="number" min="0" max="1000" value="{{ $customer->quota }}" required>
                    </div>
                    <div>
                        <label for="adjust_note">Catatan</label>
                        <input id="adjust_note" name="note" type="text" maxlength="255">
                    </div>
                </div>
                <button type="submit" class="btn btn-aero">Simpan koreksi</button>
            </form>
        </section>
    </div>

    <h2>Riwayat kuota</h2>
    @if ($histories->isEmpty())
        <x-empty icon="recap" title="Belum ada riwayat kuota." />
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Waktu</th>
                        <th scope="col">Jenis</th>
                        <th scope="col">Perubahan</th>
                        <th scope="col">Sisa</th>
                        <th scope="col">Oleh</th>
                        <th scope="col">Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($histories as $history)
                        <tr>
                            <td style="white-space:nowrap">{{ $history->created_at?->format('d-m-Y H:i') }}</td>
                            <td>{{ $history->type->label() }}</td>
                            <td><x-badge tone="{{ $history->amount > 0 ? 'lime' : 'red' }}">{{ $history->amount > 0 ? '+' : '' }}{{ $history->amount }}</x-badge></td>
                            <td>{{ $history->balance_after }}</td>
                            <td>{{ $history->actor?->name ?? 'Sistem' }}</td>
                            <td>{{ $history->note }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $histories->links() }}
    @endif

    <p><a href="{{ route('admin.quotas.index') }}" class="btn btn-win btn-sm">Kembali</a></p>
@endsection
