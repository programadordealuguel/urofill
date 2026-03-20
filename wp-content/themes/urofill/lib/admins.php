<?php 
add_filter( 'disable_captions', '__return_true' );

/*=========================================
//		image send editor
=========================================*/
add_filter('image_send_to_editor', 'addDecodingAsync');
function addDecodingAsync($html) {

	$str = ['class="','<img '];
	$rplc =['data-class="','<img decoding="async" loading=lazy '];
	
  return str_replace($str,$rplc,$html);
}
/*=========================================
//		
=========================================*/
function theme_metabox_after_title_meta_boxes() {
		global $post, $wp_meta_boxes;
		do_meta_boxes( get_current_screen(), 'exbt_after_title', $post );
}
add_action( 'edit_form_after_title', 'theme_metabox_after_title_meta_boxes', 99 );
/*==================================*/
//		columns view
/*==================================*/
add_filter('manage_edit-post_columns', 'views_extra_post_columns' );
add_filter('manage_edit-page_columns', 'views_extra_post_columns' );
add_filter('manage_edit-especialidades_columns', 'views_extra_post_columns' );

add_action( 'manage_post_posts_custom_column', 'views_post_column_content', 10, 2 );
add_action( 'manage_page_posts_custom_column', 'views_post_column_content', 10, 2 );
add_action( 'manage_especialidades_posts_custom_column', 'views_post_column_content', 10, 2 );

add_filter( 'manage_edit-post_sortable_columns', 'views_sortable_post_column' );
add_filter( 'manage_edit-page_sortable_columns', 'views_sortable_post_column' );
add_filter( 'manage_edit-especialidades_sortable_columns', 'views_sortable_post_column' );

function views_extra_post_columns($columns) {
    $columns['views'] =__('Views','THEME_NS');
    return $columns;
}

function views_post_column_content( $column_name, $post_id ) {
    if ( 'views' != $column_name )
    return;
	echo get_post_meta(get_the_ID(), 'views', true);
}
function views_sortable_post_column( $columns ) {
    $columns['views'] = 'slice';
 
    unset($columns['date']);
 
    return $columns;
}
/*==================================*/
//		views filter
/*==================================*/
add_action( 'pre_get_posts', 'views_slice_orderby' );
function views_slice_orderby( $query ) {
    if( ! is_admin() )
        return;
 
    $orderby = $query->get( 'orderby');
 
    if( 'slice' == $orderby ) {
        $query->set('meta_key','views');
        $query->set('orderby','meta_value_num');
    }
}

/* ADMIN COLUMNS IMAGE ================================================*/
add_filter('manage_posts_columns', 'tcb_add_post_thumbnail_column', 5);
add_filter('manage_pages_columns', 'tcb_add_post_thumbnail_column', 5);

// Add the column
function tcb_add_post_thumbnail_column($cols){
  $cols['tcb_post_thumb'] = __('Imagem');
  return $cols;
}
add_action('manage_posts_custom_column', 'tcb_display_post_thumbnail_column', 5, 2);
add_action('manage_pages_custom_column', 'tcb_display_post_thumbnail_column', 5, 2);

function tcb_display_post_thumbnail_column($col, $id){
  switch($col){
    case 'tcb_post_thumb':
      if( function_exists('the_post_thumbnail') )
        echo the_post_thumbnail( array(50,50) );
      else
        echo 'Not supported in theme';
      break;
  }
}
/* == Remove itens admin bar ===========================================================*/
function alterar_admin_bar( $admin_bar ) {
 
    $admin_bar->remove_menu( 'wp-logo' );
    $admin_bar->remove_menu( 'updates' );
    $admin_bar->remove_menu( 'search' );
    $admin_bar->remove_menu( 'comments' );
 
    return $admin_bar;
 
}
add_action( 'admin_bar_menu', 'alterar_admin_bar', 99 );

/*=========================================
//		Remove intermediate images
=========================================*/

add_filter( 'intermediate_image_sizes_advanced', 'wpse_240765_image_sizes' );
function wpse_240765_image_sizes( $sizes ){
    $sizes = array();
    return $sizes;
}

/* == remove dashboard widgets ===========================================================*/

