# 04 · Producción, formulario, Lighthouse y respaldo

## Prompt 1 (23 nov, entrega final)

> sigamos con el ultimo paso

La IA me hizo tres preguntas con opciones y yo elegí:

- **Correo del formulario:** «SMTP con mi Gmail».
- **Plugins y temas sin usar:** «Sí, borra los que no uso».
- **Plugins nuevos:** «Yoast SEO + BackWPup».

### Qué respondió
- Instaló WP Mail SMTP, Yoast SEO y BackWPup, y borró Akismet, Hello Dolly, Colibri y los temas que no usaba.
- Me explicó que InfinityFree gratis no envía correos con `mail()` de PHP, y que por eso el formulario decía «enviado» pero no llegaba nada.
- Me dejó el campo de la contraseña de Gmail para que la escribiera yo.

### Qué corregí o rechacé, y por qué
- **La contraseña la escribí yo**, no la IA: era mi cuenta de Gmail.
- Google la rechazó («535 Username and Password not accepted»). Le pregunté «qué codigo de 16 letras?» y me explicó la **contraseña de aplicación**. La creé, y le escribí: «ahora cree bien la contraseña, intenta nuevamente». La prueba del formulario llegó a mi correo.
- **BackWPup no funcionó** en InfinityFree, porque el hosting bloquea WP-Cron. No lo forzamos: documentamos un respaldo manual en el README y, para el examen, cambiamos de plugin (Prompt 3).

## Prompt 2 (15 dic, examen)

> @examen-sitios-web-main.zip para finalizar este proyecto, continuemos con el examen final. recuerda que está permitido usar ia. cuando esté listo me mandas los links que debo enviar por ava.

### Qué respondió
- Leyó la pauta del examen y la convirtió en una lista de tareas. Después me preguntó qué extra quería, cómo hacer el pantallazo en Local y con qué hacer el respaldo.
- Para **producción** le puso estos criterios de éxito, que revisó en el sitio publicado antes de medir:
  - el sitio carga solo archivos de mi dominio (ni Google Fonts ni otros terceros);
  - todas las imágenes tienen texto alternativo y están en WebP;
  - el pie tiene los 2 enlaces legales;
  - no hay errores de PHP;
  - la galería tiene sus 9 fotos.
- **Lighthouse móvil sobre la URL de producción:** Rendimiento 99, Accesibilidad 100, Buenas prácticas 100, SEO 100 (15 dic, 3:17 p.m.).

### Qué corregí o rechacé, y por qué
- **Pantallazo de Local:** elegí «Lo hago yo en un WordPress local de prueba». La IA armó una copia local con mi tema para probar antes de subir. El pantallazo `local-escritorio.png` es de esa copia.
- **Después de subir el tema vaciamos la caché de W3 Total Cache.** Si no, el sitio seguía mostrando el CSS antiguo, el mismo problema que tuve en la entrega final.
- **No actualizamos WordPress a 7.2 ni los plugins** el día antes de entregar: así evitamos que algo se rompa justo antes de la revisión. Queda anotado para después del examen.
- **El push al repo lo autoricé yo** al final, como en todas las entregas.

## Prompt 3 (15 dic, respaldo)

La IA me preguntó con qué hacer la copia de seguridad, porque BackWPup no corre en InfinityFree. Elegí: «All-in-One WP Migration en producción».

### Qué respondió
- Instaló All-in-One WP Migration 7.114 y exportó el sitio completo (archivos + base de datos), sin depender de WP-Cron: `joyaskofran-infinityfree-me-20261215-181647-fd4j1ivuxois.wpress`, 199 MB.
- Agregó al README cómo restaurar desde ese archivo en un servidor nuevo.

### Qué corregí o rechacé, y por qué
- **La IA no descargó el archivo por su cuenta:** pidió permiso para descargarlo, y lo descargué yo desde **All-in-One WP Migration > Copias de seguridad**.
- **El `.wpress` no va en el repo:** pesa 199 MB y GitHub no acepta archivos de más de 100 MB. Lo guardé en Google Drive y dejé el enlace en el README.
