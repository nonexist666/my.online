@php
    $pageTitle = trim($__env->yieldContent('title', config('app.name')));
    $windowTitle = trim($__env->yieldContent('window_title')) ?: $pageTitle;
    $windowIcon = trim($__env->yieldContent('window_icon')) ?: 'key';
    $isWindowFrame = request()->query('_win') === '1' || request()->input('_win') === '1';
@endphp
@if ($isWindowFrame)
<!DOCTYPE html>
<html lang="id" class="win-frame-html">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle }} — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fonts
    @stack('styles')
</head>
<body class="win-frame-body">
    <div class="wm-meta" hidden data-window-meta data-window-title="{{ $windowTitle }}">
        <span data-window-icon-ref><x-icon :name="$windowIcon" class="h-5 w-5" /></span>
    </div>

    <main class="win-body win-frame-content">
        @include('partials.flashes')
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
@else
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#2a7df0">
    <title>{{ $pageTitle }} — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fonts
    @stack('styles')
</head>
<body class="guest-body">
    @include('partials.scene')

    <main class="guest-main">
        <div class="guest-shell">
            <a href="{{ route('home') }}" class="guest-brand">
                <x-icon name="invitation" class="h-9 w-9" />
                <span>Aerondangan</span>
            </a>

            <section class="win-window guest-window" aria-label="{{ strip_tags($windowTitle) }}">
                <div class="win-titlebar">
                    <x-icon :name="$windowIcon" class="h-5 w-5" />
                    <p class="win-title">{{ $windowTitle }}</p>
                    <div class="win-titlebar-buttons">
                        <a href="{{ route('home') }}" class="win-titlebar-btn win-titlebar-btn--close" aria-label="Kembali ke beranda" title="Kembali ke beranda">
                            <x-icon name="close" class="h-3 w-3" />
                        </a>
                    </div>
                </div>

                <div class="win-body">
                    @include('partials.flashes')
                    @yield('content')
                </div>
            </section>

            <p class="guest-foot">Aerondangan &middot; Undangan digital &middot; est. 2026</p>
        </div>
    </main>

    @stack('scripts')
</body>
</html>
@endif
