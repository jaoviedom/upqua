<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'id' => null,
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

<label <?php if($id): ?> for="<?php echo e($id); ?>" <?php endif; ?> class="inline-flex items-center justify-between gap-3 cursor-pointer select-none">
    <?php if($label || $description): ?>
        <span class="text-sm leading-snug">
            <?php if($label): ?>
                <span class="font-medium text-upqua-ink block"><?php echo e($label); ?></span>
            <?php endif; ?>
            <?php if($description): ?>
                <span class="text-xs text-upqua-muted block"><?php echo e($description); ?></span>
            <?php endif; ?>
        </span>
    <?php endif; ?>

    <span class="relative inline-flex items-center shrink-0">
        <input
            <?php if($id): ?> id="<?php echo e($id); ?>" <?php endif; ?>
            type="checkbox"
            role="switch"
            <?php if($checked): echo 'checked'; endif; ?>
            <?php echo e($attributes->merge([
                'class' => 'peer sr-only',
            ])); ?>

        />
        <span class="w-10 h-6 rounded-full bg-upqua-border transition-colors peer-checked:bg-upqua-brand peer-focus-visible:outline-2 peer-focus-visible:outline-sena-green peer-focus-visible:outline-offset-2"></span>
        <span class="absolute left-0.5 top-0.5 w-5 h-5 rounded-full bg-white shadow-sm transition-transform peer-checked:translate-x-4"></span>
    </span>
</label>
<?php /**PATH /Users/joseoviedo/FullStack/upqua/resources/views/components/toggle.blade.php ENDPATH**/ ?>