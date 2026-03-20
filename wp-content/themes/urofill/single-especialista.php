<?php get_header(); ?>

<link href="<?php bloginfo('template_directory') ?>/bootstrap/css/pda.css" rel="stylesheet">

<?php 

$whatsapp = get_post_meta(get_the_ID(), 'whatsapp', true);
$whatsapp_num = preg_replace('/\D/', '', $whatsapp);
$message = "Olá vim, gostaria de agendar uma consulta com o Dr. " . get_the_title();
$message_encoded = urlencode($message);
$link = "https://wa.me/{$whatsapp_num}?text={$message_encoded}";
?>


<section class="ver-especialista-2026-header">
	<div class="inner">
		<div class="img-especialista-2026"><img src="<?php the_post_thumbnail_url(); ?>"></div>
		<div class="sub-especialista-header">
			<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shield-check text-primary-foreground"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path><path d="m9 12 2 2 4-4"></path></svg>
			Especialista UroFill®
		</div>
		<h1><?php the_title(); ?></h1>
		<div class="cidade-especialista-2026">
			<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-map-pin"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"></path><circle cx="12" cy="10" r="3"></circle></svg>
			<?php echo get_post_meta(get_the_ID(), 'cidade', true) ?> / <?php $ts=get_the_terms($post->ID,'uf');if($ts!=null){foreach($ts as $t){$lk=get_term_link($t,'uf');echo '<span class="uppercase">'.$t->slug.'</span>';unset($t);}} ?>	
		</div>
	</div>
</section>

<section class="oque-urofill-2026">
	<div class="inner">
		<div class="content-oque-urofill-2026">
			<h2 class="subtit-2026">O que é o UroFill®?</h2>
			<p>O UroFill® é um procedimento minimamente invasivo de engrossamento peniano utilizando ácido hialurônico de alta densidade. Desenvolvido nos Estados Unidos com técnica patenteada, é realizado em consultório, sem cirurgia, sem pontos e sem cicatrizes. O resultado é imediato e natural, com retorno às atividades no mesmo dia.</p>
			<div class="icon-oque-2026">
				<div><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shield-check"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path><path d="m9 12 2 2 4-4"></path></svg> Técnica Patenteada</div>
				<div><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-award"><path d="m15.477 12.89 1.515 8.526a.5.5 0 0 1-.81.47l-3.58-2.687a1 1 0 0 0-1.197 0l-3.586 2.686a.5.5 0 0 1-.81-.469l1.514-8.526"></path><circle cx="12" cy="8" r="6"></circle></svg> +5.000 procedimentos</div>
			</div>	
		</div>
	</div>
</section>

<section class="sec-beneficios-2026">
	<div class="inner">
		<h2 class="subtit-2026">Benefícios do UroFill®</h2>
		<div class="grid-beneficios-2026">
			<div class="cada-beneficio-2026">
				<div class="icon-beneficio-2026"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-syringe text-primary"><path d="m18 2 4 4"></path><path d="m17 7 3-3"></path><path d="M19 9 8.7 19.3c-1 1-2.5 1-3.4 0l-.6-.6c-1-1-1-2.5 0-3.4L15 5"></path><path d="m9 11 4 4"></path><path d="m5 19-3 3"></path><path d="m14 4 6 6"></path></svg></div>
				<h3>Sem cirurgia</h3>
				<p>Procedimento minimamente invasivo, sem necessidade de cortes ou pontos.</p>
			</div>
			<div class="cada-beneficio-2026">
				<div class="icon-beneficio-2026"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock text-primary"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg></div>
				<h3>Rápido</h3>
				<p>Realizado em consultório, em poucos minutos, com retorno imediato às atividades.</p>
			</div>
			<div class="cada-beneficio-2026">
				<div class="icon-beneficio-2026"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-smile text-primary"><circle cx="12" cy="12" r="10"></circle><path d="M8 14s1.5 2 4 2 4-2 4-2"></path><line x1="9" x2="9.01" y1="9" y2="9"></line><line x1="15" x2="15.01" y1="9" y2="9"></line></svg></div>
				<h3>Praticamente indolor</h3>
				<p>Anestesia local garante conforto total durante todo o procedimento.</p>
			</div>
			<div class="cada-beneficio-2026">
				<div class="icon-beneficio-2026"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-thumbs-up text-primary"><path d="M7 10v12"></path><path d="M15 5.88 14 10h5.83a2 2 0 0 1 1.92 2.56l-2.33 8A2 2 0 0 1 17.5 22H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h2.76a2 2 0 0 0 1.79-1.11L12 2a3.13 3.13 0 0 1 3 3.88Z"></path></svg></div>
				<h3>Resultado imediato</h3>
				<p>Aumento visível logo após a aplicação, com resultado natural.</p>
			</div>
			<div class="cada-beneficio-2026">
				<div class="icon-beneficio-2026"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-activity text-primary"><path d="M22 12h-2.48a2 2 0 0 0-1.93 1.46l-2.35 8.36a.25.25 0 0 1-.48 0L9.24 2.18a.25.25 0 0 0-.48 0l-2.35 8.36A2 2 0 0 1 4.49 12H2"></path></svg></div>
				<h3>Seguro e aprovado</h3>
				<p>Técnica americana patenteada com milhares de procedimentos realizados com sucesso.</p>
			</div>
			<div class="cada-beneficio-2026">
				<div class="icon-beneficio-2026"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-award text-primary"><path d="m15.477 12.89 1.515 8.526a.5.5 0 0 1-.81.47l-3.58-2.687a1 1 0 0 0-1.197 0l-3.586 2.686a.5.5 0 0 1-.81-.469l1.514-8.526"></path><circle cx="12" cy="8" r="6"></circle></svg></div>
				<h3>Sem cicatrizes</h3>
				<p>Sem cortes, sem pontos, sem marcas. Retorno imediato à rotina.</p>
			</div>
		</div>
	</div>
