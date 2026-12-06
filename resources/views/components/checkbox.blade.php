@props([
    'id' => null,
    'label' => null,
    'description' => null,
    'checked' => false,
    'error' => null,
])

<div class="space-y-1">
    <label @if($id) for="{{ $id }}" @endif class="inline-flex items-start gap-2.5 cursor-pointer select-none">
        <input
            @if($id) id="{{ $id }}" @endif
            type="checkbox"
            @checked($checked)
            {{ $attributes->merge([
                'class' => 'mt-0.5 h-4 w-4 rounded border-upqua-border text-upqua-brand focus:ring-sena-green cursor-pointer',
            ]) }}
        />
        <span class="text-sm leading-snug">
            @if ($label)
                <span class="font-medium text-upqua-ink block">{{ $label }}</span>
            @endif
            @if ($description)
                <span class="text-xs text-upqua-muted block mt-0.5">{{ $description }}</span>
            @endif
            {{ $slot }}
        </span>
    </label>

    @if ($error)
        <p class="text-xs font-medium text-red-700 pl-6" role="alert">{{ $error }}</p>
    @endif
</div>
