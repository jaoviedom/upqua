---
name: Upqua
description: Sistema web de control de asistencia para aprendices del SENA mediante escaneo QR, periodo de gracia y gestión de inasistencias (Acuerdo No. 0009 de 2024).
colors:
  sena-green: "#39A900"
  sena-green-dark: "#007832"
  sena-navy: "#00304D"
  upqua-canvas: "#F5F7F8"
  upqua-surface: "#FFFFFF"
  upqua-subtle: "#EBF0F2"
  upqua-dark: "#00304D"
  upqua-border: "#D5E0E6"
  upqua-brand: "#007832"
  upqua-brand-hover: "#005F27"
  upqua-brand-soft: "#EAF6E4"
  upqua-ink: "#00304D"
  upqua-muted: "#475D6B"
typography:
  headline:
    fontFamily: "Plus Jakarta Sans, ui-sans-serif, system-ui, sans-serif"
    fontSize: "1.5rem"
    fontWeight: 700
    lineHeight: 1.25
    letterSpacing: "-0.02em"
  title:
    fontFamily: "Plus Jakarta Sans, ui-sans-serif, system-ui, sans-serif"
    fontSize: "1rem"
    fontWeight: 700
    lineHeight: 1.35
  body:
    fontFamily: "Plus Jakarta Sans, ui-sans-serif, system-ui, sans-serif"
    fontSize: "0.875rem"
    fontWeight: 400
    lineHeight: 1.5
  label:
    fontFamily: "Plus Jakarta Sans, ui-sans-serif, system-ui, sans-serif"
    fontSize: "0.75rem"
    fontWeight: 600
    lineHeight: 1.3
  mono:
    fontFamily: "JetBrains Mono, ui-monospace, SFMono-Regular, Menlo, monospace"
    fontSize: "0.75rem"
    fontWeight: 500
    lineHeight: 1.4
rounded:
  md: "8px"
  lg: "12px"
  xl: "16px"
  full: "9999px"
spacing:
  xs: "4px"
  sm: "8px"
  md: "16px"
  lg: "24px"
  xl: "32px"
components:
  button-primary:
    backgroundColor: "{colors.upqua-brand}"
    textColor: "{colors.upqua-surface}"
    rounded: "{rounded.md}"
    padding: "10px 16px"
  button-primary-hover:
    backgroundColor: "{colors.upqua-brand-hover}"
  button-secondary:
    backgroundColor: "{colors.upqua-subtle}"
    textColor: "{colors.upqua-ink}"
    rounded: "{rounded.md}"
    padding: "10px 16px"
  button-dark:
    backgroundColor: "{colors.upqua-dark}"
    textColor: "{colors.upqua-surface}"
    rounded: "{rounded.md}"
    padding: "10px 16px"
  card:
    backgroundColor: "{colors.upqua-surface}"
    textColor: "{colors.upqua-ink}"
    rounded: "{rounded.xl}"
    padding: "24px"
  input:
    backgroundColor: "{colors.upqua-canvas}"
    textColor: "{colors.upqua-ink}"
    rounded: "{rounded.md}"
    padding: "8px 12px"
---

## Overview

**Upqua** *(del muisca `upqua`: ojo, vista, mirada)* adopta una estética operativa limpia, institucional y de alta legibilidad pensada para uso diario en ambientes de formación SENA (tanto en escritorio como en cámara móvil para escaneo QR). El modo visual principal es **Operate**: prioridad a la claridad, contraste WCAG 2.1 AA, escaneabilidad de listados y jerarquía directa sin ornamentos innecesarios.

