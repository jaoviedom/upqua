@props([
    'id',
    'title',
    'subtitle' => null,
    'maxWidth' => 'max-w-[520px]',
])

<dialog
    id="{{ $id }}"
    closedby="any"
    aria-labelledby="{{ $id }}-title"
    {{ $attributes->merge([
        'class' => "w-[calc(100%-2rem)] {$maxWidth} rounded-2xl bg-upqua-surface border border-upqua-border p-0 shadow-xl text-upqua-ink",
    ]) }}
>
    <div class="p-6 sm:p-7 space-y-5">
        <div class="flex items-start justify-between gap-4">
            <div class="space-y-1">
                <h2 id="{{ $id }}-title" class="text-lg font-bold text-upqua-ink leading-snug">
                    {{ $title }}
                </h2>
                @if ($subtitle)
                    <p class="text-xs text-upqua-muted leading-relaxed">{{ $subtitle }}</p>
                @endif
            </div>

            <form method="dialog">
                <button
                    type="submit"
                    aria-label="Cerrar ventana"
                    class="rounded-lg p-1.5 text-upqua-muted hover:text-upqua-ink hover:bg-upqua-canvas transition-colors cursor-pointer"
                >
                    <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z" />
                    </svg>
                </button>
            </form>
        </div>

        <div class="space-y-4">
            {{ $slot }}
        </div>

        @isset($footer)
            <div class="flex flex-wrap items-center justify-end gap-2.5 pt-2 border-t border-upqua-border">
                {{ $footer }}
            </div>
        @endisset
    </div>
</dialog>
