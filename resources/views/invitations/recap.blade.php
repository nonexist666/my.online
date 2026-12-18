@extends('layouts.app')

@section('title', 'Rekap Undangan')
@section('window_title', 'Rekap Undangan — '.$invitation->coupleLabel())
@section('window_icon', 'recap')

@section('shortcuts')
    <a href="{{ route('invitations.recap', $invitation) }}" class="desktop-shortcut">
        <span class="desktop-shortcut-icon"><x-icon name="recap" class="h-9 w-9" /></span>
        Rekap
    </a>
    <a href="{{ route('guests.index', $invitation) }}" class="desktop-shortcut">
        <span class="desktop-shortcut-icon"><x-icon name="guests" class="h-9 w-9" /></span>
        Tamu
    </a>
    <a href="{{ route('invitations.wishes.index', $invitation) }}" class="desktop-shortcut">
        <span class="desktop-shortcut-icon"><x-icon name="wishes" class="h-9 w-9" /></span>
        Ucapan
    </a>
@endsection

@section('content')
    <h1>Rekap Undangan {{ $invitation->coupleLabel() }}</h1>
    <p>Slug: <code>{{ $invitation->slug }}</code></p>

    <div class="export-bar">
        <a href="{{ route('invitations.recap.xlsx', $invitation) }}" class="btn btn-lime btn-sm">
            <x-icon name="download" class="h-4 w-4" />
            Unduh XLSX
        </a>
        <a href="{{ route('invitations.recap.pdf', $invitation) }}" class="btn btn-red btn-sm">
            <x-icon name="download" class="h-4 w-4" />
            Unduh PDF
        </a>
        <a href="{{ route('invitations.wishes.index', $invitation) }}" class="btn btn-sun btn-sm">
            <x-icon name="wishes" class="h-4 w-4" />
            Moderasi ucapan
        </a>
        <a href="{{ route('guests.index', $invitation) }}" class="btn btn-aero btn-sm">
            <x-icon name="guests" class="h-4 w-4" />
            Kelola tamu
        </a>
    </div>

    <h2>Ringkasan</h2>
    <div class="recap-stats">
        <div class="recap-stat recap-stat--lime">
            <span class="recap-stat-icon"><x-icon name="check" class="h-4 w-4" /> Kehadiran</span>
            <p class="recap-stat-line">Hadir: {{ $summary['attending'] }} tamu ({{ $summary['attending_guests'] }} jiwa)</p>
        </div>
        <div class="recap-stat">
            <span class="recap-stat-icon"><x-icon name="alert" class="h-4 w-4" /> Tidak hadir</span>
            <p class="recap-stat-line">Tidak hadir: {{ $summary['not_attending'] }}</p>
        </div>
        <div class="recap-stat recap-stat--sun">
            <span class="recap-stat-icon"><x-icon name="clock" class="h-4 w-4" /> Ragu</span>
            <p class="recap-stat-line">Ragu: {{ $summary['maybe'] }} tamu ({{ $summary['maybe_guests'] }} jiwa)</p>
        </div>
        <div class="recap-stat recap-stat--sky">
            <span class="recap-stat-icon"><x-icon name="guests" class="h-4 w-4" /> Total RSVP</span>
            <p class="recap-stat-line">Total RSVP: {{ $summary['total_rsvps'] }} ({{ $summary['general_rsvps'] }} dari tamu umum)</p>
        </div>
        <div class="recap-stat">
            <span class="recap-stat-icon"><x-icon name="heart" class="h-4 w-4" /> Jiwa</span>
            <p class="recap-stat-line">Total jiwa (hadir + ragu): {{ $summary['total_guests'] }}</p>
        </div>
        <div class="recap-stat">
            <span class="recap-stat-icon"><x-icon name="wishes" class="h-4 w-4" /> Ucapan</span>
            <p class="recap-stat-line">Ucapan: {{ $summary['wishes_total'] }} total, {{ $summary['wishes_visible'] }} tampil, {{ $summary['wishes_pending'] }} menunggu, {{ $summary['wishes_hidden'] }} disembunyikan</p>
        </div>
        <div class="recap-stat recap-stat--sky">
            <span class="recap-stat-icon"><x-icon name="globe" class="h-4 w-4" /> Kunjungan</span>
            <p class="recap-stat-line">Total kunjungan: {{ $summary['visitor_count'] }}</p>
        </div>
    </div>

    <h2>Konfirmasi Kehadiran</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th scope="col">Nama</th>
                    <th scope="col">Asal</th>
                    <th scope="col">Kehadiran</th>
                    <th scope="col">Jumlah orang</th>
                    <th scope="col">Telepon</th>
                    <th scope="col">Waktu</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rsvps as $rsvp)
                    <tr>
                        <td><strong>{{ $rsvp->name }}</strong></td>
                        <td>
                            @if ($rsvp->isGeneral())
                                <strong>Tamu Umum</strong>
                            @else
                                Tamu Undangan
                            @endif
                        </td>
                        <td><x-badge tone="{{ $rsvp->attendance->value === 'attending' ? 'lime' : ($rsvp->attendance->value === 'maybe' ? 'sun' : 'red') }}">{{ $rsvp->attendance->label() }}</x-badge></td>
                        <td>{{ $rsvp->guest_count }}</td>
                        <td>{{ $rsvp->phone ?? '—' }}</td>
                        <td>{{ $rsvp->created_at?->format('d-m-Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center">Belum ada konfirmasi kehadiran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <h2>Ucapan</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th scope="col">Nama</th>
                    <th scope="col">Asal</th>
                    <th scope="col">Ucapan</th>
                    <th scope="col">Status</th>
                    <th scope="col">Waktu</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($wishes as $wish)
                    <tr>
                        <td><strong>{{ $wish->name }}</strong></td>
                        <td>
                            @if ($wish->isGeneral())
                                <strong>Tamu Umum</strong>
                            @else
                                Tamu Undangan
                            @endif
                        </td>
                        <td style="min-width:14rem">{{ $wish->message }}</td>
                        <td><x-badge tone="{{ $wish->status->value === 'visible' ? 'lime' : ($wish->status->value === 'hidden' ? 'red' : 'sun') }}">{{ $wish->status->label() }}</x-badge></td>
                        <td>{{ $wish->created_at?->format('d-m-Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center">Belum ada ucapan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <p><a href="{{ route('invitations.preview', $invitation) }}" class="btn btn-win btn-sm">Kembali</a></p>
@endsection
