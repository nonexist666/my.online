@php
    $isEdit = $catalog->exists;
@endphp

<h1>{{ $isEdit ? 'Ubah Katalog' : 'Tambah Katalog' }}</h1>

<section class="aero-panel">
    <h2>Data katalog</h2>
    <form method="POST" action="{{ $isEdit ? route('admin.catalogs.update', $catalog) : route('admin.catalogs.store') }}">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="form-grid">
            <div class="span-2">
                <label for="name">Nama</label>
                <input id="name" name="name" type="text" value="{{ old('name', $catalog->name) }}" required maxlength="100">
            </div>
            <div class="span-2">
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description" rows="3" maxlength="1000">{{ old('description', $catalog->description) }}</textarea>
            </div>
            <div>
                <label for="sort_order">Urutan</label>
                <input id="sort_order" name="sort_order" type="number" min="0" max="9999" value="{{ old('sort_order', $catalog->sort_order) }}" required>
            </div>
            <div class="checkbox-row">
                <label for="is_active">
                    <input id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $catalog->is_active))>
                    Aktif
                </label>
            </div>
        </div>

        <button type="submit">Simpan</button>
    </form>
</section>

<p><a href="{{ route('admin.catalogs.index') }}" class="btn btn-win btn-sm">Kembali</a></p>
