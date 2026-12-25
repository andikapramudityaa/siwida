@extends('layouts.admin')

@section('body')
    <div class="mx-auto max-w-4xl">
        <a href="/admin/tourisms"
            class="inline-flex items-center gap-2 text-xs font-bold text-forest-600 transition-colors hover:text-forest-900">
            <x-lucide-arrow-left class="h-4 w-4" />
            Kembali ke daftar wisata
        </a>

        <div class="mt-4" data-reveal>
            <p class="section-eyebrow">
                <x-lucide-plus class="h-3.5 w-3.5" />
                Destinasi baru
            </p>
            <h1 class="mt-2 font-display text-3xl font-bold tracking-tight text-forest-950 sm:text-4xl">
                Tambah Wisata
            </h1>
            <p class="mt-2 max-w-xl text-sm text-muted">
                Lengkapi informasi destinasi wisata baru. Data akan langsung tampil di halaman publik.
            </p>
        </div>

        <div class="mt-6" data-reveal style="--reveal-delay: 100ms">
            @include('admin.tourism._form')
        </div>
    </div>
@endsection
