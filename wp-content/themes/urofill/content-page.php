<div id="content" class="site-content">
	<main id="main" class="site-main">
		<div class="inner">
			<div id="post-<?php the_ID(); ?>" class="<?php echo theme_get_post_id(); ?> <?php echo theme_get_post_class(); ?>">
				<div class="entry"><?php the_content();?></div>
			</div>
		</div>
	</main>
</div>