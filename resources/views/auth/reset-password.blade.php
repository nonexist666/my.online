@extends('layouts.guest')

@section('title', 'Atur Ulang Kata Sandi')
@section('window_title', 'Atur Ulang Kata Sandi')
@section('window_icon', 'key')

@section('content')
    <h1>Atur ulang kata sandi</h1>
    <p class="auth-note">Masukkan kata sandi baru untuk akunmu.</p>

    <form method="POST" action="{{ route('password.store') }}" class="auth-form">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required autocomplete="email">

        <label for="password">Kata sandi baru</label>
        <input id="password" name="password" type="password" required autocomplete="new-password">

        <label for="password_confirmation">Ulangi kata sandi baru</label>
        <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">

        <button type="submit" class="btn btn-aero btn-block btn-lg">
            <x-icon name="check" class="h-5 w-5" />
            Simpan kata sandi
        </button>
    </form>
@endsection
