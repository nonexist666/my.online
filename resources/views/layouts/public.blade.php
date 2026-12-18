@php
    $pageTitle = trim($__env->yieldContent('title', config('app.name')));
@endphp
<!DOCTYPE html>
<html lang="id" @hasSection('catalog') data-catalog="@yield('catalog')" @endif>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#5cc8ff">
    <title>{{ $pageTitle }} — {{ config('app.name') }}</title>
    @stack('meta')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fonts
    @stack('styles')
</head>
<body class="@yield('body_class', 'public-body')">
    @yield('content')
    @stack('scripts')
</body>
</html>
