<?php
$eyebrow = $attributes['eyebrow'] ?? 'Ahorra desde el primer plan';
$titulo = $attributes['titulo'] ?? 'SUSCRÍBETE';
$parrafo = $attributes['parrafo'] ?? 'Por solo 2,99€/mes accede a ventajas exclusivas en todos tus planes. Cancela cuando quieras.';
$precio = $attributes['precio'] ?? '2,99';
$lista_beneficios = $attributes['lista-beneficios'] ?? [
    'Postres gratis en restaurantes seleccionados',
    'Descuentos exclusivos de hasta el 30%',
    'Acceso a planes premium solo para suscriptores',
    'Pre-venta y entradas prioritarias en eventos',
    'Sin límite de exploración en todas las ciudades'
];
$caracteristicas_plan = $attributes['caracteristica-de-plan'] ?? [
    'Planes básicos',
    'Descuentos exclusivos',
    'Planes premium',
    'Postres y extras gratis',
    'Sin anuncios'
];
$boton = $attributes['boton'] ?? 'Suscribirme ahora →';
$boton_url = $attributes['boton-url'] ?? '#';

//echo '<pre>';
//var_dump($attributes);
//echo '</pre>';

?>
<section class="subscribe-section">
  <div class="subscribe-container">
    <!-- Columna izquierda: Copy -->
    <div class="subscribe-content">
      <span class="eyebrow">
        <img src="<?php echo get_template_directory_uri(); ?>/images/icono_rayo.svg" alt="" width="14" height="14">
        <?php echo esc_html($eyebrow); ?>
      </span>
      
      <h1 class="title"><?php echo esc_html($titulo); ?></h1>
      
      <p class="subtitle">
        <?php echo $parrafo; ?>
      </p>

      <ul class="benefits-list">
        <?php foreach ($lista_beneficios as $beneficio): ?>
          <li>
            <span class="check">
              <img src="<?php echo get_template_directory_uri(); ?>/images/icono_check.svg" alt="" width="12" height="12">
            </span>
            <?php echo esc_html($beneficio['beneficio']); ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>

    <!-- Columna derecha: Card -->
    <div class="subscribe-card">
      <div class="card-header">
        <p class="card-eyebrow">Club "Planes para Disfrutones"</p>
        <div class="price">
          <span class="amount"><?php echo esc_html($precio); ?></span>
          <span class="currency">€<span class="period">/mes</span></span>
        </div>
        <p class="card-subtitle">Sin permanencia · Cancela cuando quieras</p>
      </div>

      <ul class="features-table">
        <?php foreach ($caracteristicas_plan as $index => $caracteristica): ?>
          <li>
            <span class="feature-name"><?php echo esc_html($caracteristica['caracteristica']); ?></span>
            <span class="feature-check">
              <?php 
                // Lógica para mostrar check o guion según la característica
                if ($caracteristica['estado'] == 1) {
                    ?>
                    <img src="<?php echo get_template_directory_uri(); ?>/images/icono_check_verde.svg" alt="" width="14" height="14">
                    <?php                  
                } else {
                  ?>
                  <img src="<?php echo get_template_directory_uri(); ?>/images/icono_guion_gris.svg" alt="" width="15" height="26">
                  <?php
                }
              ?>
            </span>
            <span class="feature-check"><img src="<?php echo get_template_directory_uri(); ?>/images/icono_check_azul.svg" alt="" width="14" height="14"></span>
          </li>
        <?php endforeach; ?>
        
      </ul>

      <a href="<?php echo esc_url($boton_url); ?>" class="cta-button"><?php echo esc_html($boton); ?></a>
      <p class="card-footer">Pago seguro · Sin sorpresas</p>
    </div>
  </div>
</section>