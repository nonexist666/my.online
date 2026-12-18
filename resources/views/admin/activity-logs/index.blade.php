@extends('layouts.app')

@section('title', 'Log Aktivitas')
@section('window_title', 'Log Aktivitas')
@section('window_icon', 'logs')

@section('content')
    <h1>Log Aktivitas</h1>

    <form method="GET" action="{{ route('admin.activity-logs.index') }}" class="log-filter">
        <div>
            <label for="user_id">Pelaku</label>
            <select id="user_id" name="user_id">
                <option value="">Semua</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}" @selected(($filters['user_id'] ?? null) == $user->id)>{{ $user->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="action">Aksi</label>
            <input id="action" name="action" type="text" value="{{ $filters['action'] ?? '' }}" autocomplete="off">
        </div>
        <div>
            <label for="ip">IP</label>
            <input id="ip" name="ip" type="text" value="{{ $filters['ip'] ?? '' }}" placeholder="10.0.0.1" autocomplete="off">
        </div>
        <div>
            <label for="date_from">Dari tanggal</label>
            <input id="date_from" name="date_from" type="date" value="{{ $filters['date_from'] ?? '' }}">
        </div>
        <div>
            <label for="date_to">Sampai tanggal</label>
            <input id="date_to" name="date_to" type="date" value="{{ $filters['date_to'] ?? '' }}">
        </div>
        <div class="filter-actions">
            <button type="submit" class="btn btn-aero">
                <x-icon name="search" class="h-4 w-4" />
                Saring
            </button>
        </div>
    </form>

    @if ($logs->isEmpty())
        <x-empty icon="logs" title="Belum ada aktivitas." />
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Waktu</th>
                        <th scope="col">Pelaku</th>
                        <th scope="col">Aksi</th>
                        <th scope="col">Keterangan</th>
                        <th scope="col">IP</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($logs as $log)
                        <tr>
                            <td style="white-space:nowrap">{{ $log->created_at?->format('d-m-Y H:i:s') }}</td>
                            <td>{{ $log->user?->name ?? 'Sistem/Tamu' }}</td>
                            <td><code>{{ $log->action }}</code></td>
                            <td>{{ $log->description }}</td>
                            <td style="white-space:nowrap">{{ $log->ip }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $logs->links() }}
    @endif
@endsection
