# Changelog

Todos los cambios notables de este tema se documentan en este archivo.

El formato se basa en [Keep a Changelog](https://keepachangelog.com/es-ES/1.1.0/),
y el proyecto sigue [Versionado Semántico](https://semver.org/lang/es/).

## [Unreleased]

### Corregido
- Buscador: el título visible es «Resultados de búsqueda para…», no «Noticias», y la página tiene un solo H1 (0.2.44).
- Calendario: la tarjeta «Destacado» ya no dice que el plazo de extraescolares está abierto, porque es un texto fijo y seguía saliendo con la inscripción cerrada (0.2.44).

### Cambiado
- El bloque «¿Quieres participar en la comunidad?» de la portada cambia el fondo amarillo por turquesa claro `#ccefe8`, sobre el que el botón «Hazte Socio Ahora» no choca (0.2.40).
- Paleta «turquesa y coral» (0.2.39), elegida tras probar varias: fondos vivos en lugar de suaves (turquesa `#5fd0bc`, amarillo `#ffd23f`, lima `#aadb5e`, coral `#ff9f89`), turquesa hondo `#09524c` para botones y enlaces, coral `#c9361a` para «Hazte socio» y texto en tinta verde `#123c38` sobre los fondos. La cabecera de la portada, el pie, el panel de la cuota, la inscripción de los servicios, la tarjeta destacada y el aviso lateral pasan a fondo claro o vivo con texto oscuro, sin bloques oscuros. Sin azules. Sustituye a la paleta «Plumín». Los textos revisados cumplen 4,5:1.
- Segundo reparto del color (0.2.38): las etiquetas de sección toman el tono de su tema (hazte socio en magenta suave, noticias en sol suave, servicios sigue en hoja); las seis fichas de «Qué hacemos por el cole» llevan sol, hoja, petróleo y magenta suaves; la cifra de la cuota, en sol sobre el petróleo; y los títulos de columna del pie, en sol. El color se fuerza desde `style.css` porque la página «Hazte socio» guarda una copia del patrón.
- Reparto del color (0.2.37): fondo de la página y tarjetas en blanco, en vez de gris; los accesos rápidos de la portada, cada uno con un tono suave del plumín (sol, hoja, petróleo y magenta); «¿Quieres participar?» y los bloques de dudas de Servicios y Extraescolares, en sol suave (también en móvil, donde antes eran oscuros); el panel de Contacto, en petróleo suave; el pie, en tinta con textos e iconos en blanco. Los grises quedan para piezas de uso: filtros, calendario y tablas del configurador.
- Paleta «Plumín» (0.2.36), sacada de los colores del plumín del logo. Petróleo `#00646e` (el del logo) para la estructura y los botones; tinta `#0b4a52` como acento y para las superficies oscuras; textos en tinta oscura `#10393f` y `#4a5f62`. Nuevos: magenta `#c2185b` (suave `#fde4ec`) solo para «Hazte socio» (clase `afa-boton-socio`) y la etiqueta «Destacado»; sol `#ffc928` para el foco sobre fondos oscuros y en las ilustraciones; sol suave `#fff1c2`. La hoja pasa a `#1b7342` (suave `#dff3e6`) y el fondo, a papel neutro `#f6f8f7`. El botón por defecto es petróleo, con tinta al pasar el ratón. Todos los textos cumplen 4,5:1 sobre todos los fondos de la paleta.
- Color principal: petróleo (`#0b6470`, acento `#0e7480`, suave `#d4ebed`, superficie `#f5fafa`) en lugar del azul `#005bbf`. Lo decide la AFA tras comparar variantes. Cambia también en el degradado de la cabecera, los iconos sociales y las ilustraciones.
- Secundarios a juego con el petróleo: grises, bordes y textos sin el tinte azul (`#eef4f4`, `#e6eeee`, `#bccbcc`, `#3e4b4d`, `#161d1e`); verde de hoja (`#33691e`, suave `#e8f2dc`) para que no se confunda con el principal; la etiqueta «Destacado» pasa del verde fosforito al amarillo suave; las calorías del comedor, a `#8a5c00` para mantener 4,5:1. Todos los textos cumplen 4,5:1.

### Añadido
- Configurador con precios de socio y de no socio (027, 0.2.35): el aviso de cuotas ya no dice que los precios son de socio, y el selector «Precios» del plugin va en la primera fila junto al curso y, en la agenda, separado de lo de debajo. Contrato 1.20.0.
- Agenda del configurador: «Cambiar curso» visible como píldora junto al curso (026). Contrato 1.19.0.
- Agenda del configurador por días (026): cabecera de cada día, botón a la derecha de cada fila y día que se ve marcado en la semana. Contrato 1.18.0.
- Agenda del configurador en móvil (026): curso primero, un botón por día en cada actividad, semana y cuota siempre arriba, aviso con «Deshacer» y resumen en hoja inferior. Contrato 1.17.0.
- Ilustración en la cabecera de la portada (024), dibujada para el tema y con un degradado que mantiene el contraste del texto. En móvil va en una franja al pie.

### Corregido
- Las imágenes del tema llevan la versión en la URL (`?ver=`), también las que el contenido guarda en la base de datos (0.2.38). El hosting las sirve con caché de un año, y tras el cambio de paleta el navegador seguía enseñando la ilustración de la portada con los colores antiguos.

- Fichas de extraescolares en móvil: el bloque de arriba se salía 9 px por la derecha (relleno automático de los bloques con fondo) y la foto tapaba la etiqueta y el título. Sin relleno exterior y foto en una franja de 12rem.

- Noticias en móvil: una URL larga en el texto (un enlace de WhatsApp) ensanchaba la columna y cortaba el título y la imagen por la derecha. Los enlaces del contenido se parten donde haga falta.
- Configurador en móvil (025): la lista de actividades ya no tiene scroll propio y los avisos salen fijos abajo, con aspecto de aviso o de error. Botón «Quitar» distinto del de «Añadir». Contrato 1.16.0.
- El botón «Descubre más» de la cabecera de la portada ya no aparece en escritorio.
- Las casillas de los formularios ya no se encogen en móvil cuando su texto ocupa varias líneas.
- El botón «Configura tu semana» solo aparece si hay una página publicada con la plantilla «Configurador de semana»; antes daba un 404.
- El mensaje de error de una casilla de los formularios ocupa su propia línea; en móvil partía la etiqueta en dos columnas.
- El pie enlaza a «Configurar cookies» cuando el plugin tiene activo el aviso de cookies (contrato 1.13.0, §17).
- Las noticias sin imagen destacada muestran en los listados la primera imagen de su texto (de la biblioteca y de 200 px o más). No se guarda nada y la propia noticia no cambia.
- Mientras no haya fichas publicadas, los accesos a Comedor y Extraescolares llevan a Servicios y a la página de actividades, en vez de a un 404 o a un listado vacío.
- Datos de contacto: el correo, la oficina y el horario eran de ejemplo (el dominio del correo no existe). Ahora son los que la AFA publica en su web; falta que la junta confirme la dirección postal.
- Color por categoría (019): las etiquetas de noticias, servicios y extraescolares usan el color que se elija en cada categoría (plugin 0.14.0, contrato §16), con texto que contrasta. Nuevo color «Amarillo suave» en la paleta.
- Detalles de la auditoría de diseño (023): flechas de submenú de 24 × 44 px; cabecera en una línea entre 1024 y 1199 px; mismo radio en todos los botones y mismo ancho en todas las páginas; más aire entre las secciones de Hazte socio; organigrama compacto en móvil; el editor solo ofrece los colores de la web.
- Calendario escolar (022): por debajo de 1024 px los eventos de cada semana se leen enteros en una lista bajo sus días; los días de la semana ya no se parten; en escritorio los nombres de los eventos ocupan las líneas necesarias en vez de cortarse.
- El pattern «Hazte Socio — Cómo pertenecer» incluye el formulario de alta del plugin; sin el plugin, un enlace a Contacto (021).
- Arreglos de la auditoría de diseño del 13/12/2026 (021): iconos de la colección redibujados con formas rellenas (WordPress borraba los trazos y salían vacíos); carteles enteros en la portada y en la ficha de noticia; etiquetas de Servicios y Hazte socio ajustadas a su texto; fichas de Servicios con imagen a sangre y sin hueco gris cuando no hay foto; botones de 44 px de alto.
- Menú móvil (016, auditoría #19): cajón lateral izquierdo según Figma MENU con «Hazte socio» arriba, buscador y submenús en acordeón (lógica de core, sin JS propio).
- Tarjetas robustas (015, auditoría #10 y #11): una imagen destacada rota mantiene la proporción con fondo de marcador (sin alt pintado ni icono roto) en avisos, noticias, `posts-list` y ficha; títulos y extractos con palabras largas se parten; las tarjetas laterales de Avisos ya no mandan el texto fuera; extractos a 3 líneas sin media línea asomando.
- Enlaces internos (014, auditoría #1, #5, #16, #20): «Hazte socio», Contacto, Calendario, Voluntarios, Comedor, Servicios y Configurador van a la página que tenga asignada la plantilla del tema (o al servicio/archivo correspondiente), sin depender del slug. Enlaces `#` (redes sin URL, «Descargar», documentos) ya no se pintan como enlace. Quitado «Ver todo» duplicado de Avisos en la portada. Fichas de ejemplo de `servicios-grid` sin enlaces inventados.

### Añadido
- Parte de plantilla «Menú móvil» (`parts/menu-movil.html`, área overlay de navegación), editable en el Editor del sitio.
- `docs/comprobar-enlaces.sh`: comprobador de enlaces internos rotos.

### Añadido
- Configurador visual (spec 013, ampliación): estilos del panel de actividades del plugin v1.11.0 (tarjetas, filtros, días como botones y pestañas en móvil, colores por categoría y hueco de soltado) y del aviso de actividades quitadas por el filtro de curso. Botón «Configura tu semana» en el archivo de extraescolares.

### Añadido

- Configurador de semana (013): plantilla `page-configurador`, pattern `configurador-aviso` y estilos de `afa-core-configurador*` (tabla de franjas, resumen, errores y bloqueos)
- Calendario escolar (008): plantilla `page-calendario`, patterns `calendario-mes`, `calendario-lateral` y `evento-contenido`; estilos de los bloques de eventos del plugin y de la ficha nativa de The Events Calendar
- Contacto (010): plantilla `page-contacto`, patterns `contacto-formulario` (bloque del plugin o texto provisional) y `contacto-info`; plantillas `Contacto` y `Formulario` seleccionables en el editor
- Estilos de formularios (011): CSS de `afa-core-form*` (tracker, campos, errores, éxito, newsletter) y `.mailpoet_form`; plantilla `page-formulario`; pattern `newsletter-formulario`
- Extraescolares (009): plantillas `archive-afa_extraescolar` y `single-afa_extraescolar`; patterns `extraescolares-dudas` y `extraescolar-socio`; estilos de los bloques `afa-core-extraescolar*` del plugin
- Plantillas CPT de Servicios (012): `single-afa_servicio` (hero, 65/35, bloques del plugin), pattern `servicios-grid-dinamico` (Query Loop) y estilos de las clases `afa-core-servicio-*`
- Accesibilidad AA (007): enlace «Saltar al contenido» en cabecera → `#contenido` en todas las plantillas públicas
- Guía editorial breve de accesibilidad en `specs/007-accesibilidad-aa/contracts/guia-editorial-a11y.md`
- Portada (`front-page.html`) según Figma HOME: hero, accesos rápidos, actualidad y avisos, últimas noticias y CTA de comunidad
- Patterns `afa-poveda/home-hero`, `home-quick-access`, `home-avisos`, `home-latest-news`, `home-community-cta`
- Iconos SVG de accesos en `assets/icons/`
- Página AFA / Sobre nosotros: plantilla `page-afa.html` y patterns `sobre-hero`, `sobre-quienes-somos`, `sobre-organigrama`, `sobre-que-hace`, `sobre-utilidad-comisiones`, `sobre-documentos`, compuesto `sobre-nosotros`
- Archivo Actualidad y Eventos: patterns `noticias-hero`, `noticias-grid`; parte `noticias-toolbar` (píldoras editables + «Más categorías»); plantillas `home`, `archive`, `search` e `index` a una columna
- Detalle de noticia (`single.html`) con migas, titular en primario, autor con avatar, relacionadas compactas y «Compartir noticia»
- Tamaño de imagen `afa-news-card` (768×432, recorte 16:9) para fichas del archivo
- Servicios (005): plantillas `page-servicios` / `page-servicio-detalle`; patterns `servicios-hero`, `servicios-grid`, `servicios-cta`, `servicios-page`; detalle Comedor (`servicio-hero`, `servicio-alimentacion`, `servicio-menus-valores`, `servicio-faq`, `servicio-inscripcion`, `servicio-documentacion`, compuesto `servicio-comedor`)
- Iconos SVG `icon-leaf`, `icon-clock`, `icon-folder` para detalle de servicio
- Hazte Socio (006): plantilla `page-hazte-socio`; patterns `hazte-hero`, `hazte-que-hacemos`, `hazte-pertenecer` (hueco form plugin), `hazte-ayudar`, `hazte-dudas`, compuesto `hazte-socio-page`
- Iconos SVG para Hazte Socio (`icon-carrera`, `icon-libro`, `icon-ludoteca`, `icon-voz`, `icon-mail`, `icon-habilidades`, `icon-colaboracion`, `icon-check-line`, ilustración hero)

### Cambiado

- Accesibilidad AA (007): overlays de heroes (portada/sobre 85 % primary; servicio 65 % contrast) para contraste de texto blanco en peor caso sobre imagen clara
- Accesibilidad AA (007): foco visible ampliado (`summary`, buscador, paginación); `prefers-reduced-motion`; nombres accesibles en «Ver más» / «Leer más»
- Toolbar de Actualidad: píldoras de categoría editables en el Editor del sitio + «Más categorías» (desplegable); sin buscador duplicado (la búsqueda queda en la cabecera)
- La URL de inicio usa la plantilla de portada; `home.html` es el archivo de noticias (página de entradas `/noticias/`), sin sidebar de blog
- Accesos rápidos: iconos con bloque `Icono` (listado del editor + colección AFA), sin clases CSS
- Hazte Socio: iconos decorativos con bloque `Icono` (`afa-poveda/*`), igual que la home; sin filtros CSS sobre `<img>`
- Sobre nosotros: organigrama en caja con avatares, comisiones en pills, documentos 2×2 con icono PDF e iconos de sección (fidelidad Figma)

### Corregido

- Menú: «Noticias» ya no se marca activa en el archivo de Extraescolares
- «Ver más» del Query Loop: el nombre accesible incluye el texto visible (WCAG 2.5.3)
- Menú: Inicio ya no queda activo fuera de la portada; AFA/Servicios se marcan activos como ancestros en páginas hijas
- Submenús de la cabecera: ya no empujan el layout ni quedan bajo el contenido (`overflow` / z-index)
- Patterns Sobre nosotros: imágenes sin `width`/`height` HTML (validación WP 7.1) y `url` en atributos del bloque
- Bloque Actualidad y Avisos: se oculta sin sticky; layout 0/1/2/3
- Últimas noticias: tarjetas a misma altura, imágenes 16:9 y «Leer más» al pie; «Cargar más» solo en móvil
- Archivo de noticias en móvil: sin scroll horizontal (título del sitio, blur de fichas y toolbar a ancho completo)
- Detalle de noticia: migas con el título real de la entrada (ya no «Detalle de noticia»)
