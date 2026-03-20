<form class="e-search" method="get" name="searchform" action="<?php echo esc_url( site_url() ); ?>/">
	<input id="get-search" name="s" type="text" value="<?php echo esc_attr(get_search_query()); ?>"/>
	<button type="submit"><?php echo svg_contents('search','search-svg'); ?></button>
</form>