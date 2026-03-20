<article id="post-<?php the_ID(); ?>" class="<?php echo theme_get_post_id(); ?> <?php echo theme_get_post_class(); ?>" itemscope itemtype="https://schema.org/Article">
	<?php theme_post_bg_thumbnail_url('post-img'); ?>
	<div class="fz16 mt15 text-dark lowercase">
		<?php echo date("j F, Y", strtotime(get_the_modified_date( 'c' ))); ?>
	</div>
	<h4 class="mt5 mb15">
		<a href="<?php the_permalink();?>" class="post-link" itemprop="url"><?php the_title();?></a>
	</h4>
	<p><a href="<?php the_permalink();?>" aria-label="ver mais sobre <?php the_title();?>" class="fw6 fz16">LEIA MAIS</a></p>
</article>
