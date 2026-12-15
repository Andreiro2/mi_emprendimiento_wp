# 03 · Políticas de privacidad y cookies

## Prompt (15 dic, examen)

Le pedí las dos políticas con esta condición: **tienen que ser verdaderas para mi sitio**, no un texto copiado.

### Contexto que le di (y que comprobamos en el sitio)
- **Formulario de Contacto (Contact Form 7):** pide nombre, correo, teléfono o WhatsApp (opcional), motivo y mensaje.
- **Envío del correo:** sale por WP Mail SMTP con mi Gmail y llega solo a mi correo. Contact Form 7 no guarda los mensajes en la base de datos.
- **Lo que no tiene el sitio:** analítica, publicidad, comentarios abiertos, tienda y cuentas de usuarios.
- **Fuentes:** en ese momento se cargaban desde **Google Fonts**, que es contenido de terceros.
- **Hosting:** InfinityFree pone una cookie `__test` para comprobar que la visita no es un robot.

### Qué respondió
- Me hizo ver que **Google Fonts** obligaba a avisar y pedir consentimiento, porque envía la IP de cada visita a Google. Propuso **llevar las fuentes dentro del tema**: así el sitio no carga nada de terceros y no necesita un aviso de cookies.
- Escribió la **privacidad**: qué datos, para qué, quién los ve (yo, Gmail e InfinityFree), cuánto tiempo y cómo pedir que los borre.
- Escribió las **cookies**: una tabla con `__test` y las de WordPress (solo para quien inicia sesión), qué cookies no usamos y cómo borrarlas en Chrome, Safari y Firefox.

### Qué corregí o rechacé, y por qué
- **Rechazamos Google Fonts** en vez de agregar un banner de cookies «por si acaso»: si el sitio no tiene analítica ni terceros, el banner diría algo que no pasa. La política lo explica.
- Antes de publicar, la IA comprobó en el sitio en producción que no quedara ninguna petición a Google Fonts (ver `04-produccion-y-respaldo.md`).
- **Plazo de 12 meses:** lo propuso la IA y lo acepté. Es tiempo suficiente para responder dudas de tallas, cambios o pedidos repetidos, y después borro los mensajes de mi correo.
- **Sin mi correo personal en la política:** estoy de acuerdo. Para pedir que se borren sus datos, la persona escribe desde Contacto o por Instagram. Cuando tenga dominio propio (etapa 2) crearé un correo del emprendimiento y lo agregaré.
