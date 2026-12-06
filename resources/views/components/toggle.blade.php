@props([
    'id' => null,
    'label' => null,
    'description' => null,
    'checked' => false,
])

<label @if($id) for="{{ $id }}" @endif class="inline-flex items-center justify-between gap-3 cursor-pointer select-none">
    @if ($label || $description)
        <span class="text-sm leading-snug">
            @if ($label)
                <span class="font-medium text-upqua-ink block">{{ $label }}</span>
            @endif
            @if ($description)
                <span class="text-xs text-upqua-muted block">{{ $description }}</span>
            @endif
        </span>
    @endif

    <span class="relative inline-flex items-center shrink-0">
        <input
            @if($id) id="{{ $id }}" @endif
            type="checkbox"
            role="switch"
            @checked($checked)
            {{ $attributes->merge([
                'class' => 'peer sr-only',
            ]) }}
        />
        <span class="w-10 h-6 rounded-full bg-upqua-border transition-colors peer-checked:bg-upqua-brand peer-focus-visible:outline-2 peer-focus-visible:outline-sena-green peer-focus-visible:outline-offset-2"></span>
        <span class="absolute left-0.5 top-0.5 w-5 h-5 rounded-full bg-white shadow-sm transition-transform peer-checked:translate-x-4"></span>
    </span>
</label>
