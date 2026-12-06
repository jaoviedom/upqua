@props([
    'title' => 'Sin registros',
    'description' => 'No hay información disponible para mostrar en este momento.',
    'actionLabel' => null,
])

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-dashed border-upqua-border bg-upqua-surface px-6 py-12 text-center space-y-3']) }}>
    <div class="mx-auto w-11 h-11 rounded-xl bg-upqua-subtle text-upqua-muted flex items-center justify-center" aria-hidden="true">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
        </svg>
    </div>

    <div class="max-w-md mx-auto space-y-1">
        <h3 class="text-sm font-bold text-upqua-ink">{{ $title }}</h3>
        <p class="text-xs text-upqua-muted leading-relaxed">{{ $description }}</p>
    </div>

    @if ($actionLabel || isset($actions))
        <div class="pt-1 flex justify-center gap-2">
            @isset($actions)
                {{ $actions }}
            @elseif ($actionLabel)
                <x-button variant="primary" size="sm">{{ $actionLabel }}</x-button>
            @endisset
        </div>
    @endif
</div>
