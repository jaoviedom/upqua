<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'headers' => [],
    'caption' => null,
    'paginationText' => null,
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
    'headers' => [],
    'caption' => null,
    'paginationText' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div <?php echo e($attributes->merge(['class' => 'space-y-3'])); ?>>
    <?php if(isset($toolbar)): ?>
        <div class="flex flex-wrap items-center justify-between gap-3">
            <?php echo e($toolbar); ?>

        </div>
    <?php endif; ?>

    <div class="overflow-x-auto rounded-xl border border-upqua-border bg-upqua-surface">
        <table class="w-full text-left border-collapse">
            <?php if($caption): ?>
                <caption class="sr-only"><?php echo e($caption); ?></caption>
            <?php endif; ?>

            <?php if(!empty($headers)): ?>
                <thead class="bg-upqua-canvas border-b border-upqua-border">
                    <tr>
                        <?php $__currentLoopData = $headers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $header): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $label = is_array($header) ? ($header['label'] ?? '') : $header;
                                $sortable = is_array($header) && !empty($header['sortable']);
                                $align = is_array($header) ? ($header['align'] ?? 'left') : 'left';
                                $alignClass = $align === 'right' ? 'text-right' : ($align === 'center' ? 'text-center' : 'text-left');
                            ?>
                            <th scope="col" class="px-4 py-3 text-xs font-bold uppercase tracking-wide text-upqua-muted whitespace-nowrap <?php echo e($alignClass); ?>">
                                <?php if($sortable): ?>
                                    <button
                                        type="button"
                                        data-sort-col="<?php echo e($header['key'] ?? ''); ?>"
                                        class="inline-flex items-center gap-1 hover:text-upqua-ink transition-colors cursor-pointer"
                                    >
                                        <span><?php echo e($label); ?></span>
                                        <svg class="w-3.5 h-3.5 opacity-60" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M10 3a.75.75 0 01.55.24l3.25 3.5a.75.75 0 11-1.1 1.02L10 4.852 7.3 7.76a.75.75 0 01-1.1-1.02l3.25-3.5A.75.75 0 0110 3zm-3.76 9.2a.75.75 0 011.06.04l2.7 2.908 2.7-2.908a.75.75 0 111.1 1.02l-3.25 3.5a.75.75 0 01-1.1 0l-3.25-3.5a.75.75 0 01.04-1.06z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                <?php else: ?>
                                    <?php echo e($label); ?>

                                <?php endif; ?>
                            </th>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tr>
                </thead>
            <?php endif; ?>

            <tbody class="divide-y divide-upqua-border text-sm text-upqua-ink">
                <?php echo e($slot); ?>

            </tbody>
        </table>
    </div>

    <?php if($paginationText || isset($pagination)): ?>
        <div class="flex flex-wrap items-center justify-between gap-3 text-xs text-upqua-muted">
            <p class="tabular-nums"><?php echo e($paginationText); ?></p>
            <?php if(isset($pagination)): ?>
                <div class="flex items-center gap-1.5">
                    <?php echo e($pagination); ?>

                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
<?php /**PATH /Users/joseoviedo/FullStack/upqua/resources/views/components/data-table.blade.php ENDPATH**/ ?>