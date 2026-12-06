@props([
    'initials' => 'UP',
    'name' => null,
    'src' => null,
    'size' => 'md',
    'tone' => 'dark',
])

@php
    $sizeClasses = match ($size) {
        'sm' => 'w-8 h-8 text-xs',
        'lg' => 'w-12 h-12 text-base',
        default => 'w-9 h-9 text-xs',
    };

    $toneClasses = match ($tone) {
        'brand' => 'bg-upqua-brand text-white',
        'soft' => 'bg-upqua-brand-soft text-upqua-brand border border-sena-green/30',
        default => 'bg-upqua-dark text-white',
    };
@endphp

@if ($src)
    <img
        src="{{ $src }}"
        alt="{{ $name ?? $initials }}"
        {{ $attributes->merge([
            'class' => "rounded-full object-cover shrink-0 {$sizeClasses}",
        ]) }}
    />
@else
    <div
        role="img"
        aria-label="{{ $name ?? $initials }}"
        {{ $attributes->merge([
            'class' => "rounded-full font-semibold flex items-center justify-center shrink-0 select-none {$sizeClasses} {$toneClasses}",
        ]) }}
    >
        {{ $initials }}
    </div>
@endif
