<?php
defined('ABSPATH') or die();
/**
 * @link              https://elton.disner.com.br
 * @since             1.0.0
 * @package           Tipos_De_Posts
 *
 * @wordpress-plugin
 * Plugin Name:       Reorder WordPress administration menu
 * Plugin URI:        https://elton.disner.com.br
 * Description:       
 * Plugin URI:  			https://disner.com.br
 * Version:     			0.1
 * Author:      			Elton Disner
 * Author URI:  			http://disner.com.br/
 * License:     			Commercial
 * Text Domain:       THEME_NS
 *
 * en_US        pt_BR           - Page Name
 *
 * Appearence   (Aparência)     = themes.php
 * Settings     (Configurações) = options-general.php
 * Comments     (Comentários)   = edit-comments.php
 * Tools        (Ferramentas)   = tools.php
 * Media        (Mídia)         = upload.php
 * Dashboard    (Painel)        = index.php
 * Pages        (Páginas)       = edit.php?post_type=page
 * Profile      (Perfil)        = profile.php
 * Plugins      (Plugins)       = plugins.php
 * Posts        (Posts)         = edit.php
 * Users        (Usuários)      = users.php
 *
 * Contact      (Form contato)  = wpcf7
 *
 * @return  array   New admin menu order
 */

function customize_menu_order( $menu_order ) {
    
    if ( !$menu_order ) return true;

    return array(
        'index.php',
        'edit.php',
        'edit.php?post_type=especialista',
        'edit.php?post_type=faq',
        'edit.php?post_type=comparacao',
        'edit.php?post_type=depoimento',
        'edit.php?post_type=ebook',
        'edit.php?post_type=page',
        'edit.php?post_type=slide',	
        'upload.php',
        'users.php',
        'edit-comments.php',
        'themes.php',
        'plugins.php',
        'tools.php',
        'options-general.php',
    );
    
}

add_filter( 'custom_menu_order', 'customize_menu_order', 99 );
add_filter( 'menu_order', 'customize_menu_order', 100 );
