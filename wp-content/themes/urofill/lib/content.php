<?php 

/*=========================================
//
=========================================*/
function change_speech(){
	session_start();
	$languages = array('pt_BR', 'en_US', 'es_ES');
	if(isset($_GET['lang']) AND in_array($_GET['lang'], $languages)){
			$_SESSION['lang'] = $_GET['lang'];
	}
	if(!isset($_SESSION['lang'])){
			$_SESSION['lang'] = "pt_BR";    
	}
	switch_to_locale($_SESSION['lang']);
}
/*=========================================
//		styles and scripts
=========================================*/
function theme_styles() {
  echo "<link rel='stylesheet' id='style-css-" . date('i') . "' href='" . THEME_DIR . "/css/style.css?v=". date('ymdh') ."' media='all' />";

}

function eclass_scripts() {
    wp_enqueue_script('javascript', THEME_DIR . '/js/javascript1.js', array(), date('hm'), true);
}
add_action('wp_enqueue_scripts', 'eclass_scripts');
add_filter('style_loader_tag', 'theme_remove_type_attr', 10, 2);
add_filter('script_loader_tag', 'theme_remove_type_attr', 10, 2);
function theme_remove_type_attr($tag, $handle) {
    return preg_replace("/type=['\"]text\/(javascript|css)['\"]/", '', $tag);
}

/*=========================================
//		
=========================================*/
add_action('wp_footer', 'display_custom_footer_code');
function display_custom_footer_code() {
    $footer_code = get_option('body_code_footer');

    if (!empty($footer_code) && get_option('under_development') !== '1') {
        echo $footer_code;
    }
}
/*=========================================
//		
=========================================*/
add_action('wp_head', 'display_custom_head_code');
function display_custom_head_code() {
    $head_code = get_option('head_code');

    if (!empty($head_code) && get_option('under_development') !== '1') {
        echo $head_code;
    }
}
/*=========================================
//		
=========================================*/	
function bg_id(){
	if(is_front_page()){
	$thumb = get_post_meta(get_the_ID(), 'intro-bg', true);
	$thumbxs = get_post_meta(get_the_ID(), 'intro-bg-xs', true);
	
		$thumb = str_replace('https://', 'https://i2.wp.com/', $thumb);
		
		echo '<link media="(min-width: 768px)" rel="preload" as="image" href="'.$thumb.'?w=1920&ssl=1"><link  media="(max-width: 767px)" rel="preload" as="image" href="'.$thumbxs.'?resize=480,600&ssl=1"><style>@media(min-width:768px){#intro{background-image:url('.$thumb.'?w=1920&ssl=1);}}@media(max-width:767px){#intro{background-image:url('.$thumbxs.'?resize=480,600&ssl=1);}}</style>';
	} 
}
add_action('wp_head','bg_id',5);
/*=========================================
//		
=========================================*/
function get_page_title() {
    $page_titles = [
        'category' => function() {
            echo '<h1 itemprop="headline">' . single_cat_title('', false) . '</h1>';
            echo '<div class="description">' . category_description() . '</div>';
        },
        'tax' => function() {
            echo '<h1 itemprop="headline">' . single_term_title('', false) . '</h1>';
        },
        'tag' => function() {
            echo '<h1 itemprop="headline">' . single_tag_title('', false) . '</h1>';
        },
        'page' => function() {
            echo '<h1 itemprop="headline">' . get_the_title() . '</h1>';
        },
        'single' => function() {
            echo '<h1 itemprop="headline">' . get_the_title() . '</h1>';
        },
        'post_type_archive' => function() {
            echo '<h1 itemprop="headline">' . post_type_archive_title() . '</h1>';
        },
        'search' => function() {
            echo '<h1 itemprop="headline">Pesquisa</h1>';
        },
        '404' => function() {
            echo '<h1 itemprop="headline">Página não encontrada</h1>';
        },
        'home' => function() {
            echo '<h1 itemprop="headline">Blog</h1>';
        },
        'day' => function() {
            echo sprintf(__('Daily Archives: <span>%s</span>', THEME_NS), get_the_date());
        },
        'month' => function() {
            echo sprintf(__('Monthly Archives: <span>%s</span>', THEME_NS), get_the_date('F Y'));
        },
        'year' => function() {
            echo sprintf(__('Yearly Archives: <span>%s</span>', THEME_NS), get_the_date('Y'));
        },
        'author' => function() {
            the_post();
            if (wp_get_attachment_image(get_user_meta(get_the_author_meta('ID'), 'theme_attachment_id', true))) {
                echo wp_get_attachment_image(get_user_meta(get_the_author_meta('ID'), 'theme_attachment_id', true), array('80', '80'), '', array("class" => "avatar"));
            } else {
                echo get_avatar(get_the_author_meta(get_the_ID()));
            }
            echo '<h1 itemprop="headline">' . get_the_author() . '</h1>';
            $desc = get_the_author_meta('description');
            if ($desc) {
                echo '<div class="author-description">' . $desc . '</div>';
            }
            rewind_posts();
        },
        'paged' => function() {
            echo '<h1 itemprop="headline">Blog</h1>';
        }
    ];

    foreach ($page_titles as $condition => $callback) {
        if (call_user_func('is_' . $condition)) {
            call_user_func($callback);
            break;
        }
    }
}


