@if (session()->has('success'))
    <div data-flash
        class="mb-6 flex items-start gap-3 rounded-2xl border border-forest-500/20 bg-forest-100 px-4 py-3.5 text-sm text-forest-800 shadow-[0_12px_30px_-24px_rgba(11,47,36,0.5)] transition-all duration-300"
        role="status">
        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-forest-500/15 text-forest-600">
            <x-lucide-check-circle-2 class="h-4 w-4" />
        </span>
        <p class="flex-1 pt-0.5 leading-relaxed font-medium">{{ session('success') }}</p>
        <button type="button" data-flash-close aria-label="Tutup notifikasi"
            class="flex h-6 w-6 shrink-0 cursor-pointer items-center justify-center rounded-full text-forest-700/50 transition-colors hover:bg-forest-500/10 hover:text-forest-900">
            <x-lucide-x class="h-3.5 w-3.5" />
        </button>
    </div>
@endif
