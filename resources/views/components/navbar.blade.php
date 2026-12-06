@props([
    'active' => 'qr-attendance',
    'userName' => 'Ing. Carlos Mendoza',
    'userRole' => 'Instructor',
    'userInitials' => 'CM',
    'contextText' => 'ADSO · Ficha 2875641',
])

@php
    $links = [
        ['id' => 'qr-attendance', 'label' => 'Escáner QR', 'href' => route('prototypes.qr-attendance')],
        ['id' => 'fichas', 'label' => 'Fichas y Cursos', 'href' => route('prototypes.fichas')],
        ['id' => 'apprentice', 'label' => 'Portal Aprendiz', 'href' => route('prototypes.apprentice')],
        ['id' => 'reports', 'label' => 'Reportes y Soportes', 'href' => route('prototypes.reports')],
    ];
@endphp

<header class="bg-upqua-surface border-b border-upqua-border">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-8 py-3.5 flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-6">
            <a href="{{ route('prototypes.qr-attendance') }}" class="flex items-center gap-3 group">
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
                @foreach ($links as $link)
                    @php $isActive = $active === $link['id']; @endphp
                    <a
                        href="{{ $link['href'] }}"
                        @if($isActive) aria-current="page" @endif
                        class="px-3 py-1.5 rounded-lg text-[13px] font-semibold transition-colors {{ $isActive ? 'bg-upqua-brand-soft text-upqua-brand' : 'text-upqua-muted hover:text-upqua-ink hover:bg-upqua-canvas' }}"
                    >
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </nav>
        </div>

        <div class="flex items-center gap-3">
            @if ($contextText)
                <span class="hidden sm:inline-flex items-center px-3 py-1.5 rounded-lg bg-upqua-brand-soft text-xs font-semibold text-upqua-brand tabular-nums">
                    {{ $contextText }}
                </span>
            @endif

            <div class="flex items-center gap-2.5">
                <x-avatar :initials="$userInitials" :name="$userName" size="sm" />
                <div class="leading-tight hidden sm:block">
                    <p class="text-[13px] font-semibold text-upqua-ink">{{ $userName }}</p>
                    <p class="text-[11px] text-upqua-muted">{{ $userRole }}</p>
                </div>
            </div>
        </div>
    </div>

    <nav aria-label="Navegación móvil" class="md:hidden border-t border-upqua-border px-4 py-2 flex items-center gap-1.5 overflow-x-auto">
        @foreach ($links as $link)
            @php $isActive = $active === $link['id']; @endphp
            <a
                href="{{ $link['href'] }}"
                @if($isActive) aria-current="page" @endif
                class="shrink-0 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors {{ $isActive ? 'bg-upqua-brand-soft text-upqua-brand' : 'text-upqua-muted hover:text-upqua-ink hover:bg-upqua-canvas' }}"
            >
                {{ $link['label'] }}
            </a>
        @endforeach
    </nav>
</header>
