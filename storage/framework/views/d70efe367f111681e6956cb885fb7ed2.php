<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'active' => false,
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
    'active' => false,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<button
    type="button"
    aria-pressed="<?php echo e($active ? 'true' : 'false'); ?>"
    <?php echo e($attributes->merge([
        'class' => 'px-3 py-2 sm:py-1.5 rounded-lg text-xs font-medium transition-colors cursor-pointer ' . ($active ? 'bg-upqua-dark text-white' : 'bg-upqua-subtle text-upqua-muted hover:bg-upqua-border/60'),
    ])); ?>

>
    <?php echo e($slot); ?>

</button>
<?php /**PATH /Users/joseoviedo/FullStack/agentic-software-factory/resources/views/components/filter-pill.blade.php ENDPATH**/ ?>