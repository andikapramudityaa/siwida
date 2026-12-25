@extends('layouts.admin')

@section('body')
    <div class="mx-auto max-w-4xl">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="/admin/tourisms"
                class="inline-flex items-center gap-2 text-xs font-bold text-forest-600 transition-colors hover:text-forest-900">
                <x-lucide-arrow-left class="h-4 w-4" />
                Kembali ke daftar wisata
            </a>
            <a href="/tourisms/{{ $tourism->slug }}" target="_blank"
                class="inline-flex items-center gap-1.5 text-xs font-bold text-forest-600 transition-colors hover:text-forest-900">
                Lihat di website
                <x-lucide-arrow-up-right class="h-3.5 w-3.5" />
            </a>
        </div>

        <div class="mt-4" data-reveal>
            <p class="section-eyebrow">
                <x-lucide-pencil class="h-3.5 w-3.5" />
                Perbarui destinasi
            </p>
            <h1 class="mt-2 font-display text-3xl font-bold tracking-tight text-forest-950 sm:text-4xl">
                Ubah Wisata
            </h1>
            <p class="mt-2 max-w-xl text-sm text-muted">
                Perbarui informasi <span class="font-bold text-forest-800">{{ $tourism->name }}</span> di Desa
                {{ $tourism->village->name }}.
            </p>
        </div>

        <div class="mt-6" data-reveal style="--reveal-delay: 100ms">
            @include('admin.tourism._form', ['tourism' => $tourism])
        </div>
    </div>
@endsection