/*=========================================
//		content excerpt
=========================================*/
function theme_get_excerpt($limit = '18') {
	if(has_excerpt()){
		$excerpt = wp_strip_all_tags( get_the_excerpt(), true );
	} else {
		$content = wpautop(strip_shortcodes(get_the_content()));
		preg_match('/<p>(.*?)<\/p>/s', $content, $match);
		$text = strip_tags($match[0]);
		$excerpt = wp_trim_words($text, $limit);
	}
	return $excerpt;
}

/*=========================================
//		Posts navigation
=========================================*/
function theme_page_navigation() {
    global $wp_query;
    $big = 999999999;
    $args = array('base' => str_replace($big, '%#%', esc_url(get_pagenum_link($big))), 'format' => '?page=%#%', 'total' => $wp_query->max_num_pages, 'current' => max(1, get_query_var('paged')), 'show_all' => false, 'end_size' => 3, 'mid_size' => 2, 'prev_next' => True, 'prev_text' => __('&laquo; Previous'), 'next_text' => __('Next &raquo;'), 'type' => 'list',);
    echo '<div class="e-pager">' . paginate_links($args) . '</div> ';
}
/*=========================================
//		
=========================================*/	
function theme_stylize_pagination($pagination) {
    if ($pagination) {
        $pagination = '<div class="theme-pager">' . str_replace(array('current', 'dots'), array('current active', 'dots more'), $pagination) . '</div>';
    }
    return $pagination;
}

/*=========================================
//		url youtube to iframe
=========================================*/	
function get_video($string) {
		return preg_replace(
        "/\s*[a-zA-Z\/\/:\.]*youtu(be.com\/watch\?v=|.be\/)([a-zA-Z0-9\-_]+)([a-zA-Z0-9\/\*\-\_\?\&\;\%\=\.]*)/i",
        "<div class=\"bg video-container playtube\" data-embed=\"$2\"  data-bg=\"https://img.youtube.com/vi/$2/maxresdefault.jpg\"><span class=play></span></div>",$string);
}



/*=========================================
//		post blog content
=========================================*/

