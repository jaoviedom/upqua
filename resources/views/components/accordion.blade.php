@props([
    'items' => [],
])

<div {{ $attributes->merge(['class' => 'divide-y divide-upqua-border rounded-xl border border-upqua-border bg-upqua-surface']) }}>
    @foreach ($items as $item)
        <details class="group" @if(!empty($item['open'])) open @endif>
            <summary class="flex items-center justify-between gap-3 px-4 py-3.5 text-sm font-semibold text-upqua-ink cursor-pointer list-none hover:bg-upqua-canvas/70 transition-colors">
                <span>{{ $item['title'] }}</span>
                <svg class="w-4 h-4 text-upqua-muted shrink-0 transition-transform group-open:rotate-180" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                </svg>
            </summary>
            <div class="px-4 pb-4 pt-1 text-sm text-upqua-muted leading-relaxed">
                {{ $item['content'] }}
            </div>
        </details>
    @endforeach

    {{ $slot }}
</div>
