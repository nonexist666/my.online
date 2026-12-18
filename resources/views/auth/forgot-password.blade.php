@extends('layouts.guest')

@section('title', 'Lupa Kata Sandi')
@section('window_title', 'Lupa Kata Sandi')
@section('window_icon', 'key')

@section('content')
    <h1>Lupa kata sandi</h1>

    <p class="auth-note">Masukkan email akunmu. Kami akan mengirim tautan untuk mengatur ulang kata sandi.</p>

    <form method="POST" action="{{ route('password.email') }}" class="auth-form">
        @csrf

        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email">

        <button type="submit" class="btn btn-aero btn-block btn-lg">
            <x-icon name="upload" class="h-5 w-5" />
            Kirim tautan reset
        </button>
    </form>

    <div class="auth-links">
        <p><a href="{{ route('login') }}">Kembali ke halaman masuk</a></p>
    </div>
@endsection
