<!DOCTYPE html>
<html lang="id" class="scroll-pt-24">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description"
        content="Siwida — Sistem Informasi Wisata Desa Kecamatan Leuwiliang, Kabupaten Bogor. Temukan curug, bukit, telaga, dan desa wisata terbaik." />
    <meta name="theme-color" content="#0b2f24" />
    <title>Siwida — {{ $pageTitle ?? 'Wisata Desa Leuwiliang' }}</title>

    <script>
        document.documentElement.classList.add('js');
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml" />
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}" />
    @yield('head')
</head>
<body class="min-h-screen overflow-x-hidden bg-cream text-forest-950 antialiased">
    <a href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:rounded-full focus:bg-forest-900 focus:px-5 focus:py-3 focus:text-sm focus:font-bold focus:text-white">
        Langsung ke konten
    </a>

    <header data-site-header
        class="site-header sticky top-0 z-50 border-b border-forest-900/5 bg-cream/85 backdrop-blur-xl">
        <div class="container-page flex h-[76px] items-center justify-between gap-4">
            <a href="/" class="group flex items-center gap-3">
                <span
                    class="flex h-11 w-11 items-center justify-center overflow-hidden rounded-2xl bg-forest-900 shadow-[0_12px_28px_-12px_rgba(11,47,36,0.7)] transition-transform duration-500 group-hover:-rotate-6">
                    <x-lucide-mountain class="h-6 w-6 text-forest-300" />
                </span>
                <span class="flex flex-col leading-none">
                    <span class="font-display text-[1.45rem] font-bold tracking-tight text-forest-950">Siwida</span>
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

            <button type="button" data-mobile-menu-toggle aria-expanded="false" aria-controls="mobile-menu"
                aria-label="Buka menu navigasi"
                class="btn-icon border border-forest-900/10 bg-white/70 text-forest-900 lg:hidden">
                <x-lucide-menu class="h-5 w-5" />
            </button>
        </div>

        <div id="mobile-menu" data-mobile-menu class="mobile-menu border-t border-forest-900/5 bg-cream/95 lg:hidden">
            <div class="container-page flex flex-col gap-1 py-4">
                <a href="/"
                    class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-forest-900 transition-colors hover:bg-white">
                    <x-lucide-house class="h-4 w-4 text-forest-500" />
                    Beranda
                </a>
                <a href="/#destinasi"
                    class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-forest-900 transition-colors hover:bg-white">
                    <x-lucide-compass class="h-4 w-4 text-forest-500" />
                    Destinasi
                </a>
                <a href="/requestTourisms/create"
                    class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-forest-900 transition-colors hover:bg-white">
                    <x-lucide-send class="h-4 w-4 text-forest-500" />
                    Permintaan Wisata
                </a>

                <div class="my-2 h-px bg-forest-900/5"></div>

                @guest
                    <div class="grid grid-cols-2 gap-2">
                        <a href="/login" class="btn-secondary px-4 py-2.5 text-xs">Masuk</a>
                        <a href="/users/create" class="btn-primary px-4 py-2.5 text-xs">Daftar</a>
                    </div>
                @else
                    <div class="rounded-2xl bg-white p-3">
                        <p class="text-xs font-bold text-forest-950">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-muted">@ {{ auth()->user()->username }}</p>
                        <div class="mt-3 flex flex-wrap gap-2">
                            @if (auth()->user()->isAdmin)
                                <a href="/admin/tourisms" class="btn-primary px-4 py-2 text-xs">Panel Admin</a>
                            @endif
                            <form action="/logout" method="POST">
                                @csrf
                                <button type="submit" class="btn-secondary px-4 py-2 text-xs">Keluar</button>
                            </form>
                        </div>
                    </div>
                @endguest
            </div>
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
</body>
</html>
