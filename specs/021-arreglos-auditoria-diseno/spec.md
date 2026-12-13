# Feature Specification: Arreglos de la auditoría de diseño

**Feature Branch**: `021-arreglos-auditoria-diseno`

**Created**: 2026-12-13

**Status**: Implementada, pendiente de revisión en el Editor del sitio y en un móvil real

**Input**: auditoría de diseño del 13/12/2026 sobre Local. Alcance acordado: iconos, recorte de carteles, etiquetas, fichas de Servicios y botones.

**Fuente de diseño**: Figma `HOME` 1:259 y Servicios 26:3374.

## Problemas y causas

| Problema | Causa | Arreglo |
|---|---|---|
| Iconos vacíos o como manchas | `WP_Icons_Registry` solo permite `<path>` y `<polygon>` con `fill`; borra `stroke`, `<circle>` y `<rect>` | SVG redibujados con formas rellenas |
| Carteles cortados en portada y ficha | `object-fit: cover` a 16:9 sobre carteles apaisados con texto | Imagen contenida sobre su copia difuminada, como el archivo de noticias (004) |
| Etiqueta verde a todo el ancho | Párrafo sin `width: fit-content` | Regla para Servicios y Hazte socio |
| Fichas de Servicios con doble margen y hueco gris | Relleno de `afa-card` y hueco 16:10 reservado sin foto | Relleno 0; sin foto queda una franja con la etiqueta |
| Botones de 34 a 37 px | Relleno de 10 px en `theme.json` | 44 px: 15 px de relleno, 13 px en el contorno |
| Etiqueta encima de la ilustración en Hazte socio (móvil) | Alto de la columna calculado con el ancho intrínseco del SVG (300 px) | `width: 100%` en la columna |

## Requirements

- **FR-001**: Los iconos registrados en `afa-poveda/*` MUST usar solo `<path>` o `<polygon>` con relleno.
- **FR-002**: Un cartel destacado MUST verse entero en portada, archivo y ficha.
- **FR-003**: Los botones del tema MUST medir al menos 44 px de alto.
- **FR-004**: Sin desbordes horizontales a 390, 900 y 1280 px.

## Desviaciones y decisiones (revisar)

| # | Figma | Implementación | Motivo |
|---|---|---|---|
| R1 | Foto a sangre y recortada | Imagen entera con fondo difuminado | El contenido real son carteles con texto |
| R2 | Icono de Voluntarios: mano con corazón | Corazón | Forma sencilla y legible a 18 px |
| R3 | — | En móvil, fondo liso en vez de difuminado | Mismo criterio que la 004 (Safari) |
| R4 | — | Las miniaturas de 80 px de «Noticias relacionadas» siguen recortadas | Enteras, el cartel no se leería |

Los iconos nuevos son de Material Icons (Apache 2.0), anotados en `readme.txt`.

## Ampliación: alta y Servicios

- `patterns/hazte-pertenecer.php` inserta `afa-padre-poveda/alta-socio` si el plugin está activo (contrato §12).
- Contenido cambiado solo en la base de datos de Local; hay que repetirlo en el stage:
  - Hazte socio (2495): el bloque del formulario en lugar del texto provisional.
  - Servicios (1290): el pattern «Servicios — Rejilla desde contenido» en lugar de la rejilla de ejemplo. La consulta excluye 8717 y 8722, dos servicios de prueba «ZZ» que solo tienen esos ids en Local.
- Los cuatro servicios publicados en Local son datos de demostración (`_afa_demo`): textos, precios y fotos por sustituir.

## Fuera de alcance

Portada sin imagen, calendario en móvil, radios de botón, flechas de submenú y contenido.
