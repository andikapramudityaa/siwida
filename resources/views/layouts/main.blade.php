<!DOCTYPE html>
<html lang="id" class="scroll-pt-24">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
    <meta name="description"
        content="Siwida — Sistem Informasi Wisata Desa Kecamatan Leuwiliang, Kabupaten Bogor. Temukan curug, bukit, telaga, dan desa wisata terbaik." />
    <meta name="theme-color" content="#0b2f24" />
    <title>Siwida — {{ $pageTitle ?? 'Wisata Desa Leuwiliang' }}</title>

    @include('partials.theme-init')

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml" />
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}" />
    @yield('head')
</head>
<body class="min-h-screen overflow-x-hidden bg-cream pb-28 text-forest-950 antialiased lg:pb-0">
    <a href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:rounded-full focus:bg-forest-900 focus:px-5 focus:py-3 focus:text-sm focus:font-bold focus:text-white">
        Langsung ke konten
    </a>

    <header data-site-header
        class="site-header sticky top-0 z-40 border-b border-forest-900/5 bg-cream/85 backdrop-blur-xl">
        <div class="container-page flex h-16 items-center justify-between gap-4 sm:h-[76px]">
            <a href="/" class="group flex items-center gap-3">
                <span
                    class="flex h-10 w-10 items-center justify-center overflow-hidden rounded-2xl bg-forest-900 shadow-[0_12px_28px_-12px_rgba(11,47,36,0.7)] transition-transform duration-500 group-hover:-rotate-6 sm:h-11 sm:w-11">
                    <x-lucide-mountain class="h-5 w-5 text-forest-300 sm:h-6 sm:w-6" />
                </span>
                <span class="flex flex-col leading-none">
                    <span class="font-display text-[1.35rem] font-bold tracking-tight text-forest-950 sm:text-[1.45rem]">Siwida</span>
                    <span class="mt-1 text-[9px] font-bold tracking-[0.16em] text-forest-600 uppercase sm:text-[10px]">
                        Wisata Desa Leuwiliang
                    </span>
                </span>
            </a>

            <nav class="hidden items-center gap-1 lg:flex" aria-label="Navigasi utama">
                <a href="/" class="nav-link {{ request()->is('/') || request()->is('villages/*') ? 'is-active' : '' }}">
                    Beranda
                </a>
                <a href="/#destinasi" class="nav-link">Destinasi</a>
                <a href="/requestTourisms/create"
                    class="nav-link {{ request()->is('requestTourisms/create') ? 'is-active' : '' }}">
                    Permintaan Wisata
                </a>
            </nav>

            <div class="hidden items-center gap-2 lg:flex">
                <x-theme-toggle />
                @guest
                    <a href="/login" class="btn-ghost">Masuk</a>
                    <a href="/users/create" class="btn-primary px-5 py-2.5 text-xs">
                        <x-lucide-user-plus class="h-4 w-4" />
                        Daftar
                    </a>
                @else
                    <details data-dropdown class="group relative">
                        <summary
                            class="flex cursor-pointer list-none items-center gap-2.5 rounded-full border border-forest-900/10 bg-white/80 py-1.5 pr-3.5 pl-1.5 transition-all duration-300 hover:border-forest-900/20 hover:bg-white">
                            <span
                                class="flex h-8 w-8 items-center justify-center rounded-full bg-forest-900 text-xs font-bold text-forest-100">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <span class="max-w-28 truncate text-xs font-bold text-forest-900">{{ auth()->user()->name }}</span>
                            <x-lucide-chevron-down class="h-4 w-4 text-muted transition-transform duration-300 group-open:rotate-180" />
                        </summary>

                        <div
                            class="invisible absolute right-0 mt-3 w-56 origin-top-right scale-95 rounded-2xl border border-forest-900/10 bg-white p-2 opacity-0 shadow-soft transition-all duration-200 group-open:visible group-open:scale-100 group-open:opacity-100">
                            <div class="px-3 py-2">
                                <p class="text-[11px] font-bold tracking-wide text-muted uppercase">Masuk sebagai</p>
                                <p class="mt-0.5 truncate text-sm font-bold text-forest-950">{{ auth()->user()->name }}</p>
                                <p class="truncate text-xs text-muted">@ {{ auth()->user()->username }}</p>
                            </div>
                            <div class="my-1 h-px bg-forest-900/5"></div>
                            @if (auth()->user()->isAdmin)
                                <a href="/admin/tourisms"
                                    class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-semibold text-forest-800 transition-colors hover:bg-forest-50">
                                    <x-lucide-layout-dashboard class="h-4 w-4 text-forest-500" />
                                    Panel Admin
                                </a>
                            @endif
                            <form action="/logout" method="POST">
                                @csrf
                                <button type="submit"
                                    class="flex w-full cursor-pointer items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-semibold text-clay transition-colors hover:bg-clay/10">
                                    <x-lucide-log-out class="h-4 w-4" />
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </details>
                @endguest
            </div>

            <x-theme-toggle class="lg:hidden" />
        </div>
    </header>

    <main id="main-content">
        @yield('body')
    </main>

    <footer class="mt-20 border-t border-forest-900/10 bg-cream-dark/50">
        <div class="container-page py-12">
            <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <a href="/" class="flex items-center gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-forest-900">
                            <x-lucide-mountain class="h-6 w-6 text-forest-300" />
                        </span>
                        <span class="font-display text-2xl font-bold text-forest-950">Siwida</span>
                    </a>
                    <p class="mt-4 max-w-sm text-sm leading-relaxed text-muted">
                        Sistem Informasi Wisata Desa Kecamatan Leuwiliang. Menghubungkan wisatawan dengan pesona alam
                        dan desa wisata Kabupaten Bogor.
                    </p>
                    <div class="mt-5 flex items-center gap-2 text-xs font-semibold text-forest-600">
                        <x-lucide-leaf class="h-4 w-4" />
                        Jelajahi lebih dekat, rasakan lebih dalam.
                    </div>
                </div>

                <div class="lg:col-span-3">
                    <p class="text-[11px] font-bold tracking-[0.16em] text-forest-600 uppercase">Navigasi</p>
                    <ul class="mt-4 space-y-2.5 text-sm text-muted">
                        <li><a href="/" class="transition-colors hover:text-forest-900">Beranda</a></li>
                        <li><a href="/#destinasi" class="transition-colors hover:text-forest-900">Destinasi Wisata</a></li>
                        <li><a href="/requestTourisms/create" class="transition-colors hover:text-forest-900">Permintaan Wisata</a></li>
                        <li><a href="/login" class="transition-colors hover:text-forest-900">Masuk Akun</a></li>
                    </ul>
                </div>

                <div class="lg:col-span-4">
                    <p class="text-[11px] font-bold tracking-[0.16em] text-forest-600 uppercase">Kontak Kami</p>
                    <ul class="mt-4 space-y-3 text-sm text-muted">
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white text-forest-600">
                                <x-lucide-map-pin class="h-4 w-4" />
                            </span>
                            <span>Kecamatan Leuwiliang,<br />Kabupaten Bogor, Jawa Barat</span>
                        </li>
                        <li>
                            <a href="tel:0251642245" class="flex items-center gap-3 transition-colors hover:text-forest-900">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white text-forest-600">
                                    <x-lucide-phone class="h-4 w-4" />
                                </span>
                                0251-642245
                            </a>
                        </li>
                        <li>
                            <a href="mailto:kecleuwiliang@bogorkab.go.id"
                                class="flex items-center gap-3 transition-colors hover:text-forest-900">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white text-forest-600">
                                    <x-lucide-mail class="h-4 w-4" />
                                </span>
                                kecleuwiliang@bogorkab.go.id
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mt-10 flex flex-col items-center justify-between gap-3 border-t border-forest-900/10 pt-6 text-xs text-muted sm:flex-row">
                <p>&copy; {{ date('Y') }} Siwida — Sistem Informasi Wisata Desa Leuwiliang.</p>
                <a href="#" data-back-to-top
                    class="pointer-events-none inline-flex items-center gap-1.5 font-semibold text-forest-600 opacity-0 transition-all duration-300 hover:text-forest-900 data-[visible=true]:pointer-events-auto data-[visible=true]:opacity-100">
                    Kembali ke atas
                    <x-lucide-arrow-up class="h-3.5 w-3.5" />
                </a>
            </div>
        </div>
    </footer>

    {{-- Mobile bottom navigation --}}
    <nav class="bottom-dock-wrap" aria-label="Navigasi bawah">
        <div class="bottom-dock">
            <a href="/"
                class="dock-item {{ request()->is('/') || request()->is('villages/*') ? 'is-active' : '' }}"
                aria-label="Beranda">
                <x-lucide-house class="h-5 w-5" />
                <span>Beranda</span>
            </a>
            <a href="/#destinasi"
                class="dock-item {{ request()->is('tourisms/*') ? 'is-active' : '' }}"
                aria-label="Destinasi wisata">
                <x-lucide-compass class="h-5 w-5" />
                <span>Destinasi</span>
            </a>
            <a href="/requestTourisms/create"
                class="dock-item is-accent {{ request()->is('requestTourisms/*') ? 'is-active' : '' }}"
                aria-label="Ajukan permintaan wisata">
                <x-lucide-send class="h-5 w-5" />
                <span>Permintaan</span>
            </a>
            @auth
                <button type="button" data-mobile-account-toggle aria-haspopup="dialog" aria-expanded="false"
                    class="dock-item" aria-label="Buka menu akun">
                    <span class="flex h-5 w-5 items-center justify-center rounded-full bg-forest-400 text-[9px] font-bold text-forest-950">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>
                    <span>Akun</span>
                </button>
            @else
                <a href="/login"
                    class="dock-item {{ request()->is('login') || request()->is('users/create') ? 'is-active' : '' }}"
                    aria-label="Masuk akun">
                    <x-lucide-user class="h-5 w-5" />
                    <span>Masuk</span>
                </a>
            @endauth
        </div>
    </nav>

    {{-- Mobile account sheet --}}
    @auth
        <div data-mobile-account-sheet class="mobile-account-sheet" role="dialog" aria-modal="true"
            aria-label="Menu akun" aria-hidden="true">
            <button type="button" data-mobile-account-close
                class="absolute inset-0 h-full w-full cursor-default bg-forest-950/60 backdrop-blur-sm"
                aria-label="Tutup menu akun"></button>

            <div data-mobile-account-panel
                class="mobile-account-panel absolute inset-x-0 bottom-0 rounded-t-[2rem] border-t border-white/50 bg-cream p-5 shadow-soft">
                <div class="mx-auto mb-5 h-1.5 w-12 rounded-full bg-forest-900/15"></div>

                <div class="flex items-center gap-3.5">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-forest-900 font-display text-xl font-bold text-forest-100">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate font-display text-lg font-bold text-forest-950">{{ auth()->user()->name }}</p>
                        <p class="truncate text-xs text-muted">@ {{ auth()->user()->username }}</p>
                    </div>
                    @if (auth()->user()->isAdmin)
                        <span class="badge-green">
                            <x-lucide-shield class="h-3 w-3" />
                            Admin
                        </span>
                    @endif
                </div>

                <div class="mt-5 grid gap-2.5">
                    @if (auth()->user()->isAdmin)
                        <a href="/admin/tourisms" class="btn-primary w-full justify-between px-5 py-3.5">
                            <span class="flex items-center gap-2.5">
                                <x-lucide-layout-dashboard class="h-4 w-4" />
                                Panel Admin
                            </span>
                            <x-lucide-arrow-right class="h-4 w-4" />
                        </a>
                    @endif

                    <form action="/logout" method="POST">
                        @csrf
                        <button type="submit"
                            class="btn-secondary w-full justify-center border-clay/15 bg-clay/5 px-5 py-3.5 text-clay hover:border-clay/25 hover:bg-clay/10">
                            <x-lucide-log-out class="h-4 w-4" />
                            Keluar dari akun
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endauth
</body>
</html>
