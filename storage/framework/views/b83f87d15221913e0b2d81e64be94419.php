<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'status' => 'pending',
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
    'status' => 'pending',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $config = match ($status) {
        'ontime' => [
            'label' => 'A tiempo',
            'classes' => 'bg-green-100 text-green-800',
            'dot' => 'bg-green-700',
        ],
        'late' => [
            'label' => 'Llegada tarde',
            'classes' => 'bg-amber-100 text-amber-900',
            'dot' => 'bg-amber-700',
        ],
        default => [
            'label' => 'Pendiente',
            'classes' => 'bg-slate-100 text-slate-600',
            'dot' => 'bg-slate-500',
        ],
    };
?>

<span <?php echo e($attributes->merge(['class' => 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold whitespace-nowrap ' . $config['classes']])); ?>>
    <span class="w-1.5 h-1.5 rounded-full <?php echo e($config['dot']); ?>" aria-hidden="true"></span>
    <?php echo e($config['label']); ?>

</span>
<?php /**PATH /Users/joseoviedo/FullStack/agentic-software-factory/resources/views/components/status-badge.blade.php ENDPATH**/ ?>