@extends('layouts.app')

@section('title', 'Tamu Undangan')
@section('window_title', 'Tamu Undangan — '.$invitation->coupleLabel())
@section('window_icon', 'guests')

@php
    $backUrl = auth()->user()->isAdmin()
        ? route('admin.invitations.show', $invitation)
        : route('customer.invitations.show', $invitation);
@endphp

@section('shortcuts')
    <a href="{{ $backUrl }}" class="desktop-shortcut">
        <span class="desktop-shortcut-icon"><x-icon name="invitation" class="h-9 w-9" /></span>
        Undangan
    </a>
    <a href="{{ route('invitations.wishes.index', $invitation) }}" class="desktop-shortcut">
        <span class="desktop-shortcut-icon"><x-icon name="wishes" class="h-9 w-9" /></span>
        Ucapan
    </a>
    <a href="{{ route('invitations.recap', $invitation) }}" class="desktop-shortcut">
        <span class="desktop-shortcut-icon"><x-icon name="recap" class="h-9 w-9" /></span>
        Rekap
    </a>
@endsection

@section('content')
    <h1>Tamu Undangan {{ $invitation->coupleLabel() }}</h1>

    <div class="dash-actions">
        <a href="{{ $backUrl }}" class="btn btn-win btn-sm">
            <x-icon name="external" class="h-4 w-4" />
            Kembali ke undangan
        </a>
        <a href="{{ route('invitations.wishes.index', $invitation) }}" class="btn btn-sun btn-sm">
            <x-icon name="wishes" class="h-4 w-4" />
            Moderasi ucapan
        </a>
        <a href="{{ route('invitations.recap', $invitation) }}" class="btn btn-aero btn-sm">
            <x-icon name="recap" class="h-4 w-4" />
            Rekap &amp; ekspor
        </a>
    </div>

    <div class="stat-grid">
        <div class="stat-tile">
            <div class="stat-tile-label">Total tamu</div>
            <div class="stat-tile-value">{{ $totalGuests }}</div>
        </div>
        <div class="stat-tile">
            <div class="stat-tile-label">WhatsApp terkirim</div>
            <div class="stat-tile-value">{{ $waSentCount }}</div>
        </div>
    </div>

    <div class="guest-tools">
        <section class="aero-panel">
            <h2>Tambah tamu</h2>
            <form method="POST" action="{{ route('guests.store', $invitation) }}">
                @csrf

                <div class="form-grid">
                    <div>
                        <label for="name">Nama</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required maxlength="150" autocomplete="off">
                    </div>
                    <div>
                        <label for="phone">Nomor WhatsApp (opsional)</label>
                        <input id="phone" name="phone" type="text" value="{{ old('phone') }}" maxlength="32" placeholder="08xx atau 628xx" inputmode="tel">
                    </div>
                    <div>
                        <label for="group_name">Grup (opsional)</label>
                        <input id="group_name" name="group_name" type="text" value="{{ old('group_name') }}" maxlength="100" placeholder="Keluarga, Teman, Kantor">
                    </div>
                    <div>
                        <label for="notes">Catatan (opsional)</label>
                        <input id="notes" name="notes" type="text" value="{{ old('notes') }}" maxlength="1000">
                    </div>
                </div>

                <button type="submit">Tambah tamu</button>
            </form>
        </section>

        <section class="aero-panel">
            <h2>Impor tamu</h2>
            <p>
                Unggah file CSV atau XLSX dengan baris judul berisi kolom <code>name</code>, <code>phone</code>, <code>group_name</code>, <code>notes</code>
                (bisa juga <code>nama</code>, <code>telepon</code>, <code>grup</code>, <code>catatan</code>). Maksimal 2 MB.
            </p>
            <p>
                <a href="{{ route('guests.sample-csv', $invitation) }}" class="btn btn-win btn-sm">
                    <x-icon name="download" class="h-4 w-4" />
                    Unduh contoh CSV
                </a>
            </p>
            <form method="POST" enctype="multipart/form-data" action="{{ route('guests.import', $invitation) }}">
                @csrf
                <label for="file">File tamu</label>
                <input id="file" name="file" type="file" accept=".csv,.txt,.xlsx" required>
                <button type="submit">Impor</button>
            </form>
        </section>
    </div>

    <h2>Daftar tamu</h2>
    <form method="GET" action="{{ route('guests.index', $invitation) }}" class="filter-form">
        <div>
            <label for="search">Cari nama, nomor, grup</label>
            <input id="search" name="search" type="text" value="{{ $search }}">
        </div>
        <div>
            <label for="group">Grup</label>
            <select id="group" name="group">
                <option value="">Semua</option>
                @foreach ($groups as $groupOption)
                    <option value="{{ $groupOption }}" @selected($group === $groupOption)>{{ $groupOption }}</option>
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
                    <th scope="col">WhatsApp</th>
                    <th scope="col">Grup</th>
                    <th scope="col">Link personal</th>
                    <th scope="col">Status</th>
                    <th scope="col">WA terkirim</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($guests as $guest)
                    @php($personalUrl = app(\App\Services\GuestService::class)->personalUrl($invitation, $guest))
                    <tr>
                        <td>
                            <strong>{{ $guest->name }}</strong>
                            @if ($guest->notes)
                                <br><small>{{ $guest->notes }}</small>
                            @endif
                        </td>
                        <td>{{ $guest->phone ?? '—' }}</td>
                        <td>{{ $guest->group_name ?? '—' }}</td>
                        <td style="max-width:14rem"><a href="{{ $personalUrl }}" target="_blank" rel="noopener" style="overflow-wrap:anywhere">{{ $personalUrl }}</a></td>
                        <td>
                            @if ($guest->rsvp)
                                <x-badge tone="lime">{{ $guest->rsvp->attendance->label() }} ({{ $guest->rsvp->guest_count }} orang)</x-badge>
                            @else
                                <x-badge tone="sky">Belum RSVP</x-badge>
                            @endif
                            <br>
                            @if ($guest->wish)
                                <small>Ucapan: {{ $guest->wish->status->label() }}</small>
                            @else
                                <small>Belum ada ucapan</small>
                            @endif
                        </td>
                        <td>{{ $guest->wa_sent_at?->format('d-m-Y H:i') ?? 'Belum' }}</td>
                        <td>
                            <div class="guest-actions">
                                @if ($guest->phone)
                                    <a href="{{ route('guests.whatsapp', [$invitation, $guest]) }}" target="_blank" rel="noopener" class="btn btn-wa btn-sm">
                                        <x-icon name="whatsapp" class="h-4 w-4" />
                                        Kirim WA
                                    </a>
                                @endif
                            </div>

                            <details>
                                <summary>Ubah</summary>
                                <form method="POST" action="{{ route('guests.update', [$invitation, $guest]) }}">
                                    @csrf
                                    @method('PUT')

                                    <label for="guest_name_{{ $guest->id }}">Nama</label>
                                    <input id="guest_name_{{ $guest->id }}" name="name" type="text" value="{{ $guest->name }}" required maxlength="150">

                                    <label for="guest_phone_{{ $guest->id }}">Nomor WhatsApp</label>
                                    <input id="guest_phone_{{ $guest->id }}" name="phone" type="text" value="{{ $guest->phone }}" maxlength="32">

                                    <label for="guest_group_{{ $guest->id }}">Grup</label>
                                    <input id="guest_group_{{ $guest->id }}" name="group_name" type="text" value="{{ $guest->group_name }}" maxlength="100">

                                    <label for="guest_notes_{{ $guest->id }}">Catatan</label>
                                    <input id="guest_notes_{{ $guest->id }}" name="notes" type="text" value="{{ $guest->notes }}" maxlength="1000">

                                    <button type="submit" class="btn btn-aero btn-sm">Simpan</button>
                                </form>
                            </details>

                            <form method="POST" action="{{ route('guests.destroy', [$invitation, $guest]) }}" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-red btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center">Belum ada tamu.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $guests->links() }}
@endsection
