<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'id' => 'popover-' . uniqid(),
    'triggerLabel' => 'Opciones',
    'triggerVariant' => 'ghost',
    'triggerSize' => 'sm',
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
    'id' => 'popover-' . uniqid(),
    'triggerLabel' => 'Opciones',
    'triggerVariant' => 'ghost',
    'triggerSize' => 'sm',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="inline-block relative">
    <?php if (isset($component)) { $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button','data' => ['type' => 'button','variant' => $triggerVariant,'size' => $triggerSize,'popovertarget' => ''.e($id).'','popovertargetaction' => 'toggle']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'button','variant' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($triggerVariant),'size' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($triggerSize),'popovertarget' => ''.e($id).'','popovertargetaction' => 'toggle']); ?>
        <?php echo e($triggerLabel); ?>

     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $attributes = $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $component = $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>

    <div
        id="<?php echo e($id); ?>"
        popover="auto"
        <?php echo e($attributes->merge([
            'class' => 'm-auto sm:m-0 rounded-xl border border-upqua-border bg-upqua-surface p-3.5 text-sm text-upqua-ink shadow-lg max-w-xs',
        ])); ?>

    >
        <?php echo e($slot); ?>

    </div>
</div>
<?php /**PATH /Users/joseoviedo/FullStack/upqua/resources/views/components/popover.blade.php ENDPATH**/ ?>