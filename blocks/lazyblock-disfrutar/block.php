<?php
/**
 * Block: Disfrutar
 */

// Sacas atributos con defaults para evitar errores
$titulo1 = $attributes['titulo-1'] ?: '¿LISTO PARA';
$titulo2 = $attributes['titulo-2'] ?: 'DISFRUTAR?';
$parrafo = $attributes['parrafo'] ?: 'Miles de disfrutonés ya están aprovechando los mejores planes de su ciudad. ¡Únete! ';

$boton_url_explora = $attributes['boton-url-explora'] ?: '#';
$boton_url_suscribirme = $attributes['boton-url-suscribirme'] ?: '#';

$planes_disponibles = $attributes['planes-disponibles'] ?: '2.400+';
$ciudades = $attributes['ciudades'] ?: '18';
$disfrutones = $attributes['disfrutones'] ?: '12.000+';

?>

<section class="disfrutar-cta">
    <div class="disfrutar-cta__container">
        <div class="disfrutar-cta__icon">
            <img src="<?php echo get_template_directory_uri(); ?>/images/icono_fiesta.png" alt="" width="48" height="48"> 
        </div>
        
        <h2 class="disfrutar-cta__title">             
            <span><?php echo esc_html($titulo1);?></span>
            <span class="gradient-text"><?php echo esc_html($titulo2);?></span>
        </h2>
        
        <p class="disfrutar-cta__desc">
            <?php echo esc_html($parrafo);?>
        </p>
        
        <div class="disfrutar-cta__buttons">
            <a href="<?php echo esc_url($boton_url_explora);?>" class="btn_disfrutar btn--white">Explorar planes</a>
            <a href="<?php echo esc_url($boton_url_suscribirme);?>" class="btn_disfrutar btn--gradient">Suscribirme →</a>
        </div>
        
        <div class="disfrutar-cta__stats">
            <div class="stat">
                <span class="stat__number"><?php echo esc_html($planes_disponibles);?></span>
                <span class="stat__label">Planes disponibles</span>
            </div>
            <div class="stat">
                <span class="stat__number"><?php echo esc_html($ciudades);?></span>
                <span class="stat__label">Ciudades</span>
            </div>
            <div class="stat">
                <span class="stat__number"><?php echo esc_html($disfrutones);?></span>
                <span class="stat__label">Disfrutonés</span>
            </div>
        </div>
    </div>
</section>