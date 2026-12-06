<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'apprentices' => [],
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'apprentices' => [],
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<section
    aria-labelledby="roster-heading"
    class="bg-upqua-surface border border-upqua-border rounded-2xl p-4 sm:p-6 space-y-5"
>
    
    <div data-view-state="normal" class="space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 id="roster-heading" class="text-lg font-bold text-upqua-ink leading-snug">
                    Listado de Aprendices
                </h2>
                <p class="text-[13px] text-upqua-muted">
                    <span id="counter-total" class="font-mono font-semibold tabular-nums"><?php echo e(count($apprentices)); ?></span> aprendices registrados en esta demostración
                </p>
            </div>

            <div class="grid grid-cols-3 sm:flex sm:flex-wrap items-center gap-2 w-full sm:w-auto" aria-label="Resumen de asistencia">
                <div class="inline-flex items-center justify-center gap-1.5 bg-upqua-canvas px-2.5 sm:px-3 py-2 sm:py-1.5 rounded-lg border border-upqua-border/60">
                    <span id="counter-ontime" class="font-mono text-[15px] font-bold text-green-800 tabular-nums">0</span>
                    <span class="text-xs font-medium text-upqua-muted">A tiempo</span>
                </div>
                <div class="inline-flex items-center justify-center gap-1.5 bg-upqua-canvas px-2.5 sm:px-3 py-2 sm:py-1.5 rounded-lg border border-upqua-border/60">
                    <span id="counter-late" class="font-mono text-[15px] font-bold text-amber-800 tabular-nums">0</span>
                    <span class="text-xs font-medium text-upqua-muted">Tarde</span>
                </div>
                <div class="inline-flex items-center justify-center gap-1.5 bg-upqua-canvas px-2.5 sm:px-3 py-2 sm:py-1.5 rounded-lg border border-upqua-border/60">
                    <span id="counter-pending" class="font-mono text-[15px] font-bold text-slate-600 tabular-nums">0</span>
                    <span class="text-xs font-medium text-upqua-muted">Pend.</span>
                </div>
            </div>
        </div>

        
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="w-full sm:max-w-xs">
                <?php if (isset($component)) { $__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input','data' => ['id' => 'roster-search','type' => 'search','label' => 'Buscar aprendiz por nombre o documento','srOnlyLabel' => true,'placeholder' => 'Buscar por nombre o documento...']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'roster-search','type' => 'search','label' => 'Buscar aprendiz por nombre o documento','sr-only-label' => true,'placeholder' => 'Buscar por nombre o documento...']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1)): ?>
<?php $attributes = $__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1; ?>
<?php unset($__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1)): ?>
<?php $component = $__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1; ?>
<?php unset($__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1); ?>
<?php endif; ?>
            </div>

            <div class="flex flex-wrap items-center gap-1.5" role="group" aria-label="Filtrar por estado">
                <?php $__currentLoopData = [['all', 'Todos'], ['ontime', 'A tiempo'], ['late', 'Tarde'], ['pending', 'Pendientes']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$filterId, $filterLabel]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if (isset($component)) { $__componentOriginal0f9393cd14ce97da883fc035adf77205 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0f9393cd14ce97da883fc035adf77205 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.filter-pill','data' => ['active' => $filterId === 'all','dataRosterFilter' => ''.e($filterId).'','class' => 'roster-filter-btn']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filter-pill'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($filterId === 'all'),'data-roster-filter' => ''.e($filterId).'','class' => 'roster-filter-btn']); ?>
                        <?php echo e($filterLabel); ?>

                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0f9393cd14ce97da883fc035adf77205)): ?>
