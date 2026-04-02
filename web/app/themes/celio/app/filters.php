<?php

/**
 * Theme filters.
 */

namespace App;

use function Roots\asset;

/**
 * Add "… Continued" to the excerpt.
 *
 * @return string
 */
add_filter('excerpt_more', function () {
    return sprintf(' &hellip; <a href="%s">%s</a>', get_permalink(), __('Continued', 'sage'));
});

/**
 * Enable SVG upload
 */
add_filter( 'upload_mimes', function ( $mimes ) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
});

add_filter('mce_external_plugins', function($plugins) {
    $url = asset('tinymce-custom.js')->uri(); 
    error_log('TinyMCE Plugin URL: ' . $url); 
    $plugins['customStyles'] = $url;
    return $plugins;
});


add_filter('mce_buttons', function($buttons) {
    array_push($buttons, 'custom_background');
    return $buttons;
});


add_filter('wp_nav_menu_objects', function($items) {
    foreach ($items as $item) {
        // Vérifie si le lien est un lien personnalisé et commence par #
        if ($item->type === 'custom' && strpos($item->url, '#') === 0) {
            // Récupère l'ID de la page parente de cet élément de menu
            $parent_page_id = $item->menu_item_parent ? get_post_meta($item->menu_item_parent, '_menu_item_object_id', true) : get_the_ID();
            
            // Si l'ID de la page parente est trouvé, récupère l'URL de cette page
            if ($parent_page_id) {
                $parent_url = get_permalink($parent_page_id);
                // Combine l'URL de la page parente avec l'anchor du lien personnalisé
                $item->url = $parent_url . $item->url;
            }
        }
    }
    return $items;
});
