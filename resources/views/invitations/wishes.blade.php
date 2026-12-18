@extends('layouts.app')

@section('title', 'Moderasi Ucapan')
@section('window_title', 'Moderasi Ucapan — '.$invitation->coupleLabel())
@section('window_icon', 'wishes')

@php
    $backUrl = auth()->user()->isAdmin()
        ? route('admin.invitations.show', $invitation)
        : route('customer.invitations.show', $invitation);
    $statusTabs = [
        '' => ['label' => 'Semua', 'count' => $counts['all']],
        'pending' => ['label' => 'Menunggu', 'count' => $counts['pending']],
        'visible' => ['label' => 'Tampil', 'count' => $counts['visible']],
        'hidden' => ['label' => 'Disembunyikan', 'count' => $counts['hidden']],
    ];
@endphp

@section('content')
    <h1>Moderasi Ucapan {{ $invitation->coupleLabel() }}</h1>

    <div class="dash-actions">
        <a href="{{ $backUrl }}" class="btn btn-win btn-sm">
            <x-icon name="external" class="h-4 w-4" />
            Kembali ke undangan
        </a>
        <a href="{{ route('guests.index', $invitation) }}" class="btn btn-lime btn-sm">
            <x-icon name="guests" class="h-4 w-4" />
            Kelola tamu
        </a>
    </div>

    <div class="status-tabs" aria-label="Saring status ucapan">
        @foreach ($statusTabs as $value => $tab)
            <a
                href="{{ route('invitations.wishes.index', array_filter(['invitation' => $invitation, 'status' => $value], fn ($item) => $item !== '')) }}"
                class="status-tab {{ $status === $value ? 'is-active' : '' }}"
                @if ($status === $value) aria-current="page" @endif
            >
                {{ $tab['label'] }}
                <x-badge tone="{{ $status === $value ? 'ink' : 'sky' }}">{{ $tab['count'] }}</x-badge>
            </a>
        @endforeach
    </div>

    <form method="GET" action="{{ route('invitations.wishes.index', $invitation) }}" class="filter-form">
        <div>
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">Semua</option>
                @foreach (\App\Enums\WishStatus::cases() as $statusOption)
                    <option value="{{ $statusOption->value }}" @selected($status === $statusOption->value)>{{ $statusOption->label() }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-actions">
            <button type="submit" class="btn btn-aero">Saring</button>
        </div>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th scope="col">Nama</th>
                    <th scope="col">Ucapan</th>
                    <th scope="col">Status</th>
                    <th scope="col">Waktu</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($wishes as $wish)
                    @php
                        $wishTone = match ($wish->status->value) {
                            'visible' => 'lime',
                            'hidden' => 'red',
                            default => 'sun',
                        };
                    @endphp
                    <tr>
                        <td>
                            <strong>{{ $wish->name }}</strong>
                            @if ($wish->guest_id)
                                <br><small>Tamu terundang</small>
                            @else
                                <br><small>Tamu umum</small>
                            @endif
                        </td>
                        <td style="min-width:14rem">{{ $wish->message }}</td>
                        <td><x-badge :tone="$wishTone">{{ $wish->status->label() }}</x-badge></td>
                        <td>{{ $wish->created_at?->format('d-m-Y H:i') }}</td>
                        <td>
                            <div class="guest-actions">
                                @if ($wish->status->value !== 'visible')
                                    <form method="POST" action="{{ route('invitations.wishes.approve', [$invitation, $wish]) }}" style="display:inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-lime btn-sm">Tampilkan</button>
                                    </form>
                                @endif
                                @if ($wish->status->value !== 'hidden')
                                    <form method="POST" action="{{ route('invitations.wishes.hide', [$invitation, $wish]) }}" style="display:inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-win btn-sm">Sembunyikan</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center">Belum ada ucapan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $wishes->links() }}
@endsection
