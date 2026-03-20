<?php get_header(); ?>
<div class="inner">
	<div class="list-posts v-top">
		<div id="content" class="site-content">
			<main id="main" class="site-main">
				<?php if ( have_posts() ) {while ( have_posts() ) {the_post();echo '<div class="g grid mdoff2">'.blog_article_markup().'</div>';}} else {theme_404_content();} ?>

				<div class="g grid mdoff2">
					<div class="post-infos">
						<div class="g grid mt50 mb50">
							<div class="md9"><?php author(); ?></div>
						</div>

						<div class="g grid v-middle mb50">
							<div class="md6 sm6 xs6"><a href="<?php the_permalink(9);?>" aria-label="Voltar para o blog" class="btn">Voltar</a></div>
							<div class="md6 sm6 xs6 text-right"><span class="fw6 pr10 v-middle">Compartilhar:</span><?php share(); ?></div>
						</div>
					</div>
				</div>

			</main>
		</div>
	</div>
</div>

<section id="blog" class="pt80 pb80 bg-gray">
	<div class="inner">
	<div class="text-center mb40"><h2 class="mb10">Veja também</h2><div class="fz20">Fique por dentro de conteúdos exclusivos.</div></div>
		<?php $args = array('post_type' => 'post','posts_per_page' => 3,'orderby' => 'date','post_status'=>'publish','order' => 'DESC',);$blg = new WP_Query($args);if($blg->have_posts()):echo '<div class="g md3 sm3 c-gap3 r-gap3">'; while($blg->have_posts()) : $blg->the_post(); get_template_part('content', 'post'); endwhile;echo '</div>'; endif;wp_reset_postdata(); ?>
	</div>
</section>
<?php get_footer();
