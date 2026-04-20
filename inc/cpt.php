<?php
// Evita acceso directo
if (!defined('ABSPATH')) exit;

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
    // Taxonomía PRECIO
    register_taxonomy('precio_plan', 'planes', [
        'labels' => [
            'name' => 'Precios',
            'singular_name' => 'Precio',
            'add_new_item' => 'Añadir nuevo precio',
        ],
        'hierarchical' => true,
        'show_ui' => true,
        'show_in_rest' => true
    ]);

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

    
});


// METABOXES PARA EDITOR CLÁSICO
add_action('add_meta_boxes', function() {
    add_meta_box(
        'plan_datos',
        'Datos del Plan',
        function($post) {
            wp_nonce_field('save_planes_meta', 'planes_nonce'); // SEGURIDAD
            
            $rating = get_post_meta($post->ID, 'rating', true);
            $beneficio = get_post_meta($post->ID, 'beneficio', true);
            $badge = get_post_meta($post->ID, 'badge', true);   
            $destacado = get_post_meta($post->ID, 'destacado', true); // nuevo         
            ?>
            <table class="form-table">  
                <tr>
                    <th><label for="badge">Badge</label></th>
                    <td>
                        <select id="badge" name="badge">
                            <option value="">Sin badge</option>
                            <option value="top" <?php selected($badge, 'top'); ?>>Top</option>
                            <option value="suscriptores" <?php selected($badge, 'suscriptores'); ?>>Solo suscriptores</option>
                            <option value="nuevo" <?php selected($badge, 'nuevo'); ?>>Nuevo</option>
                        </select>
                    </td>
                </tr>              
                <tr>
                    <th><label for="rating">Rating</label></th>
                    <td><input type="text" id="rating" name="rating" value="<?php echo esc_attr($rating); ?>" placeholder="9,8" /></td>
                </tr>
                <tr>
                    <th><label for="beneficio">Beneficio</label></th>
                    <td><input type="text" id="beneficio" name="beneficio" value="<?php echo esc_attr($beneficio); ?>" placeholder="2x1 en postres" /></td>
                </tr>  
                <tr>
                    <th><label for="destacado">¿Destacado?</label></th>
                    <td>
                        <label>
                            <input type="checkbox" id="destacado" name="destacado" value="1" <?php checked($destacado, '1'); ?> />
                            Marcar como plan destacado
                        </label>
                    </td>
                </tr>              
            </table>
            <?php
        },
        'planes',
        'normal',
        'high'
    );
});

// GUARDAR CAMPOS CON SEGURIDAD
add_action('save_post_planes', function($post_id) {
    // Validaciones de seguridad
    if (!isset($_POST['planes_nonce']) || !wp_verify_nonce($_POST['planes_nonce'], 'save_planes_meta')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    // Guardar campos    
    if (isset($_POST['rating'])) {
        update_post_meta($post_id, 'rating', sanitize_text_field($_POST['rating']));
    }
    if (isset($_POST['beneficio'])) {
        update_post_meta($post_id, 'beneficio', sanitize_text_field($_POST['beneficio']));
    }
    if (isset($_POST['badge'])) {
        update_post_meta($post_id, 'badge', sanitize_text_field($_POST['badge']));
    }

    // Checkbox: si existe = 1, si no existe = borrar
    if (isset($_POST['destacado']) && $_POST['destacado'] === '1') {
        update_post_meta($post_id, 'destacado', '1');
    } else {
        delete_post_meta($post_id, 'destacado');
    }
    
});