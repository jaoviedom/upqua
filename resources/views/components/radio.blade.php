@props([
    'id' => null,
    'name' => null,
    'value' => '',
    'label' => null,
    'description' => null,
    'checked' => false,
])

<label @if($id) for="{{ $id }}" @endif class="flex items-start gap-2.5 cursor-pointer select-none">
    <input
        @if($id) id="{{ $id }}" @endif
        @if($name) name="{{ $name }}" @endif
        type="radio"
        value="{{ $value }}"
        @checked($checked)
        {{ $attributes->merge([
            'class' => 'mt-0.5 h-4 w-4 border-upqua-border text-upqua-brand focus:ring-sena-green cursor-pointer',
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
