<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'sessionStart' => '07:00',
    'sessionDate' => '05 Dic 2026',
    'graceMinutes' => 15,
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
    'sessionStart' => '07:00',
    'sessionDate' => '05 Dic 2026',
    'graceMinutes' => 15,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<section
    aria-labelledby="scanner-heading"
    class="bg-upqua-surface border border-upqua-border rounded-2xl p-5 sm:p-6 space-y-5"
>
    
    <div data-view-state="normal" class="space-y-5">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h1 id="scanner-heading" class="text-[17px] font-bold text-upqua-ink leading-snug">
                    Escáner QR de Aprendiz
                </h1>
                <p class="font-mono text-xs text-upqua-muted tabular-nums mt-0.5">
                    Inicio <?php echo e($sessionStart); ?> · <?php echo e($sessionDate); ?>

                </p>
            </div>
            <span
                id="grace-period-pill"
                class="inline-flex items-center px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-amber-100 text-amber-900 border border-amber-400/80 whitespace-nowrap tabular-nums"
            >
                Gracia vencida (+<?php echo e($graceMinutes); ?>m)
            </span>
        </div>

        
        <div class="relative rounded-xl bg-upqua-dark min-h-[224px] px-6 py-8 flex flex-col items-center justify-center text-center gap-3 overflow-hidden">
            <svg width="96" height="96" viewBox="0 0 96 96" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M8 28V14C8 10.6863 10.6863 8 14 8H28" stroke="#39A900" stroke-width="3" stroke-linecap="round"/>
                <path d="M68 8H82C85.3137 8 88 10.6863 88 14V28" stroke="#39A900" stroke-width="3" stroke-linecap="round"/>
                <path d="M88 68V82C88 85.3137 85.3137 88 82 88H68" stroke="#39A900" stroke-width="3" stroke-linecap="round"/>
                <path d="M28 88H14C10.6863 88 8 85.3137 8 82V68" stroke="#39A900" stroke-width="3" stroke-linecap="round"/>
                <line x1="16" y1="48" x2="80" y2="48" stroke="#39A900" stroke-width="2" stroke-dasharray="4 4"/>
            </svg>
            <p class="text-[13px] font-medium text-white/95 max-w-[260px]">
                Apunta la cámara al QR individual del aprendiz
            </p>
            <span class="font-mono text-[11px] text-emerald-300/80">
                Cámara simulada · Usa la barra superior o el registro manual
            </span>
        </div>

        
        <?php if (isset($component)) { $__componentOriginal0d56272e151b61c739c6026f4156b193 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0d56272e151b61c739c6026f4156b193 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.alert-banner','data' => ['id' => 'last-scan-banner','role' => 'status','ariaLive' => 'polite','variant' => 'warning','title' => 'Laura Valentina Ríos · 07:22','meta' => '+22 min','titleId' => 'last-scan-name','metaId' => 'last-scan-delta','bodyId' => 'last-scan-detail']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('alert-banner'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'last-scan-banner','role' => 'status','aria-live' => 'polite','variant' => 'warning','title' => 'Laura Valentina Ríos · 07:22','meta' => '+22 min','title-id' => 'last-scan-name','meta-id' => 'last-scan-delta','body-id' => 'last-scan-detail']); ?>
            Penitencia asignada: Hacer el resumen técnico de 3 minutos al cierre de la sesión.
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0d56272e151b61c739c6026f4156b193)): ?>
<?php $attributes = $__attributesOriginal0d56272e151b61c739c6026f4156b193; ?>
<?php unset($__attributesOriginal0d56272e151b61c739c6026f4156b193); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0d56272e151b61c739c6026f4156b193)): ?>
<?php $component = $__componentOriginal0d56272e151b61c739c6026f4156b193; ?>
<?php unset($__componentOriginal0d56272e151b61c739c6026f4156b193); ?>
<?php endif; ?>

        
        <form id="manual-attendance-form" class="space-y-2" novalidate>
            <label for="manual-doc-input" class="block text-xs font-semibold text-upqua-muted">
                Registro manual (si la cámara no está disponible)
            </label>
            <div class="flex items-start gap-2">
                <?php if (isset($component)) { $__componentOriginalc2fcfa88dc54fee60e0757a7e0572df1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc2fcfa88dc54fee60e0757a7e0572df1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input','data' => ['id' => 'manual-doc-input','name' => 'document','autocomplete' => 'off','placeholder' => 'Documento o nombre del aprendiz...']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'manual-doc-input','name' => 'document','autocomplete' => 'off','placeholder' => 'Documento o nombre del aprendiz...']); ?>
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
                <?php if (isset($component)) { $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button','data' => ['type' => 'submit','variant' => 'primary','class' => 'shrink-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'submit','variant' => 'primary','class' => 'shrink-0']); ?>
                    Registrar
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
            <p id="manual-form-feedback" class="text-xs text-red-700 min-h-[1rem]" role="alert"></p>
        </form>
    </div>

    
    <div data-view-state="loading" class="hidden space-y-5 animate-pulse" aria-busy="true">
        <div class="flex items-center justify-between">
            <div class="space-y-2">
                <div class="h-5 w-44 rounded bg-upqua-subtle"></div>
                <div class="h-3.5 w-32 rounded bg-upqua-subtle"></div>
            </div>
            <div class="h-7 w-28 rounded-lg bg-upqua-subtle"></div>
        </div>
        <div class="h-[224px] rounded-xl bg-upqua-subtle"></div>
        <div class="h-20 rounded-xl bg-upqua-subtle"></div>
        <div class="h-10 rounded-lg bg-upqua-subtle"></div>
    </div>

    
    <div data-view-state="error" class="hidden py-8 px-4 text-center space-y-4">
        <div class="w-12 h-12 rounded-full bg-red-100 text-red-700 mx-auto flex items-center justify-center" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
        </div>
        <div class="space-y-1">
            <h2 class="text-base font-bold text-upqua-ink">No se pudo acceder a la cámara</h2>
            <p class="text-sm text-upqua-muted max-w-xs mx-auto">
                Verifica los permisos de cámara del navegador o utiliza el registro manual para continuar tomando asistencia.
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
            Reintentar cámara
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

    
    <div data-view-state="empty" class="hidden py-10 px-4 text-center space-y-4">
        <div class="w-12 h-12 rounded-full bg-upqua-subtle text-upqua-muted mx-auto flex items-center justify-center" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="7" height="7"/>
                <rect x="14" y="3" width="7" height="7"/>
                <rect x="3" y="14" width="7" height="7"/>
                <path d="M14 14h3v3h-3z"/>
                <path d="M20 14v7h-7"/>
            </svg>
        </div>
        <div class="space-y-1">
            <h2 class="text-base font-bold text-upqua-ink">Sin sesión de asistencia activa</h2>
            <p class="text-sm text-upqua-muted max-w-xs mx-auto">
                Inicia una sesión para la Ficha 2875641 y habilita el escáner QR con periodo de gracia configurado.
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
            Iniciar sesión ahora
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
<?php /**PATH /Users/joseoviedo/FullStack/agentic-software-factory/resources/views/components/qr-scanner-panel.blade.php ENDPATH**/ ?>