<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'variant' => 'line',
    'lines' => 3,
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
    'variant' => 'line',
    'lines' => 3,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php if($variant === 'card'): ?>
    <div <?php echo e($attributes->merge(['class' => 'rounded-2xl border border-upqua-border bg-upqua-surface p-5 space-y-3 animate-pulse'])); ?> aria-hidden="true">
        <div class="h-4 w-1/3 rounded bg-upqua-subtle"></div>
        <div class="h-3 w-2/3 rounded bg-upqua-subtle"></div>
        <div class="h-20 w-full rounded-xl bg-upqua-subtle"></div>
    </div>
<?php else: ?>
    <div <?php echo e($attributes->merge(['class' => 'space-y-2.5 animate-pulse'])); ?> aria-hidden="true">
        <?php for($i = 0; $i < $lines; $i++): ?>
            <div class="h-3.5 rounded bg-upqua-subtle <?php echo e($i === $lines - 1 ? 'w-3/5' : 'w-full'); ?>"></div>
        <?php endfor; ?>
    </div>
<?php endif; ?>
<?php /**PATH /Users/joseoviedo/FullStack/upqua/resources/views/components/skeleton.blade.php ENDPATH**/ ?>