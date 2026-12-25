@extends('layouts.main')

@section('body')
    @php($featured = $tourisms->first())

    <div class="container-page pt-4 sm:pt-5">
        <section class="hero-mesh relative overflow-hidden rounded-[2rem] sm:rounded-[2.5rem]">
            <div class="hero-grid pointer-events-none absolute inset-0"></div>
            <div class="pointer-events-none absolute -top-24 -right-16 h-72 w-72 animate-float-slow rounded-full bg-forest-500/25 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 -left-16 h-64 w-64 animate-float rounded-full bg-sun/10 blur-3xl"></div>

            <div class="relative z-10 grid items-center gap-10 px-6 py-12 sm:px-10 lg:grid-cols-[1.1fr_0.9fr] lg:px-14 lg:py-16 xl:px-16">
                <div data-reveal>
                    <span class="inline-flex items-center gap-2 rounded-full border border-forest-300/20 bg-forest-800/70 px-3.5 py-1.5 text-[10px] font-bold tracking-[0.16em] text-forest-200 uppercase backdrop-blur-sm">
                        <x-lucide-sparkles class="h-3.5 w-3.5 text-sun" />
                        Sistem Informasi Wisata Desa
                    </span>

                    <h1 class="mt-5 max-w-xl font-display text-[2.7rem] leading-[0.98] font-bold tracking-[-0.02em] text-white sm:text-6xl lg:text-7xl">
                        Temukan sisi lain
                        <span class="relative inline-block text-forest-300">
                            Leuwiliang.
                            <svg class="absolute -bottom-3 left-0 h-3 w-full text-sun/70" viewBox="0 0 240 12" fill="none" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M2 9C60 2 150 1 238 7" stroke="currentColor" stroke-width="4" stroke-linecap="round" />
                            </svg>
                        </span>
                    </h1>

                    <p class="mt-7 max-w-lg text-sm leading-relaxed text-forest-200/85 sm:text-base">
                        Jelajahi curug, bukit, telaga, dan desa wisata di {{ $villages->count() }} desa Kecamatan Leuwiliang,
                        Kabupaten Bogor. Semua informasi dalam satu tempat.
                    </p>

                    <form action="{{ $activeVillage ? '/villages/' . $activeVillage->slug : '/' }}" method="GET"
                        class="mt-8 flex max-w-xl flex-col gap-2 rounded-[1.6rem] border border-white/40 bg-white p-2 shadow-soft sm:flex-row sm:items-center sm:rounded-full"
                        role="search">
                        <div class="relative flex-1">
                            <x-lucide-search class="pointer-events-none absolute top-1/2 left-4 h-5 w-5 -translate-y-1/2 text-forest-700/45" />
                            <input type="search" name="search" value="{{ request('search') }}"
                                placeholder="Cari curug, bukit, atau desa wisata..."
                                aria-label="Cari destinasi wisata"
                                class="w-full rounded-full border-0 bg-transparent py-3.5 pr-4 pl-12 text-sm font-medium text-forest-950 placeholder:text-muted/60 focus:ring-0 focus:outline-none" />
                        </div>
                        <button type="submit" class="btn-accent shrink-0 px-6 py-3.5">
                            <x-lucide-search class="h-4 w-4" />
                            Cari
                        </button>
                    </form>

                    <dl class="mt-9 grid max-w-lg grid-cols-3 gap-3 sm:gap-5">
                        <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3.5 backdrop-blur-sm">
                            <dt class="text-[10px] font-bold tracking-[0.12em] text-forest-200/60 uppercase">Desa</dt>
                            <dd class="mt-1 font-display text-2xl font-bold text-white sm:text-3xl">
                                <span data-counter="{{ $villages->count() }}">{{ $villages->count() }}</span>
                            </dd>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3.5 backdrop-blur-sm">
                            <dt class="text-[10px] font-bold tracking-[0.12em] text-forest-200/60 uppercase">Destinasi</dt>
                            <dd class="mt-1 font-display text-2xl font-bold text-white sm:text-3xl">
                                <span data-counter="{{ $totalTourisms }}" data-counter-suffix="+">{{ $totalTourisms }}+</span>
                            </dd>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3.5 backdrop-blur-sm">
                            <dt class="text-[10px] font-bold tracking-[0.12em] text-forest-200/60 uppercase">Akses</dt>
                            <dd class="mt-1 font-display text-2xl font-bold text-white sm:text-3xl">
                                <span data-counter="100" data-counter-suffix="%">100%</span>
                            </dd>
                        </div>
                    </dl>
                </div>

                <div class="relative mx-auto w-full max-w-[420px] lg:ml-auto" data-reveal style="--reveal-delay: 180ms">
                    <div class="pointer-events-none absolute top-1/2 left-1/2 h-[115%] w-[115%] -translate-x-1/2 -translate-y-1/2 rounded-full border border-white/10"></div>
                    <div class="pointer-events-none absolute -top-3 -right-5 h-24 w-24 animate-float-slow rounded-full bg-forest-400/15 blur-2xl"></div>

                    <a href="{{ $featured ? '/tourisms/' . $featured->slug : '/#destinasi' }}"
                        class="group relative block rotate-[1.5deg] rounded-[2rem] border border-white/12 bg-forest-800/75 p-3 shadow-soft backdrop-blur-md transition-transform duration-700 hover:rotate-0">
                        <div class="relative aspect-[4/5] overflow-hidden rounded-[1.5rem] bg-forest-700">
                            @if ($featured)
                                <img src="{{ asset('storage/' . $featured->image) }}" alt="{{ $featured->name }}"
                                    class="h-full w-full object-cover transition-transform duration-[1.2s] ease-out group-hover:scale-105"
                                    width="420" height="525" />
                            @else
                                <div class="flex h-full w-full items-center justify-center bg-[radial-gradient(circle_at_70%_20%,#4cbf92_0%,#155d46_45%,#0b2f24_100%)]">
                                    <x-lucide-mountain class="h-24 w-24 text-forest-200/50" />
                                </div>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-forest-950 via-forest-950/20 to-transparent"></div>

                            <span class="absolute top-4 left-4 inline-flex items-center gap-1.5 rounded-full bg-white/90 px-3 py-1.5 text-[10px] font-bold tracking-wide text-forest-900 uppercase backdrop-blur">
                                <x-lucide-star class="h-3 w-3 text-sun" />
                                Destinasi unggulan
                            </span>

                            <div class="absolute right-4 bottom-4 left-4">
                                @if ($featured)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-forest-950/40 px-2.5 py-1 text-[10px] font-semibold text-forest-100 backdrop-blur-sm">
                                        <x-lucide-map-pin class="h-3 w-3 text-forest-300" />
                                        Desa {{ $featured->village->name }}
                                    </span>
                                    <h2 class="mt-2 font-display text-2xl leading-tight font-bold text-white sm:text-3xl">
                                        {{ $featured->name }}
                                    </h2>
                                    <p class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-forest-200/80">
                                        <span class="inline-flex items-center gap-1.5">
                                            <x-lucide-clock class="h-3.5 w-3.5 text-forest-300" />
                                            {{ $featured->hoursOpen }}
                                        </span>
                                        <span class="inline-flex items-center gap-1.5">
                                            <x-lucide-ticket class="h-3.5 w-3.5 text-forest-300" />
                                            Rp{{ $featured->fee }}
                                        </span>
                                    </p>
                                @else
                                    <h2 class="font-display text-2xl font-bold text-white sm:text-3xl">
                                        Pesona desa menanti
                                    </h2>
                                    <p class="mt-1.5 text-xs text-forest-200/80">Jelajahi destinasi wisata di Leuwiliang.</p>
                                @endif
                            </div>
                        </div>
                    </a>

                    <div class="absolute -top-5 -right-3 hidden animate-float items-center gap-2.5 rounded-2xl border border-white/15 bg-white px-3.5 py-3 shadow-float sm:flex">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-forest-100 text-forest-600">
                            <x-lucide-leaf class="h-4.5 w-4.5" />
                        </span>
                        <div class="leading-tight">
                            <p class="text-[10px] font-bold tracking-wide text-muted uppercase">Alam asri</p>
                            <p class="text-xs font-bold text-forest-950">Khas Bogor</p>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </div>

    <section id="destinasi" class="container-page py-14 sm:py-20">
        <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between" data-reveal>
            <div>
                <p class="section-eyebrow">
                    <span class="h-px w-8 bg-forest-500"></span>
                    Jelajahi Leuwiliang
                </p>
                <h2 class="mt-3 font-display text-4xl font-bold tracking-tight text-forest-950 sm:text-5xl">
                    @if ($activeVillage)
                        Pesona Desa {{ $activeVillage->name }}
                    @else
                        Destinasi pilihan
                    @endif
                </h2>
                <p class="mt-3 max-w-xl text-sm leading-relaxed text-muted sm:text-base">
                    @if ($activeVillage)
                        Temukan tempat menarik yang bisa dikunjungi di Desa {{ $activeVillage->name }}.
                    @else
                        Dari air terjun tersembunyi sampai bukit panorama, temukan tempat terbaik untuk dikunjungi bersama keluarga.
                    @endif
                </p>
            </div>

            <a href="/requestTourisms/create" class="btn-secondary self-start px-5 py-2.5 text-xs lg:self-auto">
                <x-lucide-plus class="h-4 w-4" />
                Ajukan Wisata Baru
            </a>
        </div>

        <div class="no-scrollbar -mx-5 mt-8 flex snap-x snap-mandatory gap-2 overflow-x-auto px-5 pb-2 sm:mx-0 sm:px-0" data-reveal>
            <a href="{{ request('search') ? '/?search=' . urlencode(request('search')) : '/' }}"
                class="shrink-0 snap-start rounded-full border px-4 py-2.5 text-xs font-bold whitespace-nowrap transition-all duration-300 {{ !$activeVillage ? 'border-forest-900 bg-forest-900 text-white shadow-[0_10px_24px_-14px_rgba(11,47,36,0.9)]' : 'border-forest-900/10 bg-white/80 text-forest-800 hover:border-forest-900/25 hover:bg-white' }}">
                Semua Desa
            </a>
            @foreach ($villages as $village)
                <a href="/villages/{{ $village->slug }}{{ request('search') ? '?search=' . urlencode(request('search')) : '' }}"
                    class="shrink-0 snap-start rounded-full border px-4 py-2.5 text-xs font-bold whitespace-nowrap transition-all duration-300 {{ $activeVillage && $activeVillage->id === $village->id ? 'border-forest-900 bg-forest-900 text-white shadow-[0_10px_24px_-14px_rgba(11,47,36,0.9)]' : 'border-forest-900/10 bg-white/80 text-forest-800 hover:border-forest-900/25 hover:bg-white' }}">
                    Desa {{ $village->name }}
                </a>
            @endforeach
        </div>

        @if (request('search'))
            <div class="mt-5 flex flex-wrap items-center gap-2 text-xs text-muted" data-reveal>
                <span>Hasil pencarian untuk</span>
                <span class="rounded-full bg-forest-100 px-3 py-1 font-bold text-forest-700">“{{ request('search') }}”</span>
                <a href="{{ $activeVillage ? '/villages/' . $activeVillage->slug : '/' }}"
                    class="font-bold text-forest-600 underline-offset-2 hover:underline">
                    Hapus pencarian
                </a>
            </div>
        @endif

        @if ($tourisms->count())
            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($tourisms as $tourism)
                    <article class="tourism-card group" data-reveal style="--reveal-delay: {{ min($loop->index, 5) * 70 }}ms">
                        <a href="/tourisms/{{ $tourism->slug }}"
                            class="card-media relative block aspect-[16/10] overflow-hidden bg-forest-100"
                            aria-label="Lihat detail {{ $tourism->name }}">
                            <img src="{{ asset('storage/' . $tourism->image) }}" alt="{{ $tourism->name }}"
                                loading="lazy" decoding="async"
                                class="h-full w-full object-cover" width="600" height="375" />
                            <div class="absolute inset-0 bg-gradient-to-t from-forest-950/55 via-transparent to-transparent"></div>

                            <span class="absolute top-4 left-4 inline-flex items-center gap-1.5 rounded-full bg-white/90 px-3 py-1.5 text-[10px] font-bold text-forest-900 backdrop-blur">
                                <x-lucide-map-pin class="h-3 w-3 text-forest-600" />
                                Desa {{ $tourism->village->name }}
                            </span>
                            <span class="absolute top-4 right-4 rounded-full bg-forest-950/65 px-3 py-1.5 text-[10px] font-bold text-white backdrop-blur">
                                Rp{{ $tourism->fee }}
                            </span>
                        </a>

                        <div class="flex flex-1 flex-col p-5 pt-4">
                            <h3 class="font-display text-xl leading-snug font-bold text-forest-950">
                                <a href="/tourisms/{{ $tourism->slug }}" class="transition-colors duration-300 hover:text-forest-600">
                                    {{ $tourism->name }}
                                </a>
                            </h3>

                            <ul class="mt-3.5 space-y-1.5 text-xs text-muted">
                                <li class="flex items-center gap-2">
                                    <x-lucide-calendar-days class="h-3.5 w-3.5 shrink-0 text-forest-500" />
                                    <span>{{ $tourism->daysOpen }}</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <x-lucide-clock class="h-3.5 w-3.5 shrink-0 text-forest-500" />
                                    <span>{{ $tourism->hoursOpen }}</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <x-lucide-landmark class="mt-0.5 h-3.5 w-3.5 shrink-0 text-forest-500" />
                                    <span class="line-clamp-2">{{ $tourism->facility }}</span>
                                </li>
                            </ul>

                            <div class="mt-5 flex items-center justify-between border-t border-forest-900/5 pt-4">
                                <a href="/tourisms/{{ $tourism->slug }}"
                                    class="text-xs font-bold text-forest-600 transition-colors hover:text-forest-900">
                                    Lihat detail
                                </a>
                                <a href="/tourisms/{{ $tourism->slug }}"
                                    aria-label="Buka detail {{ $tourism->name }}"
                                    class="arrow-slide flex h-9 w-9 items-center justify-center rounded-full bg-forest-50 text-forest-700 transition-colors group-hover:bg-forest-900 group-hover:text-white">
                                    <x-lucide-arrow-right class="h-4 w-4" />
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <x-pagination :paginator="$tourisms" />
        @else
            <div class="mt-8 flex flex-col items-center justify-center rounded-[2rem] border border-dashed border-forest-900/15 bg-white/70 px-6 py-16 text-center"
                data-reveal>
                <span class="flex h-16 w-16 items-center justify-center rounded-full bg-forest-100 text-forest-600">
                    <x-lucide-compass class="h-8 w-8" />
                </span>
                <h3 class="mt-5 font-display text-2xl font-bold text-forest-950">Belum ada destinasi yang cocok</h3>
                <p class="mt-2 max-w-md text-sm leading-relaxed text-muted">
                    Coba gunakan kata kunci lain atau lihat destinasi wisata di seluruh desa.
                </p>
                <div class="mt-6 flex flex-wrap justify-center gap-2">
                    <a href="/" class="btn-primary px-5 py-2.5 text-xs">Lihat Semua Desa</a>
                    <a href="/requestTourisms/create" class="btn-secondary px-5 py-2.5 text-xs">Ajukan Wisata</a>
                </div>
            </div>
        @endif
    </section>

    <section class="container-page pb-4 sm:pb-6">
        <div class="hero-mesh relative overflow-hidden rounded-[2rem] px-6 py-10 sm:px-10 lg:px-14" data-reveal>
            <div class="pointer-events-none absolute -top-20 -right-10 h-56 w-56 animate-float-slow rounded-full bg-forest-400/20 blur-3xl"></div>
            <div class="relative z-10 grid items-center gap-6 lg:grid-cols-[1fr_auto]">
                <div>
                    <p class="section-eyebrow text-forest-300">
                        <x-lucide-message-square class="h-4 w-4" />
                        Kontribusi warga
                    </p>
                    <h2 class="mt-3 max-w-xl font-display text-3xl leading-tight font-bold text-white sm:text-4xl">
                        Punya informasi wisata baru di desamu?
                    </h2>
                    <p class="mt-3 max-w-xl text-sm leading-relaxed text-forest-200/80">
                        Sampaikan lewat formulir permintaan wisata. Tim admin akan meninjau dan menambahkannya ke
                        halaman Siwida.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <a href="/requestTourisms/create" class="btn-accent">
                        Ajukan Permintaan
                        <x-lucide-arrow-right class="h-4 w-4" />
                    </a>
                    <a href="/login" class="btn-secondary border-white/15 bg-white/10 text-white hover:bg-white/15">
                        Masuk
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
