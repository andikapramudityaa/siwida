@extends('layouts.admin')

@section('body')
    <div class="mx-auto max-w-[1400px]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between" data-reveal>
            <div>
                <p class="section-eyebrow">
                    <x-lucide-users class="h-3.5 w-3.5" />
                    Manajemen pengguna
                </p>
                <h1 class="mt-2 font-display text-3xl font-bold tracking-tight text-forest-950 sm:text-4xl">
                    Kelola Akun
                </h1>
                <p class="mt-2 max-w-xl text-sm text-muted">
                    Kelola akun warga dan administrator Siwida. Promosikan pengguna menjadi admin bila diperlukan.
                </p>
            </div>
        </div>

        <div class="mt-7 grid gap-4 sm:grid-cols-3">
            <div class="stat-card" data-reveal>
                <div class="relative z-10 flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-bold tracking-[0.12em] text-muted uppercase">Total akun</p>
                        <p class="mt-2 font-display text-3xl font-bold text-forest-950">
                            <span data-counter="{{ $totalUsers }}">{{ $totalUsers }}</span>
                        </p>
                    </div>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-forest-100 text-forest-600">
                        <x-lucide-users class="h-5 w-5" />
                    </span>
                </div>
                <p class="relative z-10 mt-3 text-xs text-muted">Seluruh akun terdaftar</p>
            </div>

            <div class="stat-card" data-reveal style="--reveal-delay: 80ms">
                <div class="relative z-10 flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-bold tracking-[0.12em] text-muted uppercase">Administrator</p>
                        <p class="mt-2 font-display text-3xl font-bold text-forest-950">
                            <span data-counter="{{ $totalAdmins }}">{{ $totalAdmins }}</span>
                        </p>
                    </div>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sun/25 text-[#8a5a12]">
                        <x-lucide-shield class="h-5 w-5" />
                    </span>
                </div>
                <p class="relative z-10 mt-3 text-xs text-muted">Dapat mengelola data wisata</p>
            </div>

            <div class="stat-card" data-reveal style="--reveal-delay: 160ms">
                <div class="relative z-10 flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-bold tracking-[0.12em] text-muted uppercase">Pengguna</p>
                        <p class="mt-2 font-display text-3xl font-bold text-forest-950">
                            <span data-counter="{{ max($totalUsers - $totalAdmins, 0) }}">{{ max($totalUsers - $totalAdmins, 0) }}</span>
                        </p>
                    </div>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-forest-100 text-forest-600">
                        <x-lucide-user class="h-5 w-5" />
                    </span>
                </div>
                <p class="relative z-10 mt-3 text-xs text-muted">Akun warga biasa</p>
            </div>
        </div>

        <div class="card mt-6 overflow-hidden" data-reveal>
            <div class="flex flex-col gap-3 border-b border-forest-900/5 p-4 sm:flex-row sm:items-center sm:justify-between sm:px-6 sm:py-5">
                <form action="/admin/users" method="GET" class="relative w-full max-w-md" role="search">
                    <x-lucide-search class="pointer-events-none absolute top-1/2 left-4 h-4 w-4 -translate-y-1/2 text-muted/70" />
                    <input type="search" name="search" value="{{ request('search') }}"
                        placeholder="Cari nama atau username..."
                        class="w-full rounded-2xl border border-forest-900/10 bg-forest-50/60 py-2.5 pr-4 pl-11 text-sm text-forest-950 placeholder:text-muted/60 transition-all duration-300 focus:border-forest-500 focus:bg-white focus:ring-4 focus:ring-forest-400/15 focus:outline-none" />
                </form>

                @if (request('search'))
                    <a href="/admin/users"
                        class="inline-flex items-center gap-1.5 self-start text-xs font-bold text-forest-600 hover:text-forest-900 sm:self-auto">
                        <x-lucide-x class="h-3.5 w-3.5" />
                        Hapus pencarian
                    </a>
                @else
                    <p class="text-xs text-muted">
                        Menampilkan <span class="font-bold text-forest-800">{{ $users->total() }}</span> akun
                    </p>
                @endif
            </div>

            @if ($users->count())
                <div class="overflow-x-auto">
                    <table class="admin-table w-full min-w-[760px]">
                        <thead class="bg-forest-50/50">
                            <tr>
                                <th>Akun</th>
                                <th>Nomor telepon</th>
                                <th>Peran</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-forest-900/5">
                            @foreach ($users as $user)
                                <tr>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full {{ $user->isAdmin ? 'bg-forest-900 text-forest-100' : 'bg-forest-100 text-forest-700' }} text-xs font-bold">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </span>
                                            <div class="min-w-0">
                                                <p class="truncate font-bold text-forest-950">{{ $user->name }}</p>
                                                <p class="mt-0.5 truncate text-[11px] text-muted">@ {{ $user->username }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-forest-800">
                                            <x-lucide-phone class="h-3.5 w-3.5 text-forest-500" />
                                            {{ $user->phoneNumber }}
                                        </span>
                                    </td>
                                    <td>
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
                                    </td>
                                    <td>
                                        <div class="flex items-center justify-end gap-1.5">
                                            @if (!$user->isAdmin)
                                                <form action="/admin/users/promote/{{ $user->username }}" method="POST"
                                                    class="inline" onsubmit="return confirm('Jadikan pengguna ini sebagai admin?')">
                                                    @method('put')
                                                    @csrf
                                                    <button type="submit" title="Jadikan admin"
                                                        aria-label="Promosikan {{ $user->name }} menjadi admin"
                                                        class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-xl bg-forest-50 text-forest-700 transition-all duration-300 hover:-translate-y-0.5 hover:bg-forest-900 hover:text-white">
                                                        <x-lucide-shield class="h-4 w-4" />
                                                    </button>
                                                </form>
                                            @endif
                                            <a href="/admin/users/{{ $user->username }}/edit" title="Ubah akun"
                                                aria-label="Ubah akun {{ $user->name }}"
                                                class="flex h-9 w-9 items-center justify-center rounded-xl bg-sun/20 text-[#8a5a12] transition-all duration-300 hover:-translate-y-0.5 hover:bg-sun">
                                                <x-lucide-pencil class="h-4 w-4" />
                                            </a>
                                            <form action="/admin/users/{{ $user->username }}" method="POST"
                                                class="inline" onsubmit="return confirm('Hapus akun ini?')">
                                                @method('delete')
                                                @csrf
                                                <button type="submit" title="Hapus akun"
                                                    aria-label="Hapus akun {{ $user->name }}"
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
                    <x-pagination :paginator="$users" />
                </div>
            @else
                <div class="flex flex-col items-center justify-center px-6 py-16 text-center">
                    <span class="flex h-16 w-16 items-center justify-center rounded-full bg-forest-100 text-forest-600">
                        <x-lucide-users class="h-8 w-8" />
                    </span>
                    <h3 class="mt-5 font-display text-2xl font-bold text-forest-950">Akun tidak ditemukan</h3>
                    <p class="mt-2 max-w-sm text-sm leading-relaxed text-muted">
                        @if (request('search'))
                            Tidak ada akun yang cocok dengan pencarian “{{ request('search') }}”.
                        @else
                            Belum ada akun terdaftar.
                        @endif
                    </p>
                    @if (request('search'))
                        <a href="/admin/users" class="btn-secondary mt-6 px-5 py-2.5 text-xs">Reset Pencarian</a>
                    @endif
                </div>
            @endif
        </div>
    </div>
@endsection
