@extends('layouts.app')

@section('title', 'Detail Undangan')
@section('window_title', 'Detail Undangan — '.$invitation->coupleLabel())
@section('window_icon', 'invitation')

@php
    $statusTone = match ($invitation->status) {
        \App\Enums\InvitationStatus::Active => 'lime',
        \App\Enums\InvitationStatus::Expired => 'red',
        default => 'sky',
    };
@endphp

@section('content')
    <h1>Undangan {{ $invitation->coupleLabel() }}</h1>

    <div class="detail-meta">
        <div class="detail-meta-item">
            <div class="detail-meta-label">Slug permanen</div>
            <div class="detail-meta-value"><code>{{ $invitation->slug }}</code></div>
        </div>
        <div class="detail-meta-item">
            <div class="detail-meta-label">Customer</div>
            <div class="detail-meta-value">{{ $invitation->user->name }}<br><small>{{ $invitation->user->email }}</small></div>
        </div>
        <div class="detail-meta-item">
            <div class="detail-meta-label">Template</div>
            <div class="detail-meta-value">{{ $invitation->template?->name }}</div>
        </div>
        <div class="detail-meta-item">
            <div class="detail-meta-label">Status</div>
            <div class="detail-meta-value"><x-badge :tone="$statusTone">{{ $invitation->status->label() }}</x-badge></div>
        </div>
        <div class="detail-meta-item">
            <div class="detail-meta-label">Diterbitkan</div>
            <div class="detail-meta-value">{{ $invitation->published_at?->format('d-m-Y H:i') ?? 'belum' }}</div>
        </div>
        <div class="detail-meta-item">
            <div class="detail-meta-label">Kedaluwarsa</div>
            <div class="detail-meta-value">{{ $invitation->expires_at?->format('d-m-Y H:i') }}</div>
        </div>
        <div class="detail-meta-item">
            <div class="detail-meta-label">Kunjungan</div>
            <div class="detail-meta-value">{{ $invitation->visitor_count }}</div>
        </div>
        <div class="detail-meta-item">
            <div class="detail-meta-label">Tamu / RSVP / Ucapan</div>
            <div class="detail-meta-value">{{ $invitation->guests->count() }} / {{ $invitation->rsvps->count() }} / {{ $invitation->wishes->count() }}</div>
        </div>
    </div>

    <div class="dash-actions">
        <a href="{{ route('invitations.edit', $invitation) }}" class="btn btn-aero btn-sm">
            <x-icon name="pencil" class="h-4 w-4" /> Ubah data undangan
        </a>
        <a href="{{ route('guests.index', $invitation) }}" class="btn btn-lime btn-sm">
            <x-icon name="guests" class="h-4 w-4" /> Kelola tamu
        </a>
        <a href="{{ route('invitations.wishes.index', $invitation) }}" class="btn btn-sun btn-sm">
            <x-icon name="wishes" class="h-4 w-4" /> Moderasi ucapan
        </a>
        <a href="{{ route('invitations.recap', $invitation) }}" class="btn btn-win btn-sm">
            <x-icon name="recap" class="h-4 w-4" /> Rekap &amp; ekspor
        </a>
    </div>

    <section class="aero-panel">
        <h2>Link</h2>
        <div class="link-box">
            <a href="{{ $invitationUrl }}" style="overflow-wrap:anywhere">{{ $invitationUrl }}</a>
            <button type="button" class="btn btn-win btn-sm" data-copy="{{ $invitationUrl }}">
                <x-icon name="copy" class="h-4 w-4" /> <span data-copy-label>Salin link</span>
            </button>
        </div>
        @if ($manageUrl)
            <div class="link-box">
                <span>Kelola tamu (tanpa login, berlaku sampai {{ $invitation->manage_token_expires_at?->format('d-m-Y H:i') }}):</span>
                <a href="{{ $manageUrl }}" style="overflow-wrap:anywhere">{{ $manageUrl }}</a>
                <button type="button" class="btn btn-win btn-sm" data-copy="{{ $manageUrl }}">
                    <x-icon name="copy" class="h-4 w-4" /> <span data-copy-label>Salin link</span>
                </button>
            </div>
        @endif
    </section>

    <section class="aero-panel">
        <h2>Perpanjang masa tayang</h2>
        <p>Perpanjangan manual tidak memotong kuota customer.</p>
        <form method="POST" action="{{ route('admin.invitations.extend', $invitation) }}">
            @csrf
            <div class="form-grid">
                <div>
                    <label for="expires_at">Kedaluwarsa baru</label>
                    <input id="expires_at" name="expires_at" type="datetime-local" value="{{ old('expires_at', $invitation->expires_at?->format('Y-m-d\TH:i')) }}" required>
                </div>
            </div>
            <button type="submit" class="btn btn-lime">Perpanjang</button>
        </form>
    </section>

    <h2>Acara</h2>
    @if ($invitation->events->isEmpty())
        <p>Belum ada acara.</p>
    @else
        <ul>
            @foreach ($invitation->events as $event)
                <li>{{ $event->type->label() }}: {{ $event->starts_at->format('d-m-Y H:i') }} di {{ $event->location }}</li>
            @endforeach
        </ul>
    @endif

    <section class="aero-panel">
        <h2>Hapus undangan</h2>
        <p>Undangan dihapus dengan soft delete; data tamu tetap tersimpan.</p>
        <form method="POST" action="{{ route('admin.invitations.destroy', $invitation) }}">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-red">Hapus undangan</button>
        </form>
    </section>

    <p><a href="{{ route('admin.invitations.index') }}" class="btn btn-win btn-sm">Kembali</a></p>
@endsection