</section>

<section class="sec-funciona-especialista-2026">
	<div class="inner">
		<div class="content-funciona-2026">
			<h2 class="subtit-2026">Como funciona o procedimento</h2>
			<div class="cada-linha-funciona-2026">
				<div><span class="funciona-num-2026">1</span></div>
				<div>
					<h3>Consulta inicial</h3>
					<p>O especialista avalia suas expectativas e saúde geral para confirmar se você é candidato ao procedimento.</p>
				</div>
			</div>
			<div class="cada-linha-funciona-2026">
				<div><span class="funciona-num-2026">2</span></div>
				<div>
					<h3>Preparação</h3>
					<p>Aplicação de anestesia local para garantir conforto total durante o procedimento.</p>
				</div>
			</div>
			<div class="cada-linha-funciona-2026">
				<div><span class="funciona-num-2026">3</span></div>
				<div>
					<h3>Aplicação do preenchedor</h3>
					<p>O ácido hialurônico de alta densidade é aplicado com técnica precisa para garantir resultado simétrico e natural.</p>
				</div>
			</div>
			<div class="cada-linha-funciona-2026">
				<div><span class="funciona-num-2026">4</span></div>
				<div>
					<h3>Resultado imediato</h3>
					<p>Logo após a aplicação, já é possível notar o aumento. A recuperação é rápida, sem necessidade de repouso.</p>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="informacoes-especialista-2026">
	<div class="inner">
		<h2 class="subtit-2026">Sobre o especialista</h2>
		<div class="content-info-especialista-2026">
			<div class="linha-informacoes-2026">
				<div class="img-informacoes-2026"><img src="<?php the_post_thumbnail_url(); ?>"></div>
				<div class="info-especiliasta-2026-ver">
					<h4><?php the_title(); ?></h4>
					<div class="pda-flex">
						<div class="cada-item-especialista-2026"></div>
						<div class="cada-item-especialista-2026"></div>
					</div>
					<div class="certifica-2026"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shield-check"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path><path d="m9 12 2 2 4-4"></path></svg> Urologista Certificado — Treinamento UroFill® Completo</div>
					<p>Profissional certificado na técnica americana de engrossamento peniano UroFill®, com treinamento completo e habilitado para realização do procedimento com segurança e excelência.</p>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="sec-funciona-especialista-2026">
	<div class="inner">
		<h2 class="subtit-2026">Informações de atendimento</h2>
		<div class="content-info-contato-2026">
			<div class="cada-linha-info-2026">
				<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-map-pin text-primary shrink-0 mt-0.5"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"></path><circle cx="12" cy="10" r="3"></circle></svg>
				<strong><?php echo get_post_meta(get_the_ID(), 'cidade', true) ?> / <?php $ts=get_the_terms($post->ID,'uf');if($ts!=null){foreach($ts as $t){$lk=get_term_link($t,'uf');echo '<span class="uppercase">'.$t->slug.'</span>';unset($t);}} ?></strong>			
				<p class="padding-left-2026"><?php if (get_post_meta(get_the_ID(), 'endereco', true)){ echo get_post_meta(get_the_ID(), 'endereco', true); } ?></p>
			</div>
			<div class="cada-linha-info-2026">
				<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-phone text-primary shrink-0"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
				<?php 
					$telefones = nl2br(get_post_meta(get_the_ID(), 'telefones', true));
					$telefones_array = explode('<br />', $telefones);
					$count = count($telefones_array);

					foreach ($telefones_array as $key => $tel) {
							echo '<a class="click-out" href="tel:55'.$tel.'" target="_blank">'.$tel.'</a>';

							if ($key < $count - 1) {
									echo '<span class="divisor">|</span>';
							}
					}
					
				?>
			</div>
			<div class="cada-linha-info-2026">
				<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-mail text-primary shrink-0"><rect width="20" height="16" x="2" y="4" rx="2"></rect><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path></svg>
				<?php $email = get_post_meta(get_the_ID(), 'email', true); if (get_post_meta(get_the_ID(), 'email', true)){ echo '<a class="click-out" href="mailto:'.$email.'" target="_blank">'. get_post_meta(get_the_ID(), 'email', true).'</a>'; } ?>
			</div>
			<div class="cada-linha-info-2026">
				<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-globe text-primary shrink-0"><circle cx="12" cy="12" r="10"></circle><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"></path><path d="M2 12h20"></path></svg>
				<?php $site = get_post_meta(get_the_ID(), 'site', true); if (get_post_meta(get_the_ID(), 'site', true)){ echo '<a class="click-out" href="https://'.$site.'" target="_blank">'. get_post_meta(get_the_ID(), 'site', true).'</a>'; } ?>			
			</div>
			<div class="cada-linha-info-2026">
				<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-instagram text-primary shrink-0"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"></line></svg>
				<?php 
					$instagram = str_replace( '@', 'https://www.instagram.com/', get_post_meta(get_the_ID(), 'instagram', true)); 
					if (get_post_meta(get_the_ID(), 'instagram', true)){ echo '<a class="click-out" href="'.$instagram.'" target="_blank">'. get_post_meta(get_the_ID(), 'instagram', true); ?> </a> <?php  } 
				?>
			</div>
		</div>
		<div class="content-botoes-info-2026">
			<div class="linha-botoes-info">
				<a target="_blank" href="<?php echo $link; ?>" class="btn-whatsapp"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-message-circle"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"></path></svg> Agendar pelo WhatsApp</a>
				<a href="#" class="btn-ligar"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-phone"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg> Ligar agora</a>
			</div>
		</div>
		
	</div>
