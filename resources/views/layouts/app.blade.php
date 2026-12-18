@php
    $user = auth()->user();
    $isAdmin = $user?->isAdmin() ?? false;
    $pageTitle = trim($__env->yieldContent('title', config('app.name')));
    $windowTitle = trim($__env->yieldContent('window_title')) ?: $pageTitle;
    $windowIcon = trim($__env->yieldContent('window_icon'));
    $isWindowFrame = request()->query('_win') === '1' || request()->input('_win') === '1';
    $windowable = $user !== null;

    if ($windowIcon === '') {
        $routeName = request()->route()?->getName() ?? '';
        $windowIcon = match (true) {
            str_contains($routeName, 'settings'), str_contains($routeName, 'activity-logs') => 'settings',
            str_contains($routeName, 'users'), str_contains($routeName, 'profile') => 'user',
            str_contains($routeName, 'quota-requests') => 'quota',
            str_contains($routeName, 'quota') => 'quota',
            str_contains($routeName, 'catalog') => 'catalog',
            str_contains($routeName, 'template') => 'template',
            str_contains($routeName, 'guest') => 'guests',
            str_contains($routeName, 'wishes') => 'wishes',
            str_contains($routeName, 'recap') => 'recap',
            str_contains($routeName, 'invitation') => 'invitation',
            default => 'dashboard',
        };
    }

    $menuGroups = [];

    if ($isAdmin) {
        $menuGroups = [
            'Admin' => [
                ['label' => 'Dasbor', 'icon' => 'dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard'],
                ['label' => 'Pengguna', 'icon' => 'user', 'route' => 'admin.users.index', 'active' => 'admin.users.*'],
                ['label' => 'Undangan', 'icon' => 'invitation', 'route' => 'admin.invitations.index', 'active' => 'admin.invitations.*'],
                ['label' => 'Kuota', 'icon' => 'quota', 'route' => 'admin.quotas.index', 'active' => 'admin.quotas.*'],
                ['label' => 'Permintaan Kuota', 'icon' => 'quota', 'route' => 'admin.quota-requests.index', 'active' => 'admin.quota-requests.*'],
                ['label' => 'Katalog', 'icon' => 'catalog', 'route' => 'admin.catalogs.index', 'active' => 'admin.catalogs.*'],
                ['label' => 'Template', 'icon' => 'template', 'route' => 'admin.templates.index', 'active' => 'admin.templates.*'],
                ['label' => 'Pengaturan', 'icon' => 'settings', 'route' => 'admin.settings.edit', 'active' => 'admin.settings.*'],
                ['label' => 'Log Aktivitas', 'icon' => 'logs', 'route' => 'admin.activity-logs.index', 'active' => 'admin.activity-logs.*'],
            ],
            'Akun' => [
                ['label' => 'Profil', 'icon' => 'user', 'route' => 'profile.edit', 'active' => 'profile.*'],
            ],
        ];
    } elseif ($user) {
        $menuGroups = [
            'Customer' => [
                ['label' => 'Dasbor', 'icon' => 'dashboard', 'route' => 'customer.dashboard', 'active' => 'customer.dashboard'],
                ['label' => 'Undangan', 'icon' => 'invitation', 'route' => 'customer.invitations.index', 'active' => 'customer.invitations.*'],
                ['label' => 'Kuota', 'icon' => 'quota', 'route' => 'customer.quota.index', 'active' => 'customer.quota.*'],
            ],
            'Akun' => [
                ['label' => 'Profil', 'icon' => 'user', 'route' => 'profile.edit', 'active' => 'profile.*'],
            ],
        ];
    } else {
        $menuGroups = [
            'Aerondangan' => [
                ['label' => 'Beranda', 'icon' => 'home', 'route' => 'home', 'active' => 'home'],
                ['label' => 'Masuk', 'icon' => 'key', 'route' => 'login', 'active' => 'login'],
                ['label' => 'Daftar', 'icon' => 'user', 'route' => 'register', 'active' => 'register'],
            ],
        ];
    }

    $quickInvitationUrl = match (true) {
        $isAdmin => route('admin.invitations.index'),
        $user !== null => route('customer.invitations.index'),
        default => null,
    };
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
<body class="shell-body" data-wm-enabled="{{ $windowable ? '1' : '0' }}">
    @include('partials.scene')

    <main class="shell-main" data-wm-stage>
        <div class="shell-layout">
            <aside class="desktop-icons" aria-label="Ikon desktop">
                @foreach ($menuGroups as $groupLabel => $groupItems)
                    @foreach ($groupItems as $item)
                        <a href="{{ route($item['route']) }}" class="desktop-shortcut">
                            <span class="desktop-shortcut-icon"><x-icon :name="$item['icon']" class="h-9 w-9" /></span>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                @endforeach

                @hasSection('shortcuts')
                    @yield('shortcuts')
                @endif
            </aside>

            <section class="win-window shell-window" data-window-main aria-label="{{ strip_tags($windowTitle) }}">
                <div class="win-titlebar" data-window-drag>
                    <span class="wm-title-icon" data-window-icon><x-icon :name="$windowIcon" class="h-5 w-5" /></span>
                    <p class="win-title" data-window-title>{{ $windowTitle }}</p>
                    <div class="win-titlebar-buttons">
                        <button type="button" class="win-titlebar-btn" data-window-minimize aria-label="Minimize jendela" title="Minimize">
                            <x-icon name="minimize" class="h-3 w-3" />
                        </button>
                        <button type="button" class="win-titlebar-btn" data-window-maximize aria-label="Maksimalkan jendela" title="Maksimalkan">
                            <x-icon name="maximize" class="h-3 w-3" />
                        </button>
                        <button type="button" class="win-titlebar-btn win-titlebar-btn--close" data-window-close aria-label="Tutup jendela" title="Tutup">
                            <x-icon name="close" class="h-3 w-3" />
                        </button>
                    </div>
                </div>

                <div class="win-body" data-window-body>
                    @include('partials.flashes')
                    @yield('content')
                </div>
            </section>
        </div>
    </main>

    {{-- Start menu / mobile bottom sheet --}}
    <div class="start-backdrop" data-start-backdrop data-start-close hidden></div>
    <div class="start-menu" id="start-menu" data-start-menu role="dialog" aria-modal="true" aria-label="Start — Aerondangan" hidden>
        <div class="start-menu-head">
            <x-icon name="start" class="h-8 w-8" />
            <div>
                <strong>Start — Aerondangan</strong>
                <span>{{ $user ? ($isAdmin ? 'Administrator' : 'Customer') : 'Tamu' }}</span>
            </div>
            <button type="button" class="win-titlebar-btn start-close" data-start-close aria-label="Tutup menu Start">
                <x-icon name="close" class="h-3 w-3" />
            </button>
        </div>

        <div class="start-menu-links">
            @foreach ($menuGroups as $groupLabel => $items)
                <span class="start-group-label">{{ $groupLabel }}</span>
                @foreach ($items as $item)
                    <a href="{{ route($item['route']) }}" class="start-link {{ request()->routeIs($item['active']) ? 'is-active' : '' }}">
                        <span class="start-link-icon"><x-icon :name="$item['icon']" class="h-7 w-7" /></span>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            @endforeach

            @auth
                <span class="start-group-label">Sesi</span>
                <form method="POST" action="{{ route('logout') }}" class="start-form">
                    @csrf
                    <button type="submit" class="start-link start-link-btn">
                        <span class="start-link-icon"><x-icon name="logout" class="h-7 w-7" /></span>
                        <span>Keluar</span>
                    </button>
                </form>
            @endauth
        </div>
    </div>

    <footer class="taskbar" role="contentinfo">
        <button type="button" class="taskbar-start" data-start-toggle aria-expanded="false" aria-controls="start-menu">
            <x-icon name="start" class="h-6 w-6" />
            <span>Start</span>
        </button>

        <div class="taskbar-windows" data-taskbar-windows role="group" aria-label="Jendela terbuka"></div>

        <span class="taskbar-item taskbar-current" data-taskbar-current aria-current="page">
            <x-icon :name="$windowIcon" class="h-5 w-5" />
            <span>{{ $windowTitle }}</span>
        </span>

        @if ($quickInvitationUrl)
            <a href="{{ $quickInvitationUrl }}" class="taskbar-quick" aria-label="Undangan">
                <x-icon name="invitation" class="h-5 w-5" />
            </a>
        @else
            <a href="{{ route('login') }}" class="taskbar-quick" aria-label="Masuk">
                <x-icon name="key" class="h-5 w-5" />
            </a>
        @endif

        <span class="taskbar-spacer"></span>

        <span class="taskbar-tray">
            <x-icon name="clock" class="h-4 w-4" />
            <time data-clock>{{ now()->format('H:i') }}</time>
        </span>

        @auth
            <div class="taskbar-tray taskbar-user">
                <a href="{{ route('profile.edit') }}" class="tray-user" title="Profil {{ $user->name }}">
                    <x-icon name="user" class="h-5 w-5" />
                    <span class="tray-user-name">{{ $user->name }}</span>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="start-form">
                    @csrf
                    <button type="submit" class="tray-logout" title="Keluar" aria-label="Keluar">
                        <x-icon name="logout" class="h-4 w-4" />
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        @else
            <div class="taskbar-tray taskbar-user">
                <a href="{{ route('login') }}" class="tray-logout">Masuk</a>
            </div>
        @endauth
    </footer>

    <template data-wm-restore-icon><x-icon name="restore" class="h-3 w-3" /></template>

    @stack('scripts')
</body>
</html>
@endif
