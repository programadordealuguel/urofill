<?php get_header(); ?>

<div id="content" class="site-content">
	<main id="main" class="site-main">
		<div class="inner">
			<div class="g md8">
				<div class="form-contato">
					<?php if ( have_posts() ) {while ( have_posts() ) {the_post();get_template_part( 'content', 'page' );}} else {theme_404_content();}?>
					
					<div class="g mdoff2"><div id="contact-form7"><?php echo do_shortcode('[contact-form-7 id="a39b7d0" title="Contato"]'); ?></div></div>
					
				</div>
			</div>
		</div>
	</main>
</div>
<?php
get_footer();
