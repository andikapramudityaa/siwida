@extends('layouts.main')

@section('body')
    <div class="container-page py-6 sm:py-10">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1.5 text-xs font-semibold text-muted">
            <a href="/" class="transition-colors hover:text-forest-900">Beranda</a>
            <x-lucide-chevron-right class="h-3.5 w-3.5 opacity-50" />
            <a href="/villages/{{ $tourism->village->slug }}" class="transition-colors hover:text-forest-900">
                Desa {{ $tourism->village->name }}
            </a>
            <x-lucide-chevron-right class="h-3.5 w-3.5 opacity-50" />
            <span class="text-forest-900">{{ $tourism->name }}</span>
        </nav>

        <div class="mt-5 grid gap-6 lg:grid-cols-[1.12fr_0.88fr] lg:items-start lg:gap-8">
            <figure class="group relative overflow-hidden rounded-[2rem] bg-forest-100 shadow-soft" data-reveal>
                <img src="{{ asset('storage/' . $tourism->image) }}" alt="{{ $tourism->name }}"
                    class="aspect-[16/11] w-full object-cover transition-transform duration-[1.4s] ease-out group-hover:scale-[1.035]"
                    width="800" height="550" />
                <div class="absolute inset-0 bg-gradient-to-t from-forest-950/70 via-forest-950/5 to-transparent"></div>

                <span class="absolute top-5 left-5 inline-flex items-center gap-1.5 rounded-full bg-white/90 px-3.5 py-1.5 text-[11px] font-bold text-forest-900 backdrop-blur">
                    <x-lucide-map-pin class="h-3.5 w-3.5 text-forest-600" />
                    Desa {{ $tourism->village->name }}
                </span>

                <figcaption class="absolute right-5 bottom-5 left-5 flex flex-wrap items-end justify-between gap-3">
                    <span class="inline-flex items-center gap-2 rounded-full bg-forest-950/45 px-3 py-1.5 text-[11px] font-semibold text-white backdrop-blur-sm">
                        <x-lucide-map class="h-3.5 w-3.5 text-forest-300" />
                        Kecamatan Leuwiliang, Kabupaten Bogor
                    </span>
                    <span class="rounded-full bg-sun px-4 py-2 text-sm font-bold text-forest-950 shadow-float">
                        Rp{{ $tourism->fee }}
                    </span>
                </figcaption>
            </figure>

            <div data-reveal style="--reveal-delay: 120ms">
                <span class="section-eyebrow">
                    <span class="h-px w-7 bg-forest-500"></span>
                    Detail destinasi
                </span>
                <h1 class="mt-3 font-display text-4xl leading-[1.04] font-bold tracking-tight text-forest-950 sm:text-5xl">
                    {{ $tourism->name }}
                </h1>
                <p class="mt-3 flex items-start gap-2 text-sm leading-relaxed text-muted">
                    <x-lucide-map-pin class="mt-0.5 h-4 w-4 shrink-0 text-forest-500" />
                    Desa {{ $tourism->village->name }}, Kecamatan Leuwiliang, Kabupaten Bogor
                </p>

                <div class="mt-6 grid grid-cols-2 gap-3">
                    <div class="rounded-2xl border border-forest-900/10 bg-white p-4 transition-all duration-300 hover:-translate-y-0.5 hover:shadow-card">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-forest-100 text-forest-600">
                            <x-lucide-calendar-days class="h-4 w-4" />
                        </span>
                        <p class="mt-3 text-[10px] font-bold tracking-[0.12em] text-muted uppercase">Hari operasional</p>
                        <p class="mt-1 text-sm font-bold text-forest-950">{{ $tourism->daysOpen }}</p>
                    </div>
                    <div class="rounded-2xl border border-forest-900/10 bg-white p-4 transition-all duration-300 hover:-translate-y-0.5 hover:shadow-card">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-forest-100 text-forest-600">
                            <x-lucide-clock class="h-4 w-4" />
                        </span>
                        <p class="mt-3 text-[10px] font-bold tracking-[0.12em] text-muted uppercase">Jam operasional</p>
                        <p class="mt-1 text-sm font-bold text-forest-950">{{ $tourism->hoursOpen }}</p>
                    </div>
                    <div class="rounded-2xl border border-forest-900/10 bg-white p-4 transition-all duration-300 hover:-translate-y-0.5 hover:shadow-card">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-sun/25 text-[#8a5a12]">
                            <x-lucide-ticket class="h-4 w-4" />
                        </span>
                        <p class="mt-3 text-[10px] font-bold tracking-[0.12em] text-muted uppercase">Tiket masuk</p>
                        <p class="mt-1 text-sm font-bold text-forest-950">Rp{{ $tourism->fee }}</p>
                    </div>
                    <div class="rounded-2xl border border-forest-900/10 bg-white p-4 transition-all duration-300 hover:-translate-y-0.5 hover:shadow-card">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-forest-100 text-forest-600">
                            <x-lucide-landmark class="h-4 w-4" />
                        </span>
                        <p class="mt-3 text-[10px] font-bold tracking-[0.12em] text-muted uppercase">Fasilitas</p>
                        <p class="mt-1 text-xs leading-relaxed font-bold text-forest-950">{{ $tourism->facility }}</p>
                    </div>
                </div>

                <div class="mt-5 flex flex-col gap-2.5 sm:flex-row">
                    <a href="/requestTourisms/create" class="btn-primary flex-1">
                        <x-lucide-pencil class="h-4 w-4" />
                        Ajukan Perubahan Data
                    </a>
                    <a href="/villages/{{ $tourism->village->slug }}" class="btn-secondary">
                        <x-lucide-compass class="h-4 w-4" />
                        Jelajahi Desa
                    </a>
                </div>

                <p class="mt-4 flex items-start gap-2 rounded-2xl bg-forest-50 px-4 py-3 text-xs leading-relaxed text-muted">
                    <x-lucide-info class="mt-0.5 h-4 w-4 shrink-0 text-forest-500" />
                    Informasi dapat berubah sewaktu-waktu. Ajukan pembaruan melalui formulir permintaan wisata bila
                    menemukan data yang kurang sesuai.
                </p>
            </div>
        </div>

        <section class="mt-14" data-reveal>
            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="section-eyebrow">
                        <span class="h-px w-7 bg-forest-500"></span>
                        Peta lokasi
                    </p>
                    <h2 class="mt-3 font-display text-3xl font-bold tracking-tight text-forest-950 sm:text-4xl">
                        Temukan lokasinya
                    </h2>
                </div>
                <p class="text-xs text-muted">Geser peta untuk melihat sekitar, klik peta untuk mengaktifkan zoom.</p>
            </div>

            <div class="map-shell mt-5">
                <div id="tourism-map" data-tourism-map data-lat="{{ $tourism->lat }}" data-lng="{{ $tourism->lng }}"
                    data-name="{{ $tourism->name }}" data-village="{{ $tourism->village->name }}"
                    data-fee="{{ $tourism->fee }}" class="h-[360px] w-full sm:h-[440px]"
                    role="application" aria-label="Peta lokasi {{ $tourism->name }}">
                    <div class="flex h-full w-full flex-col items-center justify-center gap-3 p-6 text-center text-forest-700">
                        <x-lucide-map-pin class="h-8 w-8" />
                        <p class="text-sm font-semibold">Memuat peta {{ $tourism->name }}...</p>
                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($tourism->name . ', Desa ' . $tourism->village->name . ', Bogor') }}"
                            target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-forest-600 underline">
                            Buka di Google Maps
                        </a>
                    </div>
                </div>
            </div>

            <div class="mt-4 flex flex-col gap-3 rounded-2xl border border-forest-900/10 bg-white px-4 py-3.5 text-xs text-muted sm:flex-row sm:items-center sm:justify-between">
                <span class="flex items-center gap-2">
                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-forest-100 text-forest-600">
                        <x-lucide-navigation class="h-3.5 w-3.5" />
                    </span>
                    Koordinat:
                    <b class="text-forest-900">{{ $tourism->lat }}, {{ $tourism->lng }}</b>
                </span>
                <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($tourism->name . ', Desa ' . $tourism->village->name . ', Bogor') }}"
                    target="_blank" rel="noopener noreferrer"
                    class="inline-flex items-center gap-1.5 font-bold text-forest-600 transition-colors hover:text-forest-900">
                    Buka di Google Maps
                    <x-lucide-arrow-up-right class="h-3.5 w-3.5" />
                </a>
            </div>
        </section>

        @if ($related->count())
            <section class="mt-14" data-reveal>
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <p class="section-eyebrow">
                            <span class="h-px w-7 bg-forest-500"></span>
                            Jelajahi sekitar
                        </p>
                        <h2 class="mt-3 font-display text-3xl font-bold tracking-tight text-forest-950 sm:text-4xl">
                            Destinasi lain di Desa {{ $tourism->village->name }}
                        </h2>
                    </div>
                    <a href="/villages/{{ $tourism->village->slug }}"
                        class="hidden shrink-0 items-center gap-1.5 text-xs font-bold text-forest-600 transition-colors hover:text-forest-900 sm:inline-flex">
                        Lihat semua
                        <x-lucide-arrow-right class="h-3.5 w-3.5" />
                    </a>
                </div>

                <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $item)
                        <article class="tourism-card group" data-reveal
                            style="--reveal-delay: {{ $loop->index * 80 }}ms">
                            <a href="/tourisms/{{ $item->slug }}"
                                class="card-media relative block aspect-[16/10] overflow-hidden bg-forest-100">
                                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" loading="lazy"
                                    decoding="async" class="h-full w-full object-cover" width="500" height="312" />
                                <div class="absolute inset-0 bg-gradient-to-t from-forest-950/55 via-transparent to-transparent"></div>
                                <span class="absolute top-3.5 left-3.5 rounded-full bg-white/90 px-2.5 py-1 text-[10px] font-bold text-forest-900 backdrop-blur">
                                    Rp{{ $item->fee }}
                                </span>
                            </a>
                            <div class="flex flex-1 items-center justify-between gap-3 p-4">
                                <div class="min-w-0">
                                    <h3 class="truncate font-display text-lg font-bold text-forest-950">{{ $item->name }}</h3>
                                    <p class="mt-0.5 flex items-center gap-1.5 text-[11px] text-muted">
                                        <x-lucide-clock class="h-3 w-3 text-forest-500" />
                                        {{ $item->hoursOpen }}
                                    </p>
                                </div>
                                <a href="/tourisms/{{ $item->slug }}" aria-label="Buka {{ $item->name }}"
                                    class="arrow-slide flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-forest-50 text-forest-700 transition-colors group-hover:bg-forest-900 group-hover:text-white">
                                    <x-lucide-arrow-right class="h-4 w-4" />
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
