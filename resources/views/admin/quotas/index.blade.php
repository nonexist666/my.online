@extends('layouts.app')

@section('title', 'Kelola Kuota')
@section('window_title', 'Kelola Kuota')
@section('window_icon', 'quota')

@section('content')
    <h1>Kuota Customer</h1>

    <form method="GET" action="{{ route('admin.quotas.index') }}" class="filter-form">
        <div>
            <label for="search">Cari nama atau email</label>
            <input id="search" name="search" type="text" value="{{ $search }}" autocomplete="off">
        </div>
        <div class="filter-actions">
            <button type="submit" class="btn btn-aero">
                <x-icon name="search" class="h-4 w-4" />
                Cari
            </button>
        </div>
    </form>

    @if ($customers->isEmpty())
        <x-empty icon="quota" title="Belum ada customer." />
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Nama</th>
                        <th scope="col">Email</th>
                        <th scope="col">Kuota</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($customers as $customer)
                        <tr>
                            <td><strong>{{ $customer->name }}</strong></td>
                            <td style="overflow-wrap:anywhere">{{ $customer->email }}</td>
                            <td><x-badge tone="{{ $customer->quota > 0 ? 'lime' : 'sun' }}">{{ $customer->quota }}</x-badge></td>
                            <td>
                                <a href="{{ route('admin.quotas.show', $customer) }}" class="btn btn-aero btn-sm">Kelola</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $customers->links() }}
    @endif
@endsection
