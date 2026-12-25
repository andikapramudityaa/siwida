@props(['id'])

@error($id)
    <p {{ $attributes->merge(['class' => 'mt-2 flex items-start gap-1.5 text-xs font-medium text-clay']) }} role="alert">
        <x-lucide-circle-alert class="mt-0.5 h-3.5 w-3.5 shrink-0" />
        <span>{{ $message }}</span>
    </p>
@enderror
