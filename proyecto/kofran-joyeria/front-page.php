<?php
/**
 * front-page.php — el HOME de Joyas Kofran.
 * Secciones en el orden del prototipo de Stitch (docs/img/prototipo-landing-*.png del Parcial 02):
 * 1 portada (hero) · 2 beneficios · 3 tipos de pieza · 4 galería (en lugar de «Los básicos más elegidos»)
 * · 5 últimas entradas del blog · 6 llamada a la acción (en lugar del newsletter) · pie.
 */
get_header();

$kofran_img = get_template_directory_uri() . '/assets/img/';
?>

<!-- SECCIÓN 1: portada -->
<section class="seccion portada">
	<div class="contenedor">
		<div class="portada-texto">
			<span class="etiqueta">Plata 925 auténtica</span>
			<h1>Plata ley 925 que no pasa de moda</h1>
			<p>Anillos, cadenas, aros, pulseras y dijes en plata 925 auténtica, para darte un gusto o regalar bien, con atención cercana.</p>
			<div class="botones">
				<a class="boton" href="<?php echo esc_url( home_url( '/galeria/' ) ); ?>">Ver colección</a>
				<a class="boton boton-secundario" href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>">Pide asesoría</a>
			</div>
		</div>
		<div class="portada-imagen">
			<picture>
				<source type="image/webp" srcset="<?php echo esc_url( $kofran_img . 'portada-anillos.webp' ); ?>">
				<img src="<?php echo esc_url( $kofran_img . 'portada-anillos.jpg' ); ?>" alt="Anillos de plata 925 de Joyas Kofran, uno con piedra verde y otros con flores, en una mano exhibidora negra" width="640" height="853" fetchpriority="high">
			</picture>
		</div>
	</div>
</section>

<!-- SECCIÓN 2: beneficios -->
<section class="seccion seccion-destacada">
	<div class="contenedor">
		<h2 class="visualmente-oculto">Por qué comprar en Kofran</h2>
		<div class="grilla grilla-4">
			<div class="tarjeta">
				<h3>Plata 925 auténtica</h3>
				<p>Trabajamos solo con plata ley 925, el estándar de la plata fina.</p>
			</div>
			<div class="tarjeta">
				<h3>Te ayudamos con la talla</h3>
				<p>Te guiamos para elegir el diámetro del anillo o el largo de la cadena antes de comprar.</p>
			</div>
			<div class="tarjeta">
				<h3>Para regalar o regalarte</h3>
				<p>Piezas para el día a día y para esa ocasión importante.</p>
			</div>
			<div class="tarjeta">
				<h3>Atención cercana</h3>
				<p>Respondemos por Instagram y por el formulario de contacto, antes y después de tu compra.</p>
			</div>
		</div>
	</div>
</section>

<!-- SECCIÓN 3: tipos de pieza -->
<section class="seccion">
	<div class="contenedor">
		<div class="seccion-titulo">
			<span class="etiqueta">Variedad de joyas</span>
			<h2>Compra por tipo de pieza</h2>
			<p>Encuentra la joya ideal para tu día a día o para un regalo especial.</p>
		</div>
		<div class="grilla grilla-5">
			<a class="categoria" href="<?php echo esc_url( home_url( '/galeria/' ) ); ?>">
				<img src="<?php echo esc_url( $kofran_img . 'categorias/anillos.webp' ); ?>" alt="Anillos de plata 925 con flores y piedra verde" width="480" height="480" loading="lazy">
				<span>Anillos</span>
			</a>
			<a class="categoria" href="<?php echo esc_url( home_url( '/galeria/' ) ); ?>">
				<img src="<?php echo esc_url( $kofran_img . 'categorias/cadenas.webp' ); ?>" alt="Cadenas de plata 925 de distintos tejidos" width="480" height="480" loading="lazy">
				<span>Cadenas y collares</span>
			</a>
			<a class="categoria" href="<?php echo esc_url( home_url( '/galeria/' ) ); ?>">
				<img src="<?php echo esc_url( $kofran_img . 'categorias/dijes.webp' ); ?>" alt="Dijes de plata 925 de mariposa y corazón" width="480" height="480" loading="lazy">
				<span>Dijes</span>
			</a>
			<a class="categoria categoria-sin-foto" href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>">
				<span>Aros</span>
				<small>Consulta modelos</small>
			</a>
			<a class="categoria categoria-sin-foto" href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>">
				<span>Pulseras</span>
				<small>Consulta modelos</small>
			</a>
		</div>
	</div>
</section>

<!-- SECCIÓN 4: galería (adelanto de la página Galería) -->
<section class="seccion seccion-destacada">
	<div class="contenedor">
		<div class="seccion-titulo">
			<span class="etiqueta">Nuestras piezas</span>
			<h2>Mira de cerca la plata 925</h2>
			<p>Fotos reales de nuestras joyas, sin retoques de catálogo.</p>
		</div>
		<div class="grilla grilla-4 galeria-adelanto">
			<?php
			$adelanto = array(
				array( 'anillo-esmeralda', 'Anillo de plata 925 con piedra verde rectangular y circones' ),
				array( 'cadenas-detalle', 'Cinco cadenas de plata 925 de distintos tejidos en un busto negro' ),
				array( 'dije-oso', 'Dije de oso de plata 925 con circón al centro' ),
				array( 'dijes-trebol', 'Dijes de trébol de plata 925 con esmalte rojo y café' ),
			);
			foreach ( $adelanto as $foto ) :
				?>
				<a href="<?php echo esc_url( home_url( '/galeria/' ) ); ?>" class="galeria-adelanto-item">
					<img src="<?php echo esc_url( $kofran_img . 'galeria/' . $foto[0] . '-640.webp' ); ?>" alt="<?php echo esc_attr( $foto[1] ); ?>" loading="lazy">
				</a>
			<?php endforeach; ?>
		</div>
		<p class="centrado"><a class="boton boton-secundario" href="<?php echo esc_url( home_url( '/galeria/' ) ); ?>">Ver toda la galería</a></p>
	</div>
</section>

<!-- SECCIÓN 5: últimas entradas del blog -->
<section class="seccion">
	<div class="contenedor">
		<div class="seccion-titulo">
			<span class="etiqueta">Aprende y cuida tus piezas</span>
			<h2>Últimos artículos del blog</h2>
		</div>
		<div class="grilla grilla-3">
			<?php
			$ultimas = new WP_Query( array( 'posts_per_page' => 3 ) );
			if ( $ultimas->have_posts() ) :
				while ( $ultimas->have_posts() ) :
					$ultimas->the_post();
					?>
					<article class="entrada-tarjeta">
						<?php if ( has_post_thumbnail() ) : ?>
							<a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) ); ?></a>
						<?php endif; ?>
						<div class="entrada-tarjeta-texto">
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<?php the_excerpt(); ?>
							<a class="leer-mas" href="<?php the_permalink(); ?>">Leer artículo<span class="visualmente-oculto">: <?php the_title(); ?></span> →</a>
						</div>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
			endif;
			?>
		</div>
	</div>
</section>

<!-- SECCIÓN 6: llamada a la acción -->
<section class="seccion llamada">
	<div class="contenedor">
		<h2>¿Dudas con tu talla o buscas un regalo?</h2>
		<p>Déjanos tus datos y te ayudamos a elegir la joya correcta.</p>
		<a class="boton" href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>">Quiero asesoría</a>
	</div>
</section>

<?php get_footer(); ?>
