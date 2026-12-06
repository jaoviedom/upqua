<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'program' => 'ADSO',
    'fichaNumber' => '2875641',
    'shift' => 'Jornada Mañana',
    'room' => 'Ambiente 304',
    'instructorName' => 'Ing. Carlos Mendoza',
    'instructorInitials' => 'CM',
    'instructorRole' => 'Instructor',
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
    'program' => 'ADSO',
    'fichaNumber' => '2875641',
    'shift' => 'Jornada Mañana',
    'room' => 'Ambiente 304',
    'instructorName' => 'Ing. Carlos Mendoza',
    'instructorInitials' => 'CM',
    'instructorRole' => 'Instructor',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<header class="bg-upqua-surface border-b border-upqua-border">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-8 py-4 flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <div class="shrink-0" aria-hidden="true">
                <svg width="36" height="36" viewBox="0 0 34 34" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="34" height="34" rx="9" fill="#39A900" />
                    <path d="M7.5 17C10.2 12.2 13.4 10 17 10C20.6 10 23.8 12.2 26.5 17C23.8 21.8 20.6 24 17 24C13.4 24 10.2 21.8 7.5 17Z" stroke="#FFFFFF" stroke-width="2" />
                    <rect x="14" y="14" width="6" height="6" rx="1.5" fill="#FFFFFF" />
                </svg>
            </div>
            <div>
                <p class="text-lg font-bold leading-tight text-upqua-ink tracking-tight">Upqua</p>
                <p class="text-xs text-upqua-muted">Control de Asistencia SENA</p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 bg-upqua-brand-soft px-3.5 py-2 rounded-lg text-[13px]">
            <span class="font-semibold text-upqua-brand tabular-nums"><?php echo e($program); ?> · Ficha <?php echo e($fichaNumber); ?></span>
            <span class="text-upqua-border" aria-hidden="true">|</span>
            <span class="text-upqua-muted"><?php echo e($shift); ?> · <?php echo e($room); ?></span>
        </div>

        <div class="flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-full bg-upqua-dark text-white text-xs font-semibold flex items-center justify-center shrink-0" aria-hidden="true">
                <?php echo e($instructorInitials); ?>

            </div>
            <div class="leading-tight">
                <p class="text-[13px] font-semibold text-upqua-ink"><?php echo e($instructorName); ?></p>
                <p class="text-[11px] text-upqua-muted"><?php echo e($instructorRole); ?></p>
            </div>
        </div>
    </div>
</header>
<?php /**PATH /Users/joseoviedo/FullStack/agentic-software-factory/resources/views/components/upqua-header.blade.php ENDPATH**/ ?>