<h4 class="t">Pesquisa</h4>
<form class="e-search" method="get" name="searchform" action="<?php echo esc_url( site_url() ); ?>/">
	<input id="get-search" name="s" type="text" value="<?php echo esc_attr(get_search_query()); ?>" />
	<button type="submit"><?php echo svg_contents('search','search-svg'); ?></button>
</form>
<h4 class="t mt30">Categorias</h4>
<ul class="pb40">
	<?php $args = array('taxonomy' => 'category','orderby' => 'name','order' => 'ASC','number' => 20);$categories = get_categories($args);foreach($categories as $category) { 
	echo '<li><a class="w600 fz18 text-dark pl5" href="'.esc_url( site_url() ).'/category/'.$category->slug.'/">'.$category->name.'</a></li>';} ?>
</ul>
