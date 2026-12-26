<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
    <meta name="theme-color" content="#0b2f24" />
    <title>Admin Siwida — {{ $pageTitle ?? 'Panel Admin' }}</title>

    @include('partials.theme-init')

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml" />
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}" />
    @yield('head')
</head>
<body class="min-h-screen bg-[#f4f1e8] text-forest-950 antialiased">
    <a href="#admin-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:rounded-full focus:bg-forest-900 focus:px-5 focus:py-3 focus:text-sm focus:font-bold focus:text-white">
        Langsung ke konten
    </a>

    <div class="flex min-h-screen">
        <aside class="hidden w-[280px] shrink-0 bg-[#08241b] lg:block">
            <div class="admin-sidebar sticky top-0 flex h-screen flex-col px-5 py-6 text-white">
        <div class="flex items-center justify-between gap-3 px-1">
            <a href="/admin/tourisms" class="group flex items-center gap-3">
                <span
                    class="flex h-11 w-11 items-center justify-center rounded-2xl bg-forest-400 text-forest-950 shadow-[0_12px_28px_-12px_rgba(76,191,146,0.8)] transition-transform duration-500 group-hover:-rotate-6">
                    <x-lucide-mountain class="h-6 w-6" />
                </span>
                <span class="flex flex-col leading-none">
                    <span class="font-display text-2xl font-bold text-white">Siwida</span>
                    <span class="mt-1 text-[9px] font-bold tracking-[0.18em] text-forest-300 uppercase">Panel Admin</span>
                </span>
            </a>
        </div>

        <div class="mt-8 px-4">
            <p class="text-[10px] font-bold tracking-[0.16em] text-forest-200/50 uppercase">Menu utama</p>
        </div>

        <nav class="mt-3 flex flex-1 flex-col gap-1.5" aria-label="Navigasi admin">
            <a href="/admin/tourisms" class="admin-nav-link {{ request()->routeIs('tourisms.*') ? 'is-active' : '' }}">
                <x-lucide-map class="h-5 w-5" />
                <span class="flex-1">Wisata</span>
                @if (request()->routeIs('tourisms.*'))
                    <span class="h-1.5 w-1.5 rounded-full bg-forest-300"></span>
                @endif
            </a>

            <a href="/admin/requestTourisms"
                class="admin-nav-link {{ request()->routeIs('requestTourisms.*') ? 'is-active' : '' }}">
                <x-lucide-inbox class="h-5 w-5" />
                <span class="flex-1">Permintaan Wisata</span>
                @if (($pendingRequestsCount ?? 0) > 0)
                    <span class="inline-flex min-w-6 items-center justify-center rounded-full bg-clay px-1.5 py-0.5 text-[10px] font-bold text-white">
                        {{ $pendingRequestsCount }}
                    </span>
                @endif
            </a>

            <a href="/admin/users" class="admin-nav-link {{ request()->routeIs('users.*') ? 'is-active' : '' }}">
                <x-lucide-users class="h-5 w-5" />
                <span class="flex-1">Akun</span>
                @if (request()->routeIs('users.*'))
                    <span class="h-1.5 w-1.5 rounded-full bg-forest-300"></span>
                @endif
            </a>
        </nav>

        <div class="mt-6 space-y-1.5 border-t border-white/10 pt-5">
            <a href="/" class="admin-nav-link">
                <x-lucide-globe class="h-5 w-5" />
                <span class="flex-1">Lihat Website</span>
                <x-lucide-arrow-up-right class="h-4 w-4 opacity-60" />
            </a>

            <div class="mt-2 flex items-center gap-3 rounded-2xl bg-white/5 px-3 py-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-forest-400/20 text-xs font-bold text-forest-200">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </span>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-xs font-bold text-white">{{ auth()->user()->name ?? 'Admin' }}</p>
                    <p class="truncate text-[11px] text-forest-200/60">@ {{ auth()->user()->username ?? 'admin' }}</p>
                </div>
            </div>

            <form action="/logout" method="POST" class="pt-1">
                @csrf
                <button type="submit"
                    class="admin-nav-link w-full cursor-pointer text-clay/90 hover:bg-clay/15 hover:text-white">
                    <x-lucide-log-out class="h-5 w-5" />
                    <span>Keluar</span>
                </button>
            </form>
        </div>
            </div>
        </aside>

        <div class="min-w-0 flex-1">
        <header class="sticky top-0 z-30 border-b border-forest-900/5 bg-[#f4f1e8]/85 backdrop-blur-xl">
            <div class="flex h-16 items-center justify-between gap-4 px-5 sm:h-[72px] sm:px-8 lg:px-10">
                <div class="flex min-w-0 items-center gap-3">
                    <a href="/admin/tourisms"
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-forest-900 text-forest-300 lg:hidden">
                        <x-lucide-mountain class="h-5 w-5" />
                    </a>
                    <div class="min-w-0">
                        <p class="text-[10px] font-bold tracking-[0.14em] text-muted uppercase">Panel Admin</p>
                        <p class="truncate font-display text-base leading-tight font-bold text-forest-950 sm:text-lg">
                            {{ $pageTitle ?? 'Dashboard' }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <x-theme-toggle />

                    <details data-dropdown class="group relative shrink-0">
                    <summary
                        class="flex cursor-pointer list-none items-center gap-2.5 rounded-full border border-forest-900/10 bg-white py-1.5 pr-3 pl-1.5 transition-all duration-300 hover:border-forest-900/20 sm:pr-3.5">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-forest-900 text-xs font-bold text-forest-100">
                            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                        </span>
                        <span class="hidden max-w-32 truncate text-xs font-bold text-forest-900 sm:block">{{ auth()->user()->name ?? 'Admin' }}</span>
                        <x-lucide-chevron-down class="h-4 w-4 text-muted transition-transform duration-300 group-open:rotate-180" />
                    </summary>

                    <div class="invisible absolute right-0 mt-3 w-52 origin-top-right scale-95 rounded-2xl border border-forest-900/10 bg-white p-2 opacity-0 shadow-soft transition-all duration-200 group-open:visible group-open:scale-100 group-open:opacity-100">
                        <a href="/" class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-semibold text-forest-800 transition-colors hover:bg-forest-50">
                            <x-lucide-globe class="h-4 w-4 text-forest-500" />
                            Lihat Website
                        </a>
                        <form action="/logout" method="POST">
                            @csrf
                            <button type="submit" class="flex w-full cursor-pointer items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-semibold text-clay transition-colors hover:bg-clay/10">
                                <x-lucide-log-out class="h-4 w-4" />
                                Keluar
                            </button>
                        </form>
                    </div>
                    </details>
                </div>
            </div>
        </header>

        <main id="admin-content"
            class="min-h-[calc(100vh-64px)] px-5 pt-6 pb-28 sm:px-8 sm:pt-7 lg:min-h-[calc(100vh-72px)] lg:px-10 lg:pt-9 lg:pb-9">
            @yield('body')
        </main>
        </div>
    </div>

    {{-- Mobile admin bottom navigation --}}
    <nav class="bottom-dock-wrap bottom-dock-wrap-admin" aria-label="Navigasi admin bawah">
        <div class="bottom-dock">
            <a href="/admin/tourisms"
                class="dock-item {{ request()->routeIs('tourisms.*') ? 'is-active' : '' }}"
                aria-label="Kelola wisata">
                <x-lucide-map class="h-5 w-5" />
                <span>Wisata</span>
            </a>
            <a href="/admin/requestTourisms"
                class="dock-item {{ request()->routeIs('requestTourisms.*') ? 'is-active' : '' }}"
                aria-label="Permintaan wisata">
                <span class="relative">
                    <x-lucide-inbox class="h-5 w-5" />
                    @if (($pendingRequestsCount ?? 0) > 0)
                        <span class="dock-badge">{{ $pendingRequestsCount > 99 ? '99+' : $pendingRequestsCount }}</span>
                    @endif
                </span>
                <span>Permintaan</span>
            </a>
            <a href="/admin/users"
                class="dock-item {{ request()->routeIs('users.*') ? 'is-active' : '' }}"
                aria-label="Kelola akun">
                <x-lucide-users class="h-5 w-5" />
                <span>Akun</span>
            </a>
            <a href="/" class="dock-item" aria-label="Lihat website">
                <x-lucide-globe class="h-5 w-5" />
                <span>Website</span>
            </a>
        </div>
    </nav>
</body>
</html>
