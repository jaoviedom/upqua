@props([
    'states' => [
        ['id' => 'normal', 'label' => 'Normal'],
        ['id' => 'loading', 'label' => 'Cargando'],
        ['id' => 'error', 'label' => 'Error'],
        ['id' => 'empty', 'label' => 'Vacío'],
    ],
    'showQrControls' => true,
])

<aside
    aria-label="Barra de controles del prototipo"
    class="sticky top-0 z-40 bg-upqua-dark text-white border-b border-white/10"
>
    <div class="max-w-[1440px] mx-auto px-4 sm:px-8 py-2.5 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
            <span class="font-mono text-[11px] font-bold tracking-wider uppercase text-emerald-300/90 mr-1">
                Playground
            </span>
            <div class="inline-flex items-center gap-1.5" role="group" aria-label="Estados de la pantalla">
                @foreach ($states as $state)
                    <button
                        type="button"
                        data-pg-state="{{ $state['id'] }}"
                        aria-pressed="{{ $state['id'] === 'normal' ? 'true' : 'false' }}"
                        class="pg-state-btn px-3 py-1 rounded-md text-xs font-medium transition-colors cursor-pointer {{ $state['id'] === 'normal' ? 'bg-upqua-brand text-white' : 'bg-white/10 text-white/85 hover:bg-white/20' }}"
                    >
                        {{ $state['label'] }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if ($showQrControls)
                <button
                    type="button"
                    id="pg-toggle-grace"
                    class="px-3 py-1 rounded-md text-xs font-medium bg-white/10 text-white/90 hover:bg-white/20 transition-colors cursor-pointer"
                >
                    Gracia: <span id="pg-grace-label" class="font-mono font-bold text-amber-300">Vencida</span>
                </button>
                <button
                    type="button"
                    id="pg-sim-ontime"
                    class="px-3 py-1 rounded-md text-xs font-medium bg-white/12 text-white hover:bg-white/20 transition-colors cursor-pointer"
                >
                    Simular QR a tiempo
                </button>
                <button
                    type="button"
                    id="pg-sim-late"
                    class="px-3 py-1 rounded-md text-xs font-semibold bg-amber-100 text-amber-900 hover:bg-amber-200 transition-colors cursor-pointer"
                >
                    Simular QR tarde + penitencia
                </button>
            @endif

            {{ $slot }}
        </div>
    </div>
</aside>
