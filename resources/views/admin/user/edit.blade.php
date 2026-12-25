@extends('layouts.admin')

@section('body')
    <div class="mx-auto max-w-2xl">
        <a href="/admin/users"
            class="inline-flex items-center gap-2 text-xs font-bold text-forest-600 transition-colors hover:text-forest-900">
            <x-lucide-arrow-left class="h-4 w-4" />
            Kembali ke daftar akun
        </a>

        <div class="mt-4" data-reveal>
            <p class="section-eyebrow">
                <x-lucide-user class="h-3.5 w-3.5" />
                Perbarui akun
            </p>
            <h1 class="mt-2 font-display text-3xl font-bold tracking-tight text-forest-950 sm:text-4xl">
                Ubah Data Akun
            </h1>
            <p class="mt-2 max-w-xl text-sm text-muted">
                Perbarui identitas pengguna <span class="font-bold text-forest-800">{{ $user->name }}</span>.
            </p>
        </div>

        <div class="card mt-6 overflow-hidden" data-reveal style="--reveal-delay: 100ms">
            <div class="flex flex-wrap items-center gap-4 border-b border-forest-900/5 bg-forest-50/50 p-6 sm:p-7">
                <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-forest-900 font-display text-xl font-bold text-forest-100">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </span>
                <div class="min-w-0 flex-1">
                    <p class="truncate font-display text-xl font-bold text-forest-950">{{ $user->name }}</p>
                    <p class="mt-0.5 text-xs text-muted">@ {{ $user->username }}</p>
                </div>
                @if ($user->isAdmin)
                    <span class="badge-green">
                        <x-lucide-shield class="h-3 w-3" />
                        Admin
                    </span>
                @else
                    <span class="badge-sky">
                        <x-lucide-user class="h-3 w-3" />
                        Pengguna
                    </span>
                @endif
            </div>

            <form action="/admin/users/{{ $user->username }}" method="POST" enctype="multipart/form-data" class="space-y-5 p-6 sm:p-7">
                @method('put')
                @csrf

                <div>
                    <label for="name" class="field-label">Nama lengkap</label>
                    <div class="relative">
                        <x-lucide-user class="pointer-events-none absolute top-1/2 left-4 h-4 w-4 -translate-y-1/2 text-muted/70" />
                        <input type="text" name="name" id="name" maxlength="25" required
                            placeholder="Nama lengkap"
                            value="{{ old('name', $user->name) }}"
                            class="field-input pl-11 @error('name') is-invalid @enderror" />
                    </div>
                    <x-form-error-message id="name" />
                </div>

                <div>
                    <label for="phoneNumber" class="field-label">Nomor telepon</label>
                    <div class="relative">
                        <x-lucide-phone class="pointer-events-none absolute top-1/2 left-4 h-4 w-4 -translate-y-1/2 text-muted/70" />
                        <input type="tel" pattern="^08[1-9][0-9]{7,10}$" minlength="10" maxlength="13"
                            name="phoneNumber" id="phoneNumber" required placeholder="Nomor telepon"
                            value="{{ old('phoneNumber', $user->phoneNumber) }}"
                            class="field-input pl-11 @error('phoneNumber') is-invalid @enderror" />
                    </div>
                    <x-form-error-message id="phoneNumber" />
                </div>

                <div class="rounded-2xl bg-forest-50 px-4 py-3 text-xs leading-relaxed text-muted">
                    <p class="flex items-start gap-2">
                        <x-lucide-info class="mt-0.5 h-4 w-4 shrink-0 text-forest-500" />
                        Nama pengguna dan kata sandi tidak dapat diubah dari halaman ini.
                    </p>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-forest-900/5 pt-5 sm:flex-row sm:items-center sm:justify-between">
                    <a href="/admin/users" class="btn-secondary justify-center">
                        <x-lucide-arrow-left class="h-4 w-4" />
                        Batal
                    </a>
                    <button type="submit" class="btn-primary px-7">
                        <x-lucide-pencil class="h-4 w-4" />
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
