@extends('layouts.app')

@section('title', 'Kelola Undangan')
@section('window_title', 'Kelola Undangan')
@section('window_icon', 'invitation')

@section('content')
    <h1>Undangan</h1>

    <div class="dash-actions">
        <a href="{{ route('admin.invitations.create') }}" class="btn btn-lime btn-sm">
            <x-icon name="plus" class="h-4 w-4" />
            Buat undangan untuk customer
        </a>
    </div>

    <form method="GET" action="{{ route('admin.invitations.index') }}" class="filter-form">
        <div>
            <label for="search">Cari pasangan, slug, customer</label>
            <input id="search" name="search" type="text" value="{{ $search }}" autocomplete="off">
        </div>
        <div>
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">Semua</option>
                @foreach (\App\Enums\InvitationStatus::cases() as $statusOption)
                    <option value="{{ $statusOption->value }}" @selected($status === $statusOption->value)>{{ $statusOption->label() }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-actions">
            <button type="submit" class="btn btn-aero">
                <x-icon name="search" class="h-4 w-4" />
                Saring
            </button>
        </div>
    </form>

    @if ($invitations->isEmpty())
        <x-empty icon="invitation" title="Belum ada undangan." />
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Pasangan</th>
                        <th scope="col">Slug</th>
                        <th scope="col">Customer</th>
                        <th scope="col">Template</th>
                        <th scope="col">Status</th>
                        <th scope="col">Kedaluwarsa</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($invitations as $invitation)
                        @php
                            $statusTone = match ($invitation->status) {
                                \App\Enums\InvitationStatus::Active => 'lime',
                                \App\Enums\InvitationStatus::Expired => 'red',
                                default => 'sky',
                            };
                        @endphp
                        <tr>
                            <td><strong>{{ $invitation->coupleLabel() }}</strong></td>
                            <td><code>{{ $invitation->slug }}</code></td>
                            <td>
                                {{ $invitation->user->name }}
                                <br><small style="overflow-wrap:anywhere">{{ $invitation->user->email }}</small>
                            </td>
                            <td>{{ $invitation->template?->name }}</td>
                            <td><x-badge :tone="$statusTone">{{ $invitation->status->label() }}</x-badge></td>
                            <td style="white-space:nowrap">{{ $invitation->expires_at?->format('d-m-Y H:i') }}</td>
                            <td>
                                <div class="guest-actions">
                                    <a href="{{ route('admin.invitations.show', $invitation) }}" class="btn btn-aero btn-sm">Detail</a>
                                    <a href="{{ route('invitations.edit', $invitation) }}" class="btn btn-win btn-sm">Ubah</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $invitations->links() }}
    @endif
@endsection
