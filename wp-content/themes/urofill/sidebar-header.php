	<header id="masthead" class="site-header" itemtype="https://schema.org/WPHeader" itemscope="itemscope" itemid="#masthead">
		<div class="site-branding">
			<div class="inner">
				<div class="g g-branding">
					<div class="col-branding" itemtype="https://schema.org/Organization" itemscope="itemscope">
						<?php //if ( get_custom_logo() ) : the_custom_logo(); else : ?>
						<a href="<?php echo esc_url( site_url() ); ?>/" class="logo-link" rel="home" itemprop="url">
							<span itemprop="name" class="hidden"><?php bloginfo('name'); ?></span>
							<img width="280" height="75" itemprop="logo" class="logo" alt="<?php bloginfo('name'); ?>" src="<?php echo get_template_directory_uri(); ?>/images/logo.svg">

						</a>
						<?php //endif; ?>
					</div>
					<div class="text-right">
						<ul class="inline" id="top-itens">
							<li class="mr15 hxs"><?php social('social'); ?></li>
							<li>
								<div class="links-top-2025">
									<nav id="site-navigation" class="main-navigation hsm hxs" aria-label="Site Navigation" itemtype="https://schema.org/SiteNavigationElement" itemscope="itemscope">
										<div class="menu-menu-container">
											<ul id="primary-menu" class="menu">
												<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-15"><a href="<?php bloginfo('url'); ?>/blog/">Blog</a></li>
												<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-18"><a href="<?php bloginfo('url'); ?>/contato/">Contato</a></li>
												<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-19"><a href="<?php bloginfo('url'); ?>/duvidas-frequentes/">FAQ</a></li>
											</ul>
										</div>						
									</nav>
								</div>
							</li>
							<!--<li class="m0 p0 hxs"><a href="<?php the_permalink(5);?>" class="btn eventEncontrarOrange" id="certificados">Onde encontrar</a></li>-->
							<li class="hmd ml15"><button id="open-menu" class="open-menu " aria-label="Menu mobile"><i class="burger-icon"><i></i></i></button></li>
						</ul>
						<nav id="site-navigation" class="main-navigation hsm hxs" aria-label="Site Navigation" itemtype="https://schema.org/SiteNavigationElement" itemscope="itemscope">
							<?php wp_nav_menu(array('theme_location'=>'primary-menu','menu_id'=>'primary-menu'));?>
						</nav>
					</div>
				</div>
			</div>
		</div>
	</header>
