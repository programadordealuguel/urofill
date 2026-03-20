<?php get_header(); ?>

<link href="<?php bloginfo('template_directory') ?>/bootstrap/css/pda.css" rel="stylesheet">

<section class="faixa-especialista-2026">
	<div class="inner">
		<div class="faixa-vantagens2026">
			<div class="cada-elemento-faixa">
				<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shield-check text-primary"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path><path d="m9 12 2 2 4-4"></path></svg>
				Técnica Patenteada
			</div>
			<div class="cada-elemento-faixa">
				<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-award text-primary"><path d="m15.477 12.89 1.515 8.526a.5.5 0 0 1-.81.47l-3.58-2.687a1 1 0 0 0-1.197 0l-3.586 2.686a.5.5 0 0 1-.81-.469l1.514-8.526"></path><circle cx="12" cy="8" r="6"></circle></svg>
				Premiada Internacionalmente
			</div>
			<div class="cada-elemento-faixa">
				<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-users text-primary"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
				+100 Especialistas
			</div>
			<div class="cada-elemento-faixa">
				<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock text-primary"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
				Procedimento Rápido
			</div>
		</div>
	</div>
</section>

<div class="inner">
	<?php $term = get_queried_object(); ?>
	<?php
	$total_especialistas = new WP_Query([
	'post_type' => 'especialista',
	'posts_per_page' => 1, // performance
	'tax_query' => [[
		'taxonomy' => 'uf',
		'field' => 'slug',
		'terms' => $term->slug,
	]],
	'fields' => 'ids'
	]);

	$qtd_total = $total_especialistas->found_posts;
	?>

	<section class="tit-lista-especialistas-2026">
		<div class="inner">
			<h1>Especialistas em <strong><?php echo $term->name;?></strong></h1>
			<p class="subtitulo-qtd"><?php echo $qtd_total; ?> profissional<?php echo $qtd_total != 1 ? 'is' : ''; ?> certificados disponíveis na sua região.</p>
		</div>
	</section>

	<?php
	// Busca especialistas desse estado
	$query = new WP_Query([
		'post_type' => 'especialista',
		'posts_per_page' => -1,
		'tax_query' => [[
		'taxonomy' => 'uf',
		'field' => 'slug',
		'terms' => $term->slug,
		]],
	]);
	$cidades = [];
	if ($query->have_posts()):
		while ($query->have_posts()): $query->the_post();
		$cidade = get_post_meta(get_the_ID(), 'cidade', true);
		if (!$cidade) continue;

		$cidades[$cidade][] = [
			'nome' => get_the_title(),
			'link' => get_permalink(),
			'thumb' => get_the_post_thumbnail_url(get_the_ID(), 'thumbnail')
		];
		endwhile;
		wp_reset_postdata();
	endif;
	?>



	<section class="lista-especialista-uf-2026">
		<div class="inner">
			<div class="content-lista-cards-medicos-2026">
				<?php if ($cidades): ?>
				<?php foreach ($cidades as $cidade_nome => $lista): ?>
				
				<h2 class="cidade-titulo">
					<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-map-pin text-primary"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"></path><circle cx="12" cy="10" r="3"></circle></svg>
				 	<?php echo $cidade_nome; ?></h2>

				<div class="lista-especialistas">
					<?php foreach ($lista as $esp): ?>
					
					<article class="card-profissional">
						<img src="<?php echo $esp['thumb']; ?>" alt="">
						<div class="info">
							<h3><?php echo $esp['nome']; ?></h3>
							<p><?php echo $cidade_nome; ?> / <?php echo strtoupper($term->slug); ?></p>
							<span><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-award"><path d="m15.477 12.89 1.515 8.526a.5.5 0 0 1-.81.47l-3.58-2.687a1 1 0 0 0-1.197 0l-3.586 2.686a.5.5 0 0 1-.81-.469l1.514-8.526"></path><circle cx="12" cy="8" r="6"></circle></svg> Certificado Urofill</span>
						</div>
						<a href="<?php echo $esp['link']; ?>" class="btn-perfil">Ver perfil →</a>
					</article>
					<?php endforeach; ?>
				</div>
				<?php endforeach; ?>
			<?php else: ?>
				<p>Em breve</p>
			<?php endif; ?>	
			</div>
		</div>
	</section>

</div>

<section class="cta-verde-2026">
	<div class="inner text-center">
		<h3>Agende sua consulta hoje</h3>
		<p>Entre em contato com um de nossos especialistas certificados e dê o primeiro passo.</p>
	</div>
</section>



<?php get_footer();
