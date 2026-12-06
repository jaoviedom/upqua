@props([
    'size' => 'md',
    'label' => 'Cargando...',
])

@php
    $sizeClasses = match ($size) {
        'sm' => 'w-4 h-4 border-2',
        'lg' => 'w-8 h-8 border-[3px]',
        default => 'w-5 h-5 border-2',
    };
@endphp

<span role="status" {{ $attributes->merge(['class' => 'inline-flex items-center gap-2 text-xs font-medium text-upqua-muted']) }}>
    <span class="rounded-full border-upqua-border border-t-upqua-brand animate-spin {{ $sizeClasses }}" aria-hidden="true"></span>
    <span>{{ $label }}</span>
</span>
