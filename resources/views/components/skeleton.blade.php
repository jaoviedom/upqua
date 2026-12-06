@props([
    'variant' => 'line',
    'lines' => 3,
])

@if ($variant === 'card')
    <div {{ $attributes->merge(['class' => 'rounded-2xl border border-upqua-border bg-upqua-surface p-5 space-y-3 animate-pulse']) }} aria-hidden="true">
        <div class="h-4 w-1/3 rounded bg-upqua-subtle"></div>
        <div class="h-3 w-2/3 rounded bg-upqua-subtle"></div>
        <div class="h-20 w-full rounded-xl bg-upqua-subtle"></div>
    </div>
@else
    <div {{ $attributes->merge(['class' => 'space-y-2.5 animate-pulse']) }} aria-hidden="true">
        @for ($i = 0; $i < $lines; $i++)
            <div class="h-3.5 rounded bg-upqua-subtle {{ $i === $lines - 1 ? 'w-3/5' : 'w-full' }}"></div>
        @endfor
    </div>
@endif
