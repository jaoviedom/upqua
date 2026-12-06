@props([
    'headers' => [],
    'caption' => null,
    'paginationText' => null,
])

<div {{ $attributes->merge(['class' => 'space-y-3']) }}>
    @isset($toolbar)
        <div class="flex flex-wrap items-center justify-between gap-3">
            {{ $toolbar }}
        </div>
    @endisset

    <div class="overflow-x-auto rounded-xl border border-upqua-border bg-upqua-surface">
        <table class="w-full text-left border-collapse">
            @if ($caption)
                <caption class="sr-only">{{ $caption }}</caption>
            @endif

            @if (!empty($headers))
                <thead class="bg-upqua-canvas border-b border-upqua-border">
                    <tr>
                        @foreach ($headers as $header)
                            @php
                                $label = is_array($header) ? ($header['label'] ?? '') : $header;
                                $sortable = is_array($header) && !empty($header['sortable']);
                                $align = is_array($header) ? ($header['align'] ?? 'left') : 'left';
                                $alignClass = $align === 'right' ? 'text-right' : ($align === 'center' ? 'text-center' : 'text-left');
                            @endphp
                            <th scope="col" class="px-4 py-3 text-xs font-bold uppercase tracking-wide text-upqua-muted whitespace-nowrap {{ $alignClass }}">
                                @if ($sortable)
                                    <button
                                        type="button"
                                        data-sort-col="{{ $header['key'] ?? '' }}"
                                        class="inline-flex items-center gap-1 hover:text-upqua-ink transition-colors cursor-pointer"
                                    >
                                        <span>{{ $label }}</span>
                                        <svg class="w-3.5 h-3.5 opacity-60" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M10 3a.75.75 0 01.55.24l3.25 3.5a.75.75 0 11-1.1 1.02L10 4.852 7.3 7.76a.75.75 0 01-1.1-1.02l3.25-3.5A.75.75 0 0110 3zm-3.76 9.2a.75.75 0 011.06.04l2.7 2.908 2.7-2.908a.75.75 0 111.1 1.02l-3.25 3.5a.75.75 0 01-1.1 0l-3.25-3.5a.75.75 0 01.04-1.06z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                @else
                                    {{ $label }}
                                @endif
                            </th>
                        @endforeach
                    </tr>
                </thead>
            @endif

            <tbody class="divide-y divide-upqua-border text-sm text-upqua-ink">
                {{ $slot }}
            </tbody>
        </table>
    </div>

    @if ($paginationText || isset($pagination))
        <div class="flex flex-wrap items-center justify-between gap-3 text-xs text-upqua-muted">
            <p class="tabular-nums">{{ $paginationText }}</p>
            @isset($pagination)
                <div class="flex items-center gap-1.5">
                    {{ $pagination }}
                </div>
            @endisset
        </div>
    @endif
</div>
