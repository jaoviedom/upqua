<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'variant' => 'warning',
    'title' => '',
    'meta' => null,
    'dismissible' => true,
    'autoCloseMs' => 5000,
    'titleId' => null,
    'metaId' => null,
    'bodyId' => null,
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
    'variant' => 'warning',
    'title' => '',
    'meta' => null,
    'dismissible' => true,
    'autoCloseMs' => 5000,
    'titleId' => null,
    'metaId' => null,
    'bodyId' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $styles = match ($variant) {
        'success' => [
            'wrap' => 'bg-green-50 border-green-300',
            'title' => 'text-green-900',
            'meta' => 'text-green-800',
            'body' => 'text-green-800',
            'close' => 'text-green-800 hover:bg-green-200/60',
        ],
        'error' => [
            'wrap' => 'bg-red-50 border-red-300',
            'title' => 'text-red-900',
            'meta' => 'text-red-800',
            'body' => 'text-red-800',
            'close' => 'text-red-800 hover:bg-red-200/60',
        ],
        'info' => [
            'wrap' => 'bg-sky-50 border-sky-300',
            'title' => 'text-sky-900',
            'meta' => 'text-sky-800',
            'body' => 'text-sky-800',
            'close' => 'text-sky-800 hover:bg-sky-200/60',
        ],
        default => [
            'wrap' => 'bg-amber-50 border-amber-400/80',
            'title' => 'text-amber-950',
            'meta' => 'text-amber-900',
            'body' => 'text-amber-900',
            'close' => 'text-amber-900 hover:bg-amber-200/60',
        ],
    };
?>

<div
    data-upqua-alert
    data-auto-close="<?php echo e((int) $autoCloseMs); ?>"
    <?php echo e($attributes->merge(['class' => "rounded-xl border px-4 py-3.5 space-y-1.5 transition-opacity duration-200 {$styles['wrap']}"])); ?>

>
    <div class="flex items-start justify-between gap-2">
        <div class="flex flex-wrap items-center gap-2 min-w-0">
            <p <?php if($titleId): ?> id="<?php echo e($titleId); ?>" <?php endif; ?> class="text-sm font-bold <?php echo e($styles['title']); ?>">
                <?php echo e($title); ?>

            </p>
            <?php if($meta): ?>
                <span <?php if($metaId): ?> id="<?php echo e($metaId); ?>" <?php endif; ?> class="font-mono text-xs font-bold tabular-nums <?php echo e($styles['meta']); ?>">
                    <?php echo e($meta); ?>

                </span>
            <?php endif; ?>
        </div>

        <?php if($dismissible): ?>
            <button
                type="button"
                data-alert-close
                aria-label="Cerrar alerta"
                class="shrink-0 -mr-1 -mt-0.5 p-1 rounded-md transition-colors cursor-pointer <?php echo e($styles['close']); ?>"
            >
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                    <path d="M12 4L4 12M4 4L12 12" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>
        <?php endif; ?>
    </div>

    <div <?php if($bodyId): ?> id="<?php echo e($bodyId); ?>" <?php endif; ?> class="text-[13px] font-medium leading-snug <?php echo e($styles['body']); ?>">
        <?php echo e($slot); ?>

    </div>
</div>

<?php if (! $__env->hasRenderedOnce('32908fa9-cb73-47be-a53e-b59b1db3a5fb')): $__env->markAsRenderedOnce('32908fa9-cb73-47be-a53e-b59b1db3a5fb'); ?>
    <script>
        (() => {
            if (window.__upquaAlertInit) return;
            window.__upquaAlertInit = true;

            const timers = new WeakMap();

            window.upquaCloseAlert = (el) => {
                if (!el) return;
                clearTimeout(timers.get(el));
                el.classList.add('hidden');
            };

            window.upquaStartAlertTimer = (el) => {
                if (!el) return;
                clearTimeout(timers.get(el));
                el.classList.remove('hidden');
                const ms = Number(el.dataset.autoClose || 0);
                if (ms > 0) {
                    const t = setTimeout(() => window.upquaCloseAlert(el), ms);
                    timers.set(el, t);
                }
            };

            document.addEventListener('click', (e) => {
                const btn = e.target.closest('[data-alert-close]');
                if (!btn) return;
                window.upquaCloseAlert(btn.closest('[data-upqua-alert]'));
            });

            document.addEventListener('DOMContentLoaded', () => {
                document.querySelectorAll('[data-upqua-alert]').forEach((el) => {
                    if (!el.classList.contains('hidden')) {
                        window.upquaStartAlertTimer(el);
                    }
                });
            });
        })();
    </script>
<?php endif; ?>
<?php /**PATH /Users/joseoviedo/FullStack/agentic-software-factory/resources/views/components/alert-banner.blade.php ENDPATH**/ ?>