function blog_article_markup() {
  ob_start();
  ?>
<article id="post-<?php the_ID(); ?>" class="<?php echo theme_get_post_id(); ?> <?php echo theme_get_post_class(); ?>" role="article" itemscope itemtype="http://schema.org/BlogPosting">
	<header>
		<?php if(has_post_thumbnail()) { ?>
		<div class="thumb-post">
			<figure itemprop="image" itemscope itemtype="https://schema.org/ImageObject">
				<a href="<?php echo esc_url( get_permalink() ); ?>" rel="bookmark" class="block">
					<img width="712" height="450" decoding=async loading=lazy src="<?php echo wp_cdn(get_the_post_thumbnail_url()); ?>?w=900&ssl=1" class="wp-post-image" alt="<?php the_title();?>">
				</a>
				<?php $tumb_data = wp_get_attachment_image_src(get_post_thumbnail_id(), 'full', true); ?>
				<meta itemprop="url" content="<?php echo $tumb_data[0] ?>">
				<meta itemprop='width' content='<?php echo $tumb_data[2] ?>' />
				<meta itemprop='height' content='<?php echo $tumb_data[1] ?>' />
			</figure>
		</div>
		<?php } ?>
		<div class="publisher-img hidden" itemprop="publisher" itemscope itemtype="https://schema.org/Organization">
			<div itemprop="logo" itemscope itemtype="https://schema.org/ImageObject">
				<img src="<?php echo esc_url( get_template_directory_uri() ); ?>/images/fav/android-icon-192x192.png" width="192" height="192" alt="<?php bloginfo('name'); ?>">
				<meta itemprop="url" content="<?php echo esc_url( get_template_directory_uri() ); ?>/images/fav/android-icon-192x192.png">
				<meta itemprop="width" content="192">
				<meta itemprop="height" content="192">
			</div>
			<meta itemprop="name" content="<?php bloginfo('name'); ?>">
		</div>
	</header>
<!-- 	<div itemprop="description">
		<?php //echo theme_get_excerpt();?>
	</div> -->
	<meta itemprop="dateModified" content="<?php echo esc_attr( get_the_modified_date( 'c' ) ); ?>">
	<div id="article-body" class="entry" itemid="post-<?php the_ID(); ?>">
		<section itemprop="articleBody">
			<?php the_content(); ?>
		</section>
	</div>
</article>

<?php
  return ob_get_clean();
}


/* =================================================
		// autor single
		==================================================*/
function author() {
    echo '<div class="author-info" itemscope itemtype="https://schema.org/Person">
			<div class="g grid v-middle c-gap4">
				<div class="md2 sm2 xs4 pt10 pb10">';
    if (wp_get_attachment_image(get_user_meta(get_the_author_meta('ID'), 'theme_attachment_id', true))) {
        echo '<div class="circle bg" data-bg="' . wp_get_attachment_image_url(get_user_meta(get_the_author_meta('ID'), 'theme_attachment_id', true)) . '"></div>';
    } else {
        echo '<div class="circle bg" data-bg="' . THEME_DIR . '/images/no-avatar.jpg"></div>';
    }
    echo '</div>';
    echo '<div class="md10 sm 10">';
    echo 'Publicado por: <a href="' . get_author_posts_url(get_the_author_meta('ID')) . '" rel="author">' . get_the_author_meta( 'display_name', get_the_author_meta('ID')) . '</a>';
    if (get_user_meta(get_the_author_meta('ID'), 'especialidade', true)):
        echo ' - ' . get_user_meta(get_the_author_meta('ID'), 'especialidade', true);
    endif;
    if (get_user_meta(get_the_author_meta('ID'), 'crm', true)):
        echo ' - ' . get_user_meta(get_the_author_meta('ID'), 'crm', true);
    endif;
    $desc = get_the_author_meta('description');
    if ($desc) {
        echo '<div itemprop="description" class="author-bio">' . $desc . '</div>';
    }
    if (get_user_meta(get_the_author_meta('ID'), 'lattes', true)):
        echo '<a href="' . get_user_meta(get_the_author_meta('ID'), 'lattes', true) . '" rel="author" target="_blank"><strong> Lattes</strong></a> &nbsp; &nbsp;';
    endif;
    if (get_user_meta(get_the_author_meta('ID'), 'doctoralia', true)):
        echo '<a href="' . get_user_meta(get_the_author_meta('ID'), 'doctoralia', true) . '" rel="author" target="_blank"><strong> Doctoralia</strong></a> &nbsp; &nbsp;';
    endif;
    if (get_user_meta(get_the_author_meta('ID'), 'linkedIn', true)):
        echo '<a href="' . get_user_meta(get_the_author_meta('ID'), 'linkedIn', true) . '" rel="author" target="_blank"><strong> LinkedIn</strong></a> &nbsp; &nbsp;';
    endif;
    echo '</div>
			</div>
		</div>';
}
/* =================================================
// 	share links
//	fb,twitter,whatsapp,telegram,line,skype,pinterest,email,viber,mailru,weibo,viber,vk,tumblr,linkedin,reddit
==================================================*/
function social($class = '', $icons = 'facebook,instagram,youtube,tiktok,twitter,linkedin') {
    $icons = array_map('trim', explode(",", $icons));
    $output = '<ul class="inline ' . $class . '">';

    foreach ($icons as $icon) {
        $siteOption = get_site_option($icon);
        
        if ($siteOption) {
            $output .= '<li><a href="' . esc_url($siteOption) . '" rel="noopener" aria-label="Ver ' . $icon . '" target="_blank"><span class="icon icon-'.$icon.'"></span></a></li>';
        }
    }

    $output .= '</ul>';

    echo $output;
}

