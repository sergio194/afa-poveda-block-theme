# Feature Specification: Configurador con precios de socio y de no socio

**Created**: 2026-12-20

**Status**: Implementada

Contraparte de la plugin-030 (cuotas de no socio por grupo, contrato 1.20.0). El plugin añade el selector «Precios» (familia socia o no
socia) al configurador.

## Requirements

- **FR-001**: El pattern «Configurador — Aviso de cuotas» MUST NOT decir que los precios mostrados son de socio: ahora dependen del
  selector. Dice que las socias pagan menos y que se elija en «Precios»; sigue el enlace «Hazte socio».
- **FR-002**: Desde 900 px, con el panel visual (`is-visual`), el selector `__filtro--socio` MUST ir en la primera fila, en la columna de
  la semana, junto al filtro de curso. Sin esta regla, la rejilla lo bajaba hasta debajo del panel.
- **FR-003**: En la agenda (menos de 900 px), la copia del selector que pone el JS MUST quedar separada de lo que va debajo.

## Decisiones tomadas sin la persona responsable, revisar

| # | Decisión | Motivo |
|---|---|---|
| 1 | Texto: «Las familias socias de la AFA pagan cuotas más bajas. En «Precios», elige si sois socios para ver las vuestras.» | El anterior («Los precios mostrados son para socios») deja de ser cierto con «Familia no socia» |
| 2 | Curso y «Precios» en la misma fila, uno en cada columna | Es lo que menos cambia la rejilla; Figma no tiene el selector |

## Desviaciones de Figma

- Figma no tiene selector de socio: el configurador de Figma solo enseña precios de socio.

## Comprobado

- 390, 900 y 1280 px en Local: el selector se ve en las tres; a 1280 y 900, en la primera fila; a 390, encima de la agenda, con 16 px de separación.
