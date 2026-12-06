@props([
    'tabs' => [],
    'active' => null,
    'groupId' => 'tabs-' . uniqid(),
])

@php
    $firstId = $active ?? ($tabs[0]['id'] ?? null);
@endphp

<div class="space-y-4" data-tabs-root="{{ $groupId }}">
    <div
        role="tablist"
        aria-label="Pestañas de sección"
        class="inline-flex flex-wrap items-center gap-1 rounded-xl bg-upqua-subtle p-1"
    >
        @foreach ($tabs as $tab)
            @php $isSelected = $tab['id'] === $firstId; @endphp
            <button
                type="button"
                role="tab"
                id="{{ $groupId }}-tab-{{ $tab['id'] }}"
                aria-controls="{{ $groupId }}-panel-{{ $tab['id'] }}"
                aria-selected="{{ $isSelected ? 'true' : 'false' }}"
                data-tab-target="{{ $tab['id'] }}"
                class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition-colors cursor-pointer {{ $isSelected ? 'bg-upqua-surface text-upqua-ink shadow-xs' : 'text-upqua-muted hover:text-upqua-ink' }}"
            >
                {{ $tab['label'] }}
                @if (isset($tab['count']))
                    <span class="ml-1 font-mono text-[11px] text-upqua-muted tabular-nums">({{ $tab['count'] }})</span>
                @endif
            </button>
        @endforeach
    </div>

    <div>
        {{ $slot }}
    </div>
</div>
