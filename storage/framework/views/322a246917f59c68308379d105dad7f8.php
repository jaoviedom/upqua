<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'states' => [
        ['id' => 'normal', 'label' => 'Normal'],
        ['id' => 'loading', 'label' => 'Cargando'],
        ['id' => 'error', 'label' => 'Error'],
        ['id' => 'empty', 'label' => 'Vacío'],
    ],
    'showQrControls' => true,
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
    'states' => [
        ['id' => 'normal', 'label' => 'Normal'],
        ['id' => 'loading', 'label' => 'Cargando'],
        ['id' => 'error', 'label' => 'Error'],
        ['id' => 'empty', 'label' => 'Vacío'],
    ],
    'showQrControls' => true,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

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
                <?php $__currentLoopData = $states; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $state): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <button
                        type="button"
                        data-pg-state="<?php echo e($state['id']); ?>"
                        aria-pressed="<?php echo e($state['id'] === 'normal' ? 'true' : 'false'); ?>"
                        class="pg-state-btn px-3 py-1 rounded-md text-xs font-medium transition-colors cursor-pointer <?php echo e($state['id'] === 'normal' ? 'bg-upqua-brand text-white' : 'bg-white/10 text-white/85 hover:bg-white/20'); ?>"
                    >
                        <?php echo e($state['label']); ?>

                    </button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <?php if($showQrControls): ?>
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
            <?php endif; ?>

            <?php echo e($slot); ?>

        </div>
    </div>
</aside>
<?php /**PATH /Users/joseoviedo/FullStack/upqua/resources/views/components/playground-bar.blade.php ENDPATH**/ ?>