<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'title' => null,
    'subtitle' => null,
    'padding' => 'p-5 sm:p-6',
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
    'title' => null,
    'subtitle' => null,
    'padding' => 'p-5 sm:p-6',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<section
    <?php echo e($attributes->merge([
        'class' => "bg-upqua-surface border border-upqua-border rounded-2xl {$padding}",
    ])); ?>

>
    <?php if($title || isset($actions)): ?>
        <div class="flex flex-wrap items-start justify-between gap-3 mb-4">
            <div class="space-y-0.5">
                <?php if($title): ?>
                    <h2 class="text-base font-bold text-upqua-ink leading-snug"><?php echo e($title); ?></h2>
                <?php endif; ?>
                <?php if($subtitle): ?>
                    <p class="text-xs text-upqua-muted leading-relaxed"><?php echo e($subtitle); ?></p>
                <?php endif; ?>
            </div>

            <?php if(isset($actions)): ?>
                <div class="flex flex-wrap items-center gap-2">
                    <?php echo e($actions); ?>

                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php echo e($slot); ?>

</section>
<?php /**PATH /Users/joseoviedo/FullStack/upqua/resources/views/components/card.blade.php ENDPATH**/ ?>