/* =================================================
// share links
==================================================*/
function share($icons = 'facebook,twitter,whatsapp,linkedin') {
    $icons = explode(",", str_replace(' ', '', $icons));
    $output = '';

    foreach ($icons as $icon) {
        $output .= '<button class="social_share" data-url="' . get_permalink() . '" data-type="' . $icon . '" aria-label="Compartilhar no ' . $icon . '"><span class="icon icon-'.$icon.'"></span></button>';
    }

    echo $output;
}

/* =================================================
//  Phone cleaner
==================================================*/
function antispam($str) {
    $str = str_replace('(', '', $str);
    $str = str_replace(')', '', $str);
    $str = str_replace(' ', '', $str);
    $str = str_replace('-', '', $str);
    $return = '';
    for ($i = 0;$i < strlen($str);$i++) {
        $return.= '&#x' . bin2hex(substr($str, $i, 1)) . ';';
    }
    return $return;
}


/*=========================================
//		
=========================================*/
function theme_post_bg_thumbnail_url($class = '') {
    $thumbnail_url = get_the_post_thumbnail_url();

    if (empty($thumbnail_url)) {
        $thumbnail_url = THEME_DIR . '/images/default.jpg';
    }

    echo '<div class="' . esc_attr($class) . ' bg" data-bg="' . esc_url($thumbnail_url) . '"><a href="' . esc_url(get_the_permalink()) . '" class="absolute" aria-label="' . esc_attr(get_the_title()) . '"></a></div>';
}

/*=========================================
//		svg contents
=========================================*/
function svg_contents($path, $class = "") {
    $svg = get_template_directory() . '/images/icons/' . $path . '.svg';
    if (file_exists($svg)) {
        ob_start();
        $content = file_get_contents($svg);
        $content = str_replace('xmlns="https://www.w3.org/2000/svg"', 'class="' . $class . '"', $content);
        ob_end_clean();
        return $content;
    } else {
        return '&#127303;';
    }
}