function remove_dashboard_meta() {
        remove_meta_box( 'dashboard_incoming_links', 'dashboard', 'normal' );
        remove_meta_box( 'dashboard_plugins', 'dashboard', 'normal' );
        remove_meta_box( 'dashboard_secondary', 'dashboard', 'normal' );
        remove_meta_box( 'dashboard_quick_press', 'dashboard', 'side' );
        remove_meta_box( 'dashboard_right_now', 'dashboard', 'normal' );
        remove_meta_box( 'dashboard_activity', 'dashboard', 'normal');//since 3.8
        remove_meta_box( 'woocommerce_dashboard_status', 'dashboard', 'normal');
        remove_meta_box( 'woocommerce_dashboard_recent_reviews', 'dashboard', 'normal');
        //remove_meta_box( 'dashboard_primary', 'dashboard', 'side' );
        //remove_meta_box( 'dashboard_recent_drafts', 'dashboard', 'side' );
        //remove_meta_box( 'dashboard_recent_comments', 'dashboard', 'normal' );
}
add_action( 'admin_init', 'remove_dashboard_meta' );

$current_user = wp_get_current_user();
if ( theme_get_meta_option( $id, 'theme_name_default' ) == $current_user->user_login ) {
/* =================================================
 //  
==================================================*/
class PMG_Default_Author{const SETTING = 'theme_default_author';const SECTION = 'default';const PAGE = 'writing';public static function init(){add_action('admin_init',array(get_class(), 'settings'));add_filter('wp_insert_post_data',array(get_class(), 'change_author'));}public static function settings(){register_setting(self::PAGE,self::SETTING,array(get_class(), 'clean_cb'));add_settings_field('theme-default-author',__('Default Author', 'default-author'),array(get_class(), 'field_cb'),self::PAGE,self::SECTION);}public static function clean_cb($in){return absint($in);}public static function field_cb(){$users = get_users(array('orderby'=> 'nicename'));printf('<select id="%1$ss" name="%1$s">', esc_attr(self::SETTING));foreach($users as $u){printf('<option value="%s" %s>%s</option>',absint($u->ID),selected(absint($u->ID), self::opt(), false),esc_html($u->display_name));}echo '</select>';}public static function change_author($arr){if(!($aid = self::opt())){return $arr;}$arr['post_author'] = $aid;return $arr;}protected static function opt(){return get_option(self::SETTING, 0);}} PMG_Default_Author::init();
} else {
	
	add_action( 'admin_menu', 'remove_menus' );
	add_action( 'admin_head', 'custom_css_postbox' );
	add_filter( 'views_plugins', 'mu_remove_mu_plugins' );
	add_filter( 'show_advanced_plugins', 'mu_hide_advanced_plugins', 10, 2 );
	
	function mu_remove_mu_plugins( $views ) {
		if ( isset( $views[ 'mustuse' ] ) )
			unset( $views[ 'mustuse' ] );
		return $views;
	}

	function mu_hide_advanced_plugins( $default, $type ) {
		if ( $type == 'mustuse' ) return false;
		return $default;
	}
	function remove_menus() {
		remove_menu_page( 'themes.php', '__return_false' );
		remove_menu_page( 'plugins.php', '__return_false' );
		//remove_submenu_page( 'edit.php?post_type=portfolio', 'edit-tags.php?taxonomy=featured&amp;post_type=portfolio' );
	}

	function custom_css_postbox() {
		echo '<style>ul.wp-submenu a[href="options-general.php?page=github-updater"]{display:none!important}</style>';
	}
}
/* == Dashboard full widget ===================================================================*/
//$user = wp_get_current_user();
//if ( in_array( 'administrator', (array) $user->roles ) ) {}
add_action( 'admin_footer', 'rv_custom_dashboard_widget' );
function rv_custom_dashboard_widget() {
	if ( get_current_screen()->base !== 'dashboard' ) {
		return;
	}
?><div id="theme-welcome">
	<div id="theme-welcome-panel">
		<div class="welcome-panel-content">
			<h2>Olá usuário!</h2>
			<p class="about-description mt0">Nós montamos alguns links para você começar:</p>
			<div class="row v-table-md v-table-sm">
				<div class="colmd4 colsm4 colxs12 v-top">
					<h3>Conteúdos</h3>
					<div class="collg11 colmd11" style="margin-bottom: 10px">
						<div class="pt10 row v-table-md v-table-sm">
							<a class="btn colmd6 colsm6 colxs12" href="<?php echo home_url(); ?>/wp-admin/edit.php">Publicações</a>
							<a class="btn colmd6 colsm6 colxs12" href="<?php echo home_url(); ?>/wp-admin/edit.php?post_type=page">Paginas</a>
						</div>
					</div>
					<div class="collg11 colmd11">
						<?php $args = array('_builtin' => false );$post_types = get_post_types( $args, 'objects' );
						unset( $post_types['wpcf7_contact_form'] );
						//unset( $post_types['slide'] );
						$i=1;echo '<div class="row v-table-md v-table-sm">';
						foreach ( $post_types  as $post_type ) {
							 echo '<div class="btn bg-gray colmd4 colsm4 colxs12"><a href="'.home_url().'/wp-admin/edit.php?post_type='.$post_type->rewrite['slug'].'" class="dashicons-before '.$post_type->menu_icon.'"><span class="pl5 v-bottom">' . $post_type->labels->name . "</span></a></div>";
							if($i % 3 == 0) {echo '</div><div class="row v-table-md v-table-sm pt5">';}$i++;
						}
						echo '</div><style>.btn.bg-gray .dashicons-before:before,.btn.bg-gray .dashicons-images-alt2:before {vertical-align: middle;}</style>';
					?>
					</div>
				</div>
				<div class="colmd4 colsm4 colxs12 v-top">
					<h3>Informações do site</h3>
					<div class="row">
						<div class="colmd12 colsm12 colxs12 pt10"><a class="btn button button-hero colmd8 mb0" href="<?php echo home_url(); ?>/wp-admin/customize.php">Dados do site</a></div>
					</div>
					<p style="font-size: 12px;">Dados como telefone, e-mail, endereço, links das redes sociais. <br>Codígos de rastreamento e Google Analytics</p>
					<ul style="padding-bottom: 15px; display: none">
						<li><a href="<?php echo home_url(); ?>/wp-admin/edit.php?post_type=slide" class="wp-menu-image dashicons-before dashicons-images-alt2"> Editar slides da home</a></li>
						<li><a href="<?php echo home_url(); ?>/wp-admin/admin.php?page=wpcf7db" class="welcome-icon"><span class="dashicons dashicons-email-alt"></span> Ver mensagens de e-mail</a></li>
						<li><a href="<?php echo home_url(); ?>/wp-admin/post-new.php" class="welcome-icon welcome-write-blog">Editar notícias</a></li>
					</ul>
				</div>
				<div class="colmd4 colsm4 colxs12 v-top">
					<h3>Mais ações</h3>
					<ul>
						<li>
							<div><a href="<?php echo home_url(); ?>/wp-admin/profile.php"><span class="dashicons dashicons-admin-users"></span> Meu Perfil</a></div>
						</li>
						<li><a href="<?php echo home_url(); ?>/wp-admin/users.php" class=""><span class="dashicons dashicons-id"></span> Usuários</a></li>
						<li><a href="<?php echo home_url(); ?>/" rel="noopener" target="_blank"><span class="dashicons dashicons-admin-home"></span> Ver o site →</a></li>
					</ul>
				</div>
			</div>
		</div>
	</div>
</div>

<style>.welcome-panel h3 {margin: 0 0 5px;border-bottom: 1px solid #dbdada;padding-bottom: 3px;}#theme-welcome {display: none;}</style>
<script>
	var welcome = document.getElementById('theme-welcome').innerHTML;
	document.getElementById('welcome-panel').innerHTML = welcome;
	document.getElementById('welcome-panel').classList.remove('hidden');
	document.getElementById('theme-welcome').remove();

</script>

<?php }



/* =================================================
 //  
==================================================*/
add_action( 'admin_bar_menu', 'theme_custom_admin_bar_link', 100 );
function theme_custom_admin_bar_link( $admin_bar ) {
    $admin_bar->add_menu( array(
    'id'    => 'limpar-cache',
		'title' => '<span class="ab-icon dashicons-trash"></span><span class="ab-label">'.__( 'Limpar cache', 'THEME_NS' ).'</span>',
    'href'  => '#?hpc_purge_all=true',
    'meta'  => array(
             'title' => __('Limpar cache'),
    ),
    ));
}
/*=========================================
//		Cleaner cache static 
=========================================*/	
 function rrmdir($dir) {
   if (is_dir($dir)) {
     $objects = scandir($dir);
     foreach ($objects as $object) { 
       if ($object != "." && $object != "..") { 
         if (is_dir($dir. DIRECTORY_SEPARATOR .$object) && !is_link($dir."/".$object))
           rrmdir($dir. DIRECTORY_SEPARATOR .$object);
         else
           unlink($dir. DIRECTORY_SEPARATOR .$object); 
       } 
     }
     rmdir($dir); 
   } else {
		 echo '<div id="rrmdir-message" class="updated error"><p>'. __( 'O diretório', 'THEME_NS' ).' '.$dir.' '.__( 'não foi encontrado', 'THEME_NS' ).'</p></div>';
	 }
 }
/*=========================================
//		Update transient CSS
=========================================*/	
function remove_bom_from_content($content) {
    // Verifica se o conteúdo começa com o BOM
    if (strpos($content, "\xEF\xBB\xBF") === 0) {
        // Remove o BOM do conteúdo
        $content = substr($content, 3);
    }
    return $content;
}

function update_site_css() {
    $file_path = get_template_directory() . '/css/style.css';

    if (file_exists($file_path)) {
        $css_content = file_get_contents($file_path);
        $css_content = remove_bom_from_content($css_content);
			
				$css = '/* Last Update CSS '.date('d/m/Y h:m:s').' */' . str_replace('../', get_template_directory_uri().'/', $css_content);

        $transient_name = 'site_css';
        set_transient($transient_name, $css, 0); // 86400 segundos = 24 horas
    }
}

function extract_domain_from_string() {
		$string = get_option('head_code').get_option('body_code').get_option('body_code_footer');
    $domains = array();
    $pattern = '/https?:\/\/([^\/\s]+)/i';
    preg_match_all($pattern, $string, $matches);
		//print_r($matches[1]);

	
$domains = array_unique($matches[1]);
$prefetch='';
foreach($domains as $domain){
	//echo $domain.'<br>';
	$prefetch .= '<link rel="dns-prefetch" href="//'.$domain.'"><link href="https://'.$domain.'" rel="preconnect" crossorigin>';
}
	update_site_option('site_preconnect', $prefetch);
}

add_action( 'wp_ajax_purge_css_cache', 'purge_css_cache' );
add_action( 'wp_ajax_nopriv_purge_css_cache', 'purge_css_cache' );
function purge_css_cache() { 
		update_site_css();
		extract_domain_from_string();
		rrmdir(str_replace('wp-admin/admin-ajax.php','wp-content/cache', $_SERVER['SCRIPT_FILENAME']));
		echo '<div id="rrmdir-message" class="updated"><p>'. __( 'Cache atualizado', 'THEME_NS' ).'</p></div>';
	die();
 }

/*=========================================
//		Script ajax cache
=========================================*/	
add_filter('admin_footer_text', 'add_script_footer_cache_cleaner');
function add_script_footer_cache_cleaner(){ ?>
<script>
	const admin_url = "<?php echo admin_url('admin-ajax.php'); ?>";
	document.querySelectorAll("#wp-admin-bar-limpar-cache a, #customize-save-button-wrapper #save").forEach(item => {
		item.addEventListener('click', event => {
			event.preventDefault();
			var xhttp = new XMLHttpRequest();
			xhttp.open("GET", admin_url + "?action=purge_css_cache", false);
			xhttp.send();
			document.getElementById("wpbody").insertAdjacentHTML("beforeBegin", "<div id=cache-message>" + xhttp.responseText + "</div>");
			setTimeout(function() {
				document.getElementById('cache-message').remove();
			}, 15000);
		})
	});

</script>
<style>
	#cache-message {
		position: fixed;
		right: 2px;
		top: 63px;
		z-index: 4;
		min-width: 328px;
	}

</style>
<?php 
}


