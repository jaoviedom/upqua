<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'id',
    'title',
    'subtitle' => null,
    'maxWidth' => 'max-w-[520px]',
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
    'id',
    'title',
    'subtitle' => null,
    'maxWidth' => 'max-w-[520px]',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<dialog
    id="<?php echo e($id); ?>"
    closedby="any"
    aria-labelledby="<?php echo e($id); ?>-title"
    <?php echo e($attributes->merge([
        'class' => "w-[calc(100%-2rem)] {$maxWidth} rounded-2xl bg-upqua-surface border border-upqua-border p-0 shadow-xl text-upqua-ink",
    ])); ?>

>
    <div class="p-6 sm:p-7 space-y-5">
        <div class="flex items-start justify-between gap-4">
            <div class="space-y-1">
                <h2 id="<?php echo e($id); ?>-title" class="text-lg font-bold text-upqua-ink leading-snug">
                    <?php echo e($title); ?>

                </h2>
                <?php if($subtitle): ?>
                    <p class="text-xs text-upqua-muted leading-relaxed"><?php echo e($subtitle); ?></p>
                <?php endif; ?>
            </div>

            <form method="dialog">
                <button
                    type="submit"
                    aria-label="Cerrar ventana"
                    class="rounded-lg p-1.5 text-upqua-muted hover:text-upqua-ink hover:bg-upqua-canvas transition-colors cursor-pointer"
                >
                    <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z" />
                    </svg>
                </button>
            </form>
        </div>

        <div class="space-y-4">
            <?php echo e($slot); ?>

        </div>

        <?php if(isset($footer)): ?>
            <div class="flex flex-wrap items-center justify-end gap-2.5 pt-2 border-t border-upqua-border">
                <?php echo e($footer); ?>

            </div>
        <?php endif; ?>
    </div>
</dialog>
<?php /**PATH /Users/joseoviedo/FullStack/upqua/resources/views/components/modal.blade.php ENDPATH**/ ?>