# ADR 0001: Stack Base y Decisiones Arquitectónicas Iniciales

- **Fecha:** 2026-12-05
- **Estado:** Aceptado
- **Decisores:** Desarrollador (Navigator) & Antigravity (Driver)

---

## 1. Contexto

Se construye **Upqua** *(del muisca `upqua`: ojo, vista, mirada)*, un **sistema web de control de asistencia para aprendices del SENA** que permite:
- Gestionar cursos/fichas (nombre, número de ficha, jornada, ambiente).
- Registrar asistencia mediante escaneo de código QR individual de cada aprendiz por parte del instructor.
- Aplicar un periodo de gracia, marcando llegada tarde con asignación aleatoria de penitencia cuando el aprendiz llega después de dicho periodo.
- Gestionar y justificar inasistencias programadas y no programadas conforme al **Artículo 28º del Reglamento del Aprendiz SENA (Acuerdo No. 0009 de 2024)**, incluyendo sus plazos, causales válidas, límites trimestrales y carga de soportes en PDF.

Se requiere una base tecnológica productiva, mantenible y alineada con **Agentic Software Factory (ASF)** en cortes verticales pequeños, evitando sobrediseño (YAGNI) y manteniendo un ciclo TDD estricto.

## 2. Decisiones Tecnológicas (Stack)

1. **Lenguaje, Runtime y Framework Principal:** **PHP 8.3+ con Laravel (11/12)**. Se priorizan las primitivas estándar del framework (Eloquent, Migraciones, Form Requests, Policies, Livewire) evitando capas prematuras de servicios o repositorios no justificadas.
2. **Tipo de Interfaz y Frontend:** **Web UI responsiva con Blade, Livewire 3, Alpine.js y Tailwind CSS** (compilado localmente con Vite).
   - **Prototipado (`/prototype`):** Componentes Blade/Livewire reutilizables apoyados en el MCP de Figma y con barra `<x-playground-bar>` para alternar vistas y estados.
   - **Impeccable:** Regula la coherencia visual, jerarquía, paleta y tipografía (`DESIGN.md`).
   - **Modern Web Guidance:** Regula el uso de estándares web modernos y primitivas nativas (`<dialog>`, popovers, formularios accesibles, WCAG 2.1 AA).
3. **Persistencia y Testing:** **MySQL/PostgreSQL** en producción y **SQLite** en desarrollo/pruebas rápidas, con **Pest PHP** (`RefreshDatabase`, `Livewire::test()`, `Storage::fake()`, `Carbon::setTestNow()`) en ciclo TDD estricto (Rojo → Verde → Refactor), complementado con Pint, Larastan, `composer audit`, `/mutation-testing` y Playwright.

## 3. Decisiones Costosas (Límites de Alcance)

- **Topología / Organización:** **Instancia única** para un solo Centro de Formación SENA (sin arquitectura multi-tenant ni aislamiento multi-centro).
- **Idioma y Localización:** **Español único**, zona horaria `America/Bogota`, con cálculo de **días hábiles de Colombia** (excluyendo fines de semana y festivos oficiales) para el plazo de 5 días hábiles de inasistencias no programadas.
- **Arquitectura de Entrega:** **Monolito fullstack Laravel** (Blade/Livewire + Tailwind CSS), sin aplicación móvil nativa ni API REST pública separada en el MVP.
- **Seguridad y Roles:** 4 roles con control de acceso por Policies en servidor:
  - `Administrador`: gestión general del sistema y usuarios.
  - `Instructor`: gestión de fichas, sesiones de asistencia, escaneo de QR, penitencias y valoración/aprobación de justificaciones.
  - `Aprendiz`: presentación de su QR individual, consulta de historial y radicación de justificaciones con soportes.
  - `Coordinador Académico`: **estrictamente solo lectura** de reportes.
- **Operación e Integraciones:** Operación **100 % online** con almacenamiento local privado (`storage/app/private`) para soportes de justificación (obligatoriamente **PDF < 2 MB**). Sin sincronización offline ni integración con SOFIA Plus / Zajuna en el MVP.
- **Mecánica del QR y Tardanza:** Cada aprendiz cuenta con su **propio código QR individual** y el **instructor lo escanea** desde la interfaz web. Quien llegue **después del periodo de gracia** se marca como **llegada tarde con penitencia aleatoria**.

## 4. Consecuencias

- **Positivas:** Máxima velocidad de iteración en un solo stack cohesionado (Laravel + Livewire + Tailwind), cero abstracciones innecesarias (YAGNI), protección nativa de archivos PDF sensibles mediante rutas autenticadas y suite de pruebas rápida alineada con [`.agent/tech-stack.md`](../../.agent/tech-stack.md).
- **Riesgos controlados:** Si en el futuro se requiere soporte multi-centro (multi-tenant), sincronización offline, app móvil nativa o integración con SOFIA Plus / Zajuna, se abordará mediante una refactorización explícita acordada con el usuario (Navigator), sin anticipar esa complejidad en el código del MVP.
