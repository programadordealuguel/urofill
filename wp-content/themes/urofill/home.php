<?php get_header(); ?>
<div class="inner">
	<div id="content" class="site-content">
		<main id="main" class="site-main">
			<div class="g grid c-gap4">
				<div class="blog-itens md8 sm8">
					<?php
					if ( have_posts() ) {
						global $posts;
						$post = $posts[ 0 ];
						theme_ob_start();
						$i = 1;
						echo '<div class="g sm2 md2 c-gap4">';
							while (have_posts()) :
								the_post();
								echo '<div class="item-post mb50">';
								get_template_part('content', get_post_type());
								echo '</div>';
							$i++;endwhile;
							echo '</div>';
							}
						if (theme_get_option('theme_bottom_posts_navigation')) {theme_page_navigation();}
					?>

				</div>
				<div class="md4 sm4 v-top secondary" data-sticky data-margin-top="20" role="complementary" itemtype="https://schema.org/WPSideBar" itemscope="itemscope">
					<?php get_sidebar('secondary'); ?>
				</div>
			</div>

		</main>
	</div>
</div>
<?php get_footer();