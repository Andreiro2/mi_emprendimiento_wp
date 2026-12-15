<?php
/**
 * page-galeria.php — página «Galería» (slug: galeria). Extra del examen.
 * Fotos reales de las piezas en WebP: miniatura de 640 px y ampliación de hasta 1400 px.
 * Sin JavaScript cada foto abre la imagen grande; con JavaScript se amplía en un visor
 * accesible (<dialog>): se cierra con Esc o con el botón, y se navega con las flechas.
 */
get_header();

$kofran_galeria = get_template_directory_uri() . '/assets/img/galeria/';
$fotos = array(
	array( 'anillos-mano', 'Anillos de plata 925 en una mano exhibidora', 'Anillos de plata 925 con flores, piedra verde y circones, en una mano exhibidora negra' ),
	array( 'anillo-esmeralda', 'Anillo con piedra verde', 'Anillo de plata 925 con piedra verde rectangular y circones a los lados' ),
	array( 'anillo-corazones', 'Anillo de flor de corazones', 'Anillo de plata 925 con flor de cuatro corazones y circón al centro' ),
	array( 'cadenas-busto', 'Cadenas de plata 925', 'Cinco cadenas de plata 925 de distintos tejidos y largos en un busto negro' ),
	array( 'cadenas-detalle', 'Tejidos de cadena', 'Detalle de cadenas de plata 925: barbada, rolo y eslabón ovalado' ),
	array( 'collares-dijes', 'Collares con dije', 'Collares de plata 925 con dije de trébol negro, mano de Fátima y mariposa' ),
	array( 'dijes-mesa', 'Dijes de plata 925', 'Dijes de plata 925: tréboles de colores, mariposas, corazón, letras y oso' ),
	array( 'dije-oso', 'Dije de oso', 'Dije de oso de plata 925 con circón al centro' ),
	array( 'dijes-mariposas', 'Dijes de mariposa y corazón', 'Dijes de plata 925 de mariposa verde, corazón y mariposa rosada' ),
	array( 'dijes-trebol', 'Dijes de trébol', 'Dijes de trébol de plata 925 con esmalte rojo y café' ),
);
?>

<?php while ( have_posts() ) : the_post(); ?>
	<header class="cabecera-pagina">
		<div class="contenedor">
			<span class="etiqueta">Nuestras piezas</span>
			<h1><?php the_title(); ?></h1>
			<p class="entrada-meta">Fotos reales de nuestras joyas de plata 925. Toca una foto para verla en grande.</p>
		</div>
	</header>

	<section class="seccion">
		<div class="contenedor">
			<?php if ( get_the_content() ) : ?>
				<div class="contenido-inicio"><?php the_content(); ?></div>
			<?php endif; ?>

			<ul class="galeria" aria-label="Galería de joyas de plata 925">
				<?php foreach ( $fotos as $i => $foto ) : ?>
					<li>
						<figure>
							<a class="galeria-item" href="<?php echo esc_url( $kofran_galeria . $foto[0] . '-1400.webp' ); ?>" data-indice="<?php echo (int) $i; ?>">
								<img src="<?php echo esc_url( $kofran_galeria . $foto[0] . '-640.webp' ); ?>" alt="<?php echo esc_attr( $foto[2] ); ?>" loading="<?php echo $i < 3 ? 'eager' : 'lazy'; ?>">
								<span class="galeria-ampliar" aria-hidden="true">Ampliar</span>
							</a>
							<figcaption><?php echo esc_html( $foto[1] ); ?></figcaption>
						</figure>
					</li>
				<?php endforeach; ?>
			</ul>

			<p class="centrado"><a class="boton" href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>">Consultar por una pieza</a></p>
		</div>
	</section>
<?php endwhile; ?>

<dialog class="visor" id="visor" aria-label="Foto ampliada">
	<div class="visor-contenido">
		<button type="button" class="visor-cerrar" data-accion="cerrar">Cerrar <span aria-hidden="true">✕</span></button>
		<img src="" alt="">
		<p class="visor-texto"></p>
		<div class="visor-nav">
			<button type="button" data-accion="anterior"><span aria-hidden="true">←</span> Anterior</button>
			<button type="button" data-accion="siguiente">Siguiente <span aria-hidden="true">→</span></button>
		</div>
	</div>
</dialog>

<script>
( function () {
	var visor = document.getElementById( 'visor' );
	if ( ! visor || typeof visor.showModal !== 'function' ) { return; } // sin <dialog>: los enlaces abren la foto grande
	var enlaces = Array.prototype.slice.call( document.querySelectorAll( '.galeria-item' ) );
	var img = visor.querySelector( 'img' );
	var texto = visor.querySelector( '.visor-texto' );
	var actual = 0;

	function mostrar( i ) {
		actual = ( i + enlaces.length ) % enlaces.length;
		var enlace = enlaces[ actual ];
		var miniatura = enlace.querySelector( 'img' );
		img.src = enlace.href;
		img.alt = miniatura.alt;
		texto.textContent = miniatura.alt + ' (' + ( actual + 1 ) + ' de ' + enlaces.length + ')';
	}

	enlaces.forEach( function ( enlace, i ) {
		enlace.addEventListener( 'click', function ( e ) {
			e.preventDefault();
			mostrar( i );
			visor.showModal();
		} );
	} );

	visor.addEventListener( 'click', function ( e ) {
		var accion = e.target.closest( '[data-accion]' );
		if ( accion ) {
			if ( accion.dataset.accion === 'cerrar' ) { visor.close(); }
			if ( accion.dataset.accion === 'anterior' ) { mostrar( actual - 1 ); }
			if ( accion.dataset.accion === 'siguiente' ) { mostrar( actual + 1 ); }
		} else if ( e.target === visor || e.target.classList.contains( 'visor-contenido' ) ) {
			visor.close(); // clic fuera de la foto
		}
	} );

	visor.addEventListener( 'keydown', function ( e ) {
		if ( e.key === 'ArrowLeft' ) { mostrar( actual - 1 ); }
		if ( e.key === 'ArrowRight' ) { mostrar( actual + 1 ); }
	} );

	visor.addEventListener( 'close', function () {
		if ( enlaces[ actual ] ) { enlaces[ actual ].focus(); } // el foco vuelve a la foto
	} );
} )();
</script>

<?php get_footer(); ?>
