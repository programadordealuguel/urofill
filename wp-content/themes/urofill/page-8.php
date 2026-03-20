<?php get_header(); ?>
<div id="content" class="site-content">
	<!--googleoff: index-->


	<main id="main" class="site-main">
		<?php if ( have_posts() ) {while ( have_posts() ) {the_post(); ?>
		<div class="inner">
			<div class="g md8 justify-center">
				<div class="text-center">
					<?php get_template_part( 'content', 'page' );?>
				</div>
			</div>
		</div>
		<?php }} else {theme_404_content();} ?>
	</main>



	<?php if(is_user_logged_in() || isset($_GET['age'])){ ?>

	<div class="inner inner-compararativos text-center mb100">
		<?php $args = array('post_type' => 'comparacao','posts_per_page' => -1,'orderby' => 'date','post_status'=>'publish','order' => 'DESC',);$cp = new WP_Query($args);if($cp->have_posts()):echo '<div class="grid-comparativos">';while($cp->have_posts()) : $cp->the_post(); ?>
		<div class="cp-item">
			<div class="g md2 sm2 xs2" style="grid-column-gap:0">
				<div class="thumb-box pb50 bg-gray bg" data-bg="<?php echo get_post_meta(get_the_ID(), 'img1', true); ?>"></div>
				<div class="thumb-box pb50 bg-dark bg" data-bg="<?php echo get_post_meta(get_the_ID(), 'img2', true); ?>"></div>
			</div>
		</div>
		<?php endwhile; echo '</div>'; endif;wp_reset_postdata(); ?>
	</div>
	<?php get_sidebar('call'); ?>

	<?php } else { ?>

	<div id="alerta" class="">
		<div class="inner">
			<div class="g mdoff2 text-center">
				<?php echo apply_filters( 'the_content', get_post_meta(get_the_ID(), 'texto-alerta', true) );?>
				<div class="mt20"><a href="<?php the_permalink();?>?age=ok" class="btn btn-ok" rel="nofollow">Sim, Prosseguir &gt;</a></div>
				<div class="mt20"><a href="<?php echo esc_url(site_url()); ?>" class="btn btn-back" rel="nofollow">Não, retroceder &lt; </a></div>
			</div>
		</div>
	</div>


	<?php } ?>

	<!--googleon: index-->
</div>
<?php get_footer();
