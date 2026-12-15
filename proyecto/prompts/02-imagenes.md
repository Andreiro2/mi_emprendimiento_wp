# 02 · Imágenes y galería (extra)

## Prompt 1 (29 oct)

> puedes agregar algunas imagenes de las que tengo en la carpeta de Kofran Joyas"?

### Qué respondió
No pudo entrar a la carpeta de mi computador y me pidió adjuntar las fotos. Le mandé 4: anillos en la mano, cadenas en el busto, dijes y el logo.

## Prompt 2

> la del logo, ponla al inicio

### Qué respondió
Subió las fotos con nombres descriptivos (`kofran-anillos-plata-925.jpg`) y texto alternativo. Puso el logo al inicio de la página Inicio y una foto destacada en cada entrada.

### Qué corregí o rechacé, y por qué
Cuando activamos mi tema, el logo quedaba **repetido** (en el header y en el texto de Inicio), así que lo sacamos del texto.

---

## Prompt 3 (23 nov, Lighthouse de la entrega final)

Le pedí que corriera Lighthouse y aplicara 2 mejoras.

### Qué respondió
La foto de portada pesaba 95 KB en JPG. La convirtió a WebP de 640 px (26 KB) con `<picture>` y `fetchpriority="high"`, y el Rendimiento subió de 90 a 93.

---

## Prompt 4 (15 dic, examen: galería)

Elegí el extra **«Galería con ampliación»**, con mis fotos reales.

### Qué le pedí (restricciones)
- Solo **fotos reales** mías, nada de imágenes de stock ni generadas con IA.
- **WebP**, del tamaño en que se muestran, y **texto alternativo útil** en cada una.
- Que funcione en el celular y con teclado, y que **no baje Lighthouse**.
- Sin plugins nuevos: dentro de mi tema.

### Qué respondió
- **Recortes:** de mis 3 fotos grandes (1536 × 2048) sacó recortes de detalle (el anillo con piedra verde, el anillo de flor de corazones, el dije de oso, los tréboles, los tejidos de cadena).
- **WebP:** una miniatura de 640 px para la grilla y una ampliación de hasta 1400 px que solo se descarga al abrir el visor. Las 9 fotos de la galería pesan en total unos 600 KB entre las dos versiones.
- **`page-galeria.php`:** un visor con `<dialog>` que se cierra con Esc, pasa de foto con las flechas y devuelve el foco a la foto. Sin JavaScript, el enlace abre la foto grande.
- **Logo:** lo pasó a WebP de 176 px (3 KB).

### Qué corregí o rechacé, y por qué
- La primera versión tenía **10 fotos** y en la grilla de 3 columnas quedaba una sola en la última fila. Al revisarla en Local, la IA sacó «dijes de mariposa», que además se veía más borrosa, y quedaron 9.
- Para las categorías **Aros** y **Pulseras** no usamos una foto que no fuera de esas piezas: quedaron como tarjeta de texto con «Consulta modelos».
- **Lo que revisé yo:**
  - Las fotos son mías.
  - Para el inicio elegí entre dos opciones la de la mano con los anillos («la opción 1»), porque muestra varias piezas puestas.
  - Pedí que el logo fuera al inicio.
