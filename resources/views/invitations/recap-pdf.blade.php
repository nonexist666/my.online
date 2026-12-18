<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap Undangan {{ $invitation->coupleLabel() }}</title>
    <style>
        @page { margin: 28px 30px; }
        body { font-family: "DejaVu Sans", sans-serif; font-size: 11px; color: #16324f; }
        .header { background-color: #5cc8ff; border: 1px solid #0b0d12; border-radius: 6px; padding: 10px 12px; margin-bottom: 12px; }
        .header h1 { font-size: 18px; margin: 0 0 3px; color: #0b0d12; }
        .header p { margin: 0; color: #0b2a4e; font-size: 10px; }
        h2 { font-size: 13px; margin: 16px 0 6px; padding-bottom: 3px; border-bottom: 2px solid #0b0d12; }
        p { margin: 0 0 6px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th, td { border: 1px solid #8fb3d1; padding: 4px 6px; text-align: left; vertical-align: top; }
        thead th { background-color: #bfe9ff; color: #0b2a4e; }
        tbody th { background-color: #eaf7ff; width: 34%; }
        tr:nth-child(even) td { background-color: #f5fbff; }
        .general { font-weight: bold; }
        .summary td { background-color: #ffffff; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Rekap Undangan {{ $invitation->coupleLabel() }}</h1>
        <p>Slug: {{ $invitation->slug }} &middot; Diekspor: {{ now()->format('d-m-Y H:i') }}</p>
    </div>

    <h2>Ringkasan</h2>
    <table class="summary">
        <tbody>
            <tr><th>Hadir</th><td>{{ $summary['attending'] }} tamu ({{ $summary['attending_guests'] }} jiwa)</td></tr>
            <tr><th>Tidak hadir</th><td>{{ $summary['not_attending'] }}</td></tr>
            <tr><th>Ragu</th><td>{{ $summary['maybe'] }} tamu ({{ $summary['maybe_guests'] }} jiwa)</td></tr>
            <tr><th>Total RSVP</th><td>{{ $summary['total_rsvps'] }} ({{ $summary['general_rsvps'] }} dari tamu umum)</td></tr>
            <tr><th>Total jiwa (hadir + ragu)</th><td>{{ $summary['total_guests'] }}</td></tr>
            <tr><th>Ucapan</th><td>{{ $summary['wishes_total'] }} total, {{ $summary['wishes_visible'] }} tampil, {{ $summary['wishes_pending'] }} menunggu, {{ $summary['wishes_hidden'] }} disembunyikan</td></tr>
            <tr><th>Total kunjungan</th><td>{{ $summary['visitor_count'] }}</td></tr>
        </tbody>
    </table>

    <h2>Konfirmasi Kehadiran</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Asal</th>
                <th>Kehadiran</th>
                <th>Jumlah Orang</th>
                <th>Telepon</th>
                <th>Waktu</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rsvps as $index => $rsvp)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $rsvp->name }}</td>
                    <td class="{{ $rsvp->isGeneral() ? 'general' : '' }}">{{ $rsvp->originLabel() }}</td>
                    <td>{{ $rsvp->attendance->label() }}</td>
                    <td>{{ $rsvp->guest_count }}</td>
                    <td>{{ $rsvp->phone ?? '-' }}</td>
                    <td>{{ $rsvp->created_at?->format('d-m-Y H:i') }}</td>
                </tr>
            @empty
                <tr><td colspan="7">Belum ada konfirmasi kehadiran.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2>Ucapan</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Asal</th>
                <th>Ucapan</th>
                <th>Status</th>
                <th>Waktu</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($wishes as $index => $wish)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $wish->name }}</td>
                    <td class="{{ $wish->isGeneral() ? 'general' : '' }}">{{ $wish->originLabel() }}</td>
                    <td>{{ $wish->message }}</td>
                    <td>{{ $wish->status->label() }}</td>
                    <td>{{ $wish->created_at?->format('d-m-Y H:i') }}</td>
                </tr>
            @empty
                <tr><td colspan="6">Belum ada ucapan.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
