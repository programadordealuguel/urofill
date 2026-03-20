<?php get_header(); ?>
<div id="content" class="site-content">
	<main id="main" class="site-main">
		<div class="inner">
			<?php if ( have_posts() ) {while ( have_posts() ) {the_post(); ?>

			<div id="content-faq" class="entry">
				<div id="thumb-faq"><img class="src" src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" data-src="<?php the_post_thumbnail_url(); ?>" alt="<?php the_title();?>"></div>
				<?php the_content();?>
			</div>

			<?php }} else {theme_404_content();} ?>
			<?php 
					$args = array(
					'post_type' => 'faq',
					'posts_per_page' => -1,
					'orderby' => 'date',
					'post_status'=>'publish',
					'order' => 'DESC',
				);
			$fq = new WP_Query($args);
			if($fq->have_posts()):while($fq->have_posts()) : $fq->the_post(); ?>

			<div class="faq-item">
				<div class="faq-title"><?php the_title();?></div>
				<div class="faq-content"><?php the_content();?></div>
			</div>

			<?php endwhile; /*else: echo "Nada encontrado.";*/ endif;wp_reset_postdata(); ?>

		</div>
	</main>
</div>
<section id="ref" class="pt80">
	<div class="inner entry"><?php echo apply_filters('the_content',get_post_meta(get_the_ID(), 'referencia', true)); ?></div>
</section>


<script>
	var faqItems = document.querySelectorAll(".faq-item");

	faqItems.forEach(function(faqItem) {
		faqItem.addEventListener("click", function() {
			var faqContent = this.querySelector(".faq-content");
			if (faqContent.style.maxHeight) {
				faqContent.style.maxHeight = null;
				this.classList.remove('active');
			} else {
				faqContent.style.maxHeight = faqContent.scrollHeight + "px";
				this.classList.add('active');
			}
		});
	});

</script>
<?php get_footer();