/*=========================================
//		metadata post
=========================================*/
function theme_get_metadata_icons($icons = '', $class = '') {
global $post;
$icons = explode(",", str_replace(' ', '', $icons));
if (!is_array($icons) || count($icons) == 0) return;
$result = array();
for ($i = 0;$i < count($icons);$i++) {
    $icon = $icons[$i];
    switch ($icon) {
        case 'date':
            $result[] = '<span class="theme-postdateicon">' . sprintf(__('<span class="%1$s hidden">Published</span> %2$s', THEME_NS), 'date', sprintf('<time class="entry-date updated" title="%1$s" itemprop="datePublished" datetime="' . get_the_date('c') . '"> %2$s</time>', esc_attr(get_the_time()), get_the_date())) . '</span>';
        break;
        case 'author':
            $result[] = '<span class="theme-postauthoricon">' . sprintf(__('<span class="%1$s">By</span> %2$s', THEME_NS), 'author', sprintf('<span class="author" itemprop="author" itemscope itemtype="https://schema.org/Person"><a class="url fn n" href="%1$s" rel="author" title="%2$s" itemprop="name">%3$s</a></span>', get_author_posts_url(get_the_author_meta('ID')), sprintf(esc_attr(__('View all posts by %s', THEME_NS)), get_the_author()), get_the_author())) . '</span>';
        break;
        case 'category':
            $categories = get_the_category_list(', ');
            if (theme_strlen($categories) == 0) break;
            $result[] = '<span class="theme-categories">' . sprintf(__('<span class="%1$s"> %2$s', THEME_NS), 'categories', get_the_category_list('&nbsp; ')) . '</span>';
            break;
        case 'tag':
            $tags_list = get_the_tag_list('', ', ');
            if (!$tags_list) break;
            $result[] = '<span class="theme-posttagicon">' . sprintf(__('<span class="%1$s">Tagged</span> %2$s', THEME_NS), 'tags', $tags_list) . '</span>';
            break;
        case 'edit':
            if (!current_user_can('edit_post', $post->ID)) break;
            theme_ob_start();
            edit_post_link(__('Edit', THEME_NS), '');
            $result[] = '<span class="theme-postediticon">' . theme_ob_get_clean() . '</span>';
            break;
        }
    }
    $result = implode(" &nbsp; ", $result);
    //if (!empty($result)) return;
    return "<div class=\"theme-post{$class}icons theme-metadata\">{$result}</div>";
}
function theme_get_post_id() {
    $post_id = theme_get_the_ID();
    if ($post_id != '') {
        $post_id = 'post-' . $post_id;
    }
    return $post_id;
}
function theme_get_the_ID() {
    global $post;
    return $post->ID;
}
function theme_get_post_class() {
    return implode(' ', get_post_class());
}

/* =================================================
		// autor single
==================================================*/
function get_author_profile() {
    $author_id = get_post_field('post_author', get_the_ID());
    $author_data = get_userdata($author_id);

    if ($author_data) {
        
        $author_name = $author_data->display_name;
        $author_description = $author_data->description;
        $author_specialty = get_user_meta($author_id, 'especialidade', true);
        $author_crm = get_user_meta($author_id, 'crm', true);
        $author_lattes = get_user_meta($author_id, 'lattes', true);
        $author_linkedin = get_user_meta($author_id, 'linkedin', true);
        $author_doctoralia = get_user_meta($author_id, 'doctoralia', true);

        $author_profile = '<div class="author-profile g g-author" itemscope itemtype="https://schema.org/Person">';

        if (wp_get_attachment_image(get_user_meta(get_the_author_meta('ID'), 'theme_attachment_id', true))) {
            $author_profile .= '<div class="author-avatar"><div class="circle bg" data-bg="' . wp_get_attachment_image_url(get_user_meta(get_the_author_meta('ID'), 'theme_attachment_id', true)) . '"></div></div>';
        } else {
            $author_profile .= '<div class="author-avatar"><div class="circle bg" data-bg="' . THEME_DIR . '/images/no-avatar.jpg"></div></div>';
        }

        $author_profile .= '<div class="author-info">';
        $author_profile .= '<h3 class="author-name" itemprop="name">' . $author_name . '</h3>';
        $author_profile .= '<p class="author-description">' . $author_description . '</p>';

        if (!empty($author_specialty)) {
            $author_profile .= '<div class="author-specialty" itemprop="jobTitle">Especialidade: ' . $author_specialty . '</div>';
        }

        if (!empty($author_crm)) {
            $author_profile .= '<div class="author-crm">CRM: <span itemprop="identifier">' . $author_crm . '</span></div>';
        }

        if (!empty($author_lattes)) {
            $author_profile .= '<div class="author-lattes">Lattes: <a href="' . $author_lattes . '" itemprop="sameAs">' . $author_lattes . '</a></div>';
        }

        if (!empty($author_linkedin)) {
            $author_profile .= '<div class="author-linkedin">LinkedIn: <a href="' . $author_linkedin . '" itemprop="sameAs">' . $author_linkedin . '</a></div>';
        }

        if (!empty($author_doctoralia)) {
            $author_profile .= '<div class="author-doctoralia">Doctoralia: <a href="' . $author_doctoralia . '" itemprop="sameAs">' . $author_doctoralia . '</a></div>';
        }

        $author_profile .= '</div>'; 
        $author_profile .= '</div>'; 

        return $author_profile;
    }

    return ''; 
}
/* =================================================
//	theme metas
==================================================*/
add_action('wp_head','theme_metas');
function theme_metas() {
if (!is_user_logged_in() ){ ?>
<link rel="preload" href="<?php echo THEME_DIR; ?>/fonts/poppins-v20-latin-regular.woff2" as="font" type="font/woff2" crossorigin="anonymous">
<link rel="preload" href="<?php echo THEME_DIR; ?>/fonts/poppins-v20-latin-600.woff2" as="font" type="font/woff2" crossorigin="anonymous">
<link rel="preload" href="<?php echo THEME_DIR; ?>/fonts/poppins-v20-latin-700.woff2" as="font" type="font/woff2" crossorigin="anonymous">
<?php if(get_site_option('under_development') == 1){ ?>
<meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta http-equiv="Expires" content="0">
<link rel="preload" href="<?php echo THEME_DIR; ?>/css/style.css" as="style">
<?php } ?>
<link rel="preload" href="<?php echo THEME_DIR; ?>/js/javascript1.js" as="script">
<meta property="og:locale" content="pt_BR" />
<meta name='msapplication-TileColor' content='#000'>
<meta name='theme-color' content='#000'>
<link rel='dns-prefetch' href='//i2.wp.com'>
<link href='https://i2.wp.com' rel='preconnect' crossorigin>
<?php 
			echo get_site_option('site_preconnect');
    }
}

