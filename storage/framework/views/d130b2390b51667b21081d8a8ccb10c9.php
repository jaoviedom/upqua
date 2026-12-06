<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'id' => null,
    'label' => null,
    'srOnlyLabel' => false,
    'options' => [],
    'placeholder' => 'Selecciona una opción',
    'selected' => null,
    'error' => null,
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
    'options' => [],
    'placeholder' => 'Selecciona una opción',
    'selected' => null,
    'error' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $selectClasses = $error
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

    <div class="relative">
        <select
            <?php if($id): ?> id="<?php echo e($id); ?>" <?php endif; ?>
            <?php if($error): ?> aria-invalid="true" <?php endif; ?>
            <?php echo e($attributes->merge([
                'class' => "w-full appearance-none rounded-lg border px-3 py-2.5 sm:py-2 pr-9 text-sm text-upqua-ink transition-colors cursor-pointer {$selectClasses}",
            ])); ?>

        >
            <?php if($placeholder): ?>
                <option value=""><?php echo e($placeholder); ?></option>
            <?php endif; ?>

            <?php $__currentLoopData = $options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $text): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $optValue = is_array($text) ? ($text['value'] ?? $value) : $value;
                    $optLabel = is_array($text) ? ($text['label'] ?? $optValue) : $text;
                ?>
                <option value="<?php echo e($optValue); ?>" <?php if((string) $selected === (string) $optValue): echo 'selected'; endif; ?>>
                    <?php echo e($optLabel); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php echo e($slot); ?>

        </select>

        <svg
            class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-upqua-muted"
            viewBox="0 0 20 20"
            fill="currentColor"
            aria-hidden="true"
        >
            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
        </svg>
    </div>

    <?php if($error): ?>
        <p class="text-xs font-medium text-red-700" role="alert"><?php echo e($error); ?></p>
    <?php endif; ?>
</div>
<?php /**PATH /Users/joseoviedo/FullStack/upqua/resources/views/components/select.blade.php ENDPATH**/ ?>