<?php
// 1. Activar estilos del editor
add_action('after_setup_theme', function() {
    add_theme_support('editor-styles');
    
    // Esto le dice a Gutenberg que cargue estos CSS dentro del iframe
    add_editor_style([
        'https://fonts.googleapis.com/css2?family=Lexend+Deca:wght@400;600;700&family=Boldonse&display=swap',
        'assets/css/block-recomendamos.css',
        'assets/css/block-recomendamos-editor.css'
    ]);
});

// 2. FRONT - solo front
add_action('wp_enqueue_scripts', function() {    
    
    wp_enqueue_style(
        'block-recomendamos-css',
        get_template_directory_uri() . '/assets/css/block-recomendamos.css',
        ['font-global'],
        '1.0.4'
    );

    wp_enqueue_script(
        'block-recomendamos-js',
        get_template_directory_uri() . '/assets/js/block-recomendamos.js',
        [],
        '1.0.0',
        true
    );
    
});

// 3. EDITOR - solo el JS
add_action('enqueue_block_editor_assets', function() {
    wp_enqueue_script(
        'block-recomendamos-editor-js',
        get_template_directory_uri() . '/assets/js/block-recomendamos.js',
        ['wp-edit-post'],
        '1.0.0',
        true
    );
});