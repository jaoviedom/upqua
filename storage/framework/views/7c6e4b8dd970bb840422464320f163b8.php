<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'title' => 'Menú de navegación',
    'items' => [],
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
    'title' => 'Menú de navegación',
    'items' => [],
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<aside
    aria-label="<?php echo e($title); ?>"
    <?php echo e($attributes->merge([
        'class' => 'bg-upqua-surface border border-upqua-border rounded-2xl p-4 space-y-2',
    ])); ?>

>
    <p class="px-2.5 py-1 text-xs font-bold uppercase tracking-wide text-upqua-muted">
        <?php echo e($title); ?>

    </p>

    <nav class="space-y-1">
        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $active = $item['active'] ?? false; ?>
            <a
                href="<?php echo e($item['href'] ?? '#'); ?>"
                <?php if($active): ?> aria-current="page" <?php endif; ?>
                class="flex items-center justify-between gap-2 px-3 py-2 rounded-lg text-sm font-medium transition-colors <?php echo e($active ? 'bg-upqua-brand-soft text-upqua-brand font-semibold' : 'text-upqua-ink hover:bg-upqua-canvas'); ?>"
            >
                <span><?php echo e($item['label']); ?></span>
                <?php if(!empty($item['badge'])): ?>
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold tabular-nums <?php echo e($active ? 'bg-upqua-brand text-white' : 'bg-upqua-subtle text-upqua-muted'); ?>">
                        <?php echo e($item['badge']); ?>

                    </span>
                <?php endif; ?>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <?php echo e($slot); ?>

    </nav>
</aside>
<?php /**PATH /Users/joseoviedo/FullStack/upqua/resources/views/components/sidebar.blade.php ENDPATH**/ ?>