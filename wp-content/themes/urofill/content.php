<div id="post-<?php the_ID(); ?>" class="<?php echo theme_get_post_id(); ?> <?php echo theme_get_post_class(); ?>">
	<?php theme_post_bg_thumbnail_url('post-img'); ?>
	<h4 class="mb5">
		<a href="<?php the_permalink();?>" class="post-link" itemprop="url"><?php the_title();?></a>
	</h4>
</div>
