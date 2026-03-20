<?php get_header(); ?>


<link href="<?php bloginfo('template_directory') ?>/bootstrap/css/pda.css" rel="stylesheet">

<div id="content" class="site-content">
	<main id="main" class="site-main">
		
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

	<section class="busca-especialista-2026">
		<div class="inner">
			<div class="content-busca-especialista-2026">
				<input type="text" class="input-busca-2026" placeholder="Buscar">
				<p>Busque pelo nome do especialista, cidade ou estado para encontrar os profissionais certificados mais próximos de você.</p>
			</div>
		</div>
	</section>

	<?php
		$regioes = [
		'Norte' => ['ac','ap','am','pa','ro','rr','to'],
		'Nordeste' => ['al','ba','ce','ma','pb','pe','pi','rn','se'],
		'Centro-Oeste' => ['df','go','mt','ms'],
		'Sudeste' => ['es','mg','rj','sp'],
		'Sul' => ['pr','rs','sc'],
		];
	?>

	<?php
		$especialistas = new WP_Query([
		'post_type' => 'especialista',
		'posts_per_page' => -1,
		]);
	?>

	<?php
	$contagem_estados = [];

	// Pega todos os termos da taxonomia
	$ufs = get_terms([
	'taxonomy' => 'uf',
	'hide_empty' => false,
	]);

	if (!is_wp_error($ufs)) {
	foreach ($ufs as $uf) {

		// Conta especialistas vinculados ao termo
		$qtd = new WP_Query([
		'post_type' => 'especialista',
		'posts_per_page' => 1, // performance
		'tax_query' => [[
			'taxonomy' => 'uf',
			'field' => 'slug',
			'terms' => $uf->slug,
		]],
		'fields' => 'ids'
		]);

		$contagem_estados[$uf->slug] = [
		'nome' => $uf->name,
		'qtd'  => $qtd->found_posts
		];
	}
	}
	?>


	<section class="lista-estados-regioes-2026">
		<div class="inner">
			<?php foreach ($regioes as $regiao_nome => $estados_lista) : ?>
			<div class="cada-regiao-lista-content-2026">
				<h2>
					<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-map-pin text-primary"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"></path><circle cx="12" cy="10" r="3"></circle></svg>
					<?php echo $regiao_nome; ?>
				</h2>
				<div class="lista-estados-2026">
					<?php foreach ($estados_lista as $uf_slug) : $estado = $contagem_estados[$uf_slug] ?? null; if (!$estado) continue; ?>
					<?php $term_link = get_term_link($uf_slug, 'uf'); ?>
					<a href="<?php echo esc_url($term_link); ?>" class="card-estado <?php if ($estado['qtd'] == 0) { echo 'inativo'; } ?>">
						<strong><?php echo strtoupper($uf_slug); ?></strong>
						<small><?php echo $estado['nome']; ?></small>
						<span>
							<?php if ($estado['qtd'] > 0) : ?>
								<?php echo $estado['qtd']; ?> especialista<?php echo $estado['qtd'] != 1 ? 's' : ''; ?>
							<?php else: ?>
								Em breve
							<?php endif; ?>
						</span>
					</a>
					<?php endforeach; ?>
				</div>
			</div>
			<?php endforeach; ?>		
		</div>
	</section>
		

	</main>
</div>
<?php get_footer();
