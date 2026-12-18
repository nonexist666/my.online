@extends('layouts.app')

@section('title', 'Kelola Pengguna')
@section('window_title', 'Kelola Pengguna')
@section('window_icon', 'user')

@section('content')
    <h1>Pengguna</h1>

    <form method="GET" action="{{ route('admin.users.index') }}" class="filter-form">
        <div>
            <label for="search">Cari nama, email, atau nomor WA</label>
            <input id="search" name="search" type="text" value="{{ $search }}" autocomplete="off">
        </div>
        <div class="filter-actions">
            <button type="submit" class="btn btn-aero">
                <x-icon name="search" class="h-4 w-4" />
                Cari
            </button>
        </div>
    </form>

    @if ($users->isEmpty())
        <x-empty icon="user" title="Belum ada pengguna." />
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Nama</th>
                        <th scope="col">Email</th>
                        <th scope="col">WA</th>
                        <th scope="col">Peran</th>
                        <th scope="col">Kuota</th>
                        <th scope="col">Status</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td><strong>{{ $user->name }}</strong></td>
                            <td style="overflow-wrap:anywhere">{{ $user->email }}</td>
                            <td>{{ $user->phone ?? '—' }}</td>
                            <td><x-badge tone="{{ $user->isAdmin() ? 'sun' : 'sky' }}">{{ $user->role->label() }}</x-badge></td>
                            <td>{{ $user->quota }}</td>
                            <td>
                                <x-badge tone="{{ $user->is_active ? 'lime' : 'red' }}">
                                    {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                                </x-badge>
                            </td>
                            <td>
                                @if (! $user->isAdmin() && ! $user->is(auth()->user()))
                                    <form method="POST" action="{{ route('admin.users.toggle-active', $user) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm {{ $user->is_active ? 'btn-red' : 'btn-lime' }}">
                                            {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                @else
                                    <span aria-label="Tidak ada aksi">&mdash;</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $users->links() }}
    @endif
@endsection
