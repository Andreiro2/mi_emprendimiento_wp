# 01 · Tema y home

## Prompt 1 (29 oct, Entrega 1)

> necesito empezar solo con la entrega 1. pregúntame antes de cualquier cambio a mi repositorio.

### Qué respondió
Revisó el repo y me dijo que la Entrega 1 no necesitaba cambios en GitHub, solo la URL. Me dio los pasos de InfinityFree y los textos para Inicio, Nosotros y 3 entradas.

### Qué corregí o rechacé, y por qué
Le pasé el enlace de mi sitio en **Local** (`proyecto-joyas-kofran.local`). Me explicó que esa URL solo existe en mi computador y que la entrega pedía InfinityFree, así que creé la cuenta allí y le di el acceso a ese sitio.

---

## Prompt 2 (29 oct)

> lo puedes hacer tu si te doy acceso a wordpress?
>
> Listo, hazlo y me muestras como queda

### Qué respondió
Desde mi Chrome creó las páginas, el menú Inicio · Nosotros · Blog y las 3 entradas, y me mandó capturas.

### Qué corregí o rechacé, y por qué
Me avisó que el pie del tema de ese momento (Twenty Twenty-Five) traía enlaces de ejemplo («Eventos», «Tienda»). Quedaron para después porque no se evaluaban, y desaparecieron al activar mi tema propio.

---

## Prompt 3 (3 nov, Entrega 2: ¿tema descargado o propio?)

La IA me **recomendó un tema descargado** (Twenty Twenty-Five) porque era menos riesgo con el plazo.

### Qué respondí yo
Elegí **«Custom: kofran-joyeria»**: quería que el sitio se pareciera a mi prototipo de Stitch y no a un tema genérico.

### Qué corregí o rechacé, y por qué
**Rechacé la recomendación** de la IA. También le marqué más páginas de las que pedía la pauta (4 en vez de 3); me avisó y dejamos fuera «Despacho y cambios». Cuando terminó el borrador de `decisiones.md` le dije **«aun no subamos nada»**: primero quería revisarlo y que comprobara la versión de PHP de mi sitio (Contact Form 7 pedía WordPress 7.1).

---

## Prompt 4 (12 nov, construir el tema)

> Prosigamos con los siguientes pasos pendientes

Ante la pregunta del plan B (si el home no estaba listo el 11 nov pasaba a Twenty Twenty-Five), elegí **seguir con kofran-joyeria**.

### Qué respondió
Copió `tema-base/` a `proyecto/kofran-joyeria/` y lo construyó en commits pequeños (paso 0 a paso 5): colores y fuentes del `DESIGN.md` en variables de `style.css`, header con logo y menú, `front-page.php` con las secciones del Stitch, entradas, blog y páginas. Lo probó en un WordPress local antes de tocar producción y corrigió lo que vio: categorías descentradas, un espacio entre la llamada a la acción y el pie, y un aviso de PHP por `comments_template()` sin `comments.php`.

### Qué corregí o rechacé, y por qué
- Del Stitch **no aceptamos** las reseñas de clientas ni los precios de productos, porque eran texto de ejemplo y publicarlos sería mentir.
- Antes de activarlo yo había probado **Silverstorm y Zino**. Pedí ver los dos («Primero quiero ver ambos») y elegí **«la opción 1 (donde aparece la mano con los anillos)»**, mi tema, porque Silverstorm traía texto en latín y botones en inglés.

---

## Prompt 5 (17 nov, contenido)

> Quita lo de "6 meses de garantía" para la próxima configuración
>
> cambia por "Plata 925 Autentica"

### Qué respondió
Encontró la frase en la barra superior, el hero, la tarjeta de beneficios, el pie, `decisiones.md` y 3 textos del sitio, y la cambió en todos. Me avisó que «auténtica» quedaba repetida unas 8 veces en el Inicio.

### Qué corregí o rechacé, y por qué
Este fue un **error de contenido** que corregí yo: la garantía de 6 meses no era lo que quiero prometer en el sitio. La tarjeta de beneficios quedó como «Para regalar o regalarte».

---

## Prompt 6 (15 dic, examen)

> para finalizar este proyecto, continuemos con el examen final. recuerda que está permitido usar ia. cuando esté listo me mandas los links que debo enviar por ava.

### Qué respondió
Comparó mi home con la imagen del prototipo y armó la lista de lo que faltaba:
- 4 beneficios en vez de 3;
- categorías con foto;
- «Los básicos más elegidos»;
- reseñas;
- newsletter.

Me preguntó por el extra, el sitio Local y el respaldo.

### Qué corregí o rechacé, y por qué
- La IA recomendó un **catálogo** como extra. Elegí la **galería**, porque no tengo los precios definidos y no quería inventarlos.
- «Los básicos más elegidos» pasó a ser un adelanto de la galería, y el newsletter, una llamada a «Quiero asesoría», porque el formulario de Contacto ya capta los datos.
- Aros y Pulseras quedaron sin foto porque no tengo fotos propias de esas piezas.
- Al probar en el celular, la IA vio que los 4 beneficios en 2 columnas se leían apretados: los dejó en 1 columna y mantuvo el adelanto de la galería en 2.

**Criterios de éxito que se comprobaron en Local** (Playwright, celular de 390 × 844):
- el título, el botón y la foto del hero se ven sin scroll (la foto termina en el píxel 753 de 844);
- no hay scroll horizontal;
- las 3 fuentes cargan desde el tema;
- el visor de la galería se abre, avanza con la flecha, se cierra con Esc y devuelve el foco a la foto.
