@php
    $mockFichas = [
        [
            'id' => 1,
            'number' => '2875641',
            'program' => 'Análisis y Desarrollo de Software (ADSO)',
            'shift' => 'Mañana',
            'room' => 'Ambiente 304',
            'grace' => 15,
            'apprentices' => 28,
            'active' => true,
        ],
        [
            'id' => 2,
            'number' => '2901482',
            'program' => 'Gestión de Redes de Datos',
            'shift' => 'Tarde',
            'room' => 'Ambiente 201',
            'grace' => 10,
            'apprentices' => 24,
            'active' => true,
        ],
        [
            'id' => 3,
            'number' => '2843190',
            'program' => 'Diseño e Integración de Multimedia',
            'shift' => 'Noche',
            'room' => 'Laboratorio 105',
            'grace' => 15,
            'apprentices' => 22,
            'active' => true,
        ],
        [
            'id' => 4,
            'number' => '2798810',
            'program' => 'Sistemas Teleinformáticos',
            'shift' => 'Mañana',
            'room' => 'Ambiente 308',
            'grace' => 10,
            'apprentices' => 30,
            'active' => false,
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Upqua — Gestión de Fichas y Cursos</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-upqua-canvas text-upqua-ink antialiased flex flex-col">
    <x-playground-bar :show-qr-controls="false">
        <x-button size="sm" variant="secondary" id="pg-open-ficha-modal">
            + Abrir modal nueva ficha
        </x-button>
    </x-playground-bar>

    <x-navbar
        active="fichas"
        user-name="Laura Gómez"
        user-role="Administrador"
        user-initials="LG"
        context-text="Centro de Formación SENA"
    />

    <main class="flex-1 max-w-[1440px] w-full mx-auto px-4 sm:px-8 py-6 sm:py-8 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="space-y-1.5">
                <x-breadcrumbs :items="[
                    ['label' => 'Inicio', 'href' => route('prototypes.qr-attendance')],
                    ['label' => 'Fichas y Cursos'],
                ]" />
                <h1 class="text-xl sm:text-2xl font-bold text-upqua-ink tracking-tight">
                    Gestión de Cursos y Fichas
                </h1>
            </div>

            <x-button variant="primary" id="btn-new-ficha">
                Nueva ficha
            </x-button>
        </div>

        {{-- Estado Normal --}}
        <div data-view-state="normal" class="space-y-6">
            <x-card title="Fichas registradas" subtitle="Configura el programa, jornada, ambiente y periodo de gracia para la toma de asistencia por QR.">
                <x-slot:actions>
                    <div class="flex flex-wrap items-center gap-2">
                        <x-filter-pill :active="true" class="ficha-shift-btn" data-shift="all">Todas (4)</x-filter-pill>
                        <x-filter-pill class="ficha-shift-btn" data-shift="Mañana">Mañana</x-filter-pill>
                        <x-filter-pill class="ficha-shift-btn" data-shift="Tarde">Tarde</x-filter-pill>
                        <x-filter-pill class="ficha-shift-btn" data-shift="Noche">Noche</x-filter-pill>
                    </div>
                </x-slot:actions>

                <x-data-table
                    caption="Listado de fichas de formación"
                    :headers="[
                        ['label' => 'Ficha', 'sortable' => true, 'key' => 'number'],
                        ['label' => 'Programa de formación', 'sortable' => true, 'key' => 'program'],
                        ['label' => 'Jornada'],
                        ['label' => 'Ambiente'],
                        ['label' => 'Gracia', 'align' => 'center'],
                        ['label' => 'Aprendices', 'align' => 'right'],
                        ['label' => 'Estado'],
                        ['label' => 'Acciones', 'align' => 'right'],
                    ]"
                    pagination-text="Mostrando 4 de 4 fichas"
                >
                    <x-slot:toolbar>
                        <div class="w-full sm:w-80">
                            <x-input
                                id="ficha-search"
                                label="Buscar ficha o programa"
                                :sr-only-label="true"
                                placeholder="Buscar por número de ficha o programa..."
                            />
                        </div>
                        <div class="w-full sm:w-52">
                            <x-select
                                id="ficha-status-select"
                                label="Filtrar por estado"
                                :sr-only-label="true"
                                placeholder="Todos los estados"
                                :options="['active' => 'Solo activas', 'inactive' => 'Finalizadas']"
                            />
                        </div>
                    </x-slot:toolbar>

                    <tbody id="fichas-tbody" class="divide-y divide-upqua-border text-sm text-upqua-ink">
                        @foreach ($mockFichas as $ficha)
                            <tr
                                class="ficha-row hover:bg-upqua-canvas/60 transition-colors"
                                data-shift="{{ $ficha['shift'] }}"
                                data-status="{{ $ficha['active'] ? 'active' : 'inactive' }}"
                                data-search="{{ strtolower($ficha['number'] . ' ' . $ficha['program'] . ' ' . $ficha['room']) }}"
                            >
                                <td class="px-4 py-3.5 font-mono font-bold text-upqua-brand tabular-nums whitespace-nowrap">
                                    {{ $ficha['number'] }}
                                </td>
                                <td class="px-4 py-3.5 font-medium text-upqua-ink">
                                    {{ $ficha['program'] }}
                                </td>
                                <td class="px-4 py-3.5 text-upqua-muted whitespace-nowrap">
                                    {{ $ficha['shift'] }}
                                </td>
                                <td class="px-4 py-3.5 text-upqua-muted whitespace-nowrap">
                                    {{ $ficha['room'] }}
                                </td>
                                <td class="px-4 py-3.5 text-center font-mono text-xs tabular-nums">
                                    {{ $ficha['grace'] }} min
                                </td>
                                <td class="px-4 py-3.5 text-right font-mono tabular-nums">
                                    {{ $ficha['apprentices'] }}
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    @if ($ficha['active'])
                                        <x-status-badge status="ontime" label="Activa" />
                                    @else
                                        <x-status-badge status="pending" label="Finalizada" />
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                    <x-popover id="ficha-actions-{{ $ficha['id'] }}" trigger-label="Opciones">
                                        <div class="space-y-2 w-44">
                                            <p class="text-xs font-bold text-upqua-ink">Ficha {{ $ficha['number'] }}</p>
                                            <div class="flex flex-col gap-1">
                                                <a href="{{ route('prototypes.qr-attendance') }}" class="px-2.5 py-1.5 rounded-lg text-xs font-medium text-upqua-ink hover:bg-upqua-canvas">
                                                    Iniciar escáner QR
                                                </a>
                                                <a href="{{ route('prototypes.reports') }}" class="px-2.5 py-1.5 rounded-lg text-xs font-medium text-upqua-ink hover:bg-upqua-canvas">
                                                    Ver reporte de asistencia
                                                </a>
                                            </div>
                                        </div>
                                    </x-popover>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                    <x-slot:pagination>
                        <x-button size="sm" variant="ghost" disabled>Anterior</x-button>
                        <x-button size="sm" variant="ghost" disabled>Siguiente</x-button>
                    </x-slot:pagination>
                </x-data-table>
            </x-card>
        </div>

        {{-- Estado Cargando --}}
        <div data-view-state="loading" class="hidden space-y-4">
            <x-card>
                <div class="flex items-center justify-between mb-4">
                    <x-spinner label="Cargando fichas del centro de formación..." />
                </div>
                <x-skeleton :lines="5" />
            </x-card>
        </div>

        {{-- Estado Error --}}
        <div data-view-state="error" class="hidden">
            <x-alert-banner
                variant="error"
                title="No fue posible consultar las fichas"
                description="Ocurrió un fallo temporal al cargar el listado de cursos. Intenta nuevamente."
            >
                <x-slot:actions>
                    <x-button size="sm" variant="danger" data-pg-reset="normal">Reintentar</x-button>
                </x-slot:actions>
            </x-alert-banner>
        </div>

        {{-- Estado Vacío --}}
        <div data-view-state="empty" class="hidden">
            <x-empty-state
                title="Aún no hay fichas registradas"
                description="Crea la primera ficha de formación indicando su programa, jornada, ambiente y periodo de gracia."
            >
                <x-slot:actions>
                    <x-button size="sm" variant="primary" id="empty-new-ficha">Crear primera ficha</x-button>
                    <x-button size="sm" variant="ghost" data-pg-reset="normal">Restaurar datos</x-button>
                </x-slot:actions>
            </x-empty-state>
        </div>
    </main>

    <x-footer />

    <x-modal
        id="ficha-modal"
        title="Registrar nueva ficha"
        subtitle="Define los datos del curso y el periodo de gracia para el escaneo QR."
    >
        <form id="ficha-form" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-input id="new-ficha-number" label="Número de ficha" placeholder="Ej. 2910455" required />
                <x-select
                    id="new-ficha-shift"
                    label="Jornada"
                    :options="['Mañana' => 'Mañana', 'Tarde' => 'Tarde', 'Noche' => 'Noche']"
                    selected="Mañana"
                    required
                />
            </div>

            <x-input id="new-ficha-program" label="Nombre del programa" placeholder="Ej. Análisis y Desarrollo de Software" required />

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-input id="new-ficha-room" label="Ambiente" placeholder="Ej. Ambiente 304" required />
                <x-input id="new-ficha-grace" type="number" label="Periodo de gracia (minutos)" value="15" min="0" max="60" required />
            </div>

            <div class="rounded-xl bg-upqua-canvas border border-upqua-border p-3.5">
                <x-toggle
                    id="new-ficha-active"
                    label="Ficha activa para toma de asistencia"
                    description="Permite iniciar sesiones de escaneo QR inmediatamente."
                    :checked="true"
                />
            </div>

            <div class="flex justify-end gap-2.5 pt-2">
                <x-button type="button" variant="ghost" id="close-ficha-modal">Cancelar</x-button>
                <x-button type="submit" variant="primary">Guardar ficha</x-button>
            </div>
        </form>
    </x-modal>

    <script>
        (() => {
            const stateBtns = document.querySelectorAll('.pg-state-btn');
            const modal = document.getElementById('ficha-modal');
            const openModalBtns = [
                document.getElementById('btn-new-ficha'),
                document.getElementById('pg-open-ficha-modal'),
                document.getElementById('empty-new-ficha'),
            ].filter(Boolean);
            const closeBtn = document.getElementById('close-ficha-modal');
            const form = document.getElementById('ficha-form');
            const tbody = document.getElementById('fichas-tbody');
            const searchInput = document.getElementById('ficha-search');
            const statusSelect = document.getElementById('ficha-status-select');
            const shiftBtns = document.querySelectorAll('.ficha-shift-btn');

            let activeShift = 'all';

            function setViewState(targetState) {
                document.querySelectorAll('[data-view-state]').forEach((el) => {
                    el.classList.toggle('hidden', el.dataset.viewState !== targetState);
                });
                stateBtns.forEach((btn) => {
                    const active = btn.dataset.pgState === targetState;
                    btn.setAttribute('aria-pressed', active ? 'true' : 'false');
                    btn.classList.toggle('bg-upqua-brand', active);
                    btn.classList.toggle('text-white', active);
                    btn.classList.toggle('bg-white/10', !active);
                    btn.classList.toggle('text-white/85', !active);
                });
            }

            stateBtns.forEach((btn) => btn.addEventListener('click', () => setViewState(btn.dataset.pgState)));
            document.querySelectorAll('[data-pg-reset]').forEach((btn) => {
                btn.addEventListener('click', () => setViewState(btn.dataset.pgReset));
            });

            function filterRows() {
                const q = (searchInput?.value || '').trim().toLowerCase();
                const statusVal = statusSelect?.value || '';

                document.querySelectorAll('.ficha-row').forEach((row) => {
                    const matchShift = activeShift === 'all' || row.dataset.shift === activeShift;
                    const matchStatus = !statusVal || row.dataset.status === statusVal;
                    const matchSearch = !q || row.dataset.search.includes(q);
                    row.classList.toggle('hidden', !(matchShift && matchStatus && matchSearch));
                });
            }

            shiftBtns.forEach((btn) => {
                btn.addEventListener('click', () => {
                    activeShift = btn.dataset.shift;
                    shiftBtns.forEach((b) => {
                        const isAct = b === btn;
                        b.setAttribute('aria-pressed', isAct ? 'true' : 'false');
                        b.classList.toggle('bg-upqua-dark', isAct);
                        b.classList.toggle('text-white', isAct);
                        b.classList.toggle('border-upqua-dark', isAct);
                        b.classList.toggle('bg-upqua-surface', !isAct);
                        b.classList.toggle('text-upqua-ink', !isAct);
                        b.classList.toggle('border-upqua-border', !isAct);
                    });
                    filterRows();
                });
            });

            searchInput?.addEventListener('input', filterRows);
            statusSelect?.addEventListener('change', filterRows);

            openModalBtns.forEach((btn) => btn.addEventListener('click', () => modal?.showModal()));
            closeBtn?.addEventListener('click', () => modal?.close());

            form?.addEventListener('submit', (e) => {
                e.preventDefault();
                const num = document.getElementById('new-ficha-number').value.trim();
                const prog = document.getElementById('new-ficha-program').value.trim();
                const shift = document.getElementById('new-ficha-shift').value;
                const room = document.getElementById('new-ficha-room').value.trim();
                const grace = document.getElementById('new-ficha-grace').value || '15';
                const active = document.getElementById('new-ficha-active').checked;

                if (!num || !prog || !room) return;

                const tr = document.createElement('tr');
                tr.className = 'ficha-row hover:bg-upqua-canvas/60 transition-colors';
                tr.dataset.shift = shift;
                tr.dataset.status = active ? 'active' : 'inactive';
                tr.dataset.search = `${num} ${prog} ${room}`.toLowerCase();
                tr.innerHTML = `
                    <td class="px-4 py-3.5 font-mono font-bold text-upqua-brand tabular-nums whitespace-nowrap">${num}</td>
                    <td class="px-4 py-3.5 font-medium text-upqua-ink">${prog}</td>
                    <td class="px-4 py-3.5 text-upqua-muted whitespace-nowrap">${shift}</td>
                    <td class="px-4 py-3.5 text-upqua-muted whitespace-nowrap">${room}</td>
                    <td class="px-4 py-3.5 text-center font-mono text-xs tabular-nums">${grace} min</td>
                    <td class="px-4 py-3.5 text-right font-mono tabular-nums">0</td>
                    <td class="px-4 py-3.5 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold ${active ? 'bg-upqua-brand-soft text-upqua-brand' : 'bg-upqua-subtle text-upqua-muted'}">
                            ${active ? 'Activa' : 'Finalizada'}
                        </span>
                    </td>
                    <td class="px-4 py-3.5 text-right text-xs text-upqua-muted">Recién creada</td>
                `;
                tbody.prepend(tr);
                setViewState('normal');
                form.reset();
                modal.close();
            });
        })();
    </script>
</body>
</html>
