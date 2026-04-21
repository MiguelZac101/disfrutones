<?php
// 1. Activar estilos del editor
add_action('after_setup_theme', function() {
    add_theme_support('editor-styles');
    
    // Esto le dice a Gutenberg que cargue estos CSS dentro del iframe
    add_editor_style([
        'https://fonts.googleapis.com/css2?family=Lexend+Deca:wght@400;600;700&family=Boldonse&display=swap',
        'assets/css/block-explorador.css'        
    ]);
});

// 2. FRONT - solo front
add_action('wp_enqueue_scripts', function() {    
    
    wp_enqueue_style(
        'block-explorador-css',
        get_template_directory_uri() . '/assets/css/block-explorador.css',
        ['font-global'],
        '1.0.0'
    );

    wp_enqueue_script(
        'block-explorador-js',
        get_template_directory_uri() . '/assets/js/block-explorador.js',
        [],
        '1.0.0',
        true
    );
    
});
