@extends('layouts.guest')

@section('title', 'Daftar')
@section('window_title', 'Daftar Akun')
@section('window_icon', 'user')

@section('content')
    <h1>Daftar</h1>
    <p class="auth-note">Buat akun customer untuk mulai menyusun undangan digitalmu.</p>

    <form method="POST" action="{{ route('register') }}" class="auth-form">
        @csrf

        <label for="name">Nama lengkap</label>
        <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name">

        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email">

        <label for="phone">Nomor WhatsApp (opsional)</label>
        <input id="phone" name="phone" type="text" value="{{ old('phone') }}" autocomplete="tel">

        <label for="password">Kata sandi</label>
        <input id="password" name="password" type="password" required autocomplete="new-password">

        <label for="password_confirmation">Ulangi kata sandi</label>
        <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">

        <button type="submit" class="btn btn-aero btn-block btn-lg">
            <x-icon name="plus" class="h-5 w-5" />
            Daftar
        </button>
    </form>

    <div class="auth-links">
        <p>Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
    </div>
@endsection
