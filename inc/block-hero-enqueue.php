<?php


// RUTA DEL CSS
$hero_css_url = get_template_directory_uri() . '/assets/css/block-hero.css';


// FRONT
add_action('wp_enqueue_scripts', function() use ($hero_css_url) {
        
    //CSS
    wp_enqueue_style('block-hero-css', $hero_css_url,['font-global'] , '1.0.4');
    
});


//EDITOR
add_action('enqueue_block_editor_assets', function() use ($hero_css_url) {
    // FUENTE
    wp_enqueue_style(
        'block-hero-font-editor',
        'https://fonts.googleapis.com/css2?family=Boldonse&family=Lexend+Deca:wght@100..900&display=swap',
        [],
        null
    );

    // Botones globales - PRIMERO
    wp_enqueue_style(
        'theme-buttons-editor',
        get_template_directory_uri() . '/assets/css/buttons.css',
        ['wp-edit-blocks', 'block-hero-font-editor'], // Depende de la fuente
        '1.0.0'
    );

    // CSS del hero - DEPENDE de botones y fuente
    wp_enqueue_style(
        'hero-home-editor-css', 
        $hero_css_url, 
        ['wp-edit-blocks', 'block-hero-font-editor', 'theme-buttons-editor'], 
        '1.0.4' // súbele versión
    );
    
    // Bootstrap Grid
    wp_enqueue_style(
        'bootstrap-grid-editor',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap-grid.min.css',
        ['wp-edit-blocks'],
        '5.3.3'
    );
});