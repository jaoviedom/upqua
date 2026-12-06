<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'active' => 'qr-attendance',
    'userName' => 'Ing. Carlos Mendoza',
    'userRole' => 'Instructor',
    'userInitials' => 'CM',
    'contextText' => 'ADSO · Ficha 2875641',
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
    'active' => 'qr-attendance',
    'userName' => 'Ing. Carlos Mendoza',
    'userRole' => 'Instructor',
    'userInitials' => 'CM',
    'contextText' => 'ADSO · Ficha 2875641',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $links = [
        ['id' => 'qr-attendance', 'label' => 'Escáner QR', 'href' => route('prototypes.qr-attendance')],
        ['id' => 'fichas', 'label' => 'Fichas y Cursos', 'href' => route('prototypes.fichas')],
        ['id' => 'apprentice', 'label' => 'Portal Aprendiz', 'href' => route('prototypes.apprentice')],
        ['id' => 'reports', 'label' => 'Reportes y Soportes', 'href' => route('prototypes.reports')],
    ];
?>

<header class="bg-upqua-surface border-b border-upqua-border">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-8 py-3.5 flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-6">
            <a href="<?php echo e(route('prototypes.qr-attendance')); ?>" class="flex items-center gap-3 group">
                <div class="shrink-0" aria-hidden="true">
                    <svg width="34" height="34" viewBox="0 0 34 34" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="34" height="34" rx="9" fill="#39A900" />
                        <path d="M7.5 17C10.2 12.2 13.4 10 17 10C20.6 10 23.8 12.2 26.5 17C23.8 21.8 20.6 24 17 24C13.4 24 10.2 21.8 7.5 17Z" stroke="#FFFFFF" stroke-width="2" />
                        <rect x="14" y="14" width="6" height="6" rx="1.5" fill="#FFFFFF" />
                    </svg>
                </div>
                <div>
                    <p class="text-base font-bold leading-tight text-upqua-ink tracking-tight group-hover:text-upqua-brand transition-colors">Upqua</p>
                    <p class="text-[11px] text-upqua-muted">Control de Asistencia SENA</p>
                </div>
            </a>

            <nav aria-label="Navegación principal" class="hidden md:flex items-center gap-1">
                <?php $__currentLoopData = $links; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $isActive = $active === $link['id']; ?>
                    <a
                        href="<?php echo e($link['href']); ?>"
                        <?php if($isActive): ?> aria-current="page" <?php endif; ?>
                        class="px-3 py-1.5 rounded-lg text-[13px] font-semibold transition-colors <?php echo e($isActive ? 'bg-upqua-brand-soft text-upqua-brand' : 'text-upqua-muted hover:text-upqua-ink hover:bg-upqua-canvas'); ?>"
                    >
                        <?php echo e($link['label']); ?>

                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </nav>
        </div>

        <div class="flex items-center gap-3">
            <?php if($contextText): ?>
                <span class="hidden sm:inline-flex items-center px-3 py-1.5 rounded-lg bg-upqua-brand-soft text-xs font-semibold text-upqua-brand tabular-nums">
                    <?php echo e($contextText); ?>

                </span>
            <?php endif; ?>

            <div class="flex items-center gap-2.5">
                <?php if (isset($component)) { $__componentOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.avatar','data' => ['initials' => $userInitials,'name' => $userName,'size' => 'sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('avatar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['initials' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($userInitials),'name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($userName),'size' => 'sm']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b)): ?>
<?php $attributes = $__attributesOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b; ?>
<?php unset($__attributesOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b)): ?>
<?php $component = $__componentOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b; ?>
<?php unset($__componentOriginal8ca5b43b8fff8bb34ab2ba4eb4bdd67b); ?>
<?php endif; ?>
                <div class="leading-tight hidden sm:block">
                    <p class="text-[13px] font-semibold text-upqua-ink"><?php echo e($userName); ?></p>
                    <p class="text-[11px] text-upqua-muted"><?php echo e($userRole); ?></p>
                </div>
            </div>
        </div>
    </div>

    <nav aria-label="Navegación móvil" class="md:hidden border-t border-upqua-border px-4 py-2 flex items-center gap-1.5 overflow-x-auto">
        <?php $__currentLoopData = $links; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $isActive = $active === $link['id']; ?>
            <a
                href="<?php echo e($link['href']); ?>"
                <?php if($isActive): ?> aria-current="page" <?php endif; ?>
                class="shrink-0 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors <?php echo e($isActive ? 'bg-upqua-brand-soft text-upqua-brand' : 'text-upqua-muted hover:text-upqua-ink hover:bg-upqua-canvas'); ?>"
            >
                <?php echo e($link['label']); ?>

            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </nav>
</header>
<?php /**PATH /Users/joseoviedo/FullStack/upqua/resources/views/components/navbar.blade.php ENDPATH**/ ?>