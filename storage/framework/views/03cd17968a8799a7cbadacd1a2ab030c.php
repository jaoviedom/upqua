<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'id' => null,
    'name' => null,
    'value' => '',
    'label' => null,
    'description' => null,
    'checked' => false,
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
    'name' => null,
    'value' => '',
    'label' => null,
    'description' => null,
    'checked' => false,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<label <?php if($id): ?> for="<?php echo e($id); ?>" <?php endif; ?> class="flex items-start gap-2.5 cursor-pointer select-none">
    <input
        <?php if($id): ?> id="<?php echo e($id); ?>" <?php endif; ?>
        <?php if($name): ?> name="<?php echo e($name); ?>" <?php endif; ?>
        type="radio"
        value="<?php echo e($value); ?>"
        <?php if($checked): echo 'checked'; endif; ?>
        <?php echo e($attributes->merge([
            'class' => 'mt-0.5 h-4 w-4 border-upqua-border text-upqua-brand focus:ring-sena-green cursor-pointer',
        ])); ?>

    />
    <span class="text-sm leading-snug">
        <?php if($label): ?>
            <span class="font-medium text-upqua-ink block"><?php echo e($label); ?></span>
        <?php endif; ?>
        <?php if($description): ?>
            <span class="text-xs text-upqua-muted block mt-0.5"><?php echo e($description); ?></span>
        <?php endif; ?>
        <?php echo e($slot); ?>

    </span>
</label>
<?php /**PATH /Users/joseoviedo/FullStack/upqua/resources/views/components/radio.blade.php ENDPATH**/ ?>