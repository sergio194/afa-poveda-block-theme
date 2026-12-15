# Feature Specification: Agenda del configurador en móvil

**Created**: 2026-12-15

**Status**: Implementada, pendiente de probar en un móvil real

Estilos de la agenda que crea el plugin (spec 028, contrato 1.17.0). Prototipo aprobado el 2026-12-15.

## Requirements

- **FR-001**: Por debajo de 900 px, con `has-agenda` en el form, MUST verse solo la agenda; el panel, la tabla, la nota, «Calcular» y el resumen siguen en el marcado sin verse. Desde 900 px, al revés.
- **FR-002**: La semana MUST ser una franja azul (`primary`) a todo el ancho, con casillas blancas al llenarse y verdes en deportes y bienestar; `is-fija` la pone fija arriba.
- **FR-003**: Los botones de día MUST medir al menos 44 px de alto y distinguir marcado (relleno y ✓), ocupado por otra actividad (borde discontinuo) y no disponible (gris).
- **FR-004**: El aviso MUST ir fijo abajo, con «Deshacer» en amarillo; el de error, con borde rojo.
- **FR-005**: El resumen MUST abrirse como hoja inferior con fondo oscurecido.
- **FR-006**: Sin animación con `prefers-reduced-motion`.

## Decisiones tomadas sin la persona responsable, revisar

| # | Decisión | Motivo |
|---|---|---|
| R1 | Filas separadas por una línea en lugar de tarjetas | Se leen más rápido en móvil y dejan sitio a los botones de día |
| R2 | Rojo `#b3261e` sin preset para el error | Igual que el resto de errores del configurador |

## Resultado

Revisado en Local a 390, 820, 900 y 1280 px: agenda hasta 899 px, panel desde 900 px, sin desbordes.

## Cambio del 2026-12-15 (0.2.29, contrato 1.18.0): por días

- Cabecera de cada día (`__agenda-grupo-dia`) en `primary-soft` con texto `primary`.
- Botón de la fila a la derecha, centrado en alto, de al menos 5,5rem × 2,75rem.
- Día que se está viendo (`aria-current`) en blanco con texto `primary`, como antes el filtro.

Revisado en Local a 390 px: secciones por día, ir a un día desde la semana, sin desbordes.

## Cambio del 2026-12-15 (0.2.30, contrato 1.19.0): cambiar curso visible

- Nombre del curso en Plus Jakarta 800 y «Cambiar curso» como píldora blanca con borde, que se rellena al pasar el ratón. Toda la zona mide 44 px de alto.

Revisado en Local a 390 px con «5 años» y «6º de Primaria»: cabecera en una línea, sin desbordes.
