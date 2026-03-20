<aside id="call-to-action" class="bg-primary text-white pt40 pb40">
	<div class="inner">
		<div class="g grid v-middle">
			<div class="md8 sm8"><?php echo apply_filters( 'the_content', get_post_meta(2, 'callTo', true) );?></div>
			<div class="md4 sm4"><a href="<?php echo get_post_meta(2, 'callToLink', true) ?>" class="btn btn-block btn-default"><?php echo get_post_meta(2, 'callToLabel', true) ?></a></div>
		</div>
	</div>
</aside>