/*==================================*/
//		admin count words 
/*==================================*/
function post_word_count($post_id){
    $content = get_post_field('post_content', $post_id);
    $word_count = str_word_count(strip_tags(strip_shortcodes($content)));
    return $word_count;
}
add_filter('manage_posts_columns', 'wordcount_column');

function wordcount_column($columns)
{
    $columns['wordcount'] = 'Palavras';
    return $columns;
}
add_action('manage_posts_custom_column', 'show_wordcount');

function show_wordcount($name){
    global $post;
    switch ($name) {
        case 'wordcount':
            $wordcount = post_word_count($post->ID);
						if($wordcount < 300){ $notice = 'error';}
						elseif($wordcount < 600){ $notice = 'warning';}
						elseif($wordcount < 1000){ $notice = 'info';}
						else{ $notice = 'success';}
            echo '<span class="notice notice-'.$notice.'">'.$wordcount.'</span>';
    }
}
/* =================================================
 //  remove h1 from heading
==================================================*/
function remove_h1_from_heading($args) {
$args['block_formats'] = 'Paragraph=p;Heading 2=h2;Heading 3=h3;Heading 4=h4;Heading 5=h5;Heading 6=h6;Pre=pre';
return $args;
}
add_filter('tiny_mce_before_init', 'remove_h1_from_heading' );
/* =================================================
 //  delete revision
==================================================*/
add_action( 'admin_init', 'add_delete_revision_actions' );
function add_delete_revision_actions () {
    $post_types = get_post_types( array( 'exclude_from_search' => false ) );
    foreach ($post_types as $post_type) {
        if ( post_type_supports( $post_type, 'revisions' )) {
            add_action("publish_$post_type", 'delete_revisions_on_publish', 10, 1);
        }
    }
}
function delete_revisions_on_publish ($post_id) {
    $revisions = wp_get_post_revisions($post_id);
    foreach ($revisions as $revision) {
        $delete = wp_delete_post_revision($revision->ID);
    }
}
/* =================================================
 //  
==================================================*/
add_filter( 'admin_body_class', 'display_admin_body_class' );
function display_admin_body_class( $classes )
{
	if(isset($_GET['post'])) {
	$post_id = $_GET['post'] ? $_GET['post'] : $_POST['post_ID'];
    $screen = get_current_screen();
    if ( 'post' == $screen->base ){
			$postid = get_the_ID();
			if($postid >= 0){
				$post = get_post($postid); 
				$slug = $post->post_name;
        $classes .= ' ' . $screen->post_type . $postid . ' ' . $slug;
    		return $classes;
			}
		}
	}
}

