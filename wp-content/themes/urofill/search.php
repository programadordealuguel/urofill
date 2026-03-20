<?php get_header(); ?>
<div class="inner">
	<div id="content" class="site-content">
		<main id="main" class="site-main">
			<?php
					if ( have_posts() ) {
						echo '<h4 class="box-title pt50">' . sprintf( __( 'Busca por: %s', THEME_NS ), '<span class="search-query-string">' . get_search_query() . '</span>' ) . '</h4>';
						global $posts;
						$post = $posts[ 0 ];
						theme_ob_start();
						$i = 1;
						echo '<div class="g md3 sm3">';
							while (have_posts()) :
								the_post();
								echo '<div class="item-search">';
								get_template_part('content', 'search');
								echo '</div>';
							$i++;endwhile;
						echo '</div>';
							} else {
						echo '<h4 class="box-title pt50">' . sprintf( __( 'No results for: %s', THEME_NS ), '<span class="search-query-string">' . get_search_query() . '</span>' ) . '</h4>';
					}
						if (theme_get_option('theme_bottom_posts_navigation')) {theme_page_navigation();}
					?>
		</main>
	</div>
</div>
<?php get_footer();
