@extends('layouts.main')

@section('body')
    <div class="container-page py-8 sm:py-12">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1.5 text-xs font-semibold text-muted">
            <a href="/" class="transition-colors hover:text-forest-900">Beranda</a>
            <x-lucide-chevron-right class="h-3.5 w-3.5 opacity-50" />
            <span class="text-forest-900">Permintaan Wisata</span>
        </nav>

        <div class="mt-6 grid gap-6 lg:grid-cols-[0.82fr_1.18fr] lg:items-start">
            <aside class="lg:sticky lg:top-28" data-reveal>
                <div class="hero-mesh relative overflow-hidden rounded-[2rem] p-7 text-white sm:p-9">
                    <div class="hero-grid pointer-events-none absolute inset-0"></div>
                    <div class="pointer-events-none absolute -right-16 -bottom-16 h-48 w-48 animate-float-slow rounded-full bg-forest-400/20 blur-3xl"></div>

                    <div class="relative z-10">
                        <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-white/10 text-forest-200 backdrop-blur-sm">
                            <x-lucide-send class="h-6 w-6" />
                        </span>
                        <p class="mt-6 text-[10px] font-bold tracking-[0.18em] text-forest-300 uppercase">
                            Formulir publik
                        </p>
                        <h1 class="mt-2 font-display text-3xl leading-tight font-bold sm:text-4xl">
                            Ajukan informasi wisata baru
                        </h1>
                        <p class="mt-4 text-sm leading-relaxed text-forest-200/80">
                            Bantu kami melengkapi data wisata Desa Leuwiliang. Permintaan akan ditinjau oleh admin
                            sebelum dipublikasikan.
                        </p>

                        <div class="mt-7 space-y-4">
                            <div class="flex gap-3">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-forest-400/20 text-xs font-bold text-forest-200">1</span>
                                <div>
                                    <p class="text-sm font-bold">Isi data wisata</p>
                                    <p class="mt-0.5 text-xs leading-relaxed text-forest-200/65">Lengkapi nama, lokasi, jam buka, dan fasilitas.</p>
                                </div>
                            </div>
                            <div class="flex gap-3">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-forest-400/20 text-xs font-bold text-forest-200">2</span>
                                <div>
                                    <p class="text-sm font-bold">Unggah foto</p>
                                    <p class="mt-0.5 text-xs leading-relaxed text-forest-200/65">Gunakan gambar yang jelas, maksimal 1MB.</p>
                                </div>
                            </div>
                            <div class="flex gap-3">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-forest-400/20 text-xs font-bold text-forest-200">3</span>
                                <div>
                                    <p class="text-sm font-bold">Tunggu peninjauan</p>
                                    <p class="mt-0.5 text-xs leading-relaxed text-forest-200/65">Admin akan memeriksa dan menindaklanjuti permintaan.</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-8 flex items-start gap-2.5 rounded-2xl border border-sun/25 bg-sun/10 p-4 text-xs leading-relaxed text-sun">
                            <x-lucide-triangle-alert class="mt-0.5 h-4 w-4 shrink-0" />
                            <p>Permintaan yang tidak sesuai atau tidak valid tidak akan diterima.</p>
                        </div>
                    </div>
                </div>
            </aside>

            <div class="card p-6 sm:p-8 lg:p-9" data-reveal style="--reveal-delay: 120ms">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="font-display text-2xl font-bold text-forest-950">Detail permintaan</h2>
                        <p class="mt-1 text-sm text-muted">Semua kolom bertanda wajib harus diisi.</p>
                    </div>
                    <span class="hidden rounded-full bg-forest-100 px-3 py-1.5 text-[10px] font-bold text-forest-700 sm:inline-flex">
                        Maks. 1MB
                    </span>
                </div>

                <form action="/requestTourisms" method="POST" class="mt-7 space-y-5" enctype="multipart/form-data">
                    @csrf

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="type" class="field-label">Jenis permintaan</label>
                            <div class="relative">
                                <select name="type" id="type" required
                                    class="field-input @error('type') is-invalid @enderror">
                                    <option value="1" @selected(old('type') == '1')>Permintaan Tambah Wisata</option>
                                    <option value="2" @selected(old('type') == '2')>Permintaan Ubah Wisata</option>
                                </select>
                                <x-lucide-chevron-down class="pointer-events-none absolute top-1/2 right-4 h-4 w-4 -translate-y-1/2 text-muted" />
                            </div>
                            <x-form-error-message id="type" />
                        </div>

                        <div>
                            <label for="village_id" class="field-label">Desa</label>
                            <div class="relative">
                                <select name="village_id" id="village_id" required
                                    class="field-input @error('village_id') is-invalid @enderror">
                                    @foreach ($villages as $village)
                                        <option value="{{ $village->id }}" @selected(old('village_id') == $village->id)>
                                            Desa {{ $village->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <x-lucide-chevron-down class="pointer-events-none absolute top-1/2 right-4 h-4 w-4 -translate-y-1/2 text-muted" />
                            </div>
                            <x-form-error-message id="village_id" />
                        </div>
                    </div>

                    <div>
                        <label for="name" class="field-label">Nama wisata</label>
                        <input type="text" name="name" id="name" maxlength="255" required
                            placeholder="Contoh: Curug Cianten"
                            value="{{ old('name') }}"
                            class="field-input @error('name') is-invalid @enderror" />
                        <x-form-error-message id="name" />
                    </div>

                    <div>
                        <label for="image" class="field-label">Foto wisata</label>
                        <div data-upload-zone
                            class="upload-zone focus-within:ring-4 focus-within:ring-forest-400/15 @error('image') !border-clay @enderror">
                            <input type="file" name="image" id="image" accept="image/*" required
                                data-image-input />

                            <div data-upload-swap class="w-full">
                                <div data-upload-placeholder class="flex flex-col items-center gap-2.5">
                                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-forest-600 shadow-sm">
                                        <x-lucide-image-plus class="h-5 w-5" />
                                    </span>
                                    <div>
                                        <p class="text-sm font-bold text-forest-900">Klik atau tarik gambar ke sini</p>
                                        <p class="mt-1 text-xs text-muted">Format JPG, PNG, WEBP, atau SVG · maksimal 1MB</p>
                                    </div>
                                </div>

                                <div class="flex flex-col items-center">
                                    <img data-image-preview src="" alt="Pratinjau gambar wisata"
                                        class="hidden mx-auto max-h-56 w-auto rounded-xl object-contain shadow-sm" />
                                    <p data-upload-meta class="mt-3 text-xs font-medium text-muted">Belum ada file dipilih</p>
                                </div>
                            </div>
                        </div>
                        <x-form-error-message id="image" />
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="daysOpen" class="field-label">Hari operasional</label>
                            <input type="text" name="daysOpen" id="daysOpen" maxlength="255" required
                                placeholder="Contoh: Setiap Hari" value="{{ old('daysOpen') }}"
                                class="field-input @error('daysOpen') is-invalid @enderror" />
                            <x-form-error-message id="daysOpen" />
                        </div>

                        <div>
                            <label for="hoursOpen" class="field-label">Jam operasional</label>
                            <input type="text" name="hoursOpen" id="hoursOpen" maxlength="255" required
                                placeholder="Contoh: 08.00 - 17.00 WIB" value="{{ old('hoursOpen') }}"
                                class="field-input @error('hoursOpen') is-invalid @enderror" />
                            <x-form-error-message id="hoursOpen" />
                        </div>

                        <div>
                            <label for="fee" class="field-label">Biaya masuk</label>
                            <input type="text" name="fee" id="fee" maxlength="255" required
                                placeholder="Contoh: 10.000" value="{{ old('fee') }}"
                                class="field-input @error('fee') is-invalid @enderror" />
                            <x-form-error-message id="fee" />
                        </div>

                        <div>
                            <label for="facility" class="field-label">Fasilitas</label>
                            <input type="text" name="facility" id="facility" maxlength="255" required
                                placeholder="Contoh: Parkir, Toilet, Mushola" value="{{ old('facility') }}"
                                class="field-input @error('facility') is-invalid @enderror" />
                            <x-form-error-message id="facility" />
                        </div>
                    </div>

                    <div>
                        <label for="desc" class="field-label">Keterangan</label>
                        <textarea name="desc" id="desc" maxlength="255" required
                            placeholder="Ceritakan singkat tentang wisata ini atau data yang ingin diubah..."
                            class="field-input @error('desc') is-invalid @enderror">{{ old('desc') }}</textarea>
                        <x-form-error-message id="desc" />
                    </div>

                    <div class="flex flex-col-reverse gap-3 border-t border-forest-900/5 pt-6 sm:flex-row sm:items-center sm:justify-between">
                        <a href="/" class="btn-ghost justify-center">
                            <x-lucide-arrow-left class="h-4 w-4" />
                            Kembali ke beranda
                        </a>
                        <button type="submit" class="btn-primary px-7">
                            <x-lucide-send class="h-4 w-4" />
                            Kirim Permintaan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
