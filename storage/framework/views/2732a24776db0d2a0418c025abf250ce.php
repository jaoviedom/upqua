<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'initials' => 'UP',
    'name' => null,
    'src' => null,
    'size' => 'md',
    'tone' => 'dark',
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
    'initials' => 'UP',
    'name' => null,
    'src' => null,
    'size' => 'md',
    'tone' => 'dark',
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
        'sm' => 'w-8 h-8 text-xs',
        'lg' => 'w-12 h-12 text-base',
        default => 'w-9 h-9 text-xs',
    };

    $toneClasses = match ($tone) {
        'brand' => 'bg-upqua-brand text-white',
        'soft' => 'bg-upqua-brand-soft text-upqua-brand border border-sena-green/30',
        default => 'bg-upqua-dark text-white',
    };
?>

<?php if($src): ?>
    <img
        src="<?php echo e($src); ?>"
        alt="<?php echo e($name ?? $initials); ?>"
        <?php echo e($attributes->merge([
            'class' => "rounded-full object-cover shrink-0 {$sizeClasses}",
        ])); ?>

    />
<?php else: ?>
    <div
        role="img"
        aria-label="<?php echo e($name ?? $initials); ?>"
        <?php echo e($attributes->merge([
            'class' => "rounded-full font-semibold flex items-center justify-center shrink-0 select-none {$sizeClasses} {$toneClasses}",
        ])); ?>

    >
        <?php echo e($initials); ?>

    </div>
<?php endif; ?>
<?php /**PATH /Users/joseoviedo/FullStack/upqua/resources/views/components/avatar.blade.php ENDPATH**/ ?>