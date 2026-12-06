<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'tabs' => [],
    'active' => null,
    'groupId' => 'tabs-' . uniqid(),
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
    'tabs' => [],
    'active' => null,
    'groupId' => 'tabs-' . uniqid(),
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $firstId = $active ?? ($tabs[0]['id'] ?? null);
?>

<div class="space-y-4" data-tabs-root="<?php echo e($groupId); ?>">
    <div
        role="tablist"
        aria-label="Pestañas de sección"
        class="inline-flex flex-wrap items-center gap-1 rounded-xl bg-upqua-subtle p-1"
    >
        <?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $isSelected = $tab['id'] === $firstId; ?>
            <button
                type="button"
                role="tab"
                id="<?php echo e($groupId); ?>-tab-<?php echo e($tab['id']); ?>"
                aria-controls="<?php echo e($groupId); ?>-panel-<?php echo e($tab['id']); ?>"
                aria-selected="<?php echo e($isSelected ? 'true' : 'false'); ?>"
                data-tab-target="<?php echo e($tab['id']); ?>"
                class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition-colors cursor-pointer <?php echo e($isSelected ? 'bg-upqua-surface text-upqua-ink shadow-xs' : 'text-upqua-muted hover:text-upqua-ink'); ?>"
            >
                <?php echo e($tab['label']); ?>

                <?php if(isset($tab['count'])): ?>
                    <span class="ml-1 font-mono text-[11px] text-upqua-muted tabular-nums">(<?php echo e($tab['count']); ?>)</span>
                <?php endif; ?>
            </button>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div>
        <?php echo e($slot); ?>

    </div>
</div>
<?php /**PATH /Users/joseoviedo/FullStack/upqua/resources/views/components/tabs.blade.php ENDPATH**/ ?>