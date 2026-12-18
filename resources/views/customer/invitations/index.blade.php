@extends('layouts.app')

@section('title', 'Undangan Saya')
@section('window_title', 'Undangan Saya')
@section('window_icon', 'invitation')

@section('content')
    <h1>Undangan Saya</h1>

    <div class="dash-top">
        <div class="visitor-box">
            <span class="visitor-box-label">Kuota tersisa</span>
            <strong class="visitor-box-value">{{ auth()->user()->quota }}</strong>
            <a href="{{ route('customer.quota.index') }}" class="visitor-box-link">Ajukan kuota &rarr;</a>
        </div>
        <div class="dash-actions">
            <a href="{{ route('customer.invitations.create') }}" class="btn btn-lime">
                <x-icon name="plus" class="h-4 w-4" />
                Buat undangan baru
            </a>
        </div>
    </div>

    @if ($invitations->isEmpty())
        <x-empty icon="invitation" title="Belum ada undangan.">
            <a href="{{ route('customer.invitations.create') }}">Buat undangan baru</a>
        </x-empty>
    @else
        <div class="invite-cards">
            @foreach ($invitations as $invitation)
                @php
                    $statusTone = match ($invitation->status) {
                        \App\Enums\InvitationStatus::Active => 'lime',
                        \App\Enums\InvitationStatus::Expired => 'red',
                        default => 'sky',
                    };
                    $thumbUrl = \App\Support\Media::url($invitation->thumbnail, 400);
                @endphp
                <article class="invite-card">
                    <div class="invite-card-thumb">
                        @if ($thumbUrl)
                            <img src="{{ $thumbUrl }}" alt="Thumbnail {{ $invitation->coupleLabel() }}" loading="lazy">
                        @else
                            <x-icon name="invitation" class="h-10 w-10" />
                        @endif
                    </div>
                    <div class="invite-card-body">
                        <h3 class="invite-card-title">{{ $invitation->coupleLabel() }}</h3>
                        <p class="invite-card-meta">Slug: {{ $invitation->slug }}</p>
                        <p class="invite-card-meta">Template: {{ $invitation->template?->name }}</p>
                        <p class="invite-card-meta">Kedaluwarsa: {{ $invitation->expires_at?->format('d-m-Y H:i') }}</p>
                        <div class="invite-card-foot">
                            <x-badge :tone="$statusTone">{{ $invitation->status->label() }}</x-badge>
                            <span class="guest-actions">
                                <a href="{{ route('customer.invitations.show', $invitation) }}" class="btn btn-aero btn-sm">Detail</a>
                                <a href="{{ route('invitations.edit', $invitation) }}" class="btn btn-win btn-sm">Ubah</a>
                            </span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif

    {{ $invitations->links() }}
@endsection
