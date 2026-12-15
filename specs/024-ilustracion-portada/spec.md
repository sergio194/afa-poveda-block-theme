# Feature Specification: Ilustración en la cabecera de la portada

**Created**: 2026-12-15

**Status**: Implementada, pendiente de revisión en el editor y en un móvil real

La spec 002 pedía imagen en el hero de la portada (FR-002) y Figma HOME (`1:259`) la tiene, pero el hero era un bloque azul liso. La ilustración de Figma no sirve: mide 512 × 286 px y parece de un banco de imágenes con licencia.

## Requirements

- **FR-001**: El hero MUST mostrar una ilustración propia del tema (`assets/images/home-hero.svg`, colores de `theme.json`), editable desde el editor como imagen del bloque Portada.
- **FR-002**: El texto blanco MUST cumplir AA: el degradado es sólido hasta el 46 % y vale 85 % en el 54 %; desde 782 px el texto no pasa del 42 % del ancho de la ventana (en 900 y 1280 px termina en el 47-48 % del hero).
- **FR-003**: En móvil (< 782 px) la ilustración MUST ir en una franja de 12rem al pie, con el texto sobre azul sólido.
- **FR-004**: El botón «Descubre más» MUST verse solo por debajo de 782 px (antes se veía también en escritorio: `body .is-layout-flex` ganaba a la regla del tema).

## Decisiones tomadas sin la persona responsable, revisar

| # | Decisión | Motivo |
|---|---|---|
| R1 | Ilustración vectorial dibujada para el tema (colegio, cinco niñas y niños de la mano, libro, lápiz, sol) en vez de la de Figma | Resolución y licencia de la original; el repo es público |
| R2 | Degradado lateral en lugar de la capa azul al 85 % de la spec 007 | Con la capa al 85 % la imagen no se veía; el texto sigue sobre la parte opaca |

## Resultado

Revisado en Local a 390, 900 y 1280 px: sin desbordes, ilustración visible y texto sobre azul opaco. Sin comprobar: el bloque en el Editor del sitio y un móvil real.
