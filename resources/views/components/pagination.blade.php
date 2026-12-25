@props(['paginator'])

@if ($paginator->hasPages())
    @php
        $currentPage = $paginator->currentPage();
        $lastPage = $paginator->lastPage();
        $startPage = max(1, $currentPage - 2);
        $endPage = min($lastPage, $currentPage + 2);
        $pageUrls = $paginator->getUrlRange($startPage, $endPage);
    @endphp

    <nav role="navigation" aria-label="Navigasi halaman"
        class="mt-10 flex flex-col items-center justify-between gap-4 sm:flex-row">
        <p class="text-xs text-muted">
            Menampilkan
            <span class="font-bold text-forest-800">{{ $paginator->firstItem() }}</span>
            –
            <span class="font-bold text-forest-800">{{ $paginator->lastItem() }}</span>
            dari
            <span class="font-bold text-forest-800">{{ $paginator->total() }}</span>
            hasil
        </p>

        <div class="flex items-center gap-1.5">
            @if ($paginator->onFirstPage())
                <span aria-disabled="true"
                    class="flex h-10 w-10 cursor-not-allowed items-center justify-center rounded-xl border border-forest-900/5 bg-white/50 text-muted/40">
                    <x-lucide-chevron-left class="h-4 w-4" />
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya"
                    class="flex h-10 w-10 items-center justify-center rounded-xl border border-forest-900/10 bg-white text-forest-800 transition-all duration-300 hover:-translate-y-0.5 hover:border-forest-900/25 hover:bg-forest-50">
                    <x-lucide-chevron-left class="h-4 w-4" />
                </a>
            @endif

            @if ($startPage > 1)
                <a href="{{ $paginator->url(1) }}"
                    class="hidden h-10 min-w-10 items-center justify-center rounded-xl border border-forest-900/10 bg-white px-2 text-sm font-bold text-forest-800 transition-all duration-300 hover:-translate-y-0.5 hover:border-forest-900/25 hover:bg-forest-50 sm:flex">
                    1
                </a>
                @if ($startPage > 2)
                    <span class="hidden h-10 w-8 items-center justify-center text-sm font-semibold text-muted sm:flex">…</span>
                @endif
            @endif

            @foreach ($pageUrls as $page => $url)
                @if ($page == $currentPage)
                    <span aria-current="page"
                        class="flex h-10 min-w-10 items-center justify-center rounded-xl bg-forest-900 px-2 text-sm font-bold text-white shadow-[0_12px_24px_-14px_rgba(11,47,36,0.8)]">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $url }}"
                        class="flex h-10 min-w-10 items-center justify-center rounded-xl border border-forest-900/10 bg-white px-2 text-sm font-bold text-forest-800 transition-all duration-300 hover:-translate-y-0.5 hover:border-forest-900/25 hover:bg-forest-50">
                        {{ $page }}
                    </a>
                @endif
            @endforeach

            @if ($endPage < $lastPage)
                @if ($endPage < $lastPage - 1)
                    <span class="hidden h-10 w-8 items-center justify-center text-sm font-semibold text-muted sm:flex">…</span>
                @endif
                <a href="{{ $paginator->url($lastPage) }}"
                    class="hidden h-10 min-w-10 items-center justify-center rounded-xl border border-forest-900/10 bg-white px-2 text-sm font-bold text-forest-800 transition-all duration-300 hover:-translate-y-0.5 hover:border-forest-900/25 hover:bg-forest-50 sm:flex">
                    {{ $lastPage }}
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya"
                    class="flex h-10 w-10 items-center justify-center rounded-xl border border-forest-900/10 bg-white text-forest-800 transition-all duration-300 hover:-translate-y-0.5 hover:border-forest-900/25 hover:bg-forest-50">
                    <x-lucide-chevron-right class="h-4 w-4" />
                </a>
            @else
                <span aria-disabled="true"
                    class="flex h-10 w-10 cursor-not-allowed items-center justify-center rounded-xl border border-forest-900/5 bg-white/50 text-muted/40">
                    <x-lucide-chevron-right class="h-4 w-4" />
                </span>
            @endif
        </div>
    </nav>
@endif
