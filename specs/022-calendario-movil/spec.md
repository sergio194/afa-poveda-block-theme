# Feature Specification: Calendario legible en móvil

**Feature Branch**: `021-arreglos-auditoria-diseno` (misma rama que la 021)

**Created**: 2026-12-13

**Status**: Implementada, pendiente de revisión en un móvil real

**Input**: auditoría de diseño del 13/12/2026: en móvil los eventos del calendario eran una marca sin texto y los días se partían («LU/N»); en escritorio los nombres se cortaban.

## Requirements

- **FR-001**: Por debajo de 1024 px, el nombre completo de cada evento MUST leerse sin abrirlo, junto a su día.
- **FR-002**: La rejilla del mes MUST mantenerse, también en los meses sin eventos.
- **FR-003**: Cada evento MUST tener al menos 44 px de alto por debajo de 1024 px.
- **FR-004**: En escritorio los nombres MUST NOT cortarse.
- **FR-005**: Sin desbordes horizontales entre 320 y 1280 px.

## Decisiones tomadas sin la persona responsable, revisar

| # | Decisión | Motivo |
|---|---|---|
| R1 | Solo CSS: no cambia el marcado del plugin ni el contrato (§13) | La información ya está en el HTML |
| R2 | El cambio de vista es a 1024 px, no a 782 | Con la columna lateral, a 900 px cada celda mide unos 80 px |
| R3 | «Lun», «Mar»… se escriben en el CSS | El marcado no da el día a cada evento y el sitio solo está en español. Si se traduce, hay que llevarlo al plugin |
| R4 | Un evento de varios días se repite en cada uno | El plugin lo pinta así; juntarlo requiere cambiar el marcado |

## Riesgo

Cambiar el `display` de una tabla puede hacer que algún lector de pantalla no la anuncie como tabla. El orden de lectura y los enlaces se conservan. Si VoiceOver falla, la solución es añadir roles ARIA en el plugin.

## Resultado

Medido a 320, 390, 781, 782, 900, 1023, 1024 y 1280 px: sin desbordes ni nombres cortados; eventos de 48 px de alto por debajo de 1024 px. Probado también con dos eventos en un día y un mes vacío.
