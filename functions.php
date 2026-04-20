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

    // Botones globales
    wp_enqueue_style(
        'buttons-css',
        get_template_directory_uri(). '/assets/css/buttons.css',
        [],
        '1.0.0'
    );

    // Carga tu style.css
    wp_enqueue_style('style', get_stylesheet_uri(),['buttons-css']);
}

add_action('wp_enqueue_scripts', 'disfrutones_scripts');


// CPT PLANES
add_action('init', function() {
    register_post_type('planes', [
        'labels' => [
            'name' => 'Planes',
            'singular_name' => 'Plan',
            'menu_name' => 'Planes',
            'add_new' => 'Añadir plan',
            'add_new_item' => 'Añadir nuevo plan',
            'edit_item' => 'Editar plan',
            'new_item' => 'Nuevo plan',
            'view_item' => 'Ver plan',
            'search_items' => 'Buscar planes',
            'not_found' => 'No se encontraron planes',
        ],
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-location',
        'supports' => ['title', 'editor', 'thumbnail'],
        'show_in_rest' => true
    ]);
});

// TAXONOMÍAS PARA PLANES
add_action('init', function() {
    // Taxonomía CIUDAD
    register_taxonomy('ciudad', 'planes', [
        'labels' => [
            'name' => 'Ciudades',
            'singular_name' => 'Ciudad',
            'add_new_item' => 'Añadir nueva ciudad',
        ],
        'hierarchical' => true,
        'show_ui' => true,
        'show_in_rest' => true
    ]);

    // Taxonomía CATEGORÍA
    register_taxonomy('categoria_plan', 'planes', [
        'labels' => [
            'name' => 'Categorías',
            'singular_name' => 'Categoría',
            'add_new_item' => 'Añadir nueva categoría',
        ],
        'hierarchical' => true,
        'show_ui' => true,
        'show_in_rest' => true
    ]);

    // Taxonomía PRECIO
    register_taxonomy('precio_plan', 'planes', [
        'labels' => [
            'name' => 'Precios',
            'singular_name' => 'Precio',
            'add_new_item' => 'Añadir nuevo precio',
        ],
        'hierarchical' => false,
        'show_ui' => true,
        'show_in_rest' => true
    ]);
});

// CUSTOM FIELDS PARA PLANES
add_action('add_meta_boxes', function() {
    add_meta_box(
        'plan_datos',
        'Datos del Plan',
        function($post) {
            $rating = get_post_meta($post->ID, 'rating', true);
            $beneficio = get_post_meta($post->ID, 'beneficio', true);
            $badge = get_post_meta($post->ID, 'badge', true);
            ?>
            <table class="form-table">
                <tr>
                    <th><label for="rating">Rating</label></th>
                    <td><input type="text" id="rating" name="rating" value="<?php echo esc_attr($rating); ?>" placeholder="9,8" /></td>
                </tr>
                <tr>
                    <th><label for="beneficio">Beneficio</label></th>
                    <td><input type="text" id="beneficio" name="beneficio" value="<?php echo esc_attr($beneficio); ?>" placeholder="2x1 en postres" /></td>
                </tr>
                <tr>
                    <th><label for="badge">Badge</label></th>
                    <td>
                        <select id="badge" name="badge">
                            <option value="">Sin badge</option>
                            <option value="Top" <?php selected($badge, 'Top'); ?>>Top</option>
                            <option value="Solo suscriptores" <?php selected($badge, 'Solo suscriptores'); ?>>Solo suscriptores</option>
                            <option value="Nuevo" <?php selected($badge, 'Nuevo'); ?>>Nuevo</option>
                        </select>
                    </td>
                </tr>
            </table>
            <?php
        },
        'planes'
    );
});

// Guardar los campos
add_action('save_post_planes', function($post_id) {
    if (isset($_POST['rating'])) {
        update_post_meta($post_id, 'rating', sanitize_text_field($_POST['rating']));
    }
    if (isset($_POST['beneficio'])) {
        update_post_meta($post_id, 'beneficio', sanitize_text_field($_POST['beneficio']));
    }
    if (isset($_POST['badge'])) {
        update_post_meta($post_id, 'badge', sanitize_text_field($_POST['badge']));
    }
});


/** enqueue scripts for the blocks */
require_once get_template_directory() . '/inc/block-hero-enqueue.php';
require_once get_template_directory() . '/inc/block-recomendamos-enqueue.php';