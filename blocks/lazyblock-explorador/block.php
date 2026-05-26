<?php

/**
 * Block: Explorador de Planes
 */

// Sacas atributos con defaults para evitar errores
$eyebrow     = $attributes['eyebrow'] ?? 'EXPLORADOR DE PLANES';
$titulo     = $attributes['titulo'] ?? 'DESCUBRE TU PLAN';

$planes = new WP_Query([
	'post_type' => 'planes',
	'posts_per_page' => -1,
	'post_status' => 'publish'
]);
?>

<section class="explorador-planes" data-block="<?php echo esc_attr($block['id']); ?>">
	<div class="explorador-planes__header">
		<p class="explorador-planes__eyebrow"><?php echo esc_html($eyebrow); ?></p>
		<h1 class="explorador-planes__title"><?php echo esc_html($titulo); ?></h1>

		<!-- Nuevo: Barra móvil con Filtrar + Toggle -->
		<div class="explorador-planes__mobile-bar">
			<button class="filtrar-btn">
				<img src="<?php echo get_template_directory_uri(); ?>/images/icono_filtro.svg" alt="" width="12" height="12">
				Filtrar
				<img src="<?php echo get_template_directory_uri(); ?>/images/icono_flecha_arriba.svg" alt="" width="12" height="12">
			</button>

			<div class="explorador-planes__toggle">
				<button class="toggle-btn explorador-planes__toggle_izquierda" data-view="lista">
					<img src="<?php echo get_template_directory_uri(); ?>/images/icono_lista.svg" alt="" width="12" height="12">
					Lista
				</button>
				<button class="toggle-btn explorador-planes__toggle_derecha" data-view="mapa">
					<img src="<?php echo get_template_directory_uri(); ?>/images/icono_mapa.svg" alt="" width="12" height="12">
					Mapa
				</button>
			</div>
		</div>



		<div class="explorador-planes__filtros">
			<!-- Fila 1: Ciudad + Precio lado a lado -->
			<div class="filtro-fila">
				<div class="filtro-grupo">
					<button class="filtro-btn is-active" data-ciudad="todos">Todos</button>
					<?php
					$ciudades = get_terms(['taxonomy' => 'ciudad', 'hide_empty' => true]);
					if (!is_wp_error($ciudades)) :
						foreach ($ciudades as $ciudad) : ?>
							<button class="filtro-btn" data-ciudad="<?php echo esc_attr($ciudad->slug); ?>">
								<?php echo esc_html($ciudad->name); ?>
							</button>
					<?php endforeach;
					endif; ?>
				</div>

				<div class="filtro-grupo filtro-grupo--precio filtro-grupo--precio--desktop">
					<button class="filtro-btn is-active" data-precio="todos">Todos</button>
					<?php
					$precios = get_terms(['taxonomy' => 'precio_plan', 'hide_empty' => true]);
					if (!is_wp_error($precios)) :
						foreach ($precios as $precio) : ?>
							<button class="filtro-btn" data-precio="<?php echo esc_attr($precio->slug); ?>">
								<?php echo esc_html($precio->name); ?>
							</button>
					<?php endforeach;
					endif; ?>
				</div>
			</div>

			<!-- Fila 2: Categoría -->
			<div class="filtro-grupo filtro-grupo--categoria">
				<button class="filtro-btn is-active" data-cat="todos">Todos</button>
				<?php
				$cats = get_terms(['taxonomy' => 'categoria_plan', 'hide_empty' => true]);
				if (!is_wp_error($cats)) :
					foreach ($cats as $cat) : ?>
						<button class="filtro-btn" data-cat="<?php echo esc_attr($cat->slug); ?>">
							<?php echo esc_html($cat->name); ?>
						</button>
				<?php endforeach;
				endif; ?>
			</div>


			<div class="filtro-grupo filtro-grupo--precio filtro-grupo--precio--mobile">
				<button class="filtro-btn is-active" data-precio="todos">Todos</button>
				<?php
				$precios = get_terms(['taxonomy' => 'precio_plan', 'hide_empty' => true]);
				if (!is_wp_error($precios)) :
					foreach ($precios as $precio) : ?>
						<button class="filtro-btn" data-precio="<?php echo esc_attr($precio->slug); ?>">
							<?php echo esc_html($precio->name); ?>
						</button>
				<?php endforeach;
				endif; ?>
			</div>

		</div>

		<p class="explorador-planes__count">
			<span class="planes-count"><?php echo $planes->post_count; ?></span> planes encontrados
		</p>
	</div>

	<div class="explorador-planes__grid">
		<div class="explorador-planes__lista">
			<?php
			if ($planes->have_posts()) :
				while ($planes->have_posts()) : $planes->the_post();
					$rating = get_post_meta(get_the_ID(), 'rating', true);
					$beneficio = get_post_meta(get_the_ID(), 'beneficio', true);
					$badge = get_post_meta(get_the_ID(), 'badge', true);
					$destacado = get_post_meta(get_the_ID(), 'destacado', true);
					$ciudad = get_the_terms(get_the_ID(), 'ciudad');
					$cat = get_the_terms(get_the_ID(), 'categoria_plan');
					$precio = get_the_terms(get_the_ID(), 'precio_plan');

					$ubicacion = get_field('ubicacion');
					$lat = ($ubicacion && !empty($ubicacion['lat'])) ? esc_attr($ubicacion['lat']) : '';
					$lng = ($ubicacion && !empty($ubicacion['lng'])) ? esc_attr($ubicacion['lng']) : '';
			?>

					<article class="plan-item <?php if ($destacado) echo 'is-destacado'; ?>"
						data-id="<?php echo get_the_ID(); ?>"
						data-ciudad="<?php echo ($ciudad && !is_wp_error($ciudad)) ? esc_attr($ciudad[0]->slug) : ''; ?>"
						data-cat="<?php echo ($cat && !is_wp_error($cat)) ? esc_attr($cat[0]->slug) : ''; ?>"
						data-precio="<?php echo ($precio && !is_wp_error($precio)) ? esc_attr($precio[0]->slug) : ''; ?>"
						data-lat="<?php echo $lat; ?>"
						data-lng="<?php echo $lng; ?>"

						data-titulo="<?php echo esc_attr(get_the_title()); ?>"
						data-url="<?php echo esc_url(get_permalink()); ?>"
						data-img="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'medium')); ?>"
						data-rating="<?php echo esc_attr($rating); ?>"
						data-beneficio="<?php echo esc_attr($beneficio); ?>"
						data-ciudad-nombre="<?php echo esc_attr($ciudad[0]->name); ?>">

						<div class="plan-item__img">
							<?php if (has_post_thumbnail()) {
								the_post_thumbnail('thumbnail');
							} else { ?>
								<img src="<?php echo get_template_directory_uri(); ?>/img/placeholder.jpg" alt="">
							<?php } ?>
						</div>

						<div class="plan-item__content">
							<h3 class="plan-item__titulo"><?php the_title(); ?></h3>

							<div class="plan-item__meta">
								<?php if ($ciudad && !is_wp_error($ciudad)) : ?>
									<img src="<?php echo get_template_directory_uri(); ?>/images/icono_mapa_puntero.svg" alt="" width="11" height="11">
									<span class="plan-item__ciudad">

										<?php echo esc_html($ciudad[0]->name); ?>
									</span>

								<?php endif; ?>



								<?php if ($cat && !is_wp_error($cat)) : ?>
									<img src="<?php echo get_template_directory_uri(); ?>/images/icono_separador.svg" alt="" width="4" height="24">
									<span class="plan-item__cat">

										<?php echo esc_html($cat[0]->name); ?>
									</span>


								<?php endif; ?>


								<?php if ($precio && !is_wp_error($precio)) : ?>
									<img src="<?php echo get_template_directory_uri(); ?>/images/icono_separador.svg" alt="" width="4" height="24">

									<span class="plan-item__precio">

										<?php echo esc_html($precio[0]->name); ?>
									</span>
								<?php endif; ?>
							</div>

							<?php if ($beneficio || $badge) : ?>
								<div class="plan-item__tags">

									<?php if ($badge === 'suscriptores') : ?>
										<span class="tag tag--suscriptores">Solo suscriptores</span>
									<?php endif; ?>

									<?php if ($beneficio) : ?>
										<span class="tag tag--beneficio">
											<img src="<?php echo get_template_directory_uri(); ?>/images/icono-regalo.png" alt="" width="13" height="13">
											<?php echo esc_html($beneficio); ?>
										</span>
									<?php endif; ?>

								</div>
							<?php endif; ?>
						</div>

						<?php if ($rating) : ?>
							<div class="plan-item__rating">
								<svg width="12" height="12" viewBox="0 0 12 12" fill="#FE9A00">
									<path d="M7 0l2.1 4.3 4.7.7-3.4 3.3.8 4.7L7 10.7 2.8 13l.8-4.7L.2 5l4.7-.7z" />
								</svg>
								<span class="rating-value">
									<?php echo esc_html($rating); ?>
								</span>
							</div>
						<?php endif; ?>
					</article>

			<?php
				endwhile;
				wp_reset_postdata();
			endif;
			?>
		</div>

		<div class="explorador-planes__mapa">

			<!-- Mapa -->			
			<div class="explorador-planes__mapa"></div>
			

			<!-- CSS de Leaflet -->
			<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>

			<!-- JS de Leaflet -->
			<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

		</div>
	</div>
</section>