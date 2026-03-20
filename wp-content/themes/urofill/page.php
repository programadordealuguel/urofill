<?php get_header(); ?>
<?php
			if ( have_posts() ) {
				while ( have_posts() ) {
					the_post();
					if(is_front_page()):
						get_template_part( 'content', 'home' );
					else:
						get_template_part( 'content', 'page' );
					endif;
				}
			} else {
				theme_404_content();
			}
			?>
<?php get_footer();
