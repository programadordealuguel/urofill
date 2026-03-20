<?php get_header(); ?>
<div id="content" class="site-content">
	<main id="main" class="site-main">
		<div class="inner">
			<?php if ( have_posts() ) {while ( have_posts() ) {the_post(); ?>
			<div class="g md8 justify-center">
				<div class="text-center">
					<?php get_template_part( 'content', 'page' );?>
				</div>
			</div>
			<?php }} else {theme_404_content();} ?>
		</div>
	</main>
</div>
<?php get_footer();
