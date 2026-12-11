@props(['label', 'value', 'icon'])
<x-ui.card class="flex items-center justify-between gap-3">
    <div>
        <p class="text-sm text-slate-600">{{ $label }}</p>
        <p class="text-3xl font-extrabold">{{ $value }}</p>
    </div>
    <i data-lucide="{{ $icon }}" class="size-8 text-brand"></i>
</x-ui.card>