/*=========================================
//		head metas
=========================================*/
function add_custom_meta_tags() { 
	if (!defined('WPSEO_VERSION')) { ?>
<meta name="robots" content="index, follow" />
<meta property="og:type" content="article" />
<?php if (has_post_thumbnail()) {$t=wp_get_attachment_image_src( get_post_thumbnail_id(get_the_ID()), 'post'); ?>
<meta property="og:image" itemprop="image" content="<?php echo $t[0]; ?>" />
<meta property="og:image:url" itemprop="image" content="<?php echo $t[0]; ?>" />
<meta name="twitter:image" itemprop="image" content="<?php echo $t[0]; ?>" />
<meta property="og:image:secure_url" content="<?php echo $t[0]; ?>" />
<meta property="og:url" content="<?php the_permalink(); ?>" />
<meta property="og:image:width" content="<?php echo $t[2]; ?>" />
<meta property="og:image:height" content="<?php echo $t[1]; ?>" />
<meta property="og:image:alt" content="<?php the_title();?>" />
<meta name="twitter:card" content="summary_large_image" />
<?php } else { ?>
<meta property="og:image" itemprop="image" content="<?php echo THEME_DIR; ?>/images/default.jpg" />
<meta property="og:image:url" itemprop="image" content="<?php echo THEME_DIR; ?>/images/default.jpg" />
<meta name="twitter:image" itemprop="image" content="<?php echo THEME_DIR; ?>/images/default.jpg" />
<meta property="og:image:secure_url" content="<?php echo THEME_DIR; ?>/images/default.jpg" />
<?php } ?>
<meta property="og:site_name" content="<?php bloginfo('name'); ?>" />
<meta name="twitter:title" content="<?php the_title(); ?> - <?php bloginfo('name'); ?>" />
<meta property="og:title" content="<?php the_title(); ?> - <?php bloginfo('name'); ?>" />
<meta name="format-detection" content="telephone=no">
<?php if (is_front_page()){if (get_post_meta(get_the_ID(), '_yoast_wpseo_metadesc', true)){$d=get_post_meta(get_the_ID(), '_yoast_wpseo_metadesc', true);} else {$d=get_bloginfo('description', 'display');} ?>
<meta name="description" content="<?php echo $d; ?>">
<meta property="og:description" content="<?php echo $d; ?>" />
<meta name="twitter:description" content="<?php echo $d; ?>" />
<?php } else { if (get_post_meta(get_the_ID(), '_yoast_wpseo_metadesc', true)){$d=get_post_meta(get_the_ID(), '_yoast_wpseo_metadesc', true);} else {$d=wp_strip_all_tags(get_the_excerpt());} ?>
<meta name="description" content="<?php echo $d; ?>">
<meta property="og:description" content="<?php echo $d; ?>" />
<meta name="twitter:description" content="<?php echo $d; ?>" />
<?php } if ( is_singular() ) { ?>
<link rel="canonical" href="<?php the_permalink(); ?>" />
<?php }
 }
}
add_action('wp_head', 'add_custom_meta_tags');

