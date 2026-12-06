@props([
    'items' => [],
])

<nav aria-label="Ruta de navegación" class="text-xs text-upqua-muted">
    <ol class="flex flex-wrap items-center gap-1.5">
        @foreach ($items as $index => $item)
            @php $isLast = $index === count($items) - 1; @endphp
            <li class="inline-flex items-center gap-1.5">
                @if (!$isLast && !empty($item['href']))
                    <a href="{{ $item['href'] }}" class="hover:text-upqua-ink font-medium transition-colors">
                        {{ $item['label'] }}
                    </a>
                @else
                    <span @if($isLast) aria-current="page" class="font-semibold text-upqua-ink" @endif>
                        {{ $item['label'] }}
                    </span>
                @endif

                @if (!$isLast)
                    <svg class="w-3.5 h-3.5 text-upqua-muted/70" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                    </svg>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