</section>

<section class="informacoes-especialista-2026">
	<div class="inner">
		<h2 class="subtit-2026">Perguntas frequentes</h2>
		<div class="faq-especialista-2026-content">
			<button class="accordion">O procedimento dói?</button>
			<div class="panel">
				<p>O procedimento é realizado com anestesia local, tornando-o praticamente indolor. Alguns pacientes relatam um leve desconforto, mas nada significativo.</p>
			</div>

			<button class="accordion">Quanto tempo dura o resultado?</button>
			<div class="panel">
				<p>Os resultados do UroFill® podem durar de 18 a 24 meses, dependendo do organismo de cada paciente. Retoques podem ser feitos para manter o resultado.</p>
			</div>

			<button class="accordion">É seguro?</button>
			<div class="panel">
				<p>Sim. O UroFill® utiliza ácido hialurônico de alta densidade, um material biocompatível e absorvível, amplamente utilizado na medicina estética há décadas.</p>
			</div>

			<button class="accordion">Quanto tempo leva o procedimento?</button>
			<div class="panel">
				<p>O procedimento leva em média 30 a 60 minutos, sendo realizado em consultório, sem necessidade de internação.</p>
			</div>

			<button class="accordion">Posso retomar as atividades normais?</button>
			<div class="panel">
				<p>Sim. A maioria dos pacientes retoma suas atividades no mesmo dia. Recomenda-se apenas evitar atividade sexual por 7 a 10 dias.</p>
			</div>

			<button class="accordion">Preciso de acompanhante?</button>
			<div class="panel">
				<p>Não é obrigatório, mas recomendamos que venha acompanhado para maior conforto.</p>
			</div>
		</div>
	</div>
</section>

<section class="cta-verde-2026" style="margin-top:0px">
	<div class="inner text-center">
		<h3>Pronto para dar o próximo passo?</h3>
		<p>Agende sua consulta com Dr. Mateus e descubra como o UroFill® pode transformar sua autoestima.</p>
		<a target="_blank" href="<?php echo $link; ?>" class="btn-branco"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-message-circle"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"></path></svg> Agendar pelo WhatsApp</a>
	</div>
</section>

<script>
	const accordions = document.querySelectorAll(".accordion");

	accordions.forEach((btn, index) => {
		btn.addEventListener("click", function () {

		// Fecha TODOS
		accordions.forEach((otherBtn, otherIndex) => {
			const otherPanel = otherBtn.nextElementSibling;
			if (otherBtn !== btn) {
			otherBtn.classList.remove("active");
			otherPanel.style.maxHeight = null;
			}
		});

		// Alterna o clicado
		this.classList.toggle("active");
		const panel = this.nextElementSibling;

		if (panel.style.maxHeight) {
			panel.style.maxHeight = null;
		} else {
			panel.style.maxHeight = panel.scrollHeight + "px";
		}
		});
	});
</script>


<?php get_footer();