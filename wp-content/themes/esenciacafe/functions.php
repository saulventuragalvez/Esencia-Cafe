<?php
require get_template_directory() . '/includes/queries.php';

function esenciacafe_setup() {
    // Imagenes Destacadas
    add_theme_support('post-thumbnails');

    // Titulos para SEO
    add_theme_support('title-tag');
}
add_action('after_setup_theme', 'esenciacafe_setup');

function esenciacafe_menus() {
    register_nav_menus( array(
        'menu-principal' => __('Menu Principal', 'esenciacafe'),
    ) );
}
add_action('init', 'esenciacafe_menus');

function esenciacafe_scripts_styles() {

    $uri = get_template_directory_uri();
    $v   = wp_get_theme()->get('Version');

    // Styles
    wp_enqueue_style( 'normalize', $uri . '/css/normalize.css', [], '8.0.1');
    wp_enqueue_style( 'base', $uri .      '/css/base.css',      ['normalize'], $v);
    if(is_front_page()) {
        wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css', [], '12.1.3');
    }

    // JS
    wp_enqueue_script('scripts-js', $uri . '/js/scripts.js', [], $v, true);
    if(is_front_page()) {
        wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js', [], '12.1.3', true);
    }
}
add_action('wp_enqueue_scripts', 'esenciacafe_scripts_styles');

// Numero de palabras para las entradas de blog
function mi_longitud_extracto($length) {
    return 20; 
}
add_filter('excerpt_length', 'mi_longitud_extracto');

// Abreviacion de entradas de blog
function mi_texto_leer_mas($more) {
    return '...';
}
add_filter('excerpt_more', 'mi_texto_leer_mas');


// Añadir columnas personalizadas al listado del CPT - Menu
add_filter('manage_esenciacafe_menus_posts_columns', function($columns) {
    // tipo_de_producto
    $columns['tipo_de_producto'] = __('Tipo de Producto', 'esenciacafe');
    // nueva columna para precio especial
    $columns['precio_especial'] = __('Precio Especial', 'esenciacafe');
    return $columns;
});


// Rellenar las columnas con valores de ACF
add_action('manage_esenciacafe_menus_posts_custom_column', function($column, $post_id) {
    if ($column === 'tipo_de_producto') {
        $tipo = get_field('tipo_de_producto', $post_id);
        echo $tipo ? esc_html($tipo) : '—';
    }

    if ($column === 'precio_especial') {
        $precio = get_field('precio_especial', $post_id);
        // campo verdadero/falso devuelve 1 o 0 (true/false)
        if ($precio) {
            echo 'Sí'; 
        } else {
            echo 'No';
        }
    }
}, 10, 2);

// Imagenes dinamicas como background
function esenciacafe_hero_image() {
    // Obtener el ID de la pagina
    $front_id = get_option('page_on_front');

    // Obtener la imagen
    $id_image = get_field('hero-image', $front_id);
    // Obtener la ruta de la imagen

    // Crear CSS

    // Inyectar CSS
};
add_action('init', 'esenciacafe_hero_image');