<?php
/*
    Plugin Name: Esencia Cafe - Post Types
    Plugin URI: http://saulventura.com
    Description: Añade Post Types al sitio Esencia Cafe
    Version: 1.0.0
    Author: Saul Ventura
    Author URI: http://saulventura.com
    Text Domain: esenciacafe
*/


if(!defined('ABSPATH')) die();

// Registrar Custom Post Type
// Menus
function esenciacafe_menus_post_type() {

	$labels = array(
		'name'                  => _x( 'Menus', 'Post Type General Name', 'esenciacafe' ),
		'singular_name'         => _x( 'Menu', 'Post Type Singular Name', 'esenciacafe' ),
		'menu_name'             => __( 'Menus', 'esenciacafe' ),
		'name_admin_bar'        => __( 'Menu', 'esenciacafe' ),
		'archives'              => __( 'Archivo', 'esenciacafe' ),
		'attributes'            => __( 'Atributos', 'esenciacafe' ),
		'parent_item_colon'     => __( 'Menu Padre', 'esenciacafe' ),
		'all_items'             => __( 'Todas Los Menus', 'esenciacafe' ),
		'add_new_item'          => __( 'Agregar Menu', 'esenciacafe' ),
		'add_new'               => __( 'Agregar Menu', 'esenciacafe' ),
		'new_item'              => __( 'Nuevo Menu', 'esenciacafe' ),
		'edit_item'             => __( 'Editar Menu', 'esenciacafe' ),
		'update_item'           => __( 'Actualizar Menu', 'esenciacafe' ),
		'view_item'             => __( 'Ver Menu', 'esenciacafe' ),
		'view_items'            => __( 'Ver Menus', 'esenciacafe' ),
		'search_items'          => __( 'Buscar Menu', 'esenciacafe' ),
		'not_found'             => __( 'No Encontrado', 'esenciacafe' ),
		'not_found_in_trash'    => __( 'No Encontrado en Papelera', 'esenciacafe' ),
		'featured_image'        => __( 'Imagen Destacada', 'esenciacafe' ),
		'set_featured_image'    => __( 'Guardar Imagen destacada', 'esenciacafe' ),
		'remove_featured_image' => __( 'Eliminar Imagen destacada', 'esenciacafe' ),
		'use_featured_image'    => __( 'Utilizar como Imagen Destacada', 'esenciacafe' ),
		'insert_into_item'      => __( 'Insertar en Menu', 'esenciacafe' ),
		'uploaded_to_this_item' => __( 'Agregado en Menu', 'esenciacafe' ),
		'items_list'            => __( 'Lista de Menus', 'esenciacafe' ),
		'items_list_navigation' => __( 'Navegación de Menus', 'esenciacafe' ),
		'filter_items_list'     => __( 'Filtrar Menus', 'esenciacafe' ),
	);
	$args = array(
		'label'                 => __( 'Menu', 'esenciacafe' ),
		'description'           => __( 'Menus para el Sitio Web', 'esenciacafe' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor', 'thumbnail' ),
		'hierarchical'          => true, // true = posts , false = paginas
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
        'menu_position'         => 6,
        'menu_icon'             => 'dashicons-coffee',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => true,
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'capability_type'       => 'page',
	);
	register_post_type( 'esenciacafe_menus', $args );

}
add_action( 'init', 'esenciacafe_menus_post_type', 0 );


// Eventos
function esenciacafe_eventos_post_type() {

	$labels = array(
		'name'                  => _x( 'Eventos', 'Post Type General Name', 'esenciacafe' ),
		'singular_name'         => _x( 'Evento', 'Post Type Singular Name', 'esenciacafe' ),
		'menu_name'             => __( 'Eventos', 'esenciacafe' ),
		'name_admin_bar'        => __( 'Evento', 'esenciacafe' ),
		'archives'              => __( 'Archivo', 'esenciacafe' ),
		'attributes'            => __( 'Atributos', 'esenciacafe' ),
		'parent_item_colon'     => __( 'Evento Padre', 'esenciacafe' ),
		'all_items'             => __( 'Todas Los Eventos', 'esenciacafe' ),
		'add_new_item'          => __( 'Agregar Evento', 'esenciacafe' ),
		'add_new'               => __( 'Agregar Evento', 'esenciacafe' ),
		'new_item'              => __( 'Nuevo Evento', 'esenciacafe' ),
		'edit_item'             => __( 'Editar Evento', 'esenciacafe' ),
		'update_item'           => __( 'Actualizar Evento', 'esenciacafe' ),
		'view_item'             => __( 'Ver Evento', 'esenciacafe' ),
		'view_items'            => __( 'Ver Eventos', 'esenciacafe' ),
		'search_items'          => __( 'Buscar Evento', 'esenciacafe' ),
		'not_found'             => __( 'No Encontrado', 'esenciacafe' ),
		'not_found_in_trash'    => __( 'No Encontrado en Papelera', 'esenciacafe' ),
		'featured_image'        => __( 'Imagen Destacada', 'esenciacafe' ),
		'set_featured_image'    => __( 'Guardar Imagen destacada', 'esenciacafe' ),
		'remove_featured_image' => __( 'Eliminar Imagen destacada', 'esenciacafe' ),
		'use_featured_image'    => __( 'Utilizar como Imagen Destacada', 'esenciacafe' ),
		'insert_into_item'      => __( 'Insertar en Evento', 'esenciacafe' ),
		'uploaded_to_this_item' => __( 'Agregado en Evento', 'esenciacafe' ),
		'items_list'            => __( 'Lista de Eventos', 'esenciacafe' ),
		'items_list_navigation' => __( 'Navegación de Eventos', 'esenciacafe' ),
		'filter_items_list'     => __( 'Filtrar Eventos', 'esenciacafe' ),
	);
	$args = array(
		'label'                 => __( 'Evento', 'esenciacafe' ),
		'description'           => __( 'Eventos para el Sitio Web', 'esenciacafe' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor'),
		'hierarchical'          => true, // true = posts , false = paginas
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
        'menu_position'         => 7,
        'menu_icon'             => 'dashicons-calendar-alt',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => true,
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'capability_type'       => 'page',
	);
	register_post_type( 'esenciacafe_eventos', $args );

}
add_action( 'init', 'esenciacafe_eventos_post_type', 0 );