<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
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
    'items' => [],
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<nav aria-label="Ruta de navegación" class="text-xs text-upqua-muted">
    <ol class="flex flex-wrap items-center gap-1.5">
        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $isLast = $index === count($items) - 1; ?>
            <li class="inline-flex items-center gap-1.5">
                <?php if(!$isLast && !empty($item['href'])): ?>
                    <a href="<?php echo e($item['href']); ?>" class="hover:text-upqua-ink font-medium transition-colors">
                        <?php echo e($item['label']); ?>

                    </a>
                <?php else: ?>
                    <span <?php if($isLast): ?> aria-current="page" class="font-semibold text-upqua-ink" <?php endif; ?>>
                        <?php echo e($item['label']); ?>

                    </span>
                <?php endif; ?>

                <?php if(!$isLast): ?>
                    <svg class="w-3.5 h-3.5 text-upqua-muted/70" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                    </svg>
                <?php endif; ?>
            </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ol>
</nav>
<?php /**PATH /Users/joseoviedo/FullStack/upqua/resources/views/components/breadcrumbs.blade.php ENDPATH**/ ?>