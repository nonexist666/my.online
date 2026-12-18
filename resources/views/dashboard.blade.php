@extends('layouts.app')

@section('title', 'Dasbor')
@section('window_title', 'Dasbor — '.$user->name)
@section('window_icon', 'dashboard')

@section('shortcuts')
    <a href="{{ route('customer.dashboard') }}" class="desktop-shortcut">
        <span class="desktop-shortcut-icon"><x-icon name="dashboard" class="h-9 w-9" /></span>
        Dasbor
    </a>
    <a href="{{ route('customer.invitations.index') }}" class="desktop-shortcut">
        <span class="desktop-shortcut-icon"><x-icon name="invitation" class="h-9 w-9" /></span>
        Undangan
    </a>
    <a href="{{ route('customer.quota.index') }}" class="desktop-shortcut">
        <span class="desktop-shortcut-icon"><x-icon name="quota" class="h-9 w-9" /></span>
        Kuota
    </a>
    <a href="{{ route('profile.edit') }}" class="desktop-shortcut">
        <span class="desktop-shortcut-icon"><x-icon name="user" class="h-9 w-9" /></span>
        Profil
    </a>
@endsection

@section('content')
    <h1>Dasbor</h1>
    <p>Halo, {{ $user->name }}.</p>

    <div class="quick-grid" aria-label="Pintasan dasbor">
        <a href="{{ route('customer.invitations.index') }}" class="shortcut-tile">
            <x-icon name="invitation" class="h-7 w-7" />
            Undangan
        </a>
        <a href="{{ $latestInvitation ? route('guests.index', $latestInvitation) : route('customer.invitations.index') }}" class="shortcut-tile">
            <x-icon name="guests" class="h-7 w-7" />
            Tamu
        </a>
        <a href="{{ route('customer.quota.index') }}" class="shortcut-tile">
            <x-icon name="quota" class="h-7 w-7" />
            Kuota
        </a>
        <a href="{{ route('profile.edit') }}" class="shortcut-tile">
            <x-icon name="user" class="h-7 w-7" />
            Profil
        </a>
    </div>

    <div class="dash-top">
        <div class="visitor-box">
            <span class="visitor-box-label">Kuota tersisa</span>
            <strong class="visitor-box-value">{{ $user->quota }}</strong>
            <a href="{{ route('customer.quota.index') }}" class="visitor-box-link">Kelola kuota &rarr;</a>
        </div>

        <div class="dash-actions">
            <x-button href="{{ route('customer.invitations.create') }}" variant="lime" icon="plus">Buat undangan</x-button>
            <x-button href="{{ route('customer.invitations.index') }}" variant="win" icon="invitation">Semua undangan</x-button>
        </div>
    </div>

    <h2>Undangan terbaru</h2>

    @if ($invitations->isEmpty())
        <x-empty icon="invitation" title="Belum ada undangan.">
            Mulai buat undangan pertamamu. <a href="{{ route('customer.invitations.create') }}">Buat undangan</a>
        </x-empty>
    @else
        <div class="dash-list">
            @foreach ($invitations as $invitation)
                @php
                    $tone = match ($invitation->status) {
                        \App\Enums\InvitationStatus::Active => 'lime',
                        \App\Enums\InvitationStatus::Expired => 'red',
                        default => 'sky',
                    };
                @endphp
                <article class="dash-invite">
                    <div>
                        <h3 class="dash-invite-title">{{ $invitation->coupleLabel() }}</h3>
                        <p class="dash-invite-meta">
                            Tamu: {{ $invitation->guests_count }} &middot; RSVP: {{ $invitation->rsvps_count }} &middot; Ucapan: {{ $invitation->wishes_count }}
                        </p>
                    </div>
                    <div class="dash-invite-side">
                        <x-badge :tone="$tone">{{ $invitation->status->label() }}</x-badge>
                        <a href="{{ route('customer.invitations.show', $invitation) }}" class="btn btn-aero btn-sm">Kelola</a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
@endsection
