<?php 
defined('ABSPATH') or die();
/**
@link              https://elton.disner.com.br
@since             1.0.0
@package           Tipos_De_Posts
Plugin Name:       Tipos de posts
Plugin URI:        https://elton.disner.com.br
Description:       Tipos de posts usados no site.
Plugin URI:  	  	 https://elton.disner.com.br
Version:     	  	 0.1
Author:      	  	 Elton Disner
Author URI:  	  	 http://disner.com.br/
License:     	  	 Commercial
Text Domain:       THEME_NS
License: GNU General Public License
License URI: licence/GPL.txt
 */

define( 'THEME_NS', 'THEME_NS' );
function load_mu_plugin_textdomain(){
    load_plugin_textdomain( THEME_NS, false, plugin_dir_path( __FILE__ ) );
}
add_action( 'muplugins_loaded', 'load_mu_plugin_textdomain' );



/* =================================================
	faq
==================================================*/
function faq_post_type() {
	$labels = array(
		'name'                  => _x( 'Pergunas frequentes', 'Post Type General Name', 'THEME_NS' ),
		'singular_name'         => _x( 'Faq', 'Post Type Singular Name', 'THEME_NS' ),
		'menu_name'             => __( 'Faqs', 'THEME_NS' ),
		'name_admin_bar'        => __( 'Faq', 'THEME_NS' ),
		'archives'              => __( 'Pergunas frequentes', 'THEME_NS' ),
		'attributes'            => __( 'Item Attributes', 'THEME_NS' ),
		'parent_item_colon'     => __( 'Parent Item:', 'THEME_NS' ),
		'all_items'             => __( 'Todos os itens', 'THEME_NS' ),
		'add_new_item'          => __( 'Adicionar item', 'THEME_NS' ),
		'add_new'               => __( 'Adicionar novo', 'THEME_NS' ),
		'new_item'              => __( 'Novo item', 'THEME_NS' ),
		'edit_item'             => __( 'Editar item', 'THEME_NS' ),
		'update_item'           => __( 'Atualizar item', 'THEME_NS' ),
		'view_item'             => __( 'Ver item', 'THEME_NS' ),
		'view_items'            => __( 'Ver itens', 'THEME_NS' ),
		'search_items'          => __( 'Buscar item', 'THEME_NS' ),
		'not_found'             => __( 'Nada encontrado', 'THEME_NS' ),
		'not_found_in_trash'    => __( 'Nada na lixeira', 'THEME_NS' ),
		'featured_image'        => __( 'Imagem destaque', 'THEME_NS' ),
		'set_featured_image'    => __( 'Definir imagen', 'THEME_NS' ),
		'remove_featured_image' => __( 'Remover imagem', 'THEME_NS' ),
		'use_featured_image'    => __( 'Usar esta imagem', 'THEME_NS' ),
		'insert_into_item'      => __( 'Inserir no item', 'THEME_NS' ),
		'uploaded_to_this_item' => __( 'Upload neste post', 'THEME_NS' ),
		'items_list'            => __( 'Items list', 'THEME_NS' ),
		'items_list_navigation' => __( 'Items list navigation', 'THEME_NS' ),
		'filter_items_list'     => __( 'Filter items list', 'THEME_NS' ),
	);
	$args = array(
		'label'                 => __( 'Faq', 'THEME_NS' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor'),
		'taxonomies'            => array( 'taxonomy' ),
		'hierarchical'          => true,
		'public'                => false,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 5,
		'menu_icon'             => 'dashicons-info-outline',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => false,
		'exclude_from_search'   => false,
		'publicly_queryable'    => false,
		'capability_type'       => 'post',
		'show_in_rest'          => false,
	);
	register_post_type( 'faq', $args );

}
add_action( 'init', 'faq_post_type', 0 );


/* =================================================
	depoimento
==================================================*/
function depoimento_post_type() {
	$labels = array(
		'name'                  => _x( 'Depoimentos', 'Post Type General Name', 'THEME_NS' ),
		'singular_name'         => _x( 'Depoimento', 'Post Type Singular Name', 'THEME_NS' ),
		'menu_name'             => __( 'Depoimentos', 'THEME_NS' ),
		'name_admin_bar'        => __( 'Depoimento', 'THEME_NS' ),
		'archives'              => __( 'Depoimentos', 'THEME_NS' ),
		'attributes'            => __( 'Item Attributes', 'THEME_NS' ),
		'parent_item_colon'     => __( 'Parent Item:', 'THEME_NS' ),
		'all_items'             => __( 'Todos os itens', 'THEME_NS' ),
		'add_new_item'          => __( 'Adicionar item', 'THEME_NS' ),
		'add_new'               => __( 'Adicionar novo', 'THEME_NS' ),
		'new_item'              => __( 'Novo item', 'THEME_NS' ),
		'edit_item'             => __( 'Editar item', 'THEME_NS' ),
		'update_item'           => __( 'Atualizar item', 'THEME_NS' ),
		'view_item'             => __( 'Ver item', 'THEME_NS' ),
		'view_items'            => __( 'Ver itens', 'THEME_NS' ),
		'search_items'          => __( 'Buscar item', 'THEME_NS' ),
		'not_found'             => __( 'Nada encontrado', 'THEME_NS' ),
		'not_found_in_trash'    => __( 'Nada na lixeira', 'THEME_NS' ),
		'featured_image'        => __( 'Imagem destaque', 'THEME_NS' ),
		'set_featured_image'    => __( 'Definir imagen', 'THEME_NS' ),
		'remove_featured_image' => __( 'Remover imagem', 'THEME_NS' ),
		'use_featured_image'    => __( 'Usar esta imagem', 'THEME_NS' ),
		'insert_into_item'      => __( 'Inserir no item', 'THEME_NS' ),
		'uploaded_to_this_item' => __( 'Upload neste post', 'THEME_NS' ),
		'items_list'            => __( 'Items list', 'THEME_NS' ),
		'items_list_navigation' => __( 'Items list navigation', 'THEME_NS' ),
		'filter_items_list'     => __( 'Filter items list', 'THEME_NS' ),
	);
	$args = array(
		'label'                 => __( 'Depoimento', 'THEME_NS' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor' ),
		'taxonomies'            => array( 'taxonomy' ),
		'hierarchical'          => true,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 5,
		'menu_icon'             => 'dashicons-admin-comments',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => false,
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'capability_type'       => 'post',
		'show_in_rest'          => false,
	);
	register_post_type( 'depoimento', $args );

}
add_action( 'init', 'depoimento_post_type', 0 );


/* =================================================
	comparacao
==================================================*/
function comparacao_post_type() {
	$labels = array(
		'name'                  => _x( 'Antes depois', 'Post Type General Name', 'THEME_NS' ),
		'singular_name'         => _x( 'Antes depois', 'Post Type Singular Name', 'THEME_NS' ),
		'menu_name'             => __( 'Antes depois', 'THEME_NS' ),
		'name_admin_bar'        => __( 'Antes depois', 'THEME_NS' ),
		'archives'              => __( 'Antes depois', 'THEME_NS' ),
		'attributes'            => __( 'Item Attributes', 'THEME_NS' ),
		'parent_item_colon'     => __( 'Parent Item:', 'THEME_NS' ),
		'all_items'             => __( 'Todos os itens', 'THEME_NS' ),
		'add_new_item'          => __( 'Adicionar item', 'THEME_NS' ),
		'add_new'               => __( 'Adicionar novo', 'THEME_NS' ),
		'new_item'              => __( 'Novo item', 'THEME_NS' ),
		'edit_item'             => __( 'Editar item', 'THEME_NS' ),
		'update_item'           => __( 'Atualizar item', 'THEME_NS' ),
		'view_item'             => __( 'Ver item', 'THEME_NS' ),
		'view_items'            => __( 'Ver itens', 'THEME_NS' ),
		'search_items'          => __( 'Buscar item', 'THEME_NS' ),
		'not_found'             => __( 'Nada encontrado', 'THEME_NS' ),
		'not_found_in_trash'    => __( 'Nada na lixeira', 'THEME_NS' ),
		'featured_image'        => __( 'Imagem destaque', 'THEME_NS' ),
		'set_featured_image'    => __( 'Definir imagen', 'THEME_NS' ),
		'remove_featured_image' => __( 'Remover imagem', 'THEME_NS' ),
		'use_featured_image'    => __( 'Usar esta imagem', 'THEME_NS' ),
		'insert_into_item'      => __( 'Inserir no item', 'THEME_NS' ),
		'uploaded_to_this_item' => __( 'Upload neste post', 'THEME_NS' ),
		'items_list'            => __( 'Items list', 'THEME_NS' ),
		'items_list_navigation' => __( 'Items list navigation', 'THEME_NS' ),
		'filter_items_list'     => __( 'Filter items list', 'THEME_NS' ),
	);
	$args = array(
		'label'                 => __( 'Antes depois', 'THEME_NS' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'thumbnail'),
		'taxonomies'            => array( 'taxonomy' ),
		'hierarchical'          => true,
		'public'                => false,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 5,
		'menu_icon'             => 'dashicons-image-flip-horizontal',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => false,
		'exclude_from_search'   => false,
		'publicly_queryable'    => false,
		'capability_type'       => 'post',
		'show_in_rest'          => false,
	);
	register_post_type( 'comparacao', $args );

}
add_action( 'init', 'comparacao_post_type', 0 );


/* =================================================
	especialista
==================================================*/
function especialista_post_type() {
	$labels = array(
		'name'                  => _x( 'Especialistas', 'Post Type General Name', 'THEME_NS' ),
		'singular_name'         => _x( 'Especialista', 'Post Type Singular Name', 'THEME_NS' ),
		'menu_name'             => __( 'Especialistas', 'THEME_NS' ),
		'name_admin_bar'        => __( 'Especialista', 'THEME_NS' ),
		'archives'              => __( 'Especialistas', 'THEME_NS' ),
		'attributes'            => __( 'Item Attributes', 'THEME_NS' ),
		'parent_item_colon'     => __( 'Parent Item:', 'THEME_NS' ),
		'all_items'             => __( 'Todos os itens', 'THEME_NS' ),
		'add_new_item'          => __( 'Adicionar item', 'THEME_NS' ),
		'add_new'               => __( 'Adicionar novo', 'THEME_NS' ),
		'new_item'              => __( 'Novo item', 'THEME_NS' ),
		'edit_item'             => __( 'Editar item', 'THEME_NS' ),
		'update_item'           => __( 'Atualizar item', 'THEME_NS' ),
		'view_item'             => __( 'Ver item', 'THEME_NS' ),
		'view_items'            => __( 'Ver itens', 'THEME_NS' ),
		'search_items'          => __( 'Buscar item', 'THEME_NS' ),
		'not_found'             => __( 'Nada encontrado', 'THEME_NS' ),
		'not_found_in_trash'    => __( 'Nada na lixeira', 'THEME_NS' ),
		'featured_image'        => __( 'Imagem destaque', 'THEME_NS' ),
		'set_featured_image'    => __( 'Definir imagen', 'THEME_NS' ),
		'remove_featured_image' => __( 'Remover imagem', 'THEME_NS' ),
		'use_featured_image'    => __( 'Usar esta imagem', 'THEME_NS' ),
		'insert_into_item'      => __( 'Inserir no item', 'THEME_NS' ),
		'uploaded_to_this_item' => __( 'Upload neste post', 'THEME_NS' ),
		'items_list'            => __( 'Items list', 'THEME_NS' ),
		'items_list_navigation' => __( 'Items list navigation', 'THEME_NS' ),
		'filter_items_list'     => __( 'Filter items list', 'THEME_NS' ),
	);
	$rewrite = array(
		'slug'                  => 'especialista/%uf%', //		<< -------------------
		'with_front'            => false,
		'pages'                 => true,
		'feeds'                 => true,
	);
	$args = array(
		'label'                 => __( 'Especialista', 'THEME_NS' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'thumbnail' ), //'custom-fields',
		'taxonomies'            => array( 'taxonomy' ),
		'hierarchical'          => true,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 5,
		'menu_icon'             => 'dashicons-saved',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => 'especialista',
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'capability_type'       => 'post',
		'show_in_rest'          => false,
		'rewrite'               => $rewrite,
	);
	register_post_type( 'especialista', $args );
	flush_rewrite_rules();

}
add_action( 'init', 'especialista_post_type', 0 );

/*=========================================
//		
=========================================
	$rewrite = array(
		'slug'                  => 'equipe/%pais%/%estado%', //		<< -------------------
		'with_front'            => false,
		'pages'                 => true,
		'feeds'                 => true,
	);
	$args = array(
		'label'                 => __( 'Equipe', 'THEME_NS' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor', 'thumbnail' ),
		'hierarchical'          => true,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 5,
		'menu_icon'             => 'dashicons-format-image',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive' 					=> 'equipe', //		<< -------------------
		'exclude_from_search'   => true,
		'publicly_queryable'    => true,
		'capability_type'       => 'page',
		'rewrite'               => $rewrite,
	);
	register_post_type( 'equipe', $args );
	flush_rewrite_rules();
}
add_action( 'init', 'equipe_post_type', 0 );

/* =================================================
	Estados
==================================================*/
function uf_taxonomy() {

	$labels = array(
		'name'                       => _x( 'Estados', 'Taxonomy General Name', 'THEME_NS' ),
		'singular_name'              => _x( 'Estado', 'Taxonomy Singular Name', 'THEME_NS' ),
		'menu_name'                  => __( 'Estados', 'THEME_NS' ),
		'all_items'                  => __( 'Todos os itens', 'THEME_NS' ),
		'parent_item'                => __( 'Item pai', 'THEME_NS' ),
		'parent_item_colon'          => __( 'Item pai:', 'THEME_NS' ),
		'new_item_name'              => __( 'Adicionar novo', 'THEME_NS' ),
		'add_new_item'               => __( 'Adicionar novo', 'THEME_NS' ),
		'edit_item'                  => __( 'Editar item', 'THEME_NS' ),
		'update_item'                => __( 'Atualizar item', 'THEME_NS' ),
		'view_item'                  => __( 'Ver item', 'THEME_NS' ),
		'separate_items_with_commas' => __( 'Separate items with commas', 'THEME_NS' ),
		'add_or_remove_items'        => __( 'Add or remove items', 'THEME_NS' ),
		'choose_from_most_used'      => __( 'Choose from the most used', 'THEME_NS' ),
		'popular_items'              => __( 'Popular Items', 'THEME_NS' ),
		'search_items'               => __( 'Buscar item', 'THEME_NS' ),
		'not_found'                  => __( 'Nada encontrado', 'THEME_NS' ),
		'no_terms'                   => __( 'Nenhum item', 'THEME_NS' ),
		'items_list'                 => __( 'Items list', 'THEME_NS' ),
		'items_list_navigation'      => __( 'Items list navigation', 'THEME_NS' ),
	);
	$args = array(
		'labels'                     => $labels,
		'hierarchical'               => true,
		'public'                     => true,
		'show_ui'                    => true,
		'show_admin_column'          => true,
		'show_in_nav_menus'          => true,
		'show_tagcloud'              => false,
		'show_in_rest'     	         => true,
	);
	register_taxonomy( 'uf', array( 'especialista', ), $args );

}
add_action( 'init', 'uf_taxonomy', 0 );

/* =================================================
 //  
==================================================*/
add_filter( 'post_type_link', 'uf_permalinks', 1, 2 );
function uf_permalinks( $permalink, $post )
{
    if ( is_object( $post ) && $post->post_type == 'especialista' ) {
        $terms = wp_get_object_terms( $post->ID, 'uf' );
        if ( is_array( $terms ) && !empty( $terms ) ) {
            $t = array_shift( $terms );
            return str_replace(
                '%uf%',
                $t->slug,
                $permalink
            );
        }
    }
    return $permalink;
}