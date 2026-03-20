<?php get_header(); ?>
<div id="content" class="site-content">
	<main id="main" class="site-main">
		<div class="inner pb80">
			<?php if ( have_posts() ) {while ( have_posts() ) {the_post(); ?>
			<div class="g md8 justify-center">
				<div class="text-center entry">
					<?php the_content();?>
				</div>
			</div>
			<?php }} else {theme_404_content();} ?>
			<?php $args = array('post_type' => 'depoimento','posts_per_page' => -1,'orderby' => 'date','post_status'=>'publish','order' => 'DESC',);$dp = new WP_Query($args);if($dp->have_posts()): echo '<div class="g md3 sm2 c-gap3 r-gap4">';while($dp->have_posts()) : $dp->the_post(); ?>
			<div class="item-dp shadow p20 text-center pt0 inspect" data-delay=".3">
				<div class="icon-dp"></div>
				<div class="fz18 fw6 mb40"><?php the_title();?></div>
				<div class="dp-content pb20"><?php the_content();?></div>
			</div>
			<?php endwhile;echo '</div>'; /*else: echo "Nada encontrado.";*/ endif;wp_reset_postdata(); ?>
		</div>

		<?php get_sidebar('call'); ?>

		<section id="more-results" class="pt40 pb60">
			<div class="inner">
				<div class="g mdoff2 text-center mt40">
					<div class="fz24"><?php echo apply_filters( 'the_content', get_post_meta(get_the_ID(), 'texto-resultados', true) );?>
						<div class="pt20"><a href="<?php the_permalink(8);?>" class="btn">Acesse a página com imagens de Antes e Depois (18+)</a></div>
					</div>
				</div>
			</div>
		</section>

	</main>
</div>
<?php get_footer();
