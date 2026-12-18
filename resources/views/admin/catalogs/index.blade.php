@extends('layouts.app')

@section('title', 'Katalog Template')
@section('window_title', 'Katalog Template')
@section('window_icon', 'catalog')

@section('content')
    <h1>Katalog Template</h1>

    <div class="dash-actions">
        <a href="{{ route('admin.catalogs.create') }}" class="btn btn-lime btn-sm">
            <x-icon name="plus" class="h-4 w-4" />
            Tambah katalog
        </a>
    </div>

    @if ($catalogs->isEmpty())
        <x-empty icon="catalog" title="Belum ada katalog." />
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Urutan</th>
                        <th scope="col">Nama</th>
                        <th scope="col">Slug</th>
                        <th scope="col">Jumlah template</th>
                        <th scope="col">Status</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($catalogs as $catalog)
                        <tr>
                            <td>{{ $catalog->sort_order }}</td>
                            <td><strong>{{ $catalog->name }}</strong></td>
                            <td><code>{{ $catalog->slug }}</code></td>
                            <td>{{ $catalog->templates_count }}</td>
                            <td>
                                <x-badge tone="{{ $catalog->is_active ? 'lime' : 'red' }}">
                                    {{ $catalog->is_active ? 'Aktif' : 'Nonaktif' }}
                                </x-badge>
                            </td>
                            <td>
                                <div class="guest-actions">
                                    <a href="{{ route('admin.catalogs.edit', $catalog) }}" class="btn btn-aero btn-sm">Ubah</a>
                                    <form method="POST" action="{{ route('admin.catalogs.destroy', $catalog) }}" style="display:inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-red btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $catalogs->links() }}
    @endif
@endsection
