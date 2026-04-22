<?php
/**
 * Block: elegir
 */

// Sacas atributos con defaults para evitar errores
$eyebrow = $attributes['eyebrow'] ?: '¿POR QUÉ ELEGIR?';
$titulo  = $attributes['titulo'] ?: 'PLANES PARA DISFRUTONES';
$parrafo = $attributes['parrafo'] ?: 'Somos la plataforma que conecta a los disfrutonés con los mejores planes de su ciudad. ';

$caracteristica_1_titulo = $attributes['caracteristica-1-titulo'] ?: 'Descubre planes únicos';
$caracteristica_1_descripcion = $attributes['caracteristica-1-descripcion'] ?: 'Accede a una selección curada de los mejores planes de tu ciudad. Restaurantes, ocio, cultura y mucho más.';

$caracteristica_2_titulo = $attributes['caracteristica-2-titulo'] ?: 'Ahorra dinero';
$caracteristica_2_descripcion = $attributes['caracteristica-2-descripcion'] ?: 'Con tu suscripción consigues descuentos exclusivos y ventajas en cada plan que disfrutes. ¡Desde el primero!';

$caracteristica_3_titulo = $attributes['caracteristica-3-titulo'] ?: 'Experiencias exclusivas';
$caracteristica_3_descripcion = $attributes['caracteristica-3-descripcion'] ?: 'Algunos de nuestros planes son solo para suscriptores. Eventos privados, pre-ventas y accesos especiales.';

$caracteristica_4_titulo = $attributes['caracteristica-4-titulo'] ?: 'Recomendaciones cuidadas';
$caracteristica_4_descripcion = $attributes['caracteristica-4-descripcion'] ?: 'No todo vale. Nuestro equipo selecciona y verifica cada plan para que tú solo te preocupes de disfrutar.';

?>

<section class="porque-elegir">
    <div class="porque-elegir__container">
        <span class="porque-elegir__eyebrow"><?php echo esc_html($eyebrow);?></span>
        
        <h2 class="porque-elegir__title">
            <?php echo esc_html($titulo);?>
        </h2>
        
        <p class="porque-elegir__desc">
            <?php echo esc_html($parrafo);?>
        </p>
        
        <div class="porque-elegir__grid">
            <div class="card_elegir card--purple">
                <div class="card__icon">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/elegir_mapa.png" alt="" width="24" height="24"> 
                </div>
                <h3 class="card__title"><?php echo esc_html($caracteristica_1_titulo);?></h3>
                <p class="card__text"><?php echo esc_html($caracteristica_1_descripcion);?></p>
            </div>
            
            <div class="card_elegir card--yellow">
                <div class="card__icon">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/elegir_dinero.png" alt="" width="24" height="24">
                </div>
                <h3 class="card__title"><?php echo esc_html($caracteristica_2_titulo);?></h3>
                <p class="card__text"><?php echo esc_html($caracteristica_2_descripcion);?></p>
            </div>
            
            <div class="card_elegir card--pink">
                <div class="card__icon">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/elegir_exclusiva.png" alt="" width="24" height="24">
                </div>
                <h3 class="card__title"><?php echo esc_html($caracteristica_3_titulo);?></h3>
                <p class="card__text"><?php echo esc_html($caracteristica_3_descripcion);?></p>
            </div>
            
            <div class="card_elegir card--green">
                <div class="card__icon">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/elegir_recomendacion.png" alt="" width="24" height="24">
                </div>
                <h3 class="card__title"><?php echo esc_html($caracteristica_4_titulo);?></h3>
                <p class="card__text"><?php echo esc_html($caracteristica_4_descripcion);?></p>
            </div>
        </div>
    </div>
</section>