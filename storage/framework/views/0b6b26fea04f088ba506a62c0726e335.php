<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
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
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $variantClasses = match ($variant) {
        'dark' => 'bg-upqua-dark text-white hover:bg-upqua-dark/90',
        'secondary' => 'bg-upqua-subtle text-upqua-ink hover:bg-upqua-border/70',
        'ghost' => 'bg-transparent text-upqua-ink border border-upqua-border hover:bg-upqua-canvas',
        'danger' => 'bg-red-800 text-white hover:bg-red-900',
        default => 'bg-upqua-brand text-white hover:bg-upqua-brand-hover',
    };

    $sizeClasses = match ($size) {
        'sm' => 'px-3 py-1.5 text-xs rounded-lg',
        default => 'px-4 py-2.5 text-sm rounded-lg',
    };
?>

<button
    type="<?php echo e($type); ?>"
    <?php echo e($attributes->merge([
        'class' => "inline-flex items-center justify-center gap-2 font-semibold transition-colors cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed {$variantClasses} {$sizeClasses}",
    ])); ?>

>
    <?php echo e($slot); ?>

</button>
<?php /**PATH /Users/joseoviedo/FullStack/agentic-software-factory/resources/views/components/button.blade.php ENDPATH**/ ?>