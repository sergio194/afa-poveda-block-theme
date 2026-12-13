# Feature Specification: Detalles de la auditoría de diseño

**Feature Branch**: `021-arreglos-auditoria-diseno` (misma rama que la 021 y la 022)

**Created**: 2026-12-13

**Status**: Implementada, pendiente de revisión en el editor y en dispositivos reales

## Requirements

- **FR-001**: Las flechas de submenú de la barra MUST medir al menos 24 × 44 px (antes, 8 × 8).
- **FR-002**: La cabecera MUST caber en una línea desde 1024 px, donde aparece el menú completo.
- **FR-003**: Los botones de acción MUST usar el radio `medium` (12 px), también en los formularios.
- **FR-004**: El contenido ancho MUST medir 1200 px en todas las plantillas.
- **FR-005**: En Hazte socio, el hueco entre secciones MUST ser mayor que el interior.
- **FR-006**: En móvil, las vocalías MUST mostrarse como lista compacta de nombres; una foto real se ve.
- **FR-007**: El editor MUST ofrecer solo los colores del tema.

## Decisiones tomadas sin la persona responsable, revisar

| # | Decisión | Motivo |
|---|---|---|
| R1 | Contacto, Calendario, Configurador y Extraescolares pasan de 1120 a 1200 px | Alinearse con la cabecera y el resto de páginas |
| R2 | En móvil se ocultan la silueta y la palabra «Vocal» | Se repetían 16 veces bajo el título «Vocales» |
| R3 | No se retiran los colores propios ya guardados (6 páginas o entradas en Local) | Es contenido; se siguen viendo igual |
| R4 | Logo de 168 px entre 1024 y 1199 px | Con 224 px el menú no cabía |

## Resultado

Nueve páginas medidas a 390, 782, 900 y 1280 px: sin desbordes, mismo ancho y mismo radio. El organigrama en móvil pasa de 2002 a 1287 px de alto.
