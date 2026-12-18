@extends('layouts.app')

@section('title', 'Template')
@section('window_title', 'Template Undangan')
@section('window_icon', 'template')

@section('content')
    <h1>Template Undangan</h1>

    <div class="dash-actions">
        <a href="{{ route('admin.templates.create') }}" class="btn btn-lime btn-sm">
            <x-icon name="plus" class="h-4 w-4" />
            Tambah template
        </a>
    </div>

    <form method="GET" action="{{ route('admin.templates.index') }}" class="filter-form">
        <div>
            <label for="catalog">Katalog</label>
            <select id="catalog" name="catalog">
                <option value="">Semua</option>
                @foreach ($catalogs as $catalog)
                    <option value="{{ $catalog->id }}" @selected($catalogId === $catalog->id)>{{ $catalog->name }}</option>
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

    @if ($templates->isEmpty())
        <x-empty icon="template" title="Belum ada template." />
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Thumbnail</th>
                        <th scope="col">Nama</th>
                        <th scope="col">Katalog</th>
                        <th scope="col">Slug</th>
                        <th scope="col">Status</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($templates as $template)
                        <tr>
                            <td>
                                @if ($template->thumbnail)
                                    <img src="{{ \App\Support\Media::url($template->thumbnail, 400) }}" alt="" width="64" height="64" style="border-radius:8px;border:2px solid var(--color-ink);object-fit:cover">
                                @else
                                    &mdash;
                                @endif
                            </td>
                            <td><strong>{{ $template->name }}</strong></td>
                            <td>{{ $template->catalog?->name }}</td>
                            <td><code>{{ $template->slug }}</code></td>
                            <td>
                                <x-badge tone="{{ $template->is_active ? 'lime' : 'red' }}">
                                    {{ $template->is_active ? 'Aktif' : 'Nonaktif' }}
                                </x-badge>
                            </td>
                            <td>
                                <div class="guest-actions">
                                    <a href="{{ route('admin.templates.edit', $template) }}" class="btn btn-aero btn-sm">Ubah</a>
                                    <form method="POST" action="{{ route('admin.templates.destroy', $template) }}" style="display:inline">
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

        {{ $templates->links() }}
    @endif
@endsection
