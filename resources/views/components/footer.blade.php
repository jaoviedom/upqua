@props([
    'centerName' => 'Centro de Formación SENA',
    'timezone' => 'America/Bogota',
])

<footer class="mt-12 border-t border-upqua-border bg-upqua-surface">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-8 py-5 flex flex-wrap items-center justify-between gap-3 text-xs text-upqua-muted">
        <p class="font-medium text-upqua-ink">
            Upqua · {{ $centerName }}
        </p>
        <p class="tabular-nums">
            Acuerdo No. 0009 de 2024 (Art. 28º) · Zona horaria {{ $timezone }}
        </p>
    </div>
</footer>
