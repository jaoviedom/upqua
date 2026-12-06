<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'id' => null,
    'label' => null,
    'srOnlyLabel' => false,
    'error' => null,
    'type' => 'text',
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
    'id' => null,
    'label' => null,
    'srOnlyLabel' => false,
    'error' => null,
    'type' => 'text',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $inputClasses = $error
        ? 'border-red-700 bg-white focus:border-red-700'
        : 'border-upqua-border bg-upqua-canvas focus:border-upqua-brand focus:bg-white';
?>

<div class="w-full space-y-1.5">
    <?php if($label): ?>
        <label
            <?php if($id): ?> for="<?php echo e($id); ?>" <?php endif; ?>
            class="<?php echo e($srOnlyLabel ? 'sr-only' : 'block text-xs font-semibold text-upqua-muted'); ?>"
        >
            <?php echo e($label); ?>

        </label>
    <?php endif; ?>

    <input
        <?php if($id): ?> id="<?php echo e($id); ?>" <?php endif; ?>
        type="<?php echo e($type); ?>"
        <?php if($error): ?> aria-invalid="true" <?php endif; ?>
        <?php echo e($attributes->merge([
            'class' => "w-full min-w-0 rounded-lg border px-3 py-2.5 sm:py-2 text-sm text-upqua-ink placeholder:text-upqua-muted/80 transition-colors {$inputClasses}",
        ])); ?>

    />

    <?php if($error): ?>
        <p class="text-xs font-medium text-red-700" role="alert"><?php echo e($error); ?></p>
    <?php endif; ?>
</div>
<?php /**PATH /Users/joseoviedo/FullStack/agentic-software-factory/resources/views/components/input.blade.php ENDPATH**/ ?>