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

@section('shortcuts')
    <a href="{{ route('customer.dashboard') }}" class="desktop-shortcut">
        <span class="desktop-shortcut-icon"><x-icon name="dashboard" class="h-9 w-9" /></span>
        Dasbor
    </a>
    <a href="{{ route('invitations.edit', $invitation) }}" class="desktop-shortcut">
        <span class="desktop-shortcut-icon"><x-icon name="pencil" class="h-9 w-9" /></span>
        Ubah
    </a>
    <a href="{{ route('guests.index', $invitation) }}" class="desktop-shortcut">
        <span class="desktop-shortcut-icon"><x-icon name="guests" class="h-9 w-9" /></span>
        Tamu
    </a>
    <a href="{{ route('invitations.recap', $invitation) }}" class="desktop-shortcut">
        <span class="desktop-shortcut-icon"><x-icon name="recap" class="h-9 w-9" /></span>
        Rekap
    </a>
@endsection

@section('content')
    <h1>Undangan {{ $invitation->coupleLabel() }}</h1>

    <div class="detail-meta">
        <div class="detail-meta-item">
            <div class="detail-meta-label">Slug permanen</div>
            <div class="detail-meta-value"><code>{{ $invitation->slug }}</code></div>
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
            <div class="detail-meta-label">Kedaluwarsa</div>
            <div class="detail-meta-value">{{ $invitation->expires_at?->format('d-m-Y H:i') }}</div>
        </div>
        <div class="detail-meta-item">
            <div class="detail-meta-label">Kunjungan</div>
            <div class="detail-meta-value">{{ $invitation->visitor_count }}</div>
        </div>
    </div>

    <div class="dash-actions detail-shortcuts">
        <a href="{{ route('invitations.edit', $invitation) }}" class="btn btn-aero btn-sm">
            <x-icon name="pencil" class="h-4 w-4" />
            Ubah data undangan
        </a>
        <a href="{{ route('guests.index', $invitation) }}" class="btn btn-lime btn-sm">
            <x-icon name="guests" class="h-4 w-4" />
            Kelola tamu
        </a>
        <a href="{{ route('invitations.wishes.index', $invitation) }}" class="btn btn-sun btn-sm">
            <x-icon name="wishes" class="h-4 w-4" />
            Moderasi ucapan
        </a>
        <a href="{{ route('invitations.recap', $invitation) }}" class="btn btn-win btn-sm">
            <x-icon name="recap" class="h-4 w-4" />
            Rekap &amp; ekspor
        </a>
    </div>

    @if ($invitation->status->value === 'draft')
        <section class="aero-panel">
            <h2>Terbitkan undangan</h2>
            <p>
                <a href="{{ $previewUrl }}" target="_blank" rel="noopener" class="btn btn-win btn-sm">
                    <x-icon name="eye" class="h-4 w-4" />
                    Pratinjau draf (tautan sementara)
                </a>
            </p>
            <form method="POST" action="{{ route('customer.invitations.publish', $invitation) }}">
                @csrf
                <button type="submit" class="btn btn-lime">Terbitkan undangan</button>
            </form>
        </section>
    @elseif ($invitation->isPubliclyVisible())
        <section class="aero-panel">
            <h2>Link undangan</h2>
            <div class="link-box">
                <a href="{{ $publicUrl }}">{{ $publicUrl }}</a>
                <button type="button" class="btn btn-win btn-sm" data-copy="{{ $publicUrl }}">
                    <x-icon name="copy" class="h-4 w-4" />
                    <span data-copy-label>Salin link</span>
                </button>
            </div>
            <p>
                <a href="{{ $previewUrl }}" target="_blank" rel="noopener" class="btn btn-win btn-sm">
                    <x-icon name="eye" class="h-4 w-4" />
                    Pratinjau
                </a>
            </p>
        </section>
    @else
        <div class="notice-strip" role="status">
            <x-icon name="alert" class="h-5 w-5" />
            <span>Undangan sudah kedaluwarsa. Hubungi admin untuk memperpanjang masa tayang.</span>
        </div>
    @endif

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

    <h2>Kelengkapan</h2>
    <ul class="checklist">
        <li>
            <x-icon :name="$invitation->thumbnail ? 'check' : 'alert'" class="h-4 w-4" />
            Thumbnail: {{ $invitation->thumbnail ? 'ada' : 'belum ada' }}
        </li>
        <li>
            <x-icon :name="$invitation->galleries->isNotEmpty() ? 'check' : 'alert'" class="h-4 w-4" />
            Galeri: {{ $invitation->galleries->count() }} / 10 foto
        </li>
        <li>
            <x-icon :name="$invitation->loveStories->isNotEmpty() ? 'check' : 'alert'" class="h-4 w-4" />
            Cerita cinta: {{ $invitation->loveStories->count() }}
        </li>
        <li>
            <x-icon :name="$invitation->digitalWallets->isNotEmpty() ? 'check' : 'alert'" class="h-4 w-4" />
            Dompet digital: {{ $invitation->digitalWallets->count() }}
        </li>
    </ul>
@endsection
