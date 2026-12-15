# Examen · Home de Joyas Kofran

- **Sitio en producción:** https://joyaskofran.infinityfree.me/
- **Repo:** https://github.com/Andreiro2/mi_emprendimiento_wp
- **Autor:** Franco Reyes (sección 001D)

## Mi camino

**Camino 2: tema propio**, `kofran-joyeria` (carpeta [`kofran-joyeria/`](kofran-joyeria/)). El tema está destacado y justificado al inicio de [`decisiones.md`](decisiones.md).

## Prototipo de Stitch y home publicado

![Prototipo de Stitch (izquierda) y home publicado (derecha), en escritorio](img/examen/stitch-vs-home-escritorio.jpg)

![Prototipo de Stitch (izquierda) y home publicado (derecha), en celular](img/examen/stitch-vs-home-movil.jpg)

| Sección del Stitch | En mi home | Cambio y por qué |
|---|---|---|
| Hero con propuesta de valor, foto y 2 botones | Igual: «Plata ley 925 que no pasa de moda», mi foto de anillos, «Ver colección» y «Pide asesoría» | En el celular se ven el título, el botón y la foto sin hacer scroll |
| 4 beneficios | 4 beneficios | Saqué «6 meses de garantía» y «Despacho a todo Chile» porque no son lo que ofrezco hoy |
| Compra por tipo de pieza (5 con foto) | 5 categorías; 3 con mi foto | Aros y Pulseras sin foto porque todavía no tengo fotos propias de esas piezas |
| Los básicos más elegidos (productos con precio) | Adelanto de la **galería** | No publico precios que aún no defino; la galería es mi extra |
| Lo que dicen nuestras clientas | — | Eran reseñas de ejemplo de Stitch; no publico reseñas que no son reales |
| Últimos artículos del blog | Igual, con mis 3 entradas | — |
| Newsletter | Llamada a «Quiero asesoría» (formulario de Contacto) | El newsletter quedó para la etapa 2 |
| Pie con navegación, servicio y redes | Navegación, Instagram y **Legal** (privacidad y cookies) | — |

## Mi sitio en Local y en producción

**Local** (WordPress 7.1.5 + PHP 8.3 en `http://localhost:8099`, con mi tema y mi contenido):

![Sitio corriendo en Local, escritorio](img/examen/local-escritorio.png)

**Producción** (InfinityFree):

![Sitio en producción, escritorio](img/examen/produccion-escritorio.jpg)

![Sitio en producción, celular](img/examen/produccion-movil.jpg)

## Copia de seguridad

Hice una copia completa del sitio en producción (archivos + base de datos) con **All-in-One WP Migration 7.114** el 15 de diciembre de 2026: archivo `joyaskofran-infinityfree-me-20261215-181647-fd4j1ivuxois.wpress` (199 MB). Dónde está guardada y cómo se restaura: sección «Respaldo» del [README](../README.md).

![Copia de seguridad en All-in-One WP Migration](img/examen/respaldo-all-in-one.jpg)

## Lighthouse (móvil, URL de producción)

![Lighthouse móvil sobre la URL de producción](img/examen/lighthouse-movil.jpg)

| Categoría | Puntaje |
|---|---|
| Rendimiento | 99 |
| Accesibilidad | 100 |
| Buenas prácticas | 100 |
| SEO | 100 |

Medido con PageSpeed Insights (Lighthouse) en modo móvil sobre https://joyaskofran.infinityfree.me/ el **15 de diciembre de 2026 a las 3:17 p.m.** Métricas: FCP 1,2 s, LCP 1,7 s, TBT 0 ms, CLS 0. [Ver el informe](https://pagespeed.web.dev/analysis/https-joyaskofran-infinityfree-me/pzsirr7ekgkkkpvl98f2nb?form_factor=mobile).

Las cuatro categorías quedaron en verde. Lo que más ayudó: guardar las fuentes dentro del tema (sin Google Fonts), pasar todas las fotos a WebP con el tamaño en que se muestran y cargar en diferido las imágenes que no están arriba. Los avisos que quedan (HTTP moderno y solicitudes que bloquean el renderizado) dependen del hosting gratis.

## Tipografías y colores (camino 2)

- **Cormorant Garamond (600) solo en títulos:** es una serif elegante que se asocia a joyería y a lo artesanal, como en mi prototipo de Stitch. No la uso en párrafos porque es delgada y cuesta leerla en texto largo.
- **Inter (400 y 600) en todo el texto continuo:** es una sans serif pensada para pantallas. Los párrafos van a 16–18 px con interlineado 1,6 y un ancho máximo de 720 px (unos 75 caracteres) en las páginas de lectura. Son 2 familias en total, guardadas dentro del tema (sin Google Fonts).
- **Paleta de 4 colores:**
  - azul Kofran **#1F4E79** (confianza y marca; header, botones y títulos);
  - plata **#C9CDD3** (el material);
  - fondo crema **#FAF8F5** (cálido, para que la plata resalte);
  - dorado oscuro **#8C5F22** (solo para las etiquetas pequeñas).

  El texto va en **#1C1C1E**.
- **Contraste AA comprobado** (fórmula WCAG):

| Combinación | Contraste |
|---|---|
| texto #1C1C1E sobre el fondo | 16,1:1 |
| texto secundario #5C5C5C sobre el fondo | 6,3:1 |
| azul de títulos sobre el fondo | 8,2:1 |
| blanco sobre el azul (header y botones) | 8,7:1 |
| etiquetas #8C5F22 sobre el fondo | 5,3:1 |

  Todas pasan 4,5:1.

## Reflexión

> ✏️ *Franco: este es un borrador hecho con la IA a partir de lo que pasó en el proyecto. Reescríbelo con tus palabras, cambia lo que no sea cierto para ti y borra esta nota.*

Lo que más me costó fue el correo del formulario de Contacto: el formulario decía que se enviaba, pero los mensajes no llegaban porque InfinityFree gratis no envía correos. Instalamos WP Mail SMTP con Gmail y Google rechazó la contraseña dos veces, hasta que entendí que tenía que crear una «contraseña de aplicación» en la cuenta correcta. Lo que más me gustó fue ver mi prototipo de Stitch convertido en mi propio tema, con mis fotos reales de anillos y cadenas, y armar la galería para que una clienta vea las piezas de cerca. La IA me ayudó mucho a escribir el código del tema, a comprobar el contraste y a convertir las imágenes a WebP. Me estorbó cuando tomaba decisiones de contenido por mí: puso «6 meses de garantía» en el sitio y tuve que pedirle que lo cambiara por «Plata 925 auténtica», y me recomendó un tema descargado cuando yo quería uno propio. Entiendo bien la estructura del tema (qué hace `header.php`, `footer.php` y `front-page.php`) y cómo se configura WordPress; la parte que me hizo la IA y que todavía no domino del todo es el JavaScript del visor de la galería. Si empezara hoy, comenzaría el tema propio el primer día y no una semana tarde, y definiría antes mis productos y precios para hacer un catálogo en vez de solo una galería. Sí me gustaría seguir con el sitio: en la etapa 2 quiero contratar un hosting y un dominio `.cl`, instalar WooCommerce con mis productos y pagos por transferencia y Webpay, y sumar las páginas de autenticidad de la plata y preguntas frecuentes.
