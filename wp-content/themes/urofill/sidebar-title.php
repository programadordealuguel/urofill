<?php if (!is_page(9545)) { ?>

<div id="site-headline">
	<div class="inner text-center">
		<div class="g grid mdoff2">
			<div id="title_content">
				<?php if(is_singular('post')){ ?>
				<div class="fw7 mb15"> <span class="post-date text-black lowercase"><?php echo date_i18n("j F, Y", strtotime(get_the_modified_date('c'))); ?>
					</span> / <?php echo theme_get_metadata_icons('category', ' top-cats ')?></div>
				<?php } ?>
				<?php 
				if( is_tax('uf')  || is_singular('especialista') ){echo str_replace('h2', 'h1', apply_filters('the_content',get_post_meta(5, 'before_content', true)));}
				elseif (get_post_meta(get_the_ID(), 'before_content', true)){ echo str_replace('h2', 'h1', apply_filters('the_content',get_post_meta(get_the_ID(), 'before_content', true))); } else { echo get_page_title(); } ?>
			</div>
		</div>
	</div>
</div>

<?php } ?>
