<?php
$eyebrow = $attributes['eyebrow'] ?? 'HOLA DISFRUTÓN';
$titulo = $attributes['titulo'] ?? 'HOLA DISFRUTÓN';
$cantidad = $attributes['cantidad'] ?? '6';
?>

<section class="recomendamos-home">
  <div class="recomendamos-home__wrapper">
    
    <div class="recomendamos-home__top">
      <div class="recomendamos-home__titulos">
        <span class="recomendamos-home__eyebrow"><?php echo esc_html($eyebrow); ?></span>
        <h2 class="recomendamos-home__titulo"><?php echo esc_html($titulo); ?></h2>
      </div>

      <!-- Nav Desktop -->
      <div class="recomendamos-home__nav recomendamos-home__nav--desktop">
        <button class="recomendamos-home__arrow recomendamos-home__arrow--prev" aria-label="Anterior">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        </button>
        <button class="recomendamos-home__arrow recomendamos-home__arrow--next" aria-label="Siguiente">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M9 18L15 12L9 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        </button>
      </div>

    </div>

    <div class="recomendamos-home__slider">
        <?php 
    $args = [
      'post_type' => 'planes',
      'posts_per_page' => $cantidad, // cuántos mostrar
      'orderby' => 'menu_order', // o 'date'
      'order' => 'ASC',

      'meta_query' => [
            [
                'key' => 'destacado',
                'value' => '1',
                'compare' => '='
            ]
        ]

    ];
    $planes = new WP_Query($args);

    if ($planes->have_posts()) : 
      while ($planes->have_posts()) : $planes->the_post(); 
        
        $link = get_permalink();
        $imagen = get_the_post_thumbnail_url(get_the_ID(), 'large');

        $badge = get_post_meta(get_the_ID(), 'badge', true);
        $rating = get_post_meta(get_the_ID(), 'rating', true);
        $beneficio = get_post_meta(get_the_ID(), 'beneficio', true);

        $precio_nombre = '';
        $precio_plan = get_the_terms(get_the_ID(), 'precio_plan');
        if ($precio_plan && !is_wp_error($precio_plan)) :
            $precio_nombre = $precio_plan[0]->name; // solo la primera    
        endif;

        $ciudad_nombre = '';
        $ciudad = get_the_terms(get_the_ID(), 'ciudad');
        if ($ciudad && !is_wp_error($ciudad)) :
            $ciudad_nombre = $ciudad[0]->name; // solo la primera    
        endif;

        $categoria_nombre = '';
        $categoria = get_the_terms(get_the_ID(), 'categoria_plan');
        if ($categoria && !is_wp_error($categoria)) :
            $categoria_nombre = $categoria[0]->name; // solo la primera    
        endif;
        
       ?> 

      <article class="recomendamos-home__card">
        <a href="#" class="recomendamos-home__card-link">
          <div class="recomendamos-home__media">
            <img src="<?php echo esc_url($imagen); ?>" alt="<?php the_title(); ?>">

            <?php switch ($badge) {
              case 'top':
                echo '<span class="recomendamos-home__badge recomendamos-home__badge--top">Top</span>';
                break;
              case 'suscriptores':
                echo '<span class="recomendamos-home__badge recomendamos-home__badge--suscriptores">Solo suscriptores</span>';
                break;
              case 'nuevo':
                echo '<span class="recomendamos-home__badge recomendamos-home__badge--nuevo">Nuevo</span>';
                break;
            } ?>            

            <?php if($precio_nombre): ?>
              <span class="recomendamos-home__price"><?php echo esc_html($precio_nombre); ?></span>
            <?php endif; ?>

          </div>
          <div class="recomendamos-home__body">
            <div class="recomendamos-home__nombre-rating">
              <h3 class="recomendamos-home__nombre"><?php the_title(); ?></h3>

              <?php if ($rating): ?>
                <span class="recomendamos-home__rating">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="#FFB800"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                    <?php echo esc_html($rating); ?>
                </span>
              <?php endif; ?>

            </div>
            <div class="recomendamos-home__meta">
              <span class="recomendamos-home__ubicacion">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M21 10C21 17 12 23 12 23S3 17 3 10C3 5.029 7.029 1 12 1S21 5.029 21 10Z" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="10" r="3" stroke="currentColor" stroke-width="2"/></svg>
                <?php echo esc_html($ciudad_nombre); ?>
              </span>
              <span class="recomendamos-home__categoria">
                <?php echo esc_html($categoria_nombre); ?>
                </span>
            </div>
            <div class="recomendamos-home__promo">
              <span class="recomendamos-home__promo-icon">
                <img src="http://localhost/disfrutones/wp-content/themes/disfrutones/images/icono-regalo.png" alt="Regalo" width="20px" height="20px">                
              </span>
              <?php echo esc_html($beneficio); ?>
            </div>
          </div>
        </a>
      </article>

    <?php 
      endwhile; 
      wp_reset_postdata();
    endif; 
    ?>
      
      
    </div>

    <!-- Nav Mobile: abajo a la izquierda -->
    <div class="recomendamos-home__nav recomendamos-home__nav--mobile">
      <button class="recomendamos-home__arrow recomendamos-home__arrow--prev" aria-label="Anterior">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
      </button>
      <button class="recomendamos-home__arrow recomendamos-home__arrow--next" aria-label="Siguiente">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M9 18L15 12L9 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
      </button>
    </div>
  </div>
</section>