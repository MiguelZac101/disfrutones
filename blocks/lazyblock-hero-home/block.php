<?php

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

    <section class="hero">
        <!-- Fondo móvil: visible hasta lg, oculto en lg+ -->
        <img src="<?php echo esc_url($fondo_movil); ?>" 
             class="hero-fondo hero-home__bg-mobile"      
             alt="">

        <!-- Fondo desktop: oculto hasta lg, visible en lg+ -->
        <img src="<?php echo esc_url($fondo_desk); ?>" 
             class="hero-fondo hero-home__bg-desktop"      
             alt="">

        <div class="container hero-home__container">
            <div class="row">
                <div class="col-12">

                    <!-- Imagen -->        
                    <div class="hero-image-wrap">
                        <img src="<?php echo esc_url($logo_url); ?>" alt="Descripción" class="img-fluid">          
                    </div>

                    <!-- Título línea 1: blanco -->
                    <h1 class="hero-title">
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
