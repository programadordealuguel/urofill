<?php

define('THEME_NAME', "Urofill");

global $wp_version;

define('WP_VERSION', $wp_version);
//define('THEME_NS', 'Urofill');

define('THEME_DIR', get_template_directory_uri());

add_action('after_setup_theme', 'textdomain_theme_setup');

function textdomain_theme_setup() {

    load_theme_textdomain('THEME_NS', get_template_directory() . '/languages');

}



if (function_exists('mb_internal_encoding')) {

    mb_internal_encoding(get_bloginfo('charset'));

}

if (function_exists('mb_regex_encoding')) {

    mb_regex_encoding(get_bloginfo('charset'));

}



/*=========================================

//		WordPree check Version

=========================================*/

if (WP_VERSION < 6) {

    add_action('admin_notices', 'theme_unsupported_version_notice1');

    add_action('wp_head', 'theme_unsupported_version_notice2');

    function theme_unsupported_version_notice1() {

?>

	<div id='theme-warning' class='error fade'>

		<p><strong><?php _e('Current theme requires WordPress 6.2.5 or higher.', THEME_NS); ?></strong>

			<?php echo sprintf(__('Please <a href="%s">upgrade WordPress</a>', THEME_NS), 'https://wordpress.org/support/article/updating-wordpress/'); ?>

		</p>

	</div>

<?php

    }

    function theme_unsupported_version_notice2() {

			echo '</head><body>'; _e('Current theme requires WordPress 6.2.5 or higher.', THEME_NS);

			echo sprintf(__('Please <a href="%s">upgrade WordPress</a>', THEME_NS), 'https://wordpress.org/support/article/updating-wordpress/');

			echo '</body></html>'; die();

    }

  return;

}

/*=========================================

//		

=========================================*/	

function theme_ob_start() {

    ob_start();

}



function theme_ob_get_clean() {

    return ob_get_clean();

}



function wp_cdn($v){

	return  str_replace('https://', get_site_option('api_cdn'),$v);

}

/*=========================================

//

=========================================*/

function slug_body_class($classes) {

    global $post;

    if (isset($post)) {

        if (get_post_meta(get_the_ID(), 'bodyclass', true)) {

            $classes[] = get_post_meta(get_the_ID(), 'bodyclass', true);;

        }

        $classes[] = $post->post_type . ' ' . $post->post_name;

    }

    return $classes;

}

add_filter('body_class', 'slug_body_class');



locate_template(array('lib/defaults.php'), true);

locate_template(array('lib/misc.php'), true);

locate_template(array('lib/customize.php'), true);

if (is_admin()){

    locate_template(array('lib/metabox.php'), true);

    locate_template(array('lib/fields.php'), true);

    locate_template(array('lib/avatar.php'), true);

    //locate_template(array('lib/wp-fields.php') , true);

} else {

		locate_template(array('lib/wp-navwalker.php'), true);

		locate_template(array('lib/content.php'), true);

}



add_action('wp_head', 'theme_favicon');

add_action('admin_head', 'theme_favicon');

add_action('login_head', 'theme_favicon');



add_action( 'after_setup_theme', 'theme_add_supports' );

function theme_add_supports() {

	remove_filter('pre_oembed_result', 'wp_filter_pre_oembed_result', 10);

	add_theme_support('post-thumbnails');

	add_theme_support('nav-menus');

	add_theme_support('title-tag');

	add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption',));

	register_nav_menus(array(

		'primary-menu' => __('Primary Navigation', THEME_NS),

		'footer-menu' => __('Footer Navigation', THEME_NS),

	));

}



if (is_admin()) {

    locate_template(array('lib/admins.php'), true);

}

add_action('admin_head', 'custom_css_input_postbox');

add_action('login_enqueue_scripts', 'e_login_logo');

function custom_css_input_postbox() {

    echo '<link rel="stylesheet" href="' . THEME_DIR . '/css/admin.css">';

}

