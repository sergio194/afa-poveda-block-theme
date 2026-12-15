# Feature Specification: Configurador en móvil

**Created**: 2026-12-15

**Status**: Implementada, pendiente de probar en un móvil real

Va con la spec 027 del plugin (contrato 1.16.0).

## Requirements

- **FR-001**: Por debajo de 900 px (panel en una columna) la lista de actividades MUST no tener scroll propio: antes medía 32rem con scroll dentro de la página, atrapaba el dedo y dejaba la semana y la cuota fuera de la vista.
- **FR-002**: El anuncio del panel MUST verse con aspecto de aviso; con `data-tipo="error"`, con borde rojo; vacío, no ocupa sitio.
- **FR-003**: Por debajo de 900 px el anuncio MUST ir fijo abajo, para que se vea junto al botón pulsado.
- **FR-004**: El botón «Quitar» (`data-accion="quitar"`) MUST distinguirse del de «Añadir».

## Decisiones tomadas sin la persona responsable, revisar

| # | Decisión | Motivo |
|---|---|---|
| R1 | Rojo `#b3261e` sin preset para el error, como el resto de errores del configurador | No hay color de error en `theme.json` |

## Resultado

Revisado en Local a 375 y 1280 px: lista sin scroll propio en móvil, aviso fijo abajo con el texto correcto; en escritorio, lista con scroll y aviso dentro del panel.
