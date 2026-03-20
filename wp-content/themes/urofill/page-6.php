<?php get_header(); ?>
<div id="content" class="site-content">
	<main id="main" class="site-main">
		<?php if ( have_posts() ) {while ( have_posts() ) {the_post(); ?>
		<div class="inner pt80 pb60">
			<div class="g md2 sm2 v-middle c-gap3">
				<div class="entry"><div class="hsm hmd pt40"></div><?php the_content();?>
				</div>
				<div class="bg thumb-box invert-xs inspectx" data-delay=".6" data-bg="<?php the_post_thumbnail_url(); ?>"></div>
				
			</div>
		</div>
		<?php }} else {theme_404_content();} ?>
		<?php get_sidebar('call'); ?>

		<div class="inner mt80 pb20">
			<div class="g md2 sm2 v-middle c-gap3">
				<div class="bg thumb-box inspectx" data-delay=".3" data-bg="<?php echo get_post_meta(get_the_ID(), 'img2', true); ?>"></div><div class="hmd hxm pt40"></div>
				<div class="entry inspectx" data-delay=".6"><?php echo apply_filters( 'the_content', get_post_meta(get_the_ID(), 'content2', true) );?>
				</div>
			</div>
		</div>
		<div class="inner boxes-green mb40">
			<div id="boxes" class="g md3 sm3 c-gap3 r-gap3 mt40"><?php $counter = range(1, 3);foreach($counter as $v){if (get_post_meta(get_the_ID(), 'box'.$v, true)){echo '<div class="bg-white p25">'.wpautop(get_post_meta(get_the_ID(), 'box'.$v, true)).'</div>';}}?></div>
		</div>
	</main>
</div>
<?php get_footer();
