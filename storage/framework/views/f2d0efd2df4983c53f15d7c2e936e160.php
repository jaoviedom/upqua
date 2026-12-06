<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'size' => 'md',
    'label' => 'Cargando...',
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
    'size' => 'md',
    'label' => 'Cargando...',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $sizeClasses = match ($size) {
        'sm' => 'w-4 h-4 border-2',
        'lg' => 'w-8 h-8 border-[3px]',
        default => 'w-5 h-5 border-2',
    };
?>

<span role="status" <?php echo e($attributes->merge(['class' => 'inline-flex items-center gap-2 text-xs font-medium text-upqua-muted'])); ?>>
    <span class="rounded-full border-upqua-border border-t-upqua-brand animate-spin <?php echo e($sizeClasses); ?>" aria-hidden="true"></span>
    <span><?php echo e($label); ?></span>
</span>
<?php /**PATH /Users/joseoviedo/FullStack/upqua/resources/views/components/spinner.blade.php ENDPATH**/ ?>