<?php

defined('ABSPATH') or die();
/*
Plugin Name: Auto Updates
Plugin URI:  https://elton.disner.com.br
Version:     0.1
Description: Automatically update WordPress, including development versions
Author:      Elton Disner
Author URI:  http://disner.com.br/
License: GNU General Public License
License URI: licence/GPL.txt
*/

add_filter( 'allow_dev_auto_core_updates', '__return_true' );
add_filter( 'auto_update_plugin', '__return_true' );
add_filter( 'allow_major_auto_core_updates', '__return_true' );
add_filter( 'auto_update_theme', '__return_true' );
add_filter( 'auto_update_translation', '__return_true' );
define('DISALLOW_FILE_EDIT', true);
//define('DISALLOW_FILE_MODS', true);
add_filter( 'admin_email_check_interval', '__return_false' );