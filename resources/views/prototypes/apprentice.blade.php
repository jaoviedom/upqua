@php
    $mockHistory = [
        ['date' => '05 Dic 2026', 'time' => '07:22', 'status' => 'late', 'detail' => 'Penitencia: Resumen técnico 3 min'],
        ['date' => '04 Dic 2026', 'time' => '06:58', 'status' => 'ontime', 'detail' => 'Ingreso dentro del periodo de gracia'],
        ['date' => '02 Dic 2026', 'time' => '—', 'status' => 'pending', 'detail' => 'Inasistencia justificada (Aprobada)'],
        ['date' => '01 Dic 2026', 'time' => '07:03', 'status' => 'ontime', 'detail' => 'Ingreso dentro del periodo de gracia'],
    ];

    $art28Rules = [
        [
            'title' => 'Inasistencias programadas (mínimo 1 día de anterioridad)',
            'open' => true,
            'content' => 'Deben informarse al instructor con al menos 1 día de antelación. Para requerimientos laborales excepcionales el tope es de 3 días por trimestre (continuos o por intervalos). Para actividades religiosas se requiere aviso previo y plan de trabajo acordado.',
        ],
        [
            'title' => 'Inasistencias no programadas (dentro de los 5 días hábiles siguientes)',
            'content' => 'Se reportan dentro de los 5 días hábiles siguientes en Colombia adjuntando soportes demostrativos. Casos no taxativos con soporte válido son valorados por el instructor.',
        ],
        [
            'title' => 'Formato obligatorio de soportes (PDF < 2 MB)',
            'content' => 'Todo documento probatorio (incapacidad médica, certificado laboral, constancia de calamidad) debe cargarse exclusivamente en formato PDF con tamaño menor a 2 MB.',
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Upqua — Portal del Aprendiz</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-upqua-canvas text-upqua-ink antialiased flex flex-col">
    <x-playground-bar :show-qr-controls="false">
        <span class="text-xs text-white/80 font-mono">Rol activo: Aprendiz</span>
    </x-playground-bar>

    <x-navbar
        active="apprentice"
        user-name="Laura Valentina Ríos"
        user-role="Aprendiz · CC 1023456789"
        user-initials="LR"
        context-text="ADSO · Ficha 2875641"
    />

    <main class="flex-1 max-w-[1440px] w-full mx-auto px-4 sm:px-8 py-6 sm:py-8 space-y-6">
        <div class="space-y-1.5">
            <x-breadcrumbs :items="[
                ['label' => 'Inicio', 'href' => route('prototypes.qr-attendance')],
                ['label' => 'Portal del Aprendiz'],
            ]" />
            <h1 class="text-xl sm:text-2xl font-bold text-upqua-ink tracking-tight">
                Mi Asistencia e Inasistencias
            </h1>
        </div>

        <div data-view-state="normal" class="space-y-6">
            <x-tabs
                group-id="apprentice-tabs"
                active="qr"
                :tabs="[
                    ['id' => 'qr', 'label' => 'Mi QR e Historial'],
                    ['id' => 'absence', 'label' => 'Reportar Inasistencia (Art. 28º)'],
                    ['id' => 'rules', 'label' => 'Reglamento Art. 28º'],
                ]"
            >
                {{-- Tab 1: Mi QR e Historial --}}
                <div id="apprentice-tabs-panel-qr" role="tabpanel" data-tab-panel="qr" class="grid grid-cols-1 lg:grid-cols-[360px_1fr] gap-6 items-start">
                    <x-card title="Mi código QR individual" subtitle="Preséntalo ante la cámara del instructor al llegar al ambiente.">
                        <div class="flex flex-col items-center text-center space-y-4">
                            <div class="p-4 rounded-2xl bg-white border border-upqua-border shadow-xs">
                                <svg width="180" height="180" viewBox="0 0 180 180" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Código QR individual de Laura Valentina Ríos">
                                    <rect width="180" height="180" fill="#FFFFFF" />
                                    <rect x="12" y="12" width="48" height="48" rx="6" stroke="#00304D" stroke-width="8" />
                                    <rect x="26" y="26" width="20" height="20" rx="2" fill="#00304D" />
                                    <rect x="120" y="12" width="48" height="48" rx="6" stroke="#00304D" stroke-width="8" />
                                    <rect x="134" y="26" width="20" height="20" rx="2" fill="#00304D" />
                                    <rect x="12" y="120" width="48" height="48" rx="6" stroke="#00304D" stroke-width="8" />
                                    <rect x="26" y="134" width="20" height="20" rx="2" fill="#00304D" />
                                    <rect x="74" y="16" width="12" height="12" fill="#00304D" />
                                    <rect x="94" y="16" width="12" height="12" fill="#007832" />
                                    <rect x="74" y="38" width="12" height="12" fill="#00304D" />
                                    <rect x="94" y="54" width="12" height="12" fill="#00304D" />
                                    <rect x="16" y="76" width="14" height="14" fill="#00304D" />
                                    <rect x="42" y="76" width="14" height="14" fill="#007832" />
                                    <rect x="74" y="76" width="32" height="32" rx="6" fill="#39A900" />
                                    <rect x="84" y="86" width="12" height="12" rx="2" fill="#FFFFFF" />
                                    <rect x="120" y="76" width="14" height="14" fill="#00304D" />
                                    <rect x="148" y="76" width="16" height="16" fill="#00304D" />
                                    <rect x="74" y="122" width="14" height="14" fill="#00304D" />
                                    <rect x="98" y="122" width="14" height="14" fill="#00304D" />
                                    <rect x="124" y="122" width="14" height="14" fill="#007832" />
                                    <rect x="148" y="122" width="16" height="16" fill="#00304D" />
                                    <rect x="74" y="148" width="14" height="14" fill="#00304D" />
                                    <rect x="110" y="148" width="24" height="14" fill="#00304D" />
                                    <rect x="148" y="148" width="16" height="16" fill="#00304D" />
                                </svg>
                            </div>

                            <div class="space-y-1">
                                <p class="font-mono text-xs font-bold text-upqua-ink tabular-nums">ID: UPQ-2875641-1023456789</p>
                                <p class="text-xs text-upqua-muted">ADSO · Jornada Mañana · Ambiente 304</p>
                            </div>

                            <div class="w-full pt-2 border-t border-upqua-border flex items-center justify-between text-xs">
                                <span class="text-upqua-muted">Días laborales usados (trimestre):</span>
                                <span class="font-mono font-bold text-upqua-ink tabular-nums">1 / 3</span>
                            </div>
                        </div>
                    </x-card>

                    <x-card title="Historial reciente de asistencia" subtitle="Últimos registros de sesión y penitencias asignadas.">
                        <x-data-table
                            caption="Historial de asistencia del aprendiz"
                            :headers="['Fecha', 'Hora de ingreso', 'Estado', 'Observación']"
                        >
                            @foreach ($mockHistory as $item)
                                <tr class="hover:bg-upqua-canvas/60 transition-colors">
                                    <td class="px-4 py-3 font-medium whitespace-nowrap tabular-nums">{{ $item['date'] }}</td>
                                    <td class="px-4 py-3 font-mono text-xs tabular-nums">{{ $item['time'] }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <x-status-badge :status="$item['status']" />
                                    </td>
                                    <td class="px-4 py-3 text-xs text-upqua-muted">
                                        @if ($item['status'] === 'late')
                                            <x-penalty-chip>{{ $item['detail'] }}</x-penalty-chip>
                                        @else
                                            {{ $item['detail'] }}
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </x-data-table>
                    </x-card>
                </div>

                {{-- Tab 2: Reportar Inasistencia --}}
                <div id="apprentice-tabs-panel-absence" role="tabpanel" data-tab-panel="absence" class="hidden max-w-3xl">
                    <x-card title="Registrar o justificar inasistencia" subtitle="Conforme al Artículo 28º del Reglamento del Aprendiz SENA (Acuerdo No. 0009 de 2024).">
                        <form id="absence-form" class="space-y-5">
                            <div class="space-y-2">
                                <p class="text-xs font-semibold text-upqua-muted">Tipo de inasistencia</p>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div class="rounded-xl border border-upqua-border bg-upqua-canvas p-3.5">
                                        <x-radio
                                            id="abs-type-prog"
                                            name="absence_type"
                                            value="programada"
                                            label="Inasistencia programada"
                                            description="Aviso con mínimo 1 día de antelación."
                                            :checked="true"
                                        />
                                    </div>
                                    <div class="rounded-xl border border-upqua-border bg-upqua-canvas p-3.5">
                                        <x-radio
                                            id="abs-type-unprog"
                                            name="absence_type"
                                            value="no_programada"
                                            label="Inasistencia no programada"
                                            description="Dentro de los 5 días hábiles siguientes."
                                        />
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <x-select
                                    id="absence-reason"
                                    label="Causal (Art. 28º)"
                                    :options="[
                                        'laboral' => 'Requerimiento laboral excepcional (máx. 3 días/trimestre)',
                                        'religiosa' => 'Actividad religiosa (requiere plan de trabajo)',
                                        'incapacidad' => 'Incapacidad médica / salud',
                                        'calamidad' => 'Calamidad doméstica',
                                        'otro' => 'Otro caso con soporte demostrativo',
                                    ]"
                                    selected="laboral"
                                    required
                                />
                                <x-input id="absence-date" type="date" label="Fecha de la inasistencia" value="2026-12-07" required />
                            </div>

                            <x-textarea
                                id="absence-notes"
                                label="Justificación / detalle"
                                placeholder="Describe brevemente el motivo y, si aplica, los acuerdos de entrega..."
                                hint="Este mensaje será visible para tu instructor de ficha."
                                required
                            />

                            <div id="religious-agreement-box" class="hidden rounded-xl border border-amber-400/80 bg-amber-50 p-3.5">
                                <x-checkbox
                                    id="religious-plan-check"
                                    label="Confirmo plan de trabajo acordado con el instructor"
                                    description="Requisito obligatorio del Art. 28º para actividades religiosas."
                                />
                            </div>

                            <div class="space-y-1.5">
                                <label for="absence-pdf" class="block text-xs font-semibold text-upqua-muted">
                                    Soporte probatorio (únicamente PDF menor a 2 MB)
                                </label>
                                <input
                                    id="absence-pdf"
                                    type="file"
                                    accept="application/pdf,.pdf"
                                    class="block w-full text-xs text-upqua-muted file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-upqua-subtle file:text-upqua-ink hover:file:bg-upqua-border/70 cursor-pointer"
                                />
                                <p id="pdf-feedback" class="text-xs text-upqua-muted">Formato aceptado: .pdf · Tamaño máximo: 2 MB.</p>
                            </div>

                            <div id="absence-submit-feedback" class="hidden"></div>

                            <div class="flex justify-end gap-2.5 pt-2">
                                <x-button type="reset" variant="ghost">Limpiar</x-button>
                                <x-button type="submit" variant="primary">Enviar justificación</x-button>
                            </div>
                        </form>
                    </x-card>
                </div>

                {{-- Tab 3: Reglamento --}}
                <div id="apprentice-tabs-panel-rules" role="tabpanel" data-tab-panel="rules" class="hidden max-w-3xl">
                    <x-card title="Reglas clave del Artículo 28º" subtitle="Acuerdo No. 0009 de 2024 — Reglamento del Aprendiz SENA.">
                        <x-accordion :items="$art28Rules" />
                    </x-card>
                </div>
            </x-tabs>
        </div>

        <div data-view-state="loading" class="hidden">
            <x-card>
                <div class="mb-4"><x-spinner label="Cargando portal del aprendiz..." /></div>
                <x-skeleton variant="card" />
            </x-card>
        </div>

        <div data-view-state="error" class="hidden">
            <x-alert-banner
                variant="error"
                title="Error al cargar tu perfil"
                description="No se pudo recuperar tu código QR ni tu historial de asistencia."
            >
                <x-slot:actions>
                    <x-button size="sm" variant="danger" data-pg-reset="normal">Reintentar</x-button>
                </x-slot:actions>
            </x-alert-banner>
        </div>

        <div data-view-state="empty" class="hidden">
            <x-empty-state
                title="Sin registros de asistencia aún"
                description="Cuando tu instructor escanee tu código QR en sesión, verás aquí tu historial."
            >
                <x-slot:actions>
                    <x-button size="sm" variant="ghost" data-pg-reset="normal">Volver a vista normal</x-button>
                </x-slot:actions>
            </x-empty-state>
        </div>
    </main>

    <x-footer />

    <script>
        (() => {
            const stateBtns = document.querySelectorAll('.pg-state-btn');
            const tabBtns = document.querySelectorAll('[data-tab-target]');
            const tabPanels = document.querySelectorAll('[data-tab-panel]');
            const reasonSelect = document.getElementById('absence-reason');
            const religiousBox = document.getElementById('religious-agreement-box');
            const pdfInput = document.getElementById('absence-pdf');
            const pdfFeedback = document.getElementById('pdf-feedback');
            const absenceForm = document.getElementById('absence-form');
            const submitFeedback = document.getElementById('absence-submit-feedback');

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

            tabBtns.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const target = btn.dataset.tabTarget;
                    tabBtns.forEach((b) => {
                        const active = b === btn;
                        b.setAttribute('aria-selected', active ? 'true' : 'false');
                        b.classList.toggle('bg-upqua-surface', active);
                        b.classList.toggle('text-upqua-ink', active);
                        b.classList.toggle('shadow-xs', active);
                        b.classList.toggle('text-upqua-muted', !active);
                    });
                    tabPanels.forEach((panel) => {
                        panel.classList.toggle('hidden', panel.dataset.tabPanel !== target);
                    });
                });
            });

            reasonSelect?.addEventListener('change', () => {
                religiousBox?.classList.toggle('hidden', reasonSelect.value !== 'religiosa');
            });

            pdfInput?.addEventListener('change', () => {
                const file = pdfInput.files?.[0];
                if (!file) {
                    pdfFeedback.textContent = 'Formato aceptado: .pdf · Tamaño máximo: 2 MB.';
                    pdfFeedback.className = 'text-xs text-upqua-muted';
                    return;
                }
                if (file.type !== 'application/pdf' && !file.name.toLowerCase().endsWith('.pdf')) {
                    pdfFeedback.textContent = 'Archivo inválido: solo se permiten soportes en formato PDF.';
                    pdfFeedback.className = 'text-xs font-medium text-red-700';
                    return;
                }
                if (file.size >= 2 * 1024 * 1024) {
                    pdfFeedback.textContent = 'El archivo supera el límite de 2 MB.';
                    pdfFeedback.className = 'text-xs font-medium text-red-700';
                    return;
                }
                pdfFeedback.textContent = `Archivo válido: ${file.name} (${(file.size / 1024).toFixed(0)} KB).`;
                pdfFeedback.className = 'text-xs font-medium text-upqua-brand';
            });

            absenceForm?.addEventListener('submit', (e) => {
                e.preventDefault();
                submitFeedback.className = 'rounded-xl border border-sena-green/40 bg-upqua-brand-soft px-4 py-3 text-xs font-medium text-upqua-brand';
                submitFeedback.textContent = 'Justificación simulada registrada y enviada a revisión del instructor.';
                submitFeedback.classList.remove('hidden');
            });
        })();
    </script>
</body>
</html>