function e_login_logo() { ?>

<style>.login h1 a{background:url(<?php echo get_template_directory_uri(); ?>/images/logo.png) 50% 50%/100% auto no-repeat!important;padding-bottom:30px;width:250px!important}.login label{color:#333!important;font-size:14px}.input,.login form input[type=checkbox],.login input[type=text]{background:rgba(255,255,255,.6)!important;box-shadow:0 0 3px inset rgba(0,0,0,.9)!important;border:1px solid #fff;border-radius:4px}.login form{box-shadow:none!important;border:0!important;border-radius:4px}.wp-core-ui .button-primary,body.login{background:#d9e2e8}</style>

<?php

}



function theme_favicon() {

   if (is_file(get_template_directory() . '/images/fav/favicon-16x16.png')): ?>

		<link rel="shortcut icon" href="<?php echo wp_cdn(THEME_DIR.'/images/fav/favicon-16x16.png'); ?>" type="image/x-icon">

		<link rel="icon" href="<?php echo wp_cdn(THEME_DIR.'/images/fav/favicon-16x16.png'); ?>" type="image/x-icon">

		<link rel="icon" type="image/png" sizes="192x192"  href="<?php echo wp_cdn(THEME_DIR.'/images/fav/android-icon-192x192.png'); ?>">

		<link rel="icon" type="image/png" sizes="32x32" href="<?php echo wp_cdn(THEME_DIR.'/images/fav/favicon-32x32.png'); ?>">

		<link rel="icon" type="image/png" sizes="96x96" href="<?php echo wp_cdn(THEME_DIR.'/images/fav/favicon-96x96.png'); ?>">

		<link rel="icon" type="image/png" sizes="16x16" href="<?php echo wp_cdn(THEME_DIR.'/images/fav/favicon-16x16.png'); ?>">

		<meta name="msapplication-TileColor" content="#000">

		<meta name="msapplication-TileImage" content="<?php echo wp_cdn(THEME_DIR.'/images/fav/ms-icon-144x144.png'); ?>">

		<meta name="theme-color" content="#000">

	<?php endif;

}

/*=========================================*/

//

/*=========================================*/

function theme_get_search() {

    theme_ob_start();

    get_search_form();

    return theme_ob_get_clean();

}

function theme_404_content() {

    _e('<h3>Não encontrado</h3>', THEME_NS);

    _e('<p>A página solicitada não foi encontrada.</p>', THEME_NS);

}

/*=========================================*/

// Disable Image Attachment Page

/*=========================================*/

function e_redirect_attachment_page() {

    if (is_attachment()) {

        global $post;

        if ($post && $post->post_parent) {

            wp_redirect(esc_url(get_permalink($post->post_parent)), 301);

            exit;

        } else {

            wp_redirect(esc_url(home_url('/')), 301);

            exit;

        }

    }

}

add_action('template_redirect', 'e_redirect_attachment_page');

/*=========================================

//		prevent empty search

=========================================*/

add_filter('posts_search', 'exclude_empty_search', 10, 2);

function exclude_empty_search($search, $q){

    if (!is_admin() && $q->is_search() && $q->is_main_query() && empty($q->query_vars['s'])) {

        $search .= " AND 0=1 ";

    }



    return $search;

}

/*=========================================

//		order tax

=========================================*/



add_action( 'pre_get_posts', 'uf_taxonomy_archive_display' );

function uf_taxonomy_archive_display ( $query ) {

    if (($query->is_main_query()) && (is_tax('uf'))){

    $query->set( 'posts_per_page', -1 );

    $query->set( 'orderby', 'title' );

    $query->set( 'order', 'ASC' );

	}

}



function ordenar_posts_por_data_modificacao( $query ) {

    if ( $query->is_home() ||  $query->is_archive() && $query->is_main_query() ) {

        $query->set('orderby', 'modified');

        $query->set('order', 'DESC');

    }

}



add_action( 'pre_get_posts', 'ordenar_posts_por_data_modificacao');


//Contact form autoresponder condicional
add_action('wpcf7_mail_sent', 'captura_campos_contact_form');

function captura_campos_contact_form($contact_form) {
    // Obtém os dados do formulário
    $submission = WPCF7_Submission::get_instance();

    if ($submission) {
        $data = $submission->get_posted_data();
        $seus_nomes = isset($data['sou']) ? $data['sou'] : [];
        $nomes_string = implode(', ', $seus_nomes);
        $headers = array(
            'Content-Type: text/html; charset=UTF-8',
            'From: UroFill® Brasil <contato@urofill.com.br>', 
        );
        
        if ( isset( $nomes_string ) ) {
            switch ( $nomes_string ) {
                case 'Paciente':
                    $subject = 'Mensagem de UroFill® para você '.$data['nome'];
                    $msg = "<p>Oi ".$data['nome'].",</p>";
                    $msg .= "<p>Obrigado por entrar em contato e pelo seu interesse em UroFill®.</p>";
                    $msg .= "<p>UroFill® é uma técnica inovadora e exclusiva de <b>engrossamento peniano</b>, desenvolvida pelo renomado urologista americano Dr. Paul Perito, <b>um dos maiores especialistas em saúde sexual masculina no mundo</b>. Patenteada em mais de 30 países, essa técnica revolucionária utiliza ácido hialurônico, uma substância naturalmente presente no corpo humano, para oferecer resultados seguros e eficazes.</p>";
                    $msg .= "<p>A aplicação é <b>realizada exclusivamente por urologistas certificados na técnica</b>, e segue um protocolo rigoroso, desenvolvido ao longo de mais de 10 anos de prática e pesquisa.</p>";
                    $msg .= "<p>UroFill® é amplamente reconhecida por proporcionar altos índices de satisfação entre os pacientes, <b>sendo a melhor opção para homens que desejam melhorar sua confiança, autoestima e satisfação sexual</b>.</p>";
                    $msg .= "<p>➡️ Para mais informações sobre a técnica, acesse: <a href='https://urofill.com.br/a-tecnica/' target='_blank'>A técnica.</a></p>";
                    $msg .= "<p>➡️ Saiba se UroFill® está disponível em sua cidade: <a href='https://urofill.com.br/encontre-um-especialista/' target='_blank'>Encontre um especialista.</a></p>";
                    $msg .= "<p>➡️ Consulte os custos do procedimento: <a href='https://urofill.com.br/quanto-custa-uma-harmonizacao-peniana/' target='_blank'>Quanto custa?</a></p>";
                    $msg .= "<p>➡️ Esclareça suas dúvidas: <a href='https://urofill.com.br/duvidas-frequentes/' target='_blank'>Dúvidas frequentes.</a></p>";
                    $msg .= "<p>Aproveite e siga-nos no Instagram <a href='https://instagram.com/urofillbr' target='_blank'>@urofillbr</a> para novidades, dicas e informações úteis.</p>";
                    $msg .= "<p>Esperamos tê-lo ajudado na sua jornada para melhorar sua confiança, autoestima e satisfação sexual.</p>";
                    $msg .= "<p>Um abraço,</p>";
                    $msg .= "<p>UroFill® Brasil</p>";
                    break;
                case 'Médico':
                    $subject = 'Você quer se tornar um Urologista Certificado UroFill®, Dr. '.$data['nome'].'?';
                    $msg = "<p>Olá Dr. ".$data['nome'].",</p>";
                    $msg .= "<p>Agradecemos pela sua mensagem e pelo interesse na técnica UroFill®.</p>";
                    $msg .= "<p>UroFill® é uma técnica inovadora e exclusiva para <b>engrossamento peniano</b>, criada pelo renomado urologista americano Dr. Paul Perito, <b>um dos maiores especialistas em saúde sexual masculina no mundo</b>. Patenteada em mais de 30 países, essa técnica tem se destacado globalmente pela sua <b>eficácia e segurança</b>.</p>";
                    $msg .= "<p>O procedimento de engrossamento peniano com UroFill® utiliza ácido hialurônico de alta qualidade, <b>aplicado somente por urologistas certificados na técnica</b>, que seguem um protocolo rigoroso desenvolvido ao longo de mais de 10 anos de prática e pesquisa.</p>";
                    $msg .= "<p>Com uma alta taxa de satisfação entre os pacientes, <b>UroFill® se destaca como a melhor escolha</b> para homens que desejam melhorar sua confiança, autoestima e satisfação sexual através do engrossamento peniano.</p>";
                    $msg .= "<p>Quer saber mais sobre a <b>Certificação Internacional UroFill®</b>, incluindo detalhes sobre formato, próximas turmas e valores? <a href='https://materiais.urofill.com.br/urofill-fila-de-espera' target='_blank'>Acesse aqui.</a></p>";
                    $msg .= "<p>Siga-nos também no Instagram <a href='https://instagram.com/urofillbr' target='_blank'>@urofillbr</a> para novidades e informações úteis.</p>";
                    $msg .= "<p>Um abraço,</p>";
                    $msg .= "<p>UroFill® Brasil</p>";
                    break;
                default:
                    header("Location: https://urofill.com.br/obrigado");
                    exit();
            }
        }
        $to = $data['email'];
        $message =  $msg;
        wp_mail($to, $subject, $message, $headers);
    }
}


