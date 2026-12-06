@php
    $mockJustifications = [
        [
            'id' => 1,
            'name' => 'Andrés Felipe Castro',
            'initials' => 'AC',
            'ficha' => '2875641',
            'type' => 'No programada',
            'reason' => 'Incapacidad médica',
            'date' => '04 Dic 2026',
            'pdf' => 'incapacidad-eps-4821.pdf (640 KB)',
            'status' => 'pending',
        ],
        [
            'id' => 2,
            'name' => 'Daniela Fernanda Ruiz',
            'initials' => 'DR',
            'ficha' => '2875641',
            'type' => 'Programada',
            'reason' => 'Requerimiento laboral (día 1/3)',
            'date' => '07 Dic 2026',
            'pdf' => 'carta-empresa-dic.pdf (412 KB)',
            'status' => 'ontime',
        ],
        [
            'id' => 3,
            'name' => 'Juan Pablo Herrera',
            'initials' => 'JH',
            'ficha' => '2901482',
            'type' => 'No programada',
            'reason' => 'Caso no taxativo con soporte',
            'date' => '03 Dic 2026',
            'pdf' => 'constancia-calamidad.pdf (1.1 MB)',
            'status' => 'pending',
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Upqua — Reportes y Revisión de Soportes</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-upqua-canvas text-upqua-ink antialiased flex flex-col">
    <x-playground-bar :show-qr-controls="false">
        <button
            type="button"
            id="pg-toggle-role"
            class="px-3 py-1 rounded-md text-xs font-medium bg-white/15 text-white hover:bg-white/25 transition-colors cursor-pointer"
        >
            Vista rol: <span id="pg-role-label" class="font-mono font-bold text-emerald-300">Instructor</span>
        </button>
    </x-playground-bar>

    <x-navbar
        active="reports"
        user-name="Ing. Carlos Mendoza"
        user-role="Instructor / Coordinador"
        user-initials="CM"
        context-text="Reportes · Centro SENA"
    />

    <main class="flex-1 max-w-[1440px] w-full mx-auto px-4 sm:px-8 py-6 sm:py-8 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="space-y-1.5">
                <x-breadcrumbs :items="[
                    ['label' => 'Inicio', 'href' => route('prototypes.qr-attendance')],
                    ['label' => 'Reportes y Soportes'],
                ]" />
                <h1 class="text-xl sm:text-2xl font-bold text-upqua-ink tracking-tight">
                    Reportes de Asistencia y Soportes Art. 28º
                </h1>
            </div>

            <x-button variant="secondary" id="btn-export-report">
                Exportar resumen
            </x-button>
        </div>

        <div id="readonly-banner" class="hidden">
            <x-alert-banner
                variant="info"
                title="Modo Coordinador Académico (Solo lectura)"
                description="Puedes consultar reportes e inspeccionar soportes PDF, pero las acciones de aprobación o rechazo están deshabilitadas para este rol."
            />
        </div>

        <div data-view-state="normal" class="grid grid-cols-1 lg:grid-cols-[260px_1fr] gap-6 items-start">
            <x-sidebar
                title="Filtros rápidos"
                :items="[
                    ['label' => 'Todas las solicitudes', 'href' => '#', 'active' => true, 'badge' => '3'],
                    ['label' => 'Pendientes de revisión', 'href' => '#', 'badge' => '2'],
                    ['label' => 'Ficha 2875641 (ADSO)', 'href' => '#', 'badge' => '2'],
                    ['label' => 'Ficha 2901482 (Redes)', 'href' => '#', 'badge' => '1'],
                ]"
            />

            <x-card title="Bandeja de justificaciones y reportes" subtitle="Soportes PDF (< 2 MB) recibidos según los plazos de Colombia.">
                <x-data-table
                    caption="Justificaciones de inasistencia por aprendiz"
                    :headers="[
                        'Aprendiz',
                        'Ficha',
                        'Tipo y causal',
                        'Soporte PDF',
                        'Estado',
                        ['label' => 'Acciones', 'align' => 'right'],
                    ]"
                    pagination-text="Mostrando 3 de 3 registros"
                >
                    @foreach ($mockJustifications as $row)
                        <tr class="hover:bg-upqua-canvas/60 transition-colors">
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-2.5">
                                    <x-avatar :initials="$row['initials']" :name="$row['name']" size="sm" tone="soft" />
                                    <div>
                                        <p class="font-semibold text-upqua-ink">{{ $row['name'] }}</p>
                                        <p class="text-xs text-upqua-muted tabular-nums">{{ $row['date'] }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 font-mono text-xs font-bold text-upqua-brand tabular-nums">
                                {{ $row['ficha'] }}
                            </td>
                            <td class="px-4 py-3.5">
                                <p class="text-xs font-semibold text-upqua-ink">{{ $row['type'] }}</p>
                                <p class="text-xs text-upqua-muted">{{ $row['reason'] }}</p>
                            </td>
                            <td class="px-4 py-3.5 font-mono text-xs text-upqua-muted">
                                {{ $row['pdf'] }}
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <x-status-badge
                                    :status="$row['status']"
                                    :label="$row['status'] === 'ontime' ? 'Aprobada' : 'Pendiente'"
                                />
                            </td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <x-button
                                        size="sm"
                                        variant="ghost"
                                        class="open-support-btn"
                                        data-name="{{ $row['name'] }}"
                                        data-pdf="{{ $row['pdf'] }}"
                                        data-reason="{{ $row['reason'] }}"
                                    >
                                        Ver PDF
                                    </x-button>
                                    <x-button
                                        size="sm"
                                        variant="primary"
                                        class="instructor-only-action"
                                    >
                                        Aprobar
                                    </x-button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </x-data-table>
            </x-card>
        </div>

        <div data-view-state="loading" class="hidden">
            <x-card>
                <div class="mb-4"><x-spinner label="Generando consolidado de reportes..." /></div>
                <x-skeleton :lines="5" />
            </x-card>
        </div>

        <div data-view-state="error" class="hidden">
            <x-alert-banner
                variant="error"
                title="Error al cargar el reporte"
                description="No fue posible consultar los soportes de inasistencia en este momento."
            >
                <x-slot:actions>
                    <x-button size="sm" variant="danger" data-pg-reset="normal">Reintentar</x-button>
                </x-slot:actions>
            </x-alert-banner>
        </div>

        <div data-view-state="empty" class="hidden">
            <x-empty-state
                title="No hay justificaciones pendientes"
                description="Todas las inasistencias de la ficha seleccionada han sido revisadas."
            >
                <x-slot:actions>
                    <x-button size="sm" variant="ghost" data-pg-reset="normal">Restaurar datos</x-button>
                </x-slot:actions>
            </x-empty-state>
        </div>
    </main>

    <x-footer />

    <x-modal
        id="support-modal"
        title="Inspección de soporte PDF"
        subtitle="Archivo almacenado localmente en el servidor privado del centro."
    >
        <div class="space-y-3">
            <p id="support-modal-meta" class="text-sm font-semibold text-upqua-ink"></p>
            <div class="rounded-xl border border-upqua-border bg-upqua-canvas p-6 text-center space-y-2">
                <p class="font-mono text-xs text-upqua-muted" id="support-modal-file"></p>
                <p class="text-xs text-upqua-muted">Vista previa simulada del documento PDF (&lt; 2 MB).</p>
            </div>
        </div>

        <x-slot:footer>
            <form method="dialog" class="flex items-center gap-2">
                <x-button type="submit" variant="ghost">Cerrar</x-button>
                <x-button type="submit" variant="primary" class="instructor-only-action">Aprobar soporte</x-button>
            </form>
        </x-slot:footer>
    </x-modal>

    <script>
        (() => {
            const stateBtns = document.querySelectorAll('.pg-state-btn');
            const roleBtn = document.getElementById('pg-toggle-role');
            const roleLabel = document.getElementById('pg-role-label');
            const readonlyBanner = document.getElementById('readonly-banner');
            const instructorActions = document.querySelectorAll('.instructor-only-action');
            const supportModal = document.getElementById('support-modal');
            const supportMeta = document.getElementById('support-modal-meta');
            const supportFile = document.getElementById('support-modal-file');

            let isCoordinator = false;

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

            roleBtn?.addEventListener('click', () => {
                isCoordinator = !isCoordinator;
                roleLabel.textContent = isCoordinator ? 'Coordinador (Solo lectura)' : 'Instructor';
                roleLabel.className = isCoordinator ? 'font-mono font-bold text-amber-300' : 'font-mono font-bold text-emerald-300';
                readonlyBanner.classList.toggle('hidden', !isCoordinator);
                instructorActions.forEach((el) => {
                    el.classList.toggle('hidden', isCoordinator);
                });
            });

            document.querySelectorAll('.open-support-btn').forEach((btn) => {
                btn.addEventListener('click', () => {
                    supportMeta.textContent = `${btn.dataset.name} — ${btn.dataset.reason}`;
                    supportFile.textContent = btn.dataset.pdf;
                    supportModal?.showModal();
                });
            });
        })();
    </script>
</body>
</html>
