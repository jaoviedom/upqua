<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'centerName' => 'Centro de Formación SENA',
    'timezone' => 'America/Bogota',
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
    'centerName' => 'Centro de Formación SENA',
    'timezone' => 'America/Bogota',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<footer class="mt-12 border-t border-upqua-border bg-upqua-surface">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-8 py-5 flex flex-wrap items-center justify-between gap-3 text-xs text-upqua-muted">
        <p class="font-medium text-upqua-ink">
            Upqua · <?php echo e($centerName); ?>

        </p>
        <p class="tabular-nums">
            Acuerdo No. 0009 de 2024 (Art. 28º) · Zona horaria <?php echo e($timezone); ?>

        </p>
    </div>
</footer>
<?php /**PATH /Users/joseoviedo/FullStack/upqua/resources/views/components/footer.blade.php ENDPATH**/ ?>