@extends('layouts.admin')

@section('body')
    <div class="mx-auto max-w-[1400px]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between" data-reveal>
            <div>
                <p class="section-eyebrow">
                    <x-lucide-sparkles class="h-3.5 w-3.5" />
                    Manajemen destinasi
                </p>
                <h1 class="mt-2 font-display text-3xl font-bold tracking-tight text-forest-950 sm:text-4xl">
                    Kelola Wisata
                </h1>
                <p class="mt-2 max-w-xl text-sm text-muted">
                    Atur informasi destinasi wisata desa agar selalu akurat dan up-to-date.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="/admin/requestTourisms" class="btn-secondary relative px-4 py-2.5 text-xs">
                    <x-lucide-inbox class="h-4 w-4" />
                    Permintaan
                    @if ($requestTourisms->count())
                        <span class="ml-0.5 inline-flex min-w-5 items-center justify-center rounded-full bg-clay px-1.5 py-0.5 text-[10px] font-bold text-white">
                            {{ $requestTourisms->count() }}
                        </span>
                    @endif
                </a>
                <a href="/admin/tourisms/create" class="btn-primary px-5 py-2.5 text-xs">
                    <x-lucide-plus class="h-4 w-4" />
                    Tambah Wisata
                </a>
            </div>
        </div>

        <div class="mt-7 grid gap-4 sm:grid-cols-3">
            <div class="stat-card" data-reveal>
                <div class="relative z-10 flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-bold tracking-[0.12em] text-muted uppercase">Total destinasi</p>
                        <p class="mt-2 font-display text-3xl font-bold text-forest-950">
                            <span data-counter="{{ $totalTourisms }}">{{ $totalTourisms }}</span>
                        </p>
                    </div>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-forest-100 text-forest-600">
                        <x-lucide-map class="h-5 w-5" />
                    </span>
                </div>
                <p class="relative z-10 mt-3 text-xs text-muted">Destinasi terdaftar di seluruh desa</p>
            </div>

            <div class="stat-card" data-reveal style="--reveal-delay: 80ms">
                <div class="relative z-10 flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-bold tracking-[0.12em] text-muted uppercase">Desa terdata</p>
                        <p class="mt-2 font-display text-3xl font-bold text-forest-950">
                            <span data-counter="{{ $totalVillages }}">{{ $totalVillages }}</span>
                        </p>
                    </div>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sun/25 text-[#8a5a12]">
                        <x-lucide-map-pin class="h-5 w-5" />
                    </span>
                </div>
                <p class="relative z-10 mt-3 text-xs text-muted">Desa di Kecamatan Leuwiliang</p>
            </div>

            <div class="stat-card" data-reveal style="--reveal-delay: 160ms">
                <div class="relative z-10 flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-bold tracking-[0.12em] text-muted uppercase">Permintaan wisata</p>
                        <p class="mt-2 font-display text-3xl font-bold text-forest-950">
                            <span data-counter="{{ $requestTourisms->count() }}">{{ $requestTourisms->count() }}</span>
                        </p>
                    </div>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-clay/10 text-clay">
                        <x-lucide-inbox class="h-5 w-5" />
                    </span>
                </div>
                <p class="relative z-10 mt-3 text-xs text-muted">Menunggu peninjauan admin</p>
            </div>
        </div>

        <div class="card mt-6 overflow-hidden" data-reveal>
            <div class="flex flex-col gap-3 border-b border-forest-900/5 p-4 sm:flex-row sm:items-center sm:justify-between sm:px-6 sm:py-5">
                <form action="/admin/tourisms" method="GET" class="relative w-full max-w-md" role="search">
                    <x-lucide-search class="pointer-events-none absolute top-1/2 left-4 h-4 w-4 -translate-y-1/2 text-muted/70" />
                    <input type="search" name="search" value="{{ request('search') }}"
                        placeholder="Cari nama wisata..."
                        class="w-full rounded-2xl border border-forest-900/10 bg-forest-50/60 py-2.5 pr-4 pl-11 text-sm text-forest-950 placeholder:text-muted/60 transition-all duration-300 focus:border-forest-500 focus:bg-white focus:ring-4 focus:ring-forest-400/15 focus:outline-none" />
                </form>

                @if (request('search'))
                    <a href="/admin/tourisms"
                        class="inline-flex items-center gap-1.5 self-start text-xs font-bold text-forest-600 hover:text-forest-900 sm:self-auto">
                        <x-lucide-x class="h-3.5 w-3.5" />
                        Hapus pencarian
                    </a>
                @else
                    <p class="text-xs text-muted">
                        Menampilkan <span class="font-bold text-forest-800">{{ $tourisms->total() }}</span> destinasi
                    </p>
                @endif
            </div>

            @if ($tourisms->count())
                <div class="overflow-x-auto">
                    <table class="admin-table w-full min-w-[860px]">
                        <thead class="bg-forest-50/50">
                            <tr>
                                <th>Destinasi</th>
                                <th>Desa</th>
                                <th>Operasional</th>
                                <th>Tiket</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-forest-900/5">
                            @foreach ($tourisms as $tourism)
                                <tr>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <img src="{{ asset('storage/' . $tourism->image) }}" alt="{{ $tourism->name }}"
                                                loading="lazy" class="h-12 w-16 shrink-0 rounded-xl object-cover"
                                                width="64" height="48" />
                                            <div class="min-w-0">
                                                <p class="truncate font-bold text-forest-950">{{ $tourism->name }}</p>
                                                <p class="mt-0.5 truncate text-[11px] text-muted">/{{ $tourism->slug }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge-green">
                                            <x-lucide-map-pin class="h-3 w-3" />
                                            {{ $tourism->village->name }}
                                        </span>
                                    </td>
                                    <td>
                                        <p class="text-xs font-bold text-forest-900">{{ $tourism->daysOpen }}</p>
                                        <p class="mt-1 flex items-center gap-1.5 text-[11px] text-muted">
                                            <x-lucide-clock class="h-3 w-3" />
                                            {{ $tourism->hoursOpen }}
                                        </p>
                                    </td>
                                    <td>
                                        <span class="font-bold text-forest-950">Rp{{ $tourism->fee }}</span>
                                    </td>
                                    <td>
                                        <div class="flex items-center justify-end gap-1.5">
                                            <a href="/tourisms/{{ $tourism->slug }}" target="_blank"
                                                title="Lihat di website"
                                                aria-label="Lihat {{ $tourism->name }} di website"
                                                class="flex h-9 w-9 items-center justify-center rounded-xl bg-forest-50 text-forest-700 transition-all duration-300 hover:-translate-y-0.5 hover:bg-forest-900 hover:text-white">
                                                <x-lucide-eye class="h-4 w-4" />
                                            </a>
                                            <a href="/admin/tourisms/{{ $tourism->slug }}/edit"
                                                title="Ubah wisata" aria-label="Ubah {{ $tourism->name }}"
                                                class="flex h-9 w-9 items-center justify-center rounded-xl bg-sun/20 text-[#8a5a12] transition-all duration-300 hover:-translate-y-0.5 hover:bg-sun">
                                                <x-lucide-pencil class="h-4 w-4" />
                                            </a>
                                            <form action="/admin/tourisms/{{ $tourism->slug }}" method="POST"
                                                class="inline" onsubmit="return confirm('Hapus destinasi wisata ini?')">
                                                @method('delete')
                                                @csrf
                                                <button type="submit" title="Hapus wisata"
                                                    aria-label="Hapus {{ $tourism->name }}"
                                                    class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-xl bg-clay/10 text-clay transition-all duration-300 hover:-translate-y-0.5 hover:bg-clay hover:text-white">
                                                    <x-lucide-trash-2 class="h-4 w-4" />
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="px-4 pb-5 sm:px-6">
                    <x-pagination :paginator="$tourisms" />
                </div>
            @else
                <div class="flex flex-col items-center justify-center px-6 py-16 text-center">
                    <span class="flex h-16 w-16 items-center justify-center rounded-full bg-forest-100 text-forest-600">
                        <x-lucide-mountain class="h-8 w-8" />
                    </span>
                    <h3 class="mt-5 font-display text-2xl font-bold text-forest-950">Wisata tidak ditemukan</h3>
                    <p class="mt-2 max-w-sm text-sm leading-relaxed text-muted">
                        @if (request('search'))
                            Tidak ada destinasi yang cocok dengan pencarian “{{ request('search') }}”.
                        @else
                            Belum ada data wisata. Mulai dengan menambahkan destinasi pertama.
                        @endif
                    </p>
                    <div class="mt-6 flex flex-wrap justify-center gap-2">
                        @if (request('search'))
                            <a href="/admin/tourisms" class="btn-secondary px-5 py-2.5 text-xs">Reset Pencarian</a>
                        @endif
                        <a href="/admin/tourisms/create" class="btn-primary px-5 py-2.5 text-xs">
                            <x-lucide-plus class="h-4 w-4" />
                            Tambah Wisata
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
