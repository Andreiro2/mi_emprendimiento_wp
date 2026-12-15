# 00 · Contexto que le di a la IA

**Herramienta:** Claude (Anthropic), en una sola conversación larga desde el 29 de octubre hasta el 16 de diciembre de 2026, conectada a mi Chrome (para trabajar en mi WordPress) y a mi repo de GitHub.

Los prompts de estos archivos están **copiados tal cual** de esa conversación (con mis faltas de ortografía). «Qué respondió» es un resumen mío. «Qué corregí o rechacé» es lo que no acepté tal cual.

## Qué le entregué como contexto

| Contexto | Cómo se lo di |
|---|---|
| **Brief y proto-persona:** Joyas Kofran, joyas de plata 925 desde Valparaíso; proto-persona Camila Rojas (28, Viña del Mar), que desconfía de las joyas que se oscurecen y de las fotos editadas | Repo del Parcial 02 [`mi-emprendimiento`](https://github.com/Andreiro2/mi-emprendimiento) (`docs/01-brief.md`, `docs/02-proto-personas.md`) |
| **Prototipo:** el home de Stitch (`docs/img/prototipo-landing-desktop.png` y `-mobile.png`) y el enlace al proyecto de Stitch | Repo del Parcial 02 y el enlace https://stitch.withgoogle.com/projects/17675665430477937727 |
| **Identidad:** `DESIGN.md` (azul #1F4E79, plata #C9CDD3, fondo #FAF8F5; Cormorant Garamond para títulos e Inter para texto) | Repo del Parcial 02 |
| **Funcionalidades y mapa de sitio** | `docs/03-funcionalidades.md` y `docs/05-arquitectura.md` del Parcial 02 |
| **Estructura del tema:** `tema-base/` del curso (archivos `header.php`, `footer.php`, `front-page.php`, etc.) | Este repo (lo subí como `.zip` al inicio) |
| **Las pautas** de cada entrega y del examen | Les pegué el `README.md` de cada entrega |
| **Mis fotos reales** (anillos en la mano, cadenas en el busto, dijes y el logo) | Las adjunté al chat |

## Reglas que seguimos

| Regla | De dónde viene |
|---|---|
| **«pregúntame antes de cualquier cambio a mi repositorio»**: la IA me pidió confirmación antes de cada push, y yo le di permiso solo por etapas («Sí, para este paso») | Mi primer mensaje (29 oct) |
| **Las contraseñas las escribo yo:** la IA nunca vio mi contraseña de WordPress ni la de Gmail; cuando hacía falta, yo iniciaba sesión en mi Chrome | Lo acordamos al conectar el navegador |
| **No tocar `functions.php`** del `tema-base/`: el diseño va en `style.css` y en las plantillas | Guía del `tema-base/` |
| **Sin plugins de diseño ni constructores visuales** (Elementor, Colibri) | Pautas del curso y del examen |
| **Nada inventado:** sin «Lorem ipsum», sin reseñas falsas y sin precios que no tengo | Pauta del examen y mi decisión de no publicar precios todavía |
| **Criterios de éxito:** el hero completo sin scroll en un celular de 390 px, contraste AA, imágenes WebP con texto alternativo, Lighthouse en verde en móvil, y poder explicar cada archivo | Pauta del examen |

## Archivos de este folder

- [`01-tema-y-home.md`](01-tema-y-home.md): elección del tema, construcción del home y del tema propio.
- [`02-imagenes.md`](02-imagenes.md): fotos, WebP y galería (extra).
- [`03-politicas.md`](03-politicas.md): privacidad y cookies.
- [`04-produccion-y-respaldo.md`](04-produccion-y-respaldo.md): formulario, SMTP, Lighthouse y respaldo.
