@extends('layouts.guest')

@section('title', 'Masuk')
@section('window_title', 'Masuk ke Aerondangan')
@section('window_icon', 'key')

@section('content')
    <h1>Masuk</h1>
    <p class="auth-note">Masuk ke dasbor untuk mengelola undangan, tamu, dan ucapanmu.</p>

    <form method="POST" action="{{ route('login') }}" class="auth-form">
        @csrf

        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username">

        <label for="password">Kata sandi</label>
        <input id="password" name="password" type="password" required autocomplete="current-password">

        <label for="remember">
            <input id="remember" name="remember" type="checkbox" value="1">
            Ingat saya
        </label>

        <button type="submit" class="btn btn-aero btn-block btn-lg">
            <x-icon name="key" class="h-5 w-5" />
            Masuk
        </button>
    </form>

    <div class="auth-links">
        <p><a href="{{ route('password.request') }}">Lupa kata sandi?</a></p>
        <p>Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
    </div>
@endsection
