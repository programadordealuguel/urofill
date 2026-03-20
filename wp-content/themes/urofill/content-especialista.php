

<div id="post-<?php the_ID(); ?>" class="<?php echo theme_get_post_id(); ?> text-center <?php echo theme_get_post_class(); ?>" itemscope itemtype="https://schema.org/Article">
	<?php theme_post_bg_thumbnail_url('thumb-especialista relative'); ?>

	<div class="fz18 fw6 mt15"><?php echo get_post_meta(get_the_ID(), 'tratamento', true) .' '. get_the_title();?></div>
	<ul class="inline"><?php echo get_post_meta(get_the_ID(), 'cidade', true); ?> <span class="pl5 pr5">/</span>
		<li></li><?php $ts=get_the_terms($post->ID,'uf');if($ts!=null){foreach($ts as $t){$lk=get_term_link($t,'uf');echo '<li><a class="text-black uppercase" href="'.get_site_url().'/uf/'.$t->slug.'">'.$t->slug.'</a></li>';unset($t);}} ?>
	</ul>

	<p class="mt15"><a href="<?php the_permalink();?>" aria-label="ver mais sobre <?php the_title();?>" class="btn fw6 fz16">LEIA MAIS</a></p>
</div>
