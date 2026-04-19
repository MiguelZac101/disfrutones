<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">  
  <?php wp_head(); ?>
</head>
<body>

<header class="position-absolute top-0 start-0 w-100 d-flex align-items-center">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-6">
        <a href="<?php echo home_url(); ?>" class="d-block">
          <img src="<?php echo get_template_directory_uri(); ?>/images/logo_nav.png" alt="Disfrutones" width="108" height="50" class="d-block">
        </a>
      </div>
      
      <!-- Botón hamburguesa mobile -->
      <div class="col-6 d-lg-none text-end d-flex align-items-center justify-content-end">
        <button class="navbar-toggler border-0 p-0 lh-1" type="button" data-bs-toggle="offcanvas" data-bs-target="#menuMobile" aria-label="Abrir menú">
          <svg width="18" height="14" viewBox="0 0 18 14" fill="none" xmlns="http://www.w3.org/2000/svg" class="d-block">
            <path d="M0 2H18M0 7H18M0 12H18" stroke="white" stroke-width="2"/>
          </svg>
        </button>
      </div>


      <!-- Botones Desktop: Solo se ven de lg para arriba -->
      <div class="col-lg-6 d-none d-lg-flex justify-content-end gap-3">        
        <a href="#" class="enlace text-white text-decoration-none d-flex align-items-center justify-content-center">
            Descubre tu Plan
        </a>
        <a href="#" class="btn-claim">Suscribete</a>
      </div>

    </div>
  </div>
</header>

<!-- Offcanvas del menú mobile - Va fuera del header -->
<div class="offcanvas offcanvas-end text-bg-dark" tabindex="-1" id="menuMobile">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title"></h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
  </div>
  <div class="offcanvas-body">
    <ul class="nav flex-column">
      <li class="nav-item"><a class="nav-link text-white fs-5 py-3" href="#">Inicio</a></li>
      <li class="nav-item"><a class="nav-link text-white fs-5 py-3" href="#">Nosotros</a></li>
      <li class="nav-item"><a class="nav-link text-white fs-5 py-3" href="#">Contacto</a></li>
    </ul>
  </div>
</div>

<section class="hero position-relative overflow-hidden align-items-center text-white">
  <!-- Fondo móvil: visible hasta lg, oculto en lg+ -->
<img src="<?php echo get_template_directory_uri(); ?>/images/hero_fondo_movil.jpg" 
     class="hero-fondo d-block d-lg-none position-absolute top-0 start-0 w-100 h-100 object-fit-cover"      
     alt="">

<!-- Fondo desktop: oculto hasta lg, visible en lg+ -->
<img src="<?php echo get_template_directory_uri(); ?>/images/hero_fondo_desktop.jpg" 
     class="hero-fondo d-none d-lg-block position-absolute top-0 start-0 w-100 h-100 object-fit-cover"      
     alt="">

  <div class="container position-relative z-3">
    <div class="row">
      <div class="col-12">

        <!-- Imagen -->        
        <div class="hero-image-wrap">
            <img src="<?php echo get_template_directory_uri(); ?>/images/logo.svg" alt="Descripción" class="img-fluid">          
        </div>

        <!-- Título línea 1: blanco -->
        <h1 class="hero-title mb-0">
          planes para
        </h1>

        <!-- Título línea 2: amarillo -->
        <h1 class="hero-title yellow">
          disfrutones
        </h1>

        <!-- Párrafo -->
        <div class="hero-text">
          Restaurantes, ocio, cultura y mucho más. Descubre los mejores planes de tu ciudad y ahorra con nuestra suscripción.
        </div>

        <!-- Botónes -->
        <div class="hero-btn-wrapper">
          <a href="#" class="btn-base btn-yellow">
            Empezar ahora <span class="arrow">→</span>
          </a>
          <a href="#" class="btn-base btn-transparent">
            Suscríbete · 2,99€/mes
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
  
  <?php wp_footer(); ?>
</body>
</html>