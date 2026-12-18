@extends('layouts.public')

@section('title', 'Undangan Sudah Berakhir')
@section('body_class', 'expired-body')

@section('content')
    <main class="win-window expired-window" role="main">
        <div class="win-titlebar">
            <x-icon name="alert" class="h-5 w-5" />
            <p class="win-title">Undangan — Tidak Tersedia</p>
            <div class="win-titlebar-buttons" aria-hidden="true">
                <span class="win-titlebar-btn"><x-icon name="minimize" class="h-3 w-3" /></span>
                <span class="win-titlebar-btn"><x-icon name="maximize" class="h-3 w-3" /></span>
                <span class="win-titlebar-btn win-titlebar-btn--close"><x-icon name="close" class="h-3 w-3" /></span>
            </div>
        </div>

        <div class="win-body">
            <div class="expired-icon">
                <x-icon name="calendar" class="h-9 w-9" />
            </div>
            <h1>Undangan Telah Berakhir</h1>
            <p>Masa tayang undangan {{ $invitation->coupleLabel() }} sudah berakhir. Silakan hubungi pemilik undangan.</p>
            <p class="expired-meta">Kode halaman: 410 &middot; Undangan tidak lagi dapat diakses publik.</p>
        </div>
    </main>
@endsection
