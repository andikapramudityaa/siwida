@props(['label' => 'Ganti tema ke mode gelap'])

<button type="button" data-theme-toggle aria-label="{{ $label }}" aria-pressed="false" title="Ganti tema"
    {{ $attributes->merge(['class' => 'theme-toggle']) }}>
    <x-lucide-sun data-theme-icon="sun" class="h-[18px] w-[18px]" aria-hidden="true" />
    <x-lucide-moon data-theme-icon="moon" class="h-[18px] w-[18px]" aria-hidden="true" />
</button>
