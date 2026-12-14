<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIGAP UINSI SAMARINDA')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Bodoni:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Public+Sans:wght@300;400;500;600;700;800&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Public Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        serif: ['"Libre Bodoni"', 'ui-serif', 'Georgia', 'serif'],
                        mono: ['"Fira Code"', 'ui-monospace', 'monospace'],
                    },
                    colors: {
                        emerald: {
                            50: '#f1f7f3',
                            100: '#dcece3',
                            200: '#bcd8ca',
                            300: '#8fbca6',
                            400: '#5e9a7d',
                            500: '#2f7358',
                            600: '#17634a',
                            700: '#0b5138',
                            800: '#093e2c',
                            900: '#062e21',
                            950: '#04241a',
                        },
                    },
                },
            },
        };
    </script>
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/notifications.css') }}">
</head>
<body class="h-full font-sans text-slate-900 antialiased app-bg">
    <div class="grid-overlay"></div>

    @use('App\Support\Formats')
    @use('App\Support\Menus')

    @php
        $currentUser = auth()->user();
        $menus = Menus::for($currentUser);
        $activeMenu = collect($menus)->firstWhere('route', request()->route()?->getName()) ?? ($menus[0] ?? null);
    @endphp

    <!-- Mobile top bar -->
    <header class="sticky top-0 z-30 flex items-center justify-between border-b border-slate-200 bg-white/90 px-4 py-3 backdrop-blur lg:hidden">
        <div class="flex items-center gap-2.5">
            <img src="{{ asset('assets/img/logo-uinsi.png') }}" alt="Lambang UINSI Samarinda" class="h-9 w-9 object-contain">
            <div>
                <p class="font-serif text-sm font-semibold leading-tight tracking-[0.1em] text-slate-900">SIGAP UINSI</p>
                <p class="text-[10px] uppercase tracking-wider text-emerald-700">Aduan &amp; Pelayanan</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <button id="mobileMenuBtn" type="button" class="btn-ghost rounded-lg px-2.5 py-2" aria-label="Buka menu">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>
    </header>

    <div class="mx-auto flex w-full max-w-[1560px]">
        <!-- Sidebar -->
        <aside id="sidebar" class="sidebar-panel sidebar-mobile-hidden fixed inset-y-0 left-0 z-40 flex w-[268px] flex-col border-r border-slate-200 p-4 lg:sticky lg:top-0 lg:z-10 lg:h-screen lg:translate-x-0">
            <div class="mb-5 flex items-center justify-between gap-2 px-1.5 pt-1">
                <div class="flex items-center gap-2.5">
                    <img src="{{ asset('assets/img/logo-uinsi.png') }}" alt="Lambang UINSI Samarinda" class="h-9 w-9 shrink-0 object-contain">
                    <div>
                        <p class="font-serif text-[15px] font-semibold leading-tight tracking-[0.14em] text-slate-900">SIGAP UINSI</p>
                        <p class="whitespace-nowrap text-[9px] font-semibold uppercase tracking-[0.1em] text-emerald-700">Aduan &amp; Pelayanan</p>
                    </div>
                </div>
                <button id="sidebarCloseBtn" type="button" class="btn-ghost rounded-lg p-1.5 lg:hidden" aria-label="Tutup menu">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="mb-4 h-px bg-slate-200"></div>

            <p class="eyebrow mb-2 px-2">Menu utama</p>
            <nav id="navMenu" class="flex flex-1 flex-col gap-1 overflow-y-auto">
                @foreach ($menus as $menu)
                    <a href="{{ route($menu['route']) }}" class="sidebar-item {{ $activeMenu && $activeMenu['route'] === $menu['route'] ? 'active' : '' }}">
                        <x-icon :name="$menu['icon']" :size="18" />
                        <span class="flex-1 text-left">{{ $menu['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="mt-3 border-t border-slate-200 pt-3">
                <div id="sidebarUser" class="mb-2 rounded-xl border border-slate-200 bg-slate-50 p-3">
                    <div class="flex items-center gap-2.5">
                        <span class="sidebar-user-avatar flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-[11px] font-extrabold">{{ Formats::initials($currentUser->name) }}</span>
                        <div class="min-w-0 flex-1">
                            <p class="sidebar-user-name truncate text-xs font-bold">{{ $currentUser->name }}</p>
                            <p class="sidebar-user-email truncate text-[10px]">{{ $currentUser->email }}</p>
                        </div>
                    </div>
                </div>
                <p class="mb-2 px-2 text-[10px] leading-relaxed text-slate-600">Sistem Informasi Gerai Aduan &amp; Pelayanan</p>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button id="logoutBtn" type="submit" class="sidebar-item sidebar-logout w-full">
                        <span id="logoutIcon" class="flex"><x-icon name="logout" :size="17" /></span>
                        <span class="flex-1 text-left">Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main -->
        <main class="min-h-screen flex-1 px-4 pb-10 pt-5 sm:px-6 lg:px-8 lg:pt-7">
            <div class="mb-6 flex flex-wrap items-start justify-between gap-4 border-b border-slate-200 pb-5">
                <div class="min-w-0">
                    <div class="mb-1 flex items-center gap-2 text-[11px] font-medium text-slate-500">
                        <span class="inline-flex h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                        <span id="breadcrumb">SIGAP UINSI</span>
                    </div>
                    <h1 id="pageTitle" class="truncate font-serif text-2xl font-medium tracking-tight text-slate-900 sm:text-[1.9rem]">@yield('pageTitle', $activeMenu['label'] ?? 'Dashboard')</h1>
                    <p id="pageSubtitle" class="mt-1 text-sm text-slate-600">@yield('pageSubtitle', $activeMenu['subtitle'] ?? 'Ringkasan aktivitas.')</p>
                </div>
                <div class="flex items-center gap-2">
                    <span id="todayChip" class="hidden rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 font-mono text-[11px] text-slate-600 sm:inline-flex">{{ now()->setTimezone('Asia/Makassar')->locale('id')->translatedFormat('l, d M Y') }}</span>
                    <span id="appClock" data-live-clock class="inline-flex rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 font-mono text-[11px] text-slate-600" aria-hidden="true">00:00:00</span>
                </div>
            </div>

            <div class="fade-in">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Detail modal -->
    <div id="modalOverlay" class="modal-overlay">
        <div class="modal-panel glass-strong shadow-2xl shadow-slate-900/10">
            <div class="sticky top-0 z-10 flex items-center justify-between gap-4 border-b border-slate-200 bg-white px-5 py-4 backdrop-blur">
                <h2 id="modalTitle" class="truncate text-base font-bold text-slate-900">Detail</h2>
                <button type="button" data-close-modal class="btn-ghost rounded-lg px-2.5 py-1.5 text-sm" aria-label="Tutup detail">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>
            <div id="modalBody" class="p-5"></div>
        </div>
    </div>

    @include('partials.notification-center')

    @if (session('open_ticket'))
        <script>
            window.__openTicket = {{ (int) session('open_ticket') }};
        </script>
    @endif
    <script src="{{ asset('assets/js/notifications.js') }}" defer></script>
    <script src="{{ asset('assets/js/live-clock.js') }}" defer></script>
    <script src="{{ asset('assets/js/app.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
