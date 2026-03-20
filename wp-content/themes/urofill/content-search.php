<article id="post-<?php the_ID(); ?>" class="<?php echo theme_get_post_id(); ?> <?php echo theme_get_post_class(); ?>" itemscope itemtype="https://schema.org/Article">
	<?php theme_post_bg_thumbnail_url('post-img'); ?>
	<div class="font-14">
		<?php echo theme_get_metadata_icons('category,date', ' ')?>
	</div>
	<h4 class="mb5">
		<a href="<?php the_permalink();?>" class="post-link" itemprop="url"><?php the_title();?></a>
	</h4>
	<div class="excerpt hidden">
		<?php echo theme_get_excerpt();?>
	</div>
</article>
