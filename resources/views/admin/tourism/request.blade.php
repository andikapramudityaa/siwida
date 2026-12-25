@extends('layouts.admin')

@section('body')
    <div class="mx-auto max-w-[1400px]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between" data-reveal>
            <div>
                <div>
                    <a href="/admin/tourisms"
                        class="inline-flex items-center gap-2 text-xs font-bold text-forest-600 transition-colors hover:text-forest-900">
                        <x-lucide-arrow-left class="h-4 w-4" />
                        Kembali ke kelola wisata
                    </a>
                </div>
                <p class="section-eyebrow mt-4">
                    <x-lucide-inbox class="h-3.5 w-3.5" />
                    Kotak masuk
                </p>
                <h1 class="mt-2 font-display text-3xl font-bold tracking-tight text-forest-950 sm:text-4xl">
                    Permintaan Wisata
                </h1>
                <p class="mt-2 max-w-xl text-sm text-muted">
                    Tinjau usulan warga sebelum menambahkan atau mengubah data destinasi wisata.
                </p>
            </div>
        </div>

        <div class="mt-7 grid gap-4 sm:grid-cols-3">
            <div class="stat-card" data-reveal>
                <div class="relative z-10 flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-bold tracking-[0.12em] text-muted uppercase">Total permintaan</p>
                        <p class="mt-2 font-display text-3xl font-bold text-forest-950">
                            <span data-counter="{{ $totalRequests }}">{{ $totalRequests }}</span>
                        </p>
                    </div>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-forest-100 text-forest-600">
                        <x-lucide-inbox class="h-5 w-5" />
                    </span>
                </div>
                <p class="relative z-10 mt-3 text-xs text-muted">Seluruh permintaan masuk</p>
            </div>

            <div class="stat-card" data-reveal style="--reveal-delay: 80ms">
                <div class="relative z-10 flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-bold tracking-[0.12em] text-muted uppercase">Usulan tambah</p>
                        <p class="mt-2 font-display text-3xl font-bold text-forest-950">
                            <span data-counter="{{ $totalTambah }}">{{ $totalTambah }}</span>
                        </p>
                    </div>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-forest-100 text-forest-600">
                        <x-lucide-plus class="h-5 w-5" />
                    </span>
                </div>
                <p class="relative z-10 mt-3 text-xs text-muted">Wisata baru yang diusulkan</p>
            </div>

            <div class="stat-card" data-reveal style="--reveal-delay: 160ms">
                <div class="relative z-10 flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-bold tracking-[0.12em] text-muted uppercase">Usulan ubah</p>
                        <p class="mt-2 font-display text-3xl font-bold text-forest-950">
                            <span data-counter="{{ $totalUbah }}">{{ $totalUbah }}</span>
                        </p>
                    </div>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sun/25 text-[#8a5a12]">
                        <x-lucide-pencil class="h-5 w-5" />
                    </span>
                </div>
                <p class="relative z-10 mt-3 text-xs text-muted">Pembaruan data destinasi</p>
            </div>
        </div>

        <div class="card mt-6 overflow-hidden" data-reveal>
            <div class="flex flex-col gap-3 border-b border-forest-900/5 p-4 sm:flex-row sm:items-center sm:justify-between sm:px-6 sm:py-5">
                <form action="/admin/requestTourisms" method="GET" class="relative w-full max-w-md" role="search">
                    <x-lucide-search class="pointer-events-none absolute top-1/2 left-4 h-4 w-4 -translate-y-1/2 text-muted/70" />
                    <input type="search" name="search" value="{{ request('search') }}"
                        placeholder="Cari nama wisata..."
                        class="w-full rounded-2xl border border-forest-900/10 bg-forest-50/60 py-2.5 pr-4 pl-11 text-sm text-forest-950 placeholder:text-muted/60 transition-all duration-300 focus:border-forest-500 focus:bg-white focus:ring-4 focus:ring-forest-400/15 focus:outline-none" />
                </form>

                @if (request('search'))
                    <a href="/admin/requestTourisms"
                        class="inline-flex items-center gap-1.5 self-start text-xs font-bold text-forest-600 hover:text-forest-900 sm:self-auto">
                        <x-lucide-x class="h-3.5 w-3.5" />
                        Hapus pencarian
                    </a>
                @else
                    <p class="text-xs text-muted">
                        Menampilkan <span class="font-bold text-forest-800">{{ $requestTourisms->total() }}</span> permintaan
                    </p>
                @endif
            </div>

            @if ($requestTourisms->count())
                <div class="overflow-x-auto">
                    <table class="admin-table w-full min-w-[860px]">
                        <thead class="bg-forest-50/50">
                            <tr>
                                <th>Pengirim</th>
                                <th>Desa</th>
                                <th>Nama wisata</th>
                                <th>Jenis</th>
                                <th>Tanggal</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-forest-900/5">
                            @foreach ($requestTourisms as $requestTourism)
                                <tr>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-forest-900 text-xs font-bold text-forest-100">
                                                {{ strtoupper(substr($requestTourism->user->name, 0, 1)) }}
                                            </span>
                                            <div class="min-w-0">
                                                <p class="truncate font-bold text-forest-950">{{ $requestTourism->user->name }}</p>
                                                <p class="mt-0.5 flex items-center gap-1 text-[11px] text-muted">
                                                    <x-lucide-phone class="h-3 w-3" />
                                                    {{ $requestTourism->user->phoneNumber }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge-green">
                                            <x-lucide-map-pin class="h-3 w-3" />
                                            {{ $requestTourism->village->name }}
                                        </span>
                                    </td>
                                    <td>
                                        <p class="max-w-[220px] truncate font-bold text-forest-950">{{ $requestTourism->name }}</p>
                                        <p class="mt-0.5 max-w-[220px] truncate text-[11px] text-muted">{{ \Illuminate\Support\Str::limit($requestTourism->desc, 48) }}</p>
                                    </td>
                                    <td>
                                        <span class="{{ $requestTourism->type === 'Tambah' ? 'badge-green' : 'badge-amber' }}">
                                            @if ($requestTourism->type === 'Tambah')
                                                <x-lucide-plus class="h-3 w-3" />
                                            @else
                                                <x-lucide-pencil class="h-3 w-3" />
                                            @endif
                                            {{ $requestTourism->type }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="text-xs font-semibold text-muted">{{ $requestTourism->created_at?->format('d/m/Y') }}</span>
                                    </td>
                                    <td>
                                        <div class="flex items-center justify-end gap-1.5">
                                            <a href="/admin/requestTourisms/{{ $requestTourism->id }}"
                                                title="Baca permintaan" aria-label="Baca permintaan {{ $requestTourism->name }}"
                                                class="flex h-9 w-9 items-center justify-center rounded-xl bg-forest-50 text-forest-700 transition-all duration-300 hover:-translate-y-0.5 hover:bg-forest-900 hover:text-white">
                                                <x-lucide-eye class="h-4 w-4" />
                                            </a>
                                            <form action="/admin/requestTourisms/{{ $requestTourism->id }}" method="POST"
                                                class="inline" onsubmit="return confirm('Hapus permintaan ini?')">
                                                @method('delete')
                                                @csrf
                                                <button type="submit" title="Hapus permintaan"
                                                    aria-label="Hapus permintaan {{ $requestTourism->name }}"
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
                    <x-pagination :paginator="$requestTourisms" />
                </div>
            @else
                <div class="flex flex-col items-center justify-center px-6 py-16 text-center">
                    <span class="flex h-16 w-16 items-center justify-center rounded-full bg-forest-100 text-forest-600">
                        <x-lucide-inbox class="h-8 w-8" />
                    </span>
                    <h3 class="mt-5 font-display text-2xl font-bold text-forest-950">Permintaan tidak ditemukan</h3>
                    <p class="mt-2 max-w-sm text-sm leading-relaxed text-muted">
                        @if (request('search'))
                            Tidak ada permintaan yang cocok dengan pencarian “{{ request('search') }}”.
                        @else
                            Belum ada permintaan wisata yang masuk.
                        @endif
                    </p>
                    @if (request('search'))
                        <a href="/admin/requestTourisms" class="btn-secondary mt-6 px-5 py-2.5 text-xs">Reset Pencarian</a>
                    @endif
                </div>
            @endif
        </div>
    </div>
@endsection