La fuente de verdad técnica de tokens reside en [app.css](file:///Users/joseoviedo/FullStack/upqua/resources/css/app.css) mediante `@theme` de Tailwind CSS v4.

## Colors

La paleta combina los colores institucionales del SENA con superficies neutras frías de bajo cansancio visual:

- **Marca e Identidad:**
  - `upqua-brand` (`#007832`) y `upqua-brand-hover` (`#005F27`): acciones primarias, botones principales y estados activos con contraste ≥ 4.5:1 sobre blanco.
  - `sena-green` (`#39A900`): acento institucional (logotipo, anillo `:focus-visible`, indicadores clave).
  - `upqua-brand-soft` (`#EAF6E4`): fondos suaves para insignias de ficha/programa y estados exitosos.
- **Neutros y Superficies:**
  - `upqua-canvas` (`#F5F7F8`): fondo base de la aplicación y campos de formulario en reposo.
  - `upqua-surface` (`#FFFFFF`): tarjetas, encabezados, tablas y modales.
  - `upqua-subtle` (`#EBF0F2`): botones secundarios, pestañas inactivas y esqueletos de carga.
  - `upqua-border` (`#D5E0E6`): bordes de 1px para delimitar tarjetas, filas y controles.
  - `upqua-ink` / `upqua-dark` / `sena-navy` (`#00304D`): tipografía principal, barra de playground y avatares oscuros.
  - `upqua-muted` (`#475D6B`): etiquetas de formulario, subtítulos y metadatos secundarios.
- **Semántica de Asistencia (Tailwind):**
  - **A tiempo / Activa:** tonos `upqua-brand-soft` + `upqua-brand`.
  - **Llegada tarde / Penitencia / Advertencia:** tonos `amber-50` / `amber-100` con texto `amber-900` / `amber-950` y borde `amber-400/80`.
  - **Error / Rechazo:** tonos `red-700` / `red-800` sobre fondo claro o `red-50`.

## Typography

- **Familia principal (`--font-sans`):** `Plus Jakarta Sans` para títulos, etiquetas, tablas y cuerpo.
- **Familia monoespaciada (`--font-mono`):** `JetBrains Mono` reservada estrictamente para **datos técnicos y mediciones**: números de ficha (`2875641`), horas de registro (`07:22`), contadores (`1 / 3`), códigos QR (`UPQ-2875641-...`) y tamaños de archivo PDF.
- **Regla numérica:** Usar siempre `tabular-nums` en tablas, horarios, contadores y métricas para evitar saltos horizontales al actualizar valores.

## Layout

- **Contenedor principal:** `max-w-[1440px] mx-auto px-4 sm:px-8 py-6 sm:py-8`.
- **Grillas responsivas por flujo:**
  - Escáner QR + Roster: `grid-cols-1 lg:grid-cols-[440px_1fr] gap-6 lg:gap-7`.
  - Portal del Aprendiz (QR + Historial): `grid-cols-1 lg:grid-cols-[360px_1fr] gap-6`.
  - Reportes con Sidebar: `grid-cols-1 lg:grid-cols-[260px_1fr] gap-6`.
- **Navegación móvil:** El componente `Navbar` expone una barra horizontal desplazable (`overflow-x-auto`) en pantallas `< md` para mantener accesibles las 4 secciones principales desde dispositivos móviles.

## Elevation & Depth

El sistema privilegia la **estratificación tonal** sobre las sombras pesadas:

- **Superficies base:** Separación mediante contraste entre `upqua-canvas` (`#F5F7F8`) y `upqua-surface` (`#FFFFFF`) delimitada por bordes de `1px` en `upqua-border` (`#D5E0E6`).
- **Capas flotantes:**
  - `<dialog>` modales: `shadow-xl` con `::backdrop` en `rgba(0, 48, 77, 0.56)` y `backdrop-filter: blur(2px)`.
  - `popover="auto"`: `shadow-lg` con borde `upqua-border`.
  - Pestaña activa: `shadow-xs`.

## Shapes

- **Controles e inputs (`rounded-lg`, `8px`):** Botones, inputs, textareas, selects, etiquetas de contexto y elementos de navegación.
- **Contenedores internos (`rounded-xl`, `12px`):** Tablas de datos, acordeones, listas de pestañas, bloques de alerta y cajas de penitencia.
- **Contenedores principales (`rounded-2xl`, `16px`):** Tarjetas (`Card`), barras laterales (`Sidebar`), modales (`Modal`) y estados vacíos (`EmptyState`).
- **Píldoras y avatares (`rounded-full`):** `Avatar`, `StatusBadge`, `FilterPill` y `Toggle`.

## Components

Catálogo completo implementado en `resources/views/components/` (Blade + Tailwind CSS v4):

- **Acciones y Formularios:** `button`, `input`, `textarea`, `select`, `checkbox`, `radio`, `toggle`, `filter-pill`.
- **Navegación y Estructura:** `navbar`, `footer`, `sidebar`, `breadcrumbs`, `card`, `accordion`, `tabs`, `upqua-header`.
- **Datos y Visualización:** `data-table`, `avatar`, `status-badge`, `penalty-chip`, `attendance-roster`, `qr-scanner-panel`.
- **Feedback, Superposiciones y Estados:** `alert-banner`, `popover`, `modal`, `penalty-modal`, `skeleton`, `spinner`, `empty-state`.
- **Solo prototipo:** `playground-bar` (exclusivo de `/prototypes/*`; no incluir en Figma ni en producción).

## Do's and Don'ts

- **Hacer:** Reutilizar siempre los componentes de `resources/views/components/` al construir vistas en `/pair` o `/factory`.
- **Hacer:** Usar primitivas web nativas (`<dialog closedby="any">`, `popover="auto"`, `<details>`/`<summary>`, `<label for="...">`, `aria-invalid`, `role="alert"`).
- **Hacer:** Mantener el anillo de foco global `:focus-visible` (`2px solid #39A900`, `outline-offset: 2px`).
- **No hacer:** Escribir HTML crudo duplicando estilos de botones, tablas o modales existentes.
- **No hacer:** Usar `JetBrains Mono` en prosa o títulos narrativos; reservarlo para códigos, horas y datos tabulares.
- **No hacer:** Usar bordes izquierdos gruesos de color sobre tarjetas o alertas, ni anidar tarjetas dentro de tarjetas sin necesidad funcional.
