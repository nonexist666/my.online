@extends('layouts.app')

@section('title', 'Dasbor Admin')
@section('window_title', 'Dasbor Admin')
@section('window_icon', 'dashboard')

@php
    $adminMenu = [
        ['Pengguna', 'user', route('admin.users.index')],
        ['Undangan', 'invitation', route('admin.invitations.index')],
        ['Kuota', 'quota', route('admin.quotas.index')],
        ['Permintaan Kuota', 'quota', route('admin.quota-requests.index')],
        ['Katalog', 'catalog', route('admin.catalogs.index')],
        ['Template', 'template', route('admin.templates.index')],
        ['Pengaturan', 'settings', route('admin.settings.edit')],
        ['Log Aktivitas', 'logs', route('admin.activity-logs.index')],
        ['Profil', 'user', route('profile.edit')],
    ];
@endphp

@section('shortcuts')
    <a href="{{ route('admin.dashboard') }}" class="desktop-shortcut">
        <span class="desktop-shortcut-icon"><x-icon name="dashboard" class="h-9 w-9" /></span>
        Dasbor
    </a>
    <a href="{{ route('admin.users.index') }}" class="desktop-shortcut">
        <span class="desktop-shortcut-icon"><x-icon name="user" class="h-9 w-9" /></span>
        Pengguna
    </a>
    <a href="{{ route('admin.invitations.index') }}" class="desktop-shortcut">
        <span class="desktop-shortcut-icon"><x-icon name="invitation" class="h-9 w-9" /></span>
        Undangan
    </a>
    <a href="{{ route('admin.quotas.index') }}" class="desktop-shortcut">
        <span class="desktop-shortcut-icon"><x-icon name="quota" class="h-9 w-9" /></span>
        Kuota
    </a>
    <a href="{{ route('admin.catalogs.index') }}" class="desktop-shortcut">
        <span class="desktop-shortcut-icon"><x-icon name="catalog" class="h-9 w-9" /></span>
        Katalog
    </a>
    <a href="{{ route('admin.templates.index') }}" class="desktop-shortcut">
        <span class="desktop-shortcut-icon"><x-icon name="template" class="h-9 w-9" /></span>
        Template
    </a>
    <a href="{{ route('admin.settings.edit') }}" class="desktop-shortcut">
        <span class="desktop-shortcut-icon"><x-icon name="settings" class="h-9 w-9" /></span>
        Pengaturan
    </a>
@endsection

@section('content')
    <h1>Dasbor Admin</h1>
    <p>Ringkasan operasional Aerondangan.</p>

    <div class="stat-grid">
        <div class="stat-tile">
            <div class="stat-tile-label">Customer</div>
            <div class="stat-tile-value">{{ $customerCount }}</div>
        </div>
        <div class="stat-tile">
            <div class="stat-tile-label">Undangan</div>
            <div class="stat-tile-value">{{ $invitationCount }}</div>
        </div>
        <div class="stat-tile">
            <div class="stat-tile-label">Undangan tayang</div>
            <div class="stat-tile-value">{{ $activeInvitationCount }}</div>
        </div>
    </div>

    @if ($pendingQuotaRequestCount > 0)
        <div class="notice-strip" role="status">
            <x-icon name="alert" class="h-5 w-5" />
            <span>Permintaan kuota menunggu: {{ $pendingQuotaRequestCount }}</span>
            <a href="{{ route('admin.quota-requests.index') }}">Tinjau &rarr;</a>
        </div>
    @endif

    <div class="quick-grid" aria-label="Menu admin">
        @foreach ($adminMenu as [$label, $icon, $url])
            <a href="{{ $url }}" class="shortcut-tile">
                <x-icon :name="$icon" class="h-7 w-7" />
                {{ $label }}
            </a>
        @endforeach
    </div>
@endsection
