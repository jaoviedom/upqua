@props([
    'id' => 'popover-' . uniqid(),
    'triggerLabel' => 'Opciones',
    'triggerVariant' => 'ghost',
    'triggerSize' => 'sm',
])

<div class="inline-block relative">
    <x-button
        type="button"
        :variant="$triggerVariant"
        :size="$triggerSize"
        popovertarget="{{ $id }}"
        popovertargetaction="toggle"
    >
        {{ $triggerLabel }}
    </x-button>

    <div
        id="{{ $id }}"
        popover="auto"
        {{ $attributes->merge([
            'class' => 'm-auto sm:m-0 rounded-xl border border-upqua-border bg-upqua-surface p-3.5 text-sm text-upqua-ink shadow-lg max-w-xs',
        ]) }}
    >
        {{ $slot }}
    </div>
</div>
