@extends('layouts.app')

@section('title', 'Profil')
@section('window_title', 'Profil — '.$user->name)
@section('window_icon', 'user')

@section('content')
    <h1>Profil</h1>

    <div class="guest-tools">
        <section class="aero-panel">
            <h2>Data akun</h2>
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <div class="span-2">
                        <label for="name">Nama lengkap</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autocomplete="name">
                    </div>
                    <div>
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="email">
                    </div>
                    <div>
                        <label for="phone">Nomor WhatsApp</label>
                        <input id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}" inputmode="tel" autocomplete="tel">
                    </div>
                </div>

                <button type="submit">Simpan profil</button>
            </form>
        </section>

        <section class="aero-panel">
            <h2>Ganti kata sandi</h2>
            <form method="POST" action="{{ route('profile.password') }}">
                @csrf
                @method('PUT')

                <label for="current_password">Kata sandi saat ini</label>
                <input id="current_password" name="current_password" type="password" required autocomplete="current-password">

                <div class="form-grid">
                    <div>
                        <label for="password">Kata sandi baru</label>
                        <input id="password" name="password" type="password" required autocomplete="new-password">
                    </div>
                    <div>
                        <label for="password_confirmation">Ulangi kata sandi baru</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
                    </div>
                </div>

                <button type="submit">Ganti kata sandi</button>
            </form>
        </section>
    </div>
@endsection
