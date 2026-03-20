<footer id="colophon" class="site-footer" itemscope="itemscope" itemtype="https://schema.org/WPFooter">


	<div class="inner">
		<div class="g grid v-middle">
			<div class="md3 sm3"> <a href="<?php echo get_site_option('link'); ?>" target="_blank" class="data-href" data-href="<?php echo esc_url( site_url() ); ?>/" aria-label="<?php echo get_site_option('info'); ?>">
					<img width="266" height="72" alt="<?php bloginfo('name'); ?>" decoding=async loading=lazy class="src" src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" data-src="<?php echo get_template_directory_uri(); ?>/images/logo-footer-v2.png">
				</a></div>
			<div class="md6 sm6 pt40"></div>
			<div class="md3 sm3 text-right"><?php social('social'); ?></div>
		</div>
	</div>

	<div id="lgpd" class="mt50 mb60">
		<div class="inner">
			<p class="fw6">LGP - Lei Geral de Proteção de Dados Pessoais</p>
			<div class="pb20"><?php echo get_site_option('text_lgpd_rodape'); ?></div>
			<div class="mb0">Requisições relacionadas à Lei Geral de Dados Pessoais (LGPD)? Entre em contato <a href="<?php the_permalink(10);?>" class="text-white fw6" style="text-decoration: underline;">aqui</a>.</div>
		</div>
	</div>

	<div class="inner">
		<div id="material-info">
			<div class="g-mdoff2 text-center">
				<div class="fz14"><?php echo get_site_option('sobre'); ?></div>
			</div>
		</div>
	</div>

	<div class="copy">
		<div class="inner">
			<div class="g grid v-middle">
				<div class="md8 sm8">
					<?php echo date('Y'); ?> Todos os direitos reservados - <?php bloginfo('name'); ?> <span class="dev">| Desenvolvido por <a href="https://elton.disner.com.br" target="_blank">ED</a></span></div>
				<div class="md4 sm4 text-right"><a href="https://esaudemarketing.com.br/" target="_blank" class=""><img class="src" src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" data-src="<?php echo THEME_DIR; ?>/images/useless/e-saude.png" alt="e-saude" width="92" height="32"></a></div>
			</div>
		</div>
	</div>

</footer>

<div class="sidemenu hmd hidden-xl">
	<div class="hmd hsm mb40"><a href="<?php the_permalink(5);?>" class="btn eventEncontrarOrange" id="certificados">Onde encontrar</a></div>
	<nav id="menu"><?php wp_nav_menu(array('theme_location'=>'primary-menu','menu_id'=>'footer-menu'));?></nav>
	<div class="mt40"><?php social('social mt40'); ?></div>
</div>
<?php echo '<span class="scroll-top scroll text-white" data-scroll="#top" style="opacity:0" aria-label="Voltar ao topo"><span class="icon icon-up"></span></span>'; ?>

<?php if(get_site_option('fone2')) { ?>
<div class="whatsapp-action">
	<a href="https://linkwhats.whatsapp.com/send?phone=55<?php $fone2 = preg_replace("/[^0-9]/", "" , get_site_option('fone2')); echo $fone2; ?>&text=&#71;&#111;&#115;&#116;&#97;&#114;&#105;&#97;&#32;&#100;&#101;&#32;&#105;&#110;&#102;&#111;&#114;&#109;&#97;&#231;&#245;&#101;&#115;" class="wa whatsapp-link" rel="nofollow" target="_blank" aria-label="Contato pelo WhatsApp"><span id="btn-whatsapp" class="fz36 icon icon-whatsapp text-white"></span></a>
</div>
<?php } ?>
<?php echo '</div>'; // end #page ?>
<div id="wp-footer">
	<?php wp_footer(); ?>
</div>
</body>

</html>
