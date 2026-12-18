@extends('layouts.app')

@section('title', 'Pengaturan')
@section('window_title', 'Pengaturan')
@section('window_icon', 'settings')

@section('content')
    <h1>Pengaturan</h1>

    <section class="aero-panel">
        <h2>Kontak admin</h2>
        <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf
            @method('PUT')

            <label for="admin_whatsapp">Nomor WhatsApp admin (tujuan permintaan kuota)</label>
            <input id="admin_whatsapp" name="admin_whatsapp" type="text" value="{{ old('admin_whatsapp', $adminWhatsapp) }}" required inputmode="tel">
            <p>Format: 0812xxxx atau 62812xxxx. Dipakai untuk tombol hubungi admin di dasbor customer.</p>

            <button type="submit" class="btn btn-lime">Simpan</button>
        </form>
    </section>
@endsection
