@extends('layouts.app')

@section('title', 'Kelola Tamu Undangan')
@section('window_title', 'Kelola Tamu — '.$invitation->coupleLabel())
@section('window_icon', 'guests')

@section('content')
    <h1>Kelola Tamu Undangan {{ $invitation->coupleLabel() }}</h1>

    <div class="flash flash-status" role="status">
        <x-icon name="key" class="h-5 w-5" />
        <span>Halaman ini hanya menampilkan data tamu dan tautan undangan. Tautan berlaku sampai {{ $invitation->manage_token_expires_at?->format('d-m-Y H:i') }}.</span>
    </div>

    <section class="aero-panel">
        <h2>Tambah tamu</h2>
        <form method="POST" action="{{ route('guests.manage.store', $token) }}">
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
                    <input id="group_name" name="group_name" type="text" value="{{ old('group_name') }}" maxlength="100">
                </div>
                <div>
                    <label for="notes">Catatan (opsional)</label>
                    <input id="notes" name="notes" type="text" value="{{ old('notes') }}" maxlength="1000">
                </div>
            </div>

            <button type="submit">Tambah tamu</button>
        </form>
    </section>

    <h2>Daftar tamu ({{ $guests->count() }})</h2>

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
                                <x-badge tone="lime">{{ $guest->rsvp->attendance->label() }}</x-badge>
                            @else
                                <x-badge tone="sky">Belum RSVP</x-badge>
                            @endif
                        </td>
                        <td>{{ $guest->wa_sent_at?->format('d-m-Y H:i') ?? 'Belum' }}</td>
                        <td>
                            <div class="guest-actions">
                                @if ($guest->phone)
                                    <a href="{{ route('guests.manage.whatsapp', [$token, $guest]) }}" target="_blank" rel="noopener" class="btn btn-wa btn-sm">
                                        <x-icon name="whatsapp" class="h-4 w-4" />
                                        Kirim WA
                                    </a>
                                @endif
                            </div>

                            <details>
                                <summary>Ubah</summary>
                                <form method="POST" action="{{ route('guests.manage.update', [$token, $guest]) }}">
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

                            <form method="POST" action="{{ route('guests.manage.destroy', [$token, $guest]) }}" style="display:inline">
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
@endsection