/*==================================*/
//		
/*==================================*/
function fortuna_child_add_editor_styles() {
    add_editor_style( get_template_directory_uri().'/css/admin/admin-editor.css' );
}
add_action( 'after_setup_theme', 'fortuna_child_add_editor_styles' );
/*=========================================
//	disable auto save
=========================================*/	
add_action( 'admin_init', 'disable_autosave' );
function disable_autosave() {
wp_deregister_script( 'autosave' );
}

/*=========================================
//	disable save title empty
=========================================*/
add_action('wp_ajax_check-posts-by-title', function(){
    $title = isset( $_REQUEST['title'] ) ? esc_attr( $_REQUEST['title'] ) : null;
    if ( !$title ) {
        return wp_send_json(array(
        'enable_btn' => false,
        'message' => 'No title specified!'
    ));
    }
    $post = get_page_by_title($title, OBJECT, 'post');
        if ( isset($post->ID) && 'publish' === $post->post_status ) {
        return wp_send_json(array(
        'enable_btn' => false
    ));
    }
    return wp_send_json(array(
        'enable_btn' => true
    ));
    wp_die();
});

add_action('admin_footer', function() {
    global $pagenow;
    if ( !$pagenow || !in_array($pagenow, array( 'post-new.php' )) )
    return;
?>
<script>jQuery(document).ready(function($) {$(document).on("change", "#titlediv #title", function(e) {var i = $(this),f = i.closest('form'),t = i.val(),b = $('input[name="publish"]', f).first();if (self.xhr) {self.xhr.abort();} else {var xhr;}if (!b.length) return;b.attr('disabled', 'disabled');if ($.trim(t)) {self.xhr = $.ajax({type: 'post',url: 'admin-ajax.php',data: {action: 'check-posts-by-title',title: t},success: function(res) {if (res && res.enable_btn) {b.removeAttr('disabled');} else {if (res.message) {alert(res.message);}}},error: function() {i.trigger('change');}});}});$('#titlediv #title').trigger('change');});

</script>
<?php
});

