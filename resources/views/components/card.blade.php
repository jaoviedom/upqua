@props([
    'title' => null,
    'subtitle' => null,
    'padding' => 'p-5 sm:p-6',
])

<section
    {{ $attributes->merge([
        'class' => "bg-upqua-surface border border-upqua-border rounded-2xl {$padding}",
    ]) }}
>
    @if ($title || isset($actions))
        <div class="flex flex-wrap items-start justify-between gap-3 mb-4">
            <div class="space-y-0.5">
                @if ($title)
                    <h2 class="text-base font-bold text-upqua-ink leading-snug">{{ $title }}</h2>
                @endif
                @if ($subtitle)
                    <p class="text-xs text-upqua-muted leading-relaxed">{{ $subtitle }}</p>
                @endif
            </div>

            @isset($actions)
                <div class="flex flex-wrap items-center gap-2">
                    {{ $actions }}
                </div>
            @endisset
        </div>
    @endif

    {{ $slot }}
</section>