<?php $attributes = $__attributesOriginal0f9393cd14ce97da883fc035adf77205; ?>
<?php unset($__attributesOriginal0f9393cd14ce97da883fc035adf77205); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0f9393cd14ce97da883fc035adf77205)): ?>
<?php $component = $__componentOriginal0f9393cd14ce97da883fc035adf77205; ?>
<?php unset($__componentOriginal0f9393cd14ce97da883fc035adf77205); ?>
<?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        
        <div class="md:overflow-x-auto md:rounded-xl md:border md:border-upqua-border">
            <table class="w-full text-left border-collapse block md:table">
                <thead class="hidden md:table-header-group">
                    <tr class="bg-upqua-canvas border-b border-upqua-border">
                        <th scope="col" class="py-2.5 px-4 font-mono text-[11px] font-bold uppercase tracking-wide text-upqua-muted">
                            Aprendiz
                        </th>
                        <th scope="col" class="py-2.5 px-4 font-mono text-[11px] font-bold uppercase tracking-wide text-upqua-muted">
                            Hora
                        </th>
                        <th scope="col" class="py-2.5 px-4 font-mono text-[11px] font-bold uppercase tracking-wide text-upqua-muted">
                            Estado
                        </th>
                        <th scope="col" class="py-2.5 px-4 font-mono text-[11px] font-bold uppercase tracking-wide text-upqua-muted">
                            Penitencia asignada
                        </th>
                    </tr>
                </thead>
                <tbody id="roster-tbody" class="block space-y-2.5 md:space-y-0 md:table-row-group md:divide-y md:divide-upqua-border bg-transparent md:bg-upqua-surface">
                    <?php $__currentLoopData = $apprentices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $apprentice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr
                            data-apprentice-id="<?php echo e($apprentice['id']); ?>"
                            data-status="<?php echo e($apprentice['status']); ?>"
                            data-search="<?php echo e(strtolower($apprentice['name'] . ' ' . $apprentice['doc'])); ?>"
                            class="grid grid-cols-[1fr_auto] gap-x-3 gap-y-2 p-3.5 rounded-xl border border-upqua-border bg-upqua-surface md:table-row md:p-0 md:rounded-none md:border-0 hover:bg-upqua-canvas/60 transition-colors"
                        >
                            <td class="block md:table-cell md:py-3.5 md:px-4">
                                <p class="text-sm font-semibold text-upqua-ink"><?php echo e($apprentice['name']); ?></p>
                                <p class="font-mono text-xs text-upqua-muted tabular-nums"><?php echo e($apprentice['doc']); ?></p>
                            </td>
                            <td class="block md:table-cell md:py-3.5 md:px-4 font-mono text-[13px] font-medium text-upqua-ink tabular-nums whitespace-nowrap text-right md:text-left" data-col="time">
                                <?php echo e($apprentice['time']); ?>

                            </td>
                            <td class="block col-span-2 md:col-span-1 md:table-cell md:py-3.5 md:px-4" data-col="status">
                                <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $apprentice['status']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($apprentice['status'])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $attributes = $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $component = $__componentOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
                            </td>
                            <td class="block col-span-2 md:col-span-1 md:table-cell md:py-3.5 md:px-4" data-col="penalty">
                                <?php if (isset($component)) { $__componentOriginaled9e5df62d43c602286149797981e4b5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaled9e5df62d43c602286149797981e4b5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.penalty-chip','data' => ['penalty' => $apprentice['penalty']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('penalty-chip'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['penalty' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($apprentice['penalty'])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaled9e5df62d43c602286149797981e4b5)): ?>
<?php $attributes = $__attributesOriginaled9e5df62d43c602286149797981e4b5; ?>
<?php unset($__attributesOriginaled9e5df62d43c602286149797981e4b5); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaled9e5df62d43c602286149797981e4b5)): ?>
<?php $component = $__componentOriginaled9e5df62d43c602286149797981e4b5; ?>
<?php unset($__componentOriginaled9e5df62d43c602286149797981e4b5); ?>
<?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <p id="roster-empty-filter" class="hidden text-center text-sm text-upqua-muted py-6">
            No hay aprendices que coincidan con el filtro actual.
        </p>
    </div>

    
    <div data-view-state="loading" class="hidden space-y-5 animate-pulse" aria-busy="true">
        <div class="flex items-center justify-between gap-4">
            <div class="space-y-2">
                <div class="h-5 w-48 rounded bg-upqua-subtle"></div>
                <div class="h-3.5 w-36 rounded bg-upqua-subtle"></div>
            </div>
            <div class="flex gap-2">
                <div class="h-9 w-24 rounded-lg bg-upqua-subtle"></div>
                <div class="h-9 w-24 rounded-lg bg-upqua-subtle"></div>
                <div class="h-9 w-24 rounded-lg bg-upqua-subtle"></div>
            </div>
        </div>
        <div class="space-y-2.5">
            <?php for($i = 0; $i < 6; $i++): ?>
                <div class="h-14 rounded-xl bg-upqua-subtle"></div>
            <?php endfor; ?>
        </div>
    </div>

    
    <div data-view-state="error" class="hidden py-14 px-4 text-center space-y-4">
        <div class="w-12 h-12 rounded-full bg-red-100 text-red-700 mx-auto flex items-center justify-center" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                <line x1="12" y1="9" x2="12" y2="13"/>
                <line x1="12" y1="17" x2="12.01" y2="17"/>
            </svg>
        </div>
        <div class="space-y-1">
            <h2 class="text-base font-bold text-upqua-ink">Error al cargar el listado de la ficha</h2>
            <p class="text-sm text-upqua-muted max-w-md mx-auto">
                Se perdió la conexión con el servidor al sincronizar los aprendices de la Ficha 2875641.
            </p>
        </div>
        <?php if (isset($component)) { $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button','data' => ['variant' => 'primary','dataPgReset' => 'normal']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'primary','data-pg-reset' => 'normal']); ?>
            Reintentar sincronización
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $attributes = $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $component = $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
    </div>

    
    <div data-view-state="empty" class="hidden py-14 px-4 text-center space-y-4">
        <div class="w-12 h-12 rounded-full bg-upqua-subtle text-upqua-muted mx-auto flex items-center justify-center" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
                <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
        </div>
        <div class="space-y-1">
            <h2 class="text-base font-bold text-upqua-ink">Aún no hay registros de asistencia hoy</h2>
            <p class="text-sm text-upqua-muted max-w-md mx-auto">
                Cuando inicies la sesión de la ficha y escanees el primer código QR, verás aquí el estado y las penitencias en tiempo real.
            </p>
        </div>
        <?php if (isset($component)) { $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button','data' => ['variant' => 'primary','dataPgReset' => 'normal']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'primary','data-pg-reset' => 'normal']); ?>
            Ver sesión con datos de prueba
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $attributes = $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $component = $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
    </div>
</section>
<?php /**PATH /Users/joseoviedo/FullStack/agentic-software-factory/resources/views/components/attendance-roster.blade.php ENDPATH**/ ?>