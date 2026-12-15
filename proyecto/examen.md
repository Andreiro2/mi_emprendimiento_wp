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

### Prueba de los 5 segundos

Le mostré el home a mi compañero **Lucas Caballería** durante 5 segundos y le pregunté qué ofrezco. Su respuesta:

> «Se entiende de primera qué vendes y de qué se trata tu emprendimiento, se ve tu stock y ofreces asesoría de inmediato.»

Identificó las tres cosas que quería que se entendieran:
- **Qué vendo:** joyas de plata 925.
- **Que hay piezas para ver:** las categorías y la galería.
- **Que puede pedir ayuda:** el botón «Pide asesoría».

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

Lo que más me costó fue el formulario de Contacto. Decía «enviado», pero los mensajes nunca me llegaban, porque InfinityFree gratis no manda correos. Con WP Mail SMTP y mi Gmail tampoco funcionó al principio: Google rechazó la contraseña dos veces, hasta que entendí que necesitaba una «contraseña de aplicación» de 16 letras y la creé bien. Después de eso, el mensaje de prueba llegó a mi correo.

Lo que más me gustó fue ver mi prototipo de Stitch convertido en mi propio tema, con mis fotos de verdad: elegí la foto de la mano con los anillos para el inicio, y la galería deja que una clienta vea las piezas de cerca.

La IA me ayudó harto con el código del tema, con el contraste de colores, con pasar las fotos a WebP y con Lighthouse. Me estorbó cuando decidía cosas del negocio por mí: puso «6 meses de garantía», que yo no ofrezco, y lo cambié por «Plata 925 auténtica». También me recomendó un tema descargado, y yo preferí hacer el mío. Por eso no publiqué reseñas inventadas ni precios que todavía no tengo.

Entiendo cómo está armado el tema (qué hacen `header.php`, `footer.php` y `front-page.php`) y cómo se configura WordPress. Lo que me hizo la IA y aún no domino es el JavaScript del visor de la galería.

Si empezara de nuevo, partiría el tema propio el primer día y definiría antes mis productos y precios. Quiero seguir con Joyas Kofran: en la etapa 2 me gustaría un hosting pagado con dominio `.cl`, WooCommerce con pago por transferencia y Webpay, y las páginas de autenticidad de la plata y preguntas frecuentes.
