<?php
// Detecta si estamos en el editor de Gutenberg
$is_editor = defined('REST_REQUEST') && REST_REQUEST;

// Sacas atributos con defaults para evitar errores
$titulo1     = $attributes['hero-title-1'] ?? 'planes para';
$titulo2     = $attributes['hero-title-2'] ?? 'disfrutones';
$texto       = $attributes['hero-subtitle'] ?? 'Restaurantes, ocio, cultura y mucho más. Descubre los mejores planes de tu ciudad y ahorra con nuestra suscripción.';
$btn1_texto  = $attributes['hero-btn1-texto'] ?? 'Empezar ahora';
$btn1_url    = $attributes['hero-btn1-url'] ?? '#';
$btn2_texto  = $attributes['hero-btn2-texto'] ?? 'Suscríbete · 2,99€/mes';
$btn2_url    = $attributes['hero-btn2-url'] ?? '#';
$logo_url    = get_template_directory_uri() . '/images/logo.svg';
$fondo_movil = $attributes['hero-fondo-movil']['url'] ?? get_template_directory_uri() . '/images/hero_fondo_movil.jpg';
$fondo_desk  = $attributes['hero-fondo-desktop']['url'] ?? get_template_directory_uri() . '/images/hero_fondo_desktop.jpg';
?>

<?php if ($is_editor): ?>
    <!-- ==================== VERSIÓN EDITOR ==================== -->
    <div style="border: 2px dashed #999; padding: 20px; background: #f5f5f5; font-family: -apple-system, sans-serif;">
        <div style="background: #222; color: #fff; padding: 8px 12px; margin: -20px -20px 15px -20px; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px;">
            HERO HOME - VISTA EDITOR
        </div>
        
        <div style="display: flex; gap: 20px; align-items: flex-start;">
            <div style="flex: 1;">
                <p style="margin: 0 0 5px 0; font-size: 11px; color: #666; text-transform: uppercase;">Título línea 1</p>
                <p style="margin: 0 0 15px 0; font-size: 16px; font-weight: 600;"><?php echo esc_html($titulo1); ?></p>
                
                <p style="margin: 0 0 5px 0; font-size: 11px; color: #666; text-transform: uppercase;">Título línea 2</p>
                <p style="margin: 0 0 15px 0; font-size: 16px; font-weight: 600; color: #FFD600;"><?php echo esc_html($titulo2); ?></p>
                
                <p style="margin: 0 0 5px 0; font-size: 11px; color: #666; text-transform: uppercase;">Texto</p>
                <p style="margin: 0 0 15px 0; font-size: 13px; line-height: 1.4;"><?php echo esc_html($texto); ?></p>
                
                <p style="margin: 0 0 5px 0; font-size: 11px; color: #666; text-transform: uppercase;">Botones</p>
                <p style="margin: 0; font-size: 13px;">
                    <span style="background: #FFD600; padding: 4px 8px; margin-right: 5px;"><?php echo esc_html($btn1_texto); ?></span>
                    <span style="border: 1px solid #999; padding: 4px 8px;"><?php echo esc_html($btn2_texto); ?></span>
                </p>
            </div>
            
            <div style="width: 150px; flex-shrink: 0;">
                <p style="margin: 0 0 5px 0; font-size: 11px; color: #666; text-transform: uppercase;">Fondos</p>
                <img src="<?php echo esc_url($fondo_movil); ?>" style="width: 100%; height: auto; margin-bottom: 5px; border: 1px solid #ddd;">
                <p style="margin: 0; font-size: 10px; color: #999; text-align: center;">Mobile + Desktop</p>
            </div>
        </div>
    </div>

<?php else: ?>

    <section class="hero position-relative overflow-hidden align-items-center text-white">
        <!-- Fondo móvil: visible hasta lg, oculto en lg+ -->
        <img src="<?php echo esc_url($fondo_movil); ?>" 
             class="hero-fondo d-block d-lg-none position-absolute top-0 start-0 w-100 h-100 object-fit-cover"      
             alt="">

        <!-- Fondo desktop: oculto hasta lg, visible en lg+ -->
        <img src="<?php echo esc_url($fondo_desk); ?>" 
             class="hero-fondo d-none d-lg-block position-absolute top-0 start-0 w-100 h-100 object-fit-cover"      
             alt="">

        <div class="container position-relative z-3">
            <div class="row">
                <div class="col-12">

                    <!-- Imagen -->        
                    <div class="hero-image-wrap">
                        <img src="<?php echo esc_url($logo_url); ?>" alt="Descripción" class="img-fluid">          
                    </div>

                    <!-- Título línea 1: blanco -->
                    <h1 class="hero-title mb-0">
                        <?php echo esc_html($titulo1); ?>
                    </h1>

                    <!-- Título línea 2: amarillo -->
                    <h1 class="hero-title yellow">
                        <?php echo esc_html($titulo2); ?>
                    </h1>

                    <!-- Párrafo -->
                    <div class="hero-text">
                        <?php echo esc_html($texto); ?>
                    </div>

                    <!-- Botónes -->
                    <div class="hero-btn-wrapper">
                        <a href="<?php echo esc_url($btn1_url); ?>" class="btn-base btn-yellow">
                            <?php echo esc_html($btn1_texto); ?> <span class="arrow">→</span>
                        </a>
                        <a href="<?php echo esc_url($btn2_url); ?>" class="btn-base btn-transparent">
                            <?php echo esc_html($btn2_texto); ?>
                        </a>          
                    </div>

                    <div class="scroll-hint">
                        <span>Scroll para explorar</span>
                        <svg class="arrow" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M12 5V19M12 19L5 12M12 19L19 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>

                </div>
            </div>
        </div>
    </section>
<?php endif; ?>