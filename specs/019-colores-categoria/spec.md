# Feature Specification: Color por categoría

**Feature Branch**: `021-arreglos-auditoria-diseno` (misma rama que la 021)

**Created**: 2026-12-14

**Status**: Implementada; depende del plugin 0.14.0 (contrato §16)

## Requirements

- **FR-001**: Las etiquetas de noticias, servicios y extraescolares MUST usar el color de su categoría como fondo.
- **FR-002**: El texto MUST tener contraste ≥ 4,5:1 con cualquier color de la paleta.
- **FR-003**: Sin color, o sin el plugin, cada etiqueta MUST conservar su estilo.

## Decisiones tomadas sin la persona responsable, revisar

| # | Figma | Implementación | Motivo |
|---|---|---|---|
| R1 | Verde y azul más vivos | `soft-green` y `primary-soft` de la paleta | Tokens ya aprobados en la 001 |
| R2 | Amarillo | Preset nuevo `soft-yellow` (#ffdf9e) | No había ninguno |
| R3 | Una categoría por noticia | Se muestra la primera por orden alfabético, como hasta ahora | Casi todas llevan «AFA», que sale primero: hay que revisar las categorías |

## Resultado

Contraste calculado para los 13 colores: entre 5,07 y 17,13. Sin desbordes a 390, 900 y 1280 px.