/* =================================================
//	Cookie Consent
==================================================*/
function cookieConsent() {
if (!is_user_logged_in() && get_site_option('displaycookies') === '1') {
?>
<div class="cookieConsentContainer shadow hidden" id="cookieConsentContainer">
	<div class="cookieTitle"><?php echo get_site_option('title_cookies'); ?></div>
	<div class="cookieDesc">
		<p><?php echo get_site_option('text_cookies'); ?> <a href="<?php echo get_privacy_policy_url(); ?>" aria-label="<?php _e('More information about our privacy policy', THEME_NS); ?>" target="_blank"><?php _e('Privacy Policy', THEME_NS); ?></a></p>
	</div>
	<div class="cookieButton">
		<span onclick="localStorage.setItem('cookiesprivacy', 'true');document.getElementById('cookieConsentContainer').remove();" aria-label="<?php _e('Close and accept cookies', THEME_NS); ?>" class="btn btn-block btn-sm fw5 fz13 mt10"><?php _e('Yes, I accept cookies', THEME_NS); ?></span>
	</div>
</div>
<?php
    }
}
add_action('wp_footer', 'cookieConsent');

/*=========================================
//		before body
=========================================*/
function before_body() {
    theme_styles();
		$head_code = get_option('body_code');
    if (!empty($head_code) && get_option('under_development') !== '1') {echo $head_code;}
}
/*=========================================
//		cf7 cleaner	
=========================================*/
//[text checkcf7 id:checkcf7 class:hidden "checkcf7"]
add_filter('wpcf7_skip_mail','theme_skip_mail');
add_filter('wp_footer','theme_check_spam');
function theme_skip_mail($f){
    $submission = WPCF7_Submission::get_instance();
    if(isset($_POST['checkcf7'])){
        return true;
    }
}
function theme_check_spam($f){
	echo '<script>for(var wpcf7=document.querySelectorAll("form.wpcf7-form"),checkcf7=document.getElementById("checkcf7"),i=0;i<wpcf7.length;i++)wpcf7[i].addEventListener("click",function(){void 0!==checkcf7&&null!=checkcf7&&checkcf7.remove()},!1);for(i=0;i<wpcf7.length;i++)wpcf7[i].addEventListener("mouseover",function(){void 0!==checkcf7&&null!=checkcf7&&checkcf7.remove()},!1);</script>';
}

/* =================================================
//	CF7 Redirect
==================================================*/
add_action('wp_footer','cf7_redirect_after_send');
function cf7_redirect_after_send() {
	if(is_page('contato')||is_page('agendar')){
		echo "<script>document.querySelector('#contact-form7 form').setAttribute('action', '".esc_url( site_url() )."/obrigado/')</script>";
	}
}
/* =================================================
 //  search args
==================================================*/
function theme_search_archive_args( $query ) {
    if ( $query->is_search() && $query->is_main_query() ) {
        $query->set( 'posts_per_page', 12 );
    }
}
add_action( 'pre_get_posts', 'theme_search_archive_args' );
