@props([
    'title' => 'Menú de navegación',
    'items' => [],
])

<aside
    aria-label="{{ $title }}"
    {{ $attributes->merge([
        'class' => 'bg-upqua-surface border border-upqua-border rounded-2xl p-4 space-y-2',
    ]) }}
>
    <p class="px-2.5 py-1 text-xs font-bold uppercase tracking-wide text-upqua-muted">
        {{ $title }}
    </p>

    <nav class="space-y-1">
        @foreach ($items as $item)
            @php $active = $item['active'] ?? false; @endphp
            <a
                href="{{ $item['href'] ?? '#' }}"
                @if($active) aria-current="page" @endif
                class="flex items-center justify-between gap-2 px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ $active ? 'bg-upqua-brand-soft text-upqua-brand font-semibold' : 'text-upqua-ink hover:bg-upqua-canvas' }}"
            >
                <span>{{ $item['label'] }}</span>
                @if (!empty($item['badge']))
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold tabular-nums {{ $active ? 'bg-upqua-brand text-white' : 'bg-upqua-subtle text-upqua-muted' }}">
                        {{ $item['badge'] }}
                    </span>
                @endif
            </a>
        @endforeach

        {{ $slot }}
    </nav>
</aside>
