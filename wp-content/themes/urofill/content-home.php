<main id="main" class="site-main">
	<div id="intro" class="bg">
		<div class="intro-item">
			<div class="inner">
				<div class="g md2 sm2">
					<div class="intro-content"><?php echo str_replace(array('h2', '<a'), array('h1', '<a class="btn"'), apply_filters('the_content',get_post_meta(get_the_ID(), 'intro-text', true))); ?></div>
				</div>
			</div>
		</div>
	</div>
	<section id="sobre" class="pt80 pb80">
		<div class="inner">
			<div class="g md2 sm2 v-middle c-gap3">
				<div class="entry"><?php the_content();?><p class="mt20"><a href="<?php the_permalink(6);?>" aria-label="ver mais sobre <?php bloginfo('name'); ?>" class="btn">Saiba mais</a></p>
				</div>
				<div class="bg thumb-box hxs inspectx" data-delay=".6" data-bg="<?php the_post_thumbnail_url(); ?>"></div>
			</div>
		</div>
		<div class="inner mt80">
			<div class="g md2 sm2 v-middle c-gap3">
				<div class="bg thumb-box inspectx" data-delay=".3" data-bg="<?php echo get_post_meta(get_the_ID(), 'img2', true); ?>"></div>
				<div class="hmd hsm mb40"></div>
				<div class="entry inspectx" data-delay=".6"><?php echo apply_filters( 'the_content', get_post_meta(get_the_ID(), 'content2', true) );?><p class="mt20"><a href="<?php the_permalink(6);?>" aria-label="ver mais sobre <?php bloginfo('name'); ?>" class="btn">Saiba mais</a></p>
				</div>
			</div>
		</div>
	</section>
	<?php get_sidebar('call'); ?>
	<section id="premios-conquistados" class="bg-green-dark text-white pt80 pb80">
		<div class="inner">
			<div class="g grid v-middle c-gap3">
				<div id="intro-premios" class="md6 sm6"><?php echo apply_filters( 'the_content', get_post_meta(get_the_ID(), 'content-premios', true) );?></div>
				<div class="hxs hsm md1"></div>
				<div class="md5 sm6"><?php echo apply_filters( 'the_content', get_post_meta(get_the_ID(), 'content-premios-lista', true) );?></div>
			</div>
		</div>
	</section>
	<section id="criador" class="pt80 pb80 bg-gray">
		<div class="inner">
			<div class="g mdoff2 text-center">
				<div class="entry"><?php echo apply_filters( 'the_content', get_post_meta(get_the_ID(), 'content-criador', true) );?></div>
			</div>
			<div id="boxes" class="g md3 sm3 c-gap3 r-gap3 mt40"><?php $counter = range(1, 3);foreach($counter as $v){if (get_post_meta(get_the_ID(), 'box'.$v, true)){echo '<div class="bg-white p25">'.wpautop(get_post_meta(get_the_ID(), 'box'.$v, true)).'</div>';}}?></div>
		</div>
	</section>
	<section id="blog" class="pt80 pb80">
		<div class="inner">
			<?php $args = array('post_type' => 'post','posts_per_page' => 3,'orderby' => 'date','post_status'=>'publish','order' => 'DESC',);$blg = new WP_Query($args);if($blg->have_posts()):echo '<div class="g md3 sm3 c-gap3 r-gap3">'; while($blg->have_posts()) : $blg->the_post(); get_template_part('content', 'post'); endwhile;echo '</div>'; endif;wp_reset_postdata(); ?>
		</div>
		<div class="text-center mt50"><a href="<?php the_permalink(9);?>" class="btn">Acessar o Blog</a></div>
	</section>
</main>
