@props([
    'id' => null,
    'label' => null,
    'srOnlyLabel' => false,
    'options' => [],
    'placeholder' => 'Selecciona una opción',
    'selected' => null,
    'error' => null,
])

@php
    $selectClasses = $error
        ? 'border-red-700 bg-white focus:border-red-700'
        : 'border-upqua-border bg-upqua-canvas focus:border-upqua-brand focus:bg-white';
@endphp

<div class="w-full space-y-1.5">
    @if ($label)
        <label
            @if($id) for="{{ $id }}" @endif
            class="{{ $srOnlyLabel ? 'sr-only' : 'block text-xs font-semibold text-upqua-muted' }}"
        >
            {{ $label }}
        </label>
    @endif

    <div class="relative">
        <select
            @if($id) id="{{ $id }}" @endif
            @if($error) aria-invalid="true" @endif
            {{ $attributes->merge([
                'class' => "w-full appearance-none rounded-lg border px-3 py-2.5 sm:py-2 pr-9 text-sm text-upqua-ink transition-colors cursor-pointer {$selectClasses}",
            ]) }}
        >
            @if ($placeholder)
                <option value="">{{ $placeholder }}</option>
            @endif

            @foreach ($options as $value => $text)
                @php
                    $optValue = is_array($text) ? ($text['value'] ?? $value) : $value;
                    $optLabel = is_array($text) ? ($text['label'] ?? $optValue) : $text;
                @endphp
                <option value="{{ $optValue }}" @selected((string) $selected === (string) $optValue)>
                    {{ $optLabel }}
                </option>
            @endforeach

            {{ $slot }}
        </select>

        <svg
            class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-upqua-muted"
            viewBox="0 0 20 20"
            fill="currentColor"
            aria-hidden="true"
        >
            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
        </svg>
    </div>

    @if ($error)
        <p class="text-xs font-medium text-red-700" role="alert">{{ $error }}</p>
    @endif
</div>
