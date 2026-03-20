<?php get_header(); ?>
<div id="content" class="site-content">
	<main id="main" class="site-main">
		<div class="inner">
			<?php if ( have_posts() ) {while ( have_posts() ) {the_post(); ?>
			<div class="bg-white" id="up-content">
				<div class="g mdoff2">
					<div class="text-center entry">
						<?php the_content();?>
					</div>
				</div>
			</div>
			
			<?php $terms = get_terms( array('taxonomy' => 'uf','hide_empty' => true,) );$style='path.st5{display: none;}';foreach ( $terms as $term ) {$style .= '.uf-'.$term->slug.' path.st5,';} echo '<style>'.$style.'a.none{display: inherit}</style>'; ?>
			
			<div id="map">
				<?php $site_url = esc_url(site_url());echo str_replace('site_url', $site_url, svg_contents('brasil5','svg')); ?>
			</div>
			
			<?php }} else {theme_404_content();} ?>
		</div>
	</main>
</div>
<?php get_footer();
