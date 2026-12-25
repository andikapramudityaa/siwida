@php($isEdit = isset($tourism) && $tourism)

<form action="{{ $isEdit ? '/admin/tourisms/' . $tourism->slug : '/admin/tourisms' }}" method="POST"
    enctype="multipart/form-data" class="space-y-5">
    @csrf
    @if ($isEdit)
        @method('PUT')
        <input type="hidden" name="oldImage" value="{{ $tourism->image }}" />
    @endif

    <section class="card p-6 sm:p-7">
        <div class="flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-forest-100 text-forest-600">
                <x-lucide-leaf class="h-5 w-5" />
            </span>
            <div>
                <h2 class="font-display text-xl font-bold text-forest-950">Informasi dasar</h2>
                <p class="text-xs text-muted">Nama destinasi dan desa lokasinya.</p>
            </div>
        </div>

        <div class="mt-6 grid gap-5 sm:grid-cols-2">
            <div>
                <label for="village_id" class="field-label">Desa</label>
                <div class="relative">
                    <select name="village_id" id="village_id" required
                        class="field-input @error('village_id') is-invalid @enderror">
                        @foreach ($villages as $village)
                            <option value="{{ $village->id }}"
                                @selected(old('village_id', $isEdit ? $tourism->village_id : '') == $village->id)>
                                Desa {{ $village->name }}
                            </option>
                        @endforeach
                    </select>
                    <x-lucide-chevron-down class="pointer-events-none absolute top-1/2 right-4 h-4 w-4 -translate-y-1/2 text-muted" />
                </div>
                <x-form-error-message id="village_id" />
            </div>

            <div>
                <label for="name" class="field-label">Nama wisata</label>
                <input type="text" name="name" id="name" maxlength="255" required
                    placeholder="Contoh: Curug Cianten"
                    value="{{ old('name', $isEdit ? $tourism->name : '') }}"
                    class="field-input @error('name') is-invalid @enderror" />
                <x-form-error-message id="name" />
            </div>
        </div>

        <div class="mt-5">
            <label for="image" class="field-label">Foto wisata</label>
            <div data-upload-zone
                class="upload-zone focus-within:ring-4 focus-within:ring-forest-400/15 {{ $isEdit ? 'has-preview' : '' }} @error('image') !border-clay @enderror">
                <input type="file" name="image" id="image" accept="image/*" data-image-input
                    @if (!$isEdit) required @endif />

                <div class="w-full">
                    <div data-upload-placeholder
                        class="{{ $isEdit ? 'hidden' : 'flex' }} flex-col items-center gap-2.5">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-forest-600 shadow-sm">
                            <x-lucide-image-plus class="h-5 w-5" />
                        </span>
                        <div>
                            <p class="text-sm font-bold text-forest-900">Klik atau tarik gambar ke sini</p>
                            <p class="mt-1 text-xs text-muted">Format JPG, PNG, WEBP, atau SVG · maksimal 1MB</p>
                        </div>
                    </div>

                    <div class="flex flex-col items-center">
                        <img data-image-preview src="{{ $isEdit ? asset('storage/' . $tourism->image) : '' }}"
                            alt="Pratinjau gambar wisata"
                            class="{{ $isEdit ? '' : 'hidden' }} mx-auto max-h-56 w-auto rounded-xl object-contain shadow-sm" />
                        <p data-upload-meta class="mt-3 text-xs font-medium text-muted">
                            {{ $isEdit ? 'Gambar saat ini' : 'Belum ada file dipilih' }}
                        </p>
                    </div>
                </div>
            </div>
            <x-form-error-message id="image" />
        </div>
    </section>

    <section class="card p-6 sm:p-7">
        <div class="flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sun/25 text-[#8a5a12]">
                <x-lucide-clock class="h-5 w-5" />
            </span>
            <div>
                <h2 class="font-display text-xl font-bold text-forest-950">Operasional & fasilitas</h2>
                <p class="text-xs text-muted">Informasi kunjungan yang ditampilkan ke pengunjung.</p>
            </div>
        </div>

        <div class="mt-6 grid gap-5 sm:grid-cols-2">
            <div>
                <label for="daysOpen" class="field-label">Hari operasional</label>
                <input type="text" name="daysOpen" id="daysOpen" maxlength="255" required
                    placeholder="Contoh: Setiap Hari"
                    value="{{ old('daysOpen', $isEdit ? $tourism->daysOpen : '') }}"
                    class="field-input @error('daysOpen') is-invalid @enderror" />
                <x-form-error-message id="daysOpen" />
            </div>

            <div>
                <label for="hoursOpen" class="field-label">Jam operasional</label>
                <input type="text" name="hoursOpen" id="hoursOpen" maxlength="255" required
                    placeholder="Contoh: 08.00 - 17.00 WIB"
                    value="{{ old('hoursOpen', $isEdit ? $tourism->hoursOpen : '') }}"
                    class="field-input @error('hoursOpen') is-invalid @enderror" />
                <x-form-error-message id="hoursOpen" />
            </div>

            <div>
                <label for="fee" class="field-label">Biaya masuk</label>
                <input type="text" name="fee" id="fee" maxlength="255" required
                    placeholder="Contoh: 10.000"
                    value="{{ old('fee', $isEdit ? $tourism->fee : '') }}"
                    class="field-input @error('fee') is-invalid @enderror" />
                <x-form-error-message id="fee" />
            </div>

            <div>
                <label for="facility" class="field-label">Fasilitas</label>
                <input type="text" name="facility" id="facility" maxlength="255" required
                    placeholder="Contoh: Parkir, Toilet, Mushola"
                    value="{{ old('facility', $isEdit ? $tourism->facility : '') }}"
                    class="field-input @error('facility') is-invalid @enderror" />
                <x-form-error-message id="facility" />
            </div>
        </div>
    </section>

    <section class="card p-6 sm:p-7">
        <div class="flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-forest-100 text-forest-600">
                <x-lucide-map-pin class="h-5 w-5" />
            </span>
            <div>
                <h2 class="font-display text-xl font-bold text-forest-950">Koordinat lokasi</h2>
                <p class="text-xs text-muted">Gunakan titik desimal, contoh: -6.6305 dan 106.6300.</p>
            </div>
        </div>

        <div class="mt-6 grid gap-5 sm:grid-cols-2">
            <div>
                <label for="lat" class="field-label">Latitude</label>
                <input type="number" step="any" name="lat" id="lat" required
                    placeholder="Contoh: -6.6305"
                    value="{{ old('lat', $isEdit ? $tourism->lat : '') }}"
                    class="field-input @error('lat') is-invalid @enderror" />
                <x-form-error-message id="lat" />
            </div>

            <div>
                <label for="lng" class="field-label">Longitude</label>
                <input type="number" step="any" name="lng" id="lng" required
                    placeholder="Contoh: 106.6300"
                    value="{{ old('lng', $isEdit ? $tourism->lng : '') }}"
                    class="field-input @error('lng') is-invalid @enderror" />
                <x-form-error-message id="lng" />
            </div>
        </div>
    </section>

    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
        <a href="/admin/tourisms" class="btn-secondary justify-center">
            <x-lucide-arrow-left class="h-4 w-4" />
            Batal
        </a>
        <button type="submit" class="btn-primary px-7">
            @if ($isEdit)
                <x-lucide-pencil class="h-4 w-4" />
                Simpan Perubahan
            @else
                <x-lucide-plus class="h-4 w-4" />
                Tambah Wisata
            @endif
        </button>
    </div>
</form>
