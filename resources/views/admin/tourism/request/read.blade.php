@extends('layouts.admin')

@section('body')
    <div class="mx-auto max-w-5xl">
        <a href="/admin/requestTourisms"
            class="inline-flex items-center gap-2 text-xs font-bold text-forest-600 transition-colors hover:text-forest-900">
            <x-lucide-arrow-left class="h-4 w-4" />
            Kembali ke daftar permintaan
        </a>

        <div class="mt-4 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between" data-reveal>
            <div>
                <p class="section-eyebrow">
                    <x-lucide-inbox class="h-3.5 w-3.5" />
                    Detail permintaan
                </p>
                <h1 class="mt-2 font-display text-3xl font-bold tracking-tight text-forest-950 sm:text-4xl">
                    {{ $requestTourism->name }}
                </h1>
                <p class="mt-2 text-sm text-muted">
                    Dikirim oleh {{ $requestTourism->user->name }} · {{ $requestTourism->created_at?->format('d/m/Y') }}
                </p>
            </div>

            <span class="{{ $requestTourism->type === 'Tambah' ? 'badge-green' : 'badge-amber' }} px-4 py-2 text-xs">
                @if ($requestTourism->type === 'Tambah')
                    <x-lucide-plus class="h-3.5 w-3.5" />
                @else
                    <x-lucide-pencil class="h-3.5 w-3.5" />
                @endif
                Permintaan {{ $requestTourism->type }}
            </span>
        </div>

        <div class="mt-6 grid gap-5 lg:grid-cols-[1.08fr_0.92fr] lg:items-start">
            <div class="space-y-5" data-reveal>
                <figure class="overflow-hidden rounded-[2rem] border border-forest-900/10 bg-forest-100 shadow-soft">
                    <img src="{{ asset('storage/' . $requestTourism->image) }}" alt="{{ $requestTourism->name }}"
                        class="aspect-[16/10] w-full object-cover" width="800" height="500" />
                </figure>

                <div class="card p-6 sm:p-7">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-forest-100 text-forest-600">
                            <x-lucide-message-square class="h-4 w-4" />
                        </span>
                        <h2 class="font-display text-xl font-bold text-forest-950">Keterangan pengirim</h2>
                    </div>
                    <p class="mt-4 text-sm leading-relaxed text-muted">{{ $requestTourism->desc }}</p>
                </div>
            </div>

            <div class="space-y-5" data-reveal style="--reveal-delay: 100ms">
                <div class="card p-6 sm:p-7">
                    <p class="text-[11px] font-bold tracking-[0.12em] text-muted uppercase">Data wisata yang diusulkan</p>

                    <dl class="mt-5 space-y-4">
                        <div class="flex items-start gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-forest-100 text-forest-600">
                                <x-lucide-map-pin class="h-4 w-4" />
                            </span>
                            <div>
                                <dt class="text-[11px] font-semibold text-muted">Desa</dt>
                                <dd class="mt-0.5 text-sm font-bold text-forest-950">Desa {{ $requestTourism->village->name }}</dd>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-forest-100 text-forest-600">
                                <x-lucide-calendar-days class="h-4 w-4" />
                            </span>
                            <div>
                                <dt class="text-[11px] font-semibold text-muted">Hari operasional</dt>
                                <dd class="mt-0.5 text-sm font-bold text-forest-950">{{ $requestTourism->daysOpen }}</dd>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-forest-100 text-forest-600">
                                <x-lucide-clock class="h-4 w-4" />
                            </span>
                            <div>
                                <dt class="text-[11px] font-semibold text-muted">Jam operasional</dt>
                                <dd class="mt-0.5 text-sm font-bold text-forest-950">{{ $requestTourism->hoursOpen }}</dd>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-sun/25 text-[#8a5a12]">
                                <x-lucide-ticket class="h-4 w-4" />
                            </span>
                            <div>
                                <dt class="text-[11px] font-semibold text-muted">Biaya masuk</dt>
                                <dd class="mt-0.5 text-sm font-bold text-forest-950">Rp{{ $requestTourism->fee }}</dd>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-forest-100 text-forest-600">
                                <x-lucide-landmark class="h-4 w-4" />
                            </span>
                            <div>
                                <dt class="text-[11px] font-semibold text-muted">Fasilitas</dt>
                                <dd class="mt-0.5 text-sm font-bold text-forest-950">{{ $requestTourism->facility }}</dd>
                            </div>
                        </div>
                    </dl>
                </div>

                <div class="card p-6 sm:p-7">
                    <p class="text-[11px] font-bold tracking-[0.12em] text-muted uppercase">Pengirim</p>
                    <div class="mt-4 flex items-center gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-full bg-forest-900 text-sm font-bold text-forest-100">
                            {{ strtoupper(substr($requestTourism->user->name, 0, 1)) }}
                        </span>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold text-forest-950">{{ $requestTourism->user->name }}</p>
                            <p class="mt-0.5 text-xs text-muted">@ {{ $requestTourism->user->username }}</p>
                        </div>
                    </div>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <a href="tel:{{ $requestTourism->user->phoneNumber }}"
                            class="btn-secondary px-4 py-2 text-xs">
                            <x-lucide-phone class="h-3.5 w-3.5" />
                            {{ $requestTourism->user->phoneNumber }}
                        </a>
                        <a href="/admin/users/{{ $requestTourism->user->username }}/edit"
                            class="btn-secondary px-4 py-2 text-xs">
                            <x-lucide-user class="h-3.5 w-3.5" />
                            Lihat akun
                        </a>
                    </div>
                </div>

                <form action="/admin/requestTourisms/{{ $requestTourism->id }}" method="POST"
                    onsubmit="return confirm('Hapus permintaan ini secara permanen?')">
                    @method('delete')
                    @csrf
                    <button type="submit" class="btn-danger w-full py-3">
                        <x-lucide-trash-2 class="h-4 w-4" />
                        Hapus Permintaan
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