/*=========================================
//		
=========================================*/


add_filter('admin_footer_text', 'bl_admin_footer');
function bl_admin_footer() {
  echo 'Copyright © '.date("Y").' | Feito por <a href="https://elton.disner.com.br" class="text-white" rel="noopener" target="_blank">eClass</a>';
	echo '<style>.welcome-panel::before{display:none}.welcome-panel-column {display: block;}.welcome-panel h2 {color: #000;font-size: 26px;}.welcome-panel-content{min-height: 50px;}.welcome-panel .welcome-panel-column-container {padding: 0;}</style>';
}
/*=========================================
//		Change Admin Login URL 
=========================================*/	
add_filter( 'login_url', 'custom_login_url', PHP_INT_MAX );
function custom_login_url( $login_url ) {
	if(is_admin()){
		$login_url = site_url( 'wp-elogin.php', 'login' );	
			return $login_url;
	}
}

function theme_override_MCE_options($init){
  $custom_colors = '
				"37B34A", "primary",
				"1B8150", "verde",
				"00504D", "verdeescuro",
				"58595B", "dark",
				"2D2D2D", "black",
				"F5F5F5", "cinza",
    ';
  $init['textcolor_map'] = '[' . $custom_colors . ']';
  $init['textcolor_rows'] = 1;

  return $init;
}
add_filter('tiny_mce_before_init', 'theme_override_MCE_options');