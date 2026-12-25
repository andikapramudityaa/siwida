@extends('layouts.main')

@section('body')
    <div class="container-page py-8 sm:py-12">
        <div class="grid overflow-hidden rounded-[2rem] border border-forest-900/10 bg-white shadow-soft lg:grid-cols-[0.96fr_1.04fr]">
            <aside class="hero-mesh relative hidden min-h-[700px] flex-col justify-between overflow-hidden p-10 text-white lg:flex">
                <div class="hero-grid pointer-events-none absolute inset-0"></div>
                <div class="pointer-events-none absolute -top-20 -right-20 h-64 w-64 animate-float-slow rounded-full bg-forest-400/25 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-24 -left-16 h-64 w-64 rounded-full bg-sun/10 blur-3xl"></div>

                <a href="/" class="relative z-10 flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center overflow-hidden rounded-2xl bg-white/10 backdrop-blur-sm">
                        <x-lucide-mountain class="h-6 w-6 text-forest-300" />
                    </span>
                    <span class="flex flex-col leading-none">
                        <span class="font-display text-2xl font-bold text-white">Siwida</span>
                        <span class="mt-1 text-[9px] font-bold tracking-[0.16em] text-forest-300 uppercase">Wisata Desa Leuwiliang</span>
                    </span>
                </a>

                <div class="relative z-10 max-w-md">
                    <p class="section-eyebrow text-forest-300">
                        <x-lucide-users class="h-4 w-4 text-sun" />
                        Bergabung bersama kami
                    </p>
                    <h2 class="mt-4 font-display text-4xl leading-[1.05] font-bold xl:text-5xl">
                        Jadilah bagian dari cerita wisata Leuwiliang.
                    </h2>
                    <p class="mt-5 text-sm leading-relaxed text-forest-200/80">
                        Buat akun untuk mengirim permintaan wisata baru, memperbarui informasi destinasi, dan ikut
                        memajukan desa wisata di Kabupaten Bogor.
                    </p>

                    <div class="mt-8 space-y-3">
                        <div class="flex items-center gap-3 rounded-2xl border border-white/10 bg-white/5 px-4 py-3 backdrop-blur-sm">
                            <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-forest-400/20 text-forest-200">
                                <x-lucide-send class="h-4 w-4" />
                            </span>
                            <p class="text-xs font-semibold text-forest-100">Kirim permintaan wisata baru</p>
                        </div>
                        <div class="flex items-center gap-3 rounded-2xl border border-white/10 bg-white/5 px-4 py-3 backdrop-blur-sm">
                            <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-forest-400/20 text-forest-200">
                                <x-lucide-pencil class="h-4 w-4" />
                            </span>
                            <p class="text-xs font-semibold text-forest-100">Usulkan pembaruan data destinasi</p>
                        </div>
                        <div class="flex items-center gap-3 rounded-2xl border border-white/10 bg-white/5 px-4 py-3 backdrop-blur-sm">
                            <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-forest-400/20 text-forest-200">
                                <x-lucide-leaf class="h-4 w-4" />
                            </span>
                            <p class="text-xs font-semibold text-forest-100">Dukung promosi wisata desa</p>
                        </div>
                    </div>
                </div>

                <p class="relative z-10 text-xs leading-relaxed text-forest-200/60">
                    Dengan mendaftar, kamu membantu menjaga informasi wisata desa tetap akurat dan bermanfaat.
                </p>
            </aside>

            <div class="relative flex flex-col justify-center p-6 sm:p-10 lg:p-12">
                <a href="/" class="mb-8 inline-flex items-center gap-3 lg:hidden">
                    <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-forest-900">
                        <x-lucide-mountain class="h-5 w-5 text-forest-300" />
                    </span>
                    <span class="font-display text-xl font-bold text-forest-950">Siwida</span>
                </a>

                <div class="mx-auto w-full max-w-md">
                    <p class="section-eyebrow">
                        <span class="h-px w-7 bg-forest-500"></span>
                        Daftar akun
                    </p>
                    <h1 class="mt-3 font-display text-3xl font-bold tracking-tight text-forest-950 sm:text-4xl">
                        Buat akun baru
                    </h1>
                    <p class="mt-2 text-sm text-muted">Lengkapi data dirimu untuk mulai berkontribusi.</p>

                    <form action="/users" method="POST" class="mt-7 space-y-4">
                        @csrf

                        <div>
                            <label for="username" class="field-label">Nama pengguna</label>
                            <div class="relative">
                                <x-lucide-at-sign class="pointer-events-none absolute top-1/2 left-4 h-4 w-4 -translate-y-1/2 text-muted/70" />
                                <input type="text" name="username" id="username" maxlength="30" autofocus required
                                    placeholder="Contoh: budi_santoso" value="{{ old('username') }}"
                                    class="field-input pl-11 @error('username') is-invalid @enderror" />
                            </div>
                            <x-form-error-message id="username" />
                        </div>

                        <div>
                            <label for="name" class="field-label">Nama lengkap</label>
                            <div class="relative">
                                <x-lucide-user class="pointer-events-none absolute top-1/2 left-4 h-4 w-4 -translate-y-1/2 text-muted/70" />
                                <input type="text" name="name" id="name" maxlength="25" required
                                    placeholder="Contoh: Budi Santoso" value="{{ old('name') }}"
                                    class="field-input pl-11 @error('name') is-invalid @enderror" />
                            </div>
                            <x-form-error-message id="name" />
                        </div>

                        <div>
                            <label for="phoneNumber" class="field-label">Nomor telepon</label>
                            <div class="relative">
                                <x-lucide-phone class="pointer-events-none absolute top-1/2 left-4 h-4 w-4 -translate-y-1/2 text-muted/70" />
                                <input type="tel" name="phoneNumber" id="phoneNumber" pattern="^08[1-9][0-9]{7,10}$"
                                    minlength="10" maxlength="13" required placeholder="Contoh: 081234567890"
                                    value="{{ old('phoneNumber') }}"
                                    class="field-input pl-11 @error('phoneNumber') is-invalid @enderror" />
                            </div>
                            <x-form-error-message id="phoneNumber" />
                        </div>

                        <div>
                            <label for="password" class="field-label">Kata sandi</label>
                            <div class="relative">
                                <x-lucide-lock class="pointer-events-none absolute top-1/2 left-4 h-4 w-4 -translate-y-1/2 text-muted/70" />
                                <input type="password" name="password" id="password" maxlength="255" required
                                    placeholder="Minimal 6 karakter" autocomplete="new-password"
                                    class="field-input pr-12 pl-11 @error('password') is-invalid @enderror" />
                                <button type="button" data-password-toggle="password" aria-label="Tampilkan kata sandi"
                                    class="absolute top-1/2 right-2.5 flex h-8 w-8 -translate-y-1/2 cursor-pointer items-center justify-center rounded-full text-muted transition-colors hover:bg-forest-50 hover:text-forest-900">
                                    <x-lucide-eye data-eye class="h-4 w-4" />
                                    <x-lucide-eye-off data-eye-off class="hidden h-4 w-4" />
                                </button>
                            </div>
                            <x-form-error-message id="password" />
                        </div>

                        <button type="submit" class="btn-primary mt-2 w-full py-3.5">
                            <x-lucide-user-plus class="h-4 w-4" />
                            Daftar
                        </button>
                    </form>

                    <p class="mt-6 text-center text-sm text-muted">
                        Sudah punya akun?
                        <a href="/login" class="font-bold text-forest-600 underline-offset-2 transition-colors hover:text-forest-900 hover:underline">
                            Masuk di sini
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
