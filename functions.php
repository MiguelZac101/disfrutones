<?php

function disfrutones_scripts() {
    // Carga Bootstrap desde CDN
    wp_enqueue_style('bootstrap-css', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css');
    wp_enqueue_script('bootstrap-js', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', array(), '5.3.3', true);
    
    // FUENTE
    wp_enqueue_style(
        'font-global',
        'https://fonts.googleapis.com/css2?family=Boldonse&family=Lexend+Deca:wght@100..900&display=swap',
        [],
        null
    );

    // Carga tu style.css
    wp_enqueue_style('style', get_stylesheet_uri());

    // Botones globales
    wp_enqueue_style(
        'buttons-css',
        get_template_directory_uri(). '/assets/css/buttons.css',
        ['style'],
        '1.0.0'
    );

    
}

add_action('wp_enqueue_scripts', 'disfrutones_scripts');


// Habilitar soporte para imágenes destacadas
add_action('after_setup_theme', function() {
    add_theme_support('post-thumbnails');
    
    // Opcional: solo para tu CPT si quieres ser específico
    add_post_type_support('planes', 'thumbnail');
});


/** CPT y taxonomías */
require_once get_template_directory() . '/inc/cpt.php';

/** enqueue scripts for the blocks */
require_once get_template_directory() . '/inc/block-hero-enqueue.php';
require_once get_template_directory() . '/inc/block-recomendamos-enqueue.php';
require_once get_template_directory() . '/inc/block-explorador-enqueue.php';
require_once get_template_directory() . '/inc/block-suscribete-enqueue.php';
require_once get_template_directory() . '/inc/block-disfrutar-enqueue.php';
require_once get_template_directory() . '/inc/block-elegir-enqueue.php';