<?php

/*
Plugin Name: Theme Base Fields Metabox
Description: Base fields for meta boxes
Version: 1.0
Author: Elton Disner
Author URI:  https://elton.disner.com.br
*/


/* =================================================
	//  data-prefix intro-metabox
	//  function    intro_Meta_Box
	//  Name        Introdução  da home
==================================================*/
class intro_Meta_Box {
	private $screens = array(
		'page',
	);
	private $fields = array(
			array('id' => 'intro-text','label' => '','type' => 'wpeditor', 'class' => 'colmd6 colsm6 colxs12'),
			array('id' => 'intro-bg','label' => 'Imagem de fundo','type' => 'media', 'class' => 'colmd3 colsm3 colxs12'),
			array('id' => 'intro-bg-xs','label' => 'Imagem mobile','type' => 'media', 'class' => 'colmd3 colsm3 colxs12'),
	);
	public
	function __construct() {
		add_action( 'add_meta_boxes', array( $this, 'add_meta_boxes' ) );
		add_action( 'admin_footer', array( $this, 'admin_footer' ) );
		add_action( 'save_post', array( $this, 'save_post' ) );
	}
public function add_meta_boxes() {
	if(isset($_GET['post'])) {
	$post_id = $_GET['post'] ? $_GET['post'] : $_POST['post_ID'] ;
	if ($post_id == '2'){ 
	//remove_post_type_support('page', 'editor');
		$screens = array( 'page' ); 
		foreach ( $screens as $screen ) {
				add_meta_box(
				'intro-metabox',
				__( 'Introdução  da home', 'prefix' ),
				array( $this, 'add_meta_box_callback' ),
				$screen,
				'exbt_after_title',
				'default'
			);
			}
		}
	}
}
	public
	function add_meta_box_callback( $post ) {
		wp_nonce_field( 'intro_metabox_data', 'intro_metabox_nonce' );
		$this->generate_fields( $post );
	}
	public
	function admin_footer() {
		?>
		<style>img#img-intro-bg-xs {height: 100px;width: auto;}</style>
		<script>
			jQuery(document).ready(function($){
				if ( typeof wp.media !== 'undefined' ) {
					var _custom_media = true,
					_orig_send_attachment = wp.media.editor.send.attachment;
					$('.intro_metabox-metabox-media').click(function(e) {
						var send_attachment_bkp = wp.media.editor.send.attachment;
						var button = $(this);
						var id = button.attr('id').replace('_button', '');
						_custom_media = true;
							wp.media.editor.send.attachment = function(props, attachment){
							if ( _custom_media ) {
								$("#"+id).val(attachment.url);
								$('#img-'+id).attr('src', attachment.url);
							} else {
								return _orig_send_attachment.apply( this, [props, attachment] );
							};
						}
						wp.media.editor.open(button);
						return false;
					});
					$('.add_media').on('click', function(){
						_custom_media = false;
					});
				}
			});
		</script>
		<?php
	}
	public
	function generate_fields( $post ) {
		$output = '';
		foreach ( $this->fields as $field ) {
			if($field['class']=='row'){
				$label = '</div><div class="row"><div>';
			} else {
				$label = '<div class="' . $field['class'] . '"><label class="' . $field['id'] . '" for="' . $field['id'] . '">' . $field['label'] . '</label>';
			}
			$db_value = get_post_meta( $post->ID, $field['id'], true );
			switch ( $field['type'] ) {
				case 'checkbox':
					$input = sprintf(
						'<input %s id="%s" name="%s" type="checkbox" value="1">',
						$db_value === '1' ? 'checked' : '',
						$field['id'],
						$field['id']
					);
					break;
				case 'media':
					$input = sprintf(
						'<div class="col100"><img src="%s" id="img-%s" alt="img" class="col100"></div><div class="row"><div class="colmd8 colsm8 colxs12 pr0"><input class="regular-text" id="%s" name="%s" type="text" value="%s"></div><div class="pl0 colmd4 colsm4 colxs12"><input class="button intro_metabox-metabox-media btn col100" id="%s_button" name="%s_button" type="button" value="Upload" /></div></div>',
						$db_value,
						$field['id'],
						$field['id'],
						$field['id'],
						$db_value,
						$field['id'],
						$field['id']
					);
					break;
				case 'radio':
					$input = '<fieldset>';
					$input .= '<legend class="radio screen-reader-text">' . $field['label'] . '</legend>';
					$i = 0;
					foreach ( $field['options'] as $key => $value ) {
						$field_value = !is_numeric( $key ) ? $key : $value;
						$input .= sprintf(
							'<label class="radio"><input %s id="%s" name="%s" type="radio" class="radio" value="%s"> %s</label>%s',
							$db_value === $field_value ? 'checked' : '',
							$field['id'],
							$field['id'],
							$field_value,
							$value,
							$i < count( $field['options'] ) - 1 ? ' &nbsp; ' : ''
						);
						$i++;
					}
					$input .= '</fieldset>';
					break;
				case 'select':
					$input = sprintf(
						'<select id="%s" name="%s">',
						$field['id'],
						$field['id']
					);
					foreach ( $field['options'] as $key => $value ) {
						$field_value = !is_numeric( $key ) ? $key : $value;
						$input .= sprintf(
							'<option %s value="%s">%s</option>',
							$db_value === $field_value ? 'selected' : '',
							$field_value,
							$value
						);
					}
					$input .= '</select>';
					break;
				case 'textarea':
					$input = sprintf(
						'<textarea class="large-text" id="%s" name="%s" rows="5">%s</textarea>',
						$field['id'],
						$field['id'],
						$db_value
					);
					break;
				
				case 'row':
					$input = sprintf(
						'<hr id="%s">',
						$field['id'],
						$db_value
					);
					break;
				case 'wpeditor':
					ob_start();
					wp_editor( 
						$db_value, 
						$field['id'], 
						array(
						'textarea_name' => $field['id'],
						'media_buttons' => false,
						//'teeny' => true,
						'tinymce' => true,
						'quicktags' => true,
					'textarea_rows' => 6,


					) );
					$input = ob_get_clean();
					break;
				default:
					$input = sprintf(
						'<input %s id="%s" name="%s" type="%s" value="%s">',
						$field['type'] !== 'color' ? 'class="regular-text"' : '',
						$field['id'],
						$field['id'],
						$field['type'],
						$db_value
					);
			}
			$output .= $this->row_format( $label, $input );
		}
		echo '<div class="row">' . $output . '</div><style>img[src=""]{opacity: 0;visibility: hidden;}div#intro-metabox .postbox-header {display: none;}.mce-container iframe {min-height: 300px;}</style>';
	}
	public
	function row_format( $label, $input ) {
		return sprintf(
			' %s %s </div> ',
			$label,
			$input
		);
	}
	public
	function save_post( $post_id ) {
		if ( !isset( $_POST['intro_metabox_nonce'] ) )
			return $post_id;
		$nonce = $_POST['intro_metabox_nonce'];
		if ( !wp_verify_nonce( $nonce, 'intro_metabox_data' ) )
			return $post_id;
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )
			return $post_id;
		foreach ( $this->fields as $field ) {
			if ( isset( $_POST[$field['id']] ) ) {
				switch ( $field['type'] ) {
					case 'email':
						$_POST[$field['id']] = sanitize_email( $_POST[$field['id']] );
						break;
					case 'text':
						$_POST[$field['id']] = sanitize_text_field( $_POST[$field['id']] );
						break;
				}
				update_post_meta( $post_id, $field['id'], $_POST[$field['id']] );
			} else if ( $field['type'] === 'checkbox' ) {
				update_post_meta( $post_id, $field['id'], '0' );
			}
		}
	}
}
new intro_Meta_Box;

/* =================================================
	//  data-prefix AtferTitle-metabox
	//  function    AtferTitle_Meta_Box
	//  Name        Conteúdo barra topo 
==================================================*/
class btMetabox {
	private $screen = array(
		//'post',
		'page',
	);
	private $meta_fields = array(
		array(
			'label' => 'Texto',
			'id' => 'before_content',
			'type' => 'wysiwyg',
		),
	);
	public function __construct() {
		add_action( 'add_meta_boxes', array( $this, 'add_meta_boxes' ) );
		add_action( 'save_post', array( $this, 'save_fields' ) );
	}
	public function add_meta_boxes() {
		foreach ( $this->screen as $single_screen ) {
			add_meta_box(
				'bt',
				__( 'Texto de introdução', 'THEME_NS' ),
				array( $this, 'meta_box_callback' ),
				$single_screen,
			'exbt_after_title',
			'default'
			);
		}
	}
	public function meta_box_callback( $post ) {
		wp_nonce_field( 'bt_data', 'bt_nonce' );
		$this->field_generator( $post );
	}
	public function field_generator( $post ) {
		$output = '';
		foreach ( $this->meta_fields as $meta_field ) {
			$label = '<label for="' . $meta_field['id'] . '">' . $meta_field['label'] . '</label>';
			$meta_value = get_post_meta( $post->ID, $meta_field['id'], true );
			//if ( empty( $meta_value ) ) {$meta_value = $meta_field['default']; }
			switch ( $meta_field['type'] ) {
				case 'wysiwyg':
					ob_start();
					wp_editor(
						$meta_value, 
						$meta_field['id'], 
						array(
						'textarea_name' => $meta_field['id'],
						'textarea_rows' => 6,
						'media_buttons' => false,
						//'teeny' => true,
						'tinymce' => true,
						'quicktags' => false,
					) );
					$input = ob_get_clean();
					break;
				default:
					$input = sprintf(
						'<input %s id="%s" name="%s" type="%s" value="%s">',
						$meta_field['type'] !== 'color' ? 'style="width: 100%"' : '',
						$meta_field['id'],
						$meta_field['id'],
						$meta_field['type'],
						$meta_value
					);
			}
			$output .= $this->format_rows( $label, $input );
		}
		echo '<table class="form-table"><tbody>' . $output . '</tbody></table><style>body.page6 div#exbt_after_title-sortables {display: none;}#bt .postbox-header{display: none}#bt .inside {padding: 0;margin: 0;}#bt .postbox table.form-table, #bt table.form-table {margin-top: 0;}</style><script>if (document.body.classList.contains("page2")) {document.getElementById("bt").remove();}</script>';
	}
	public function format_rows( $label, $input ) {
		return '<tr><!-- <th>'.$label.'</th> --><td>'.$input.'</td></tr>';
	}
	public function save_fields( $post_id ) {
		if ( ! isset( $_POST['bt_nonce'] ) )
			return $post_id;
		$nonce = $_POST['bt_nonce'];
		if ( !wp_verify_nonce( $nonce, 'bt_data' ) )
			return $post_id;
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )
			return $post_id;
		foreach ( $this->meta_fields as $meta_field ) {
			if ( isset( $_POST[ $meta_field['id'] ] ) ) {
				switch ( $meta_field['type'] ) {
					case 'email':
						$_POST[ $meta_field['id'] ] = sanitize_email( $_POST[ $meta_field['id'] ] );
						break;
					case 'text':
						$_POST[ $meta_field['id'] ] = sanitize_text_field( $_POST[ $meta_field['id'] ] );
						break;
				}
				update_post_meta( $post_id, $meta_field['id'], $_POST[ $meta_field['id'] ] );
			} else if ( $meta_field['type'] === 'checkbox' ) {
				update_post_meta( $post_id, $meta_field['id'], '0' );
			}
		}
	}
}
if (class_exists('btMetabox')) {
	new btMetabox;
};



/* =================================================
	//  data-prefix home-metabox
	//  function    home_Meta_Box
	//  Name        Outras sessões da home
==================================================*/
class home_Meta_Box {
	private $screens = array(
		'page',
	);
	private $fields = array(
			array('id' => 'content2','label' => 'Segunda área de conteúdo','type' => 'wpeditor', 'class' => 'colmd7 colsm7 colxs12'),
			array('id' => 'img2','label' => '&nbsp;','type' => 'media', 'class' => 'colmd5 colsm5 colxs12'),
		
			array('id' => 'row','label' => ' ','type' => 'row', 'class' => 'row pb60'),
		
			array('id' => 'callTo','label' => 'Texto Call to Action','type' => 'wpeditor', 'class' => 'colmd8 colsm8 colxs12 pb60'),
			array('id' => 'callToLabel','label' => 'Texto botão call to action','type' => 'text', 'class' => 'colmd4 colsm4 colxs12 pb0'),
			array('id' => 'callToLink','label' => 'Link botão call to action','type' => 'text', 'class' => 'colmd4 colsm4 colxs12 pt30 pb60'),
		
		
			array('id' => 'row','label' => ' ','type' => 'row', 'class' => 'row pb60'),
			array('id' => 'content-premios','label' => 'Texto sessão premios','type' => 'wpeditor', 'class' => 'colmd6 colsm6 colxs12'),
			array('id' => 'content-premios-lista','label' => 'Lista de Premios conquistados','type' => 'wpeditor', 'class' => 'colmd6 colsm6 colxs12'),
		
			array('id' => 'row','label' => ' ','type' => 'row', 'class' => 'row pb60'),
		
			array('id' => 'content-criador','label' => 'Texto sobre o Dr. Paul Perito','type' => 'wpeditor', 'class' => 'colmd12 colsm12 colxs12'),
			array('id' => 'box1','label' => 'Box de texto','type' => 'textarea', 'class' => 'colmd4 colsm4 colxs12 pt40 pb60'),
			array('id' => 'box2','label' => '&nbsp;','type' => 'textarea', 'class' => 'colmd4 colsm4 colxs12 pt40 pb60'),
			array('id' => 'box3','label' => '&nbsp;','type' => 'textarea', 'class' => 'colmd4 colsm4 colxs12 pt40 pb60'),
			/*
			array('id' => 'texto','label' => 'Texto','type' => 'text', 'class' => 'colmd12 colsm12 colxs12'),
			array('id' => 'textarea','label' => 'Textarea','type' => 'textarea', 'class' => 'colmd6 colsm6 colxs12'),
			array('id' => 'arquivo','label' => 'Arquivo','type' => 'media', 'class' => 'colmd6 colsm6 colxs12'),
			array('id' => 'row','label' => ' ','type' => 'row', 'class' => 'row'),
			array('id' => 'wysiwyg','label' => 'Wysiwyg','type' => 'wpeditor', 'class' => 'colmd12 colsm12 colxs12'),
			array('id' => 'url','label' => 'Url','type' => 'url', 'class' => 'colmd4 colsm4 colxs12'),
			array('id' => 'checkbox','label' => 'Checkbox','type' => 'checkbox', 'class' => 'colmd4 colsm4 colxs12'),
			array('id' => 'color','label' => 'Color','type' => 'color', 'class' => 'colmd4 colsm4 colxs12'),
			array('id' => 'datatime','label' => 'Datatime','type' => 'datetime', 'class' => 'colmd4 colsm4 colxs12'),
			array('id' => 'datatime-local','label' => 'Datatime-local','type' => 'datetime-local', 'class' => 'colmd4 colsm4 colxs12'),
			array('id' => 'email','label' => 'Email','type' => 'email', 'class' => 'colmd4 colsm4 colxs12'),
			array('id' => 'mes','label' => 'Mes','type' => 'month', 'class' => 'colmd4 colsm4 colxs12'),
			array('id' => 'numero','label' => 'Numero','type' => 'number', 'class' => 'colmd4 colsm4 colxs12'),
			array('id' => 'senha','label' => 'Senha','type' => 'password', 'class' => 'colmd4 colsm4 colxs12'),
			array('id' => 'range','label' => 'Range','type' => 'range', 'class' => 'colmd4 colsm4 colxs12'),
			array('id' => 'select','label' => 'Select','type' => 'select','options' => array('select valor 1','select valor 2',), 'class' => 'colmd4 colsm4 colxs12'),
			array('id' => 'telefone','label' => 'Telefone','type' => 'tel', 'class' => 'colmd6 colsm6 colxs12'),
			array('id' => 'time','label' => 'Time','type' => 'time', 'class' => 'colmd6 colsm6 colxs12'),
			array('id' => 'semana','label' => 'Semana','type' => 'week', 'class' => 'colmd6 colsm6 colxs12'),
			array('id' => 'radio','label' => 'Radio','type' => 'radio','options' => array('valor 1','Valor 2',), 'class' => 'colmd4 colsm4 colxs12'),
			*/
	);
	public
	function __construct() {
		add_action( 'add_meta_boxes', array( $this, 'add_meta_boxes' ) );
		add_action( 'admin_footer', array( $this, 'admin_footer' ) );
		add_action( 'save_post', array( $this, 'save_post' ) );
	}
public function add_meta_boxes() {
	if(isset($_GET['post'])) {
	$post_id = $_GET['post'] ? $_GET['post'] : $_POST['post_ID'] ;
	if ($post_id == '2'){ 
	//remove_post_type_support('page', 'editor');
		$screens = array( 'page' ); 
		foreach ( $screens as $screen ) {
				add_meta_box(
				'home-metabox',
				__( 'Outras sessões da home', 'prefix' ),
				array( $this, 'add_meta_box_callback' ),
				$screen,
				'advanced',
				'default'
			);
			}
		}
	}
}
	public
	function add_meta_box_callback( $post ) {
		wp_nonce_field( 'home_metabox_data', 'home_metabox_nonce' );
		$this->generate_fields( $post );
	}
	public
	function admin_footer() {
		?>
		<script>
			jQuery(document).ready(function($){
				if ( typeof wp.media !== 'undefined' ) {
					var _custom_media = true,
					_orig_send_attachment = wp.media.editor.send.attachment;
					$('.home_metabox-metabox-media').click(function(e) {
						var send_attachment_bkp = wp.media.editor.send.attachment;
						var button = $(this);
						var id = button.attr('id').replace('_button', '');
						_custom_media = true;
							wp.media.editor.send.attachment = function(props, attachment){
							if ( _custom_media ) {
								$("#"+id).val(attachment.url);
								$('#img-'+id).attr('src', attachment.url);
							} else {
								return _orig_send_attachment.apply( this, [props, attachment] );
							};
						}
						wp.media.editor.open(button);
						return false;
					});
					$('.add_media').on('click', function(){
						_custom_media = false;
					});
				}
			});
		</script>
		<?php
	}
	public
	function generate_fields( $post ) {
		$output = '';
		foreach ( $this->fields as $field ) {
			if($field['class']=='row'){
				$label = '</div><div class="row"><div>';
			} else {
				$label = '<div class="' . $field['class'] . '"><label class="' . $field['id'] . '" for="' . $field['id'] . '">' . $field['label'] . '</label>';
			}
			$db_value = get_post_meta( $post->ID, $field['id'], true );
			switch ( $field['type'] ) {
				case 'checkbox':
					$input = sprintf(
						'<input %s id="%s" name="%s" type="checkbox" value="1">',
						$db_value === '1' ? 'checked' : '',
						$field['id'],
						$field['id']
					);
					break;
				case 'media':
					$input = sprintf(
						'<div class="col100"><img src="%s" id="img-%s" alt="img" class="col100"></div><div class="row"><div class="colmd8 colsm8 colxs12 pr0"><input class="regular-text" id="%s" name="%s" type="text" value="%s"></div><div class="pl0 colmd4 colsm4 colxs12"><input class="button intro_metabox-metabox-media btn col100" id="%s_button" name="%s_button" type="button" value="Upload" /></div></div>',
						$db_value,
						$field['id'],
						$field['id'],
						$field['id'],
						$db_value,
						$field['id'],
						$field['id']
					);
					break;
				case 'radio':
					$input = '<fieldset>';
					$input .= '<legend class="radio screen-reader-text">' . $field['label'] . '</legend>';
					$i = 0;
					foreach ( $field['options'] as $key => $value ) {
						$field_value = !is_numeric( $key ) ? $key : $value;
						$input .= sprintf(
							'<label class="radio"><input %s id="%s" name="%s" type="radio" class="radio" value="%s"> %s</label>%s',
							$db_value === $field_value ? 'checked' : '',
							$field['id'],
							$field['id'],
							$field_value,
							$value,
							$i < count( $field['options'] ) - 1 ? ' &nbsp; ' : ''
						);
						$i++;
					}
					$input .= '</fieldset>';
					break;
				case 'select':
					$input = sprintf(
						'<select id="%s" name="%s">',
						$field['id'],
						$field['id']
					);
					foreach ( $field['options'] as $key => $value ) {
						$field_value = !is_numeric( $key ) ? $key : $value;
						$input .= sprintf(
							'<option %s value="%s">%s</option>',
							$db_value === $field_value ? 'selected' : '',
							$field_value,
							$value
						);
					}
					$input .= '</select>';
					break;
				case 'textarea':
					$input = sprintf(
						'<textarea class="large-text" id="%s" name="%s" rows="5">%s</textarea>',
						$field['id'],
						$field['id'],
						$db_value
					);
					break;
				
				case 'row':
					$input = sprintf(
						'<hr id="%s">',
						$field['id'],
						$db_value
					);
					break;
				case 'wpeditor':
					ob_start();
					//if($db_value == ""){$db_value = '[gallery link="none" columns="9" size="medium" ids="5"]';}
					wp_editor( 
						$db_value, 
						$field['id'], 
						array(
						'textarea_name' => $field['id'],
						'media_buttons' => false,
						//'teeny' => true,
						'tinymce' => true,
						'quicktags' => true,
						'textarea_rows' => 10,

					) );
					$input = ob_get_clean();
					break;
				default:
					$input = sprintf(
						'<input %s id="%s" name="%s" type="%s" value="%s">',
						$field['type'] !== 'color' ? 'class="regular-text"' : '',
						$field['id'],
						$field['id'],
						$field['type'],
						$db_value
					);
			}
			$output .= $this->row_format( $label, $input );
		}
		echo '<div class="row">' . $output . '</div><style>img[src=""]{opacity: 0;visibility: hidden;}iframe#content2_ifr {min-height: 290px;}iframe#content-criador_ifr {min-height: 1000px;}</style>';
	}
	public
	function row_format( $label, $input ) {
		return sprintf(
			' %s %s </div> ',
			$label,
			$input
		);
	}
	public
	function save_post( $post_id ) {
		if ( !isset( $_POST['home_metabox_nonce'] ) )
			return $post_id;
		$nonce = $_POST['home_metabox_nonce'];
		if ( !wp_verify_nonce( $nonce, 'home_metabox_data' ) )
			return $post_id;
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )
			return $post_id;
		foreach ( $this->fields as $field ) {
			if ( isset( $_POST[$field['id']] ) ) {
				switch ( $field['type'] ) {
					case 'email':
						$_POST[$field['id']] = sanitize_email( $_POST[$field['id']] );
						break;
					case 'text':
						$_POST[$field['id']] = sanitize_text_field( $_POST[$field['id']] );
						break;
				}
				update_post_meta( $post_id, $field['id'], $_POST[$field['id']] );
			} else if ( $field['type'] === 'checkbox' ) {
				update_post_meta( $post_id, $field['id'], '0' );
			}
		}
	}
}
new home_Meta_Box;


/* =================================================
	//  data-prefix aTecnica-metabox
	//  function    aTecnica_Meta_Box
	//  Name        Outras sessões desta página
==================================================*/
class aTecnica_Meta_Box {
	private $screens = array(
		'page',
	);
	private $fields = array(
		
			array('id' => 'content2','label' => 'Segunda área de conteúdo','type' => 'wpeditor', 'class' => 'colmd7 colsm7 colxs12'),
			array('id' => 'img2','label' => '&nbsp;','type' => 'media', 'class' => 'colmd5 colsm5 colxs12'),
		
		
			array('id' => 'row','label' => ' ','type' => 'row', 'class' => 'row'),
		
			array('id' => 'box1','label' => 'Box de texto','type' => 'textarea', 'class' => 'colmd4 colsm4 colxs12 pt40 pb60'),
			array('id' => 'box2','label' => '&nbsp;','type' => 'textarea', 'class' => 'colmd4 colsm4 colxs12 pt40 pb60'),
			array('id' => 'box3','label' => '&nbsp;','type' => 'textarea', 'class' => 'colmd4 colsm4 colxs12 pt40 pb60'),

	);
	public
	function __construct() {
		add_action( 'add_meta_boxes', array( $this, 'add_meta_boxes' ) );
		add_action( 'admin_footer', array( $this, 'admin_footer' ) );
		add_action( 'save_post', array( $this, 'save_post' ) );
	}
public function add_meta_boxes() {
	if(isset($_GET['post'])) {
	$post_id = $_GET['post'] ? $_GET['post'] : $_POST['post_ID'] ;
	if ($post_id == '6'){ 
	//remove_post_type_support('page', 'editor');
		$screens = array( 'page' ); 
		foreach ( $screens as $screen ) {
				add_meta_box(
				'aTecnica-metabox',
				__( 'Outras sessões desta página', 'prefix' ),
				array( $this, 'add_meta_box_callback' ),
				$screen,
				'advanced',
				'default'
			);
			}
		}
	}
}
	public
	function add_meta_box_callback( $post ) {
		wp_nonce_field( 'aTecnica_metabox_data', 'aTecnica_metabox_nonce' );
		$this->generate_fields( $post );
	}
	public
	function admin_footer() {
		?>
		<script>
			jQuery(document).ready(function($){
				if ( typeof wp.media !== 'undefined' ) {
					var _custom_media = true,
					_orig_send_attachment = wp.media.editor.send.attachment;
					$('.aTecnica_metabox-metabox-media').click(function(e) {
						var send_attachment_bkp = wp.media.editor.send.attachment;
						var button = $(this);
						var id = button.attr('id').replace('_button', '');
						_custom_media = true;
							wp.media.editor.send.attachment = function(props, attachment){
							if ( _custom_media ) {
								$("#"+id).val(attachment.url);
								$('#img-'+id).attr('src', attachment.url);
							} else {
								return _orig_send_attachment.apply( this, [props, attachment] );
							};
						}
						wp.media.editor.open(button);
						return false;
					});
					$('.add_media').on('click', function(){
						_custom_media = false;
					});
				}
			});
		</script>
		<?php
	}
	public
	function generate_fields( $post ) {
		$output = '';
		foreach ( $this->fields as $field ) {
			if($field['class']=='row'){
				$label = '</div><div class="row"><div>';
			} else {
				$label = '<div class="' . $field['class'] . '"><label class="' . $field['id'] . '" for="' . $field['id'] . '">' . $field['label'] . '</label>';
			}
			$db_value = get_post_meta( $post->ID, $field['id'], true );
			switch ( $field['type'] ) {
				case 'checkbox':
					$input = sprintf(
						'<input %s id="%s" name="%s" type="checkbox" value="1">',
						$db_value === '1' ? 'checked' : '',
						$field['id'],
						$field['id']
					);
					break;
				case 'media':
					$input = sprintf(
						'<div class="col100"><img src="%s" id="img-%s" alt="img" class="col100"></div><div class="row"><div class="colmd8 colsm8 colxs12 pr0"><input class="regular-text" id="%s" name="%s" type="text" value="%s"></div><div class="pl0 colmd4 colsm4 colxs12"><input class="button intro_metabox-metabox-media btn col100" id="%s_button" name="%s_button" type="button" value="Upload" /></div></div>',
						$db_value,
						$field['id'],
						$field['id'],
						$field['id'],
						$db_value,
						$field['id'],
						$field['id']
					);
					break;
				case 'radio':
					$input = '<fieldset>';
					$input .= '<legend class="radio screen-reader-text">' . $field['label'] . '</legend>';
					$i = 0;
					foreach ( $field['options'] as $key => $value ) {
						$field_value = !is_numeric( $key ) ? $key : $value;
						$input .= sprintf(
							'<label class="radio"><input %s id="%s" name="%s" type="radio" class="radio" value="%s"> %s</label>%s',
							$db_value === $field_value ? 'checked' : '',
							$field['id'],
							$field['id'],
							$field_value,
							$value,
							$i < count( $field['options'] ) - 1 ? ' &nbsp; ' : ''
						);
						$i++;
					}
					$input .= '</fieldset>';
					break;
				case 'select':
					$input = sprintf(
						'<select id="%s" name="%s">',
						$field['id'],
						$field['id']
					);
					foreach ( $field['options'] as $key => $value ) {
						$field_value = !is_numeric( $key ) ? $key : $value;
						$input .= sprintf(
							'<option %s value="%s">%s</option>',
							$db_value === $field_value ? 'selected' : '',
							$field_value,
							$value
						);
					}
					$input .= '</select>';
					break;
				case 'textarea':
					$input = sprintf(
						'<textarea class="large-text" id="%s" name="%s" rows="5">%s</textarea>',
						$field['id'],
						$field['id'],
						$db_value
					);
					break;
				
				case 'row':
					$input = sprintf(
						'<hr id="%s">',
						$field['id'],
						$db_value
					);
					break;
				case 'wpeditor':
					ob_start();
					//if($db_value == ""){$db_value = '[gallery link="none" columns="9" size="medium" ids="5"]';}
					wp_editor( 
						$db_value, 
						$field['id'], 
						array(
						'textarea_name' => $field['id'],
						'media_buttons' => false,
						//'teeny' => true,
						'tinymce' => true,
						'quicktags' => false,
						'textarea_rows' => 8,
					) );
					$input = ob_get_clean();
					break;
				default:
					$input = sprintf(
						'<input %s id="%s" name="%s" type="%s" value="%s">',
						$field['type'] !== 'color' ? 'class="regular-text"' : '',
						$field['id'],
						$field['id'],
						$field['type'],
						$db_value
					);
			}
			$output .= $this->row_format( $label, $input );
		}
		echo '<div class="row">' . $output . '</div><style>img[src=""]{opacity: 0;visibility: hidden;}</style>';
	}
	public
	function row_format( $label, $input ) {
		return sprintf(
			' %s %s </div> ',
			$label,
			$input
		);
	}
	public
	function save_post( $post_id ) {
		if ( !isset( $_POST['aTecnica_metabox_nonce'] ) )
			return $post_id;
		$nonce = $_POST['aTecnica_metabox_nonce'];
		if ( !wp_verify_nonce( $nonce, 'aTecnica_metabox_data' ) )
			return $post_id;
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )
			return $post_id;
		foreach ( $this->fields as $field ) {
			if ( isset( $_POST[$field['id']] ) ) {
				switch ( $field['type'] ) {
					case 'email':
						$_POST[$field['id']] = sanitize_email( $_POST[$field['id']] );
						break;
					case 'text':
						$_POST[$field['id']] = sanitize_text_field( $_POST[$field['id']] );
						break;
				}
				update_post_meta( $post_id, $field['id'], $_POST[$field['id']] );
			} else if ( $field['type'] === 'checkbox' ) {
				update_post_meta( $post_id, $field['id'], '0' );
			}
		}
	}
}
new aTecnica_Meta_Box;



/*=========================================
//		referencia metabox
=========================================*/
class refernciasMetabox {
	private $screen = array(
		'page',
	);
	private $meta_fields = array(
		array(
			'label' => 'Referências',
			'id' => 'referencia',
			'type' => 'wysiwyg',
		),
	);
	public function __construct() {
		add_action( 'add_meta_boxes', array( $this, 'add_meta_boxes' ) );
		add_action( 'save_post', array( $this, 'save_fields' ) );
	}
public function add_meta_boxes() {
	if(isset($_GET['post'])) {
	$post_id = $_GET['post'] ? $_GET['post'] : $_POST['post_ID'] ;
	if ($post_id == '7'){ 
	//remove_post_type_support('page', 'editor');
		$screens = array( 'page' ); 
		foreach ( $screens as $screen ) {
				add_meta_box(
				'referncias',
				__( 'Referências', 'THEME_NS' ),
				array( $this, 'meta_box_callback' ),
				$screen,
				'advanced',
				'default'
			);
			}
		}
	}
}
	public function meta_box_callback( $post ) {
		wp_nonce_field( 'referncias_data', 'referncias_nonce' );
		$this->field_generator( $post );
	}
	public function field_generator( $post ) {
		$output = '';
		foreach ( $this->meta_fields as $meta_field ) {
			$label = '<label for="' . $meta_field['id'] . '">' . $meta_field['label'] . '</label>';
			$meta_value = get_post_meta( $post->ID, $meta_field['id'], true );
			if ( empty( $meta_value ) ) {if ( isset( $meta_field['default'] ) ) {$meta_value = $meta_field['default'];}}
			switch ( $meta_field['type'] ) {
				case 'wysiwyg':
					ob_start();
					wp_editor($meta_value, $meta_field['id']);
					$input = ob_get_contents();
					ob_end_clean();
					break;
				default:
					$input = sprintf(
						'<input %s id="%s" name="%s" type="%s" value="%s">',
						$meta_field['type'] !== 'color' ? 'style="width: 100%"' : '',
						$meta_field['id'],
						$meta_field['id'],
						$meta_field['type'],
						$meta_value
					);
			}
			$output .= $this->format_rows( $label, $input );
		}
		echo '<table class="form-table"><tbody>' . $output . '</tbody></table><style>iframe#referencia_ifr {min-height: 400px;}</style>';
	}
	public function format_rows( $label, $input ) {
		return '<tr><!-- <th>'.$label.'</th> --><td>'.$input.'</td></tr>';
	}
	public function save_fields( $post_id ) {
		if ( ! isset( $_POST['referncias_nonce'] ) )
			return $post_id;
		$nonce = $_POST['referncias_nonce'];
		if ( !wp_verify_nonce( $nonce, 'referncias_data' ) )
			return $post_id;
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )
			return $post_id;
		foreach ( $this->meta_fields as $meta_field ) {
			if ( isset( $_POST[ $meta_field['id'] ] ) ) {
				switch ( $meta_field['type'] ) {
					case 'email':
						$_POST[ $meta_field['id'] ] = sanitize_email( $_POST[ $meta_field['id'] ] );
						break;
					case 'text':
						$_POST[ $meta_field['id'] ] = sanitize_text_field( $_POST[ $meta_field['id'] ] );
						break;
				}
				update_post_meta( $post_id, $meta_field['id'], $_POST[ $meta_field['id'] ] );
			} else if ( $meta_field['type'] === 'checkbox' ) {
				update_post_meta( $post_id, $meta_field['id'], '0' );
			}
		}
	}
}
if (class_exists('refernciasMetabox')) {
	new refernciasMetabox;
};

/*=========================================
//		page 11 depoimentos
=========================================*/
class querconferirosresultMetabox {
	private $screen = array(
		'page',
	);
	private $meta_fields = array(
		array(
			'label' => 'Quer conferir os resultados?',
			'id' => 'texto-resultados',
			'type' => 'wysiwyg',
		),
	);
	public function __construct() {
		add_action( 'add_meta_boxes', array( $this, 'add_meta_boxes' ) );
		add_action( 'save_post', array( $this, 'save_fields' ) );
	}
public function add_meta_boxes() {
	if(isset($_GET['post'])) {
	$post_id = $_GET['post'] ? $_GET['post'] : $_POST['post_ID'] ;
	if ($post_id == '11'){ 
	//remove_post_type_support('page', 'editor');
		$screens = array( 'page' ); 
		foreach ( $screens as $screen ) {
				add_meta_box(
				'querconferirosresult',
				__( 'Quer conferir os resultados?', 'THEME_NS' ),
				array( $this, 'meta_box_callback' ),
				$screen,
				'advanced',
				'default'
			);
			}
		}
	}
}
	public function meta_box_callback( $post ) {
		wp_nonce_field( 'querconferirosresult_data', 'querconferirosresult_nonce' );
		$this->field_generator( $post );
	}
	public function field_generator( $post ) {
		$output = '';
		foreach ( $this->meta_fields as $meta_field ) {
			$label = '<label for="' . $meta_field['id'] . '">' . $meta_field['label'] . '</label>';
			$meta_value = get_post_meta( $post->ID, $meta_field['id'], true );
			if ( empty( $meta_value ) ) {if ( isset( $meta_field['default'] ) ) {$meta_value = $meta_field['default'];}}
			switch ( $meta_field['type'] ) {
				case 'wysiwyg':
					ob_start();
					wp_editor($meta_value, $meta_field['id']);
					$input = ob_get_contents();
					ob_end_clean();
					break;
				default:
					$input = sprintf(
						'<input %s id="%s" name="%s" type="%s" value="%s">',
						$meta_field['type'] !== 'color' ? 'style="width: 100%"' : '',
						$meta_field['id'],
						$meta_field['id'],
						$meta_field['type'],
						$meta_value
					);
			}
			$output .= $this->format_rows( $label, $input );
		}
		echo '<table class="form-table"><tbody>' . $output . '</tbody></table>';
	}
	public function format_rows( $label, $input ) {
		return '<tr><th>'.$label.'</th><td>'.$input.'</td></tr>';
	}
	public function save_fields( $post_id ) {
		if ( ! isset( $_POST['querconferirosresult_nonce'] ) )
			return $post_id;
		$nonce = $_POST['querconferirosresult_nonce'];
		if ( !wp_verify_nonce( $nonce, 'querconferirosresult_data' ) )
			return $post_id;
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )
			return $post_id;
		foreach ( $this->meta_fields as $meta_field ) {
			if ( isset( $_POST[ $meta_field['id'] ] ) ) {
				switch ( $meta_field['type'] ) {
					case 'email':
						$_POST[ $meta_field['id'] ] = sanitize_email( $_POST[ $meta_field['id'] ] );
						break;
					case 'text':
						$_POST[ $meta_field['id'] ] = sanitize_text_field( $_POST[ $meta_field['id'] ] );
						break;
				}
				update_post_meta( $post_id, $meta_field['id'], $_POST[ $meta_field['id'] ] );
			} else if ( $meta_field['type'] === 'checkbox' ) {
				update_post_meta( $post_id, $meta_field['id'], '0' );
			}
		}
	}
}
if (class_exists('querconferirosresultMetabox')) {
	new querconferirosresultMetabox;
};

/*=========================================
//		page antes depois
=========================================*/
class textodealertaMetabox {
	private $screen = array(
		'page',
	);
	private $meta_fields = array(
		array(
			'label' => 'Texto de alerta',
			'id' => 'texto-alerta',
			'type' => 'wysiwyg',
		),
	);
	public function __construct() {
		add_action( 'add_meta_boxes', array( $this, 'add_meta_boxes' ) );
		add_action( 'save_post', array( $this, 'save_fields' ) );
	}
public function add_meta_boxes() {
	if(isset($_GET['post'])) {
	$post_id = $_GET['post'] ? $_GET['post'] : $_POST['post_ID'] ;
	if ($post_id == '8'){ 
	//remove_post_type_support('page', 'editor');
		$screens = array( 'page' ); 
		foreach ( $screens as $screen ) {
				add_meta_box(
				'textodealerta',
				__( 'Texto de alerta', 'THEME_NS' ),
				array( $this, 'meta_box_callback' ),
				$screen,
				'advanced',
				'default'
			);
			}
		}
	}
}
	public function meta_box_callback( $post ) {
		wp_nonce_field( 'textodealerta_data', 'textodealerta_nonce' );
		$this->field_generator( $post );
	}
	public function field_generator( $post ) {
		$output = '';
		foreach ( $this->meta_fields as $meta_field ) {
			$label = '<label for="' . $meta_field['id'] . '">' . $meta_field['label'] . '</label>';
			$meta_value = get_post_meta( $post->ID, $meta_field['id'], true );
			if ( empty( $meta_value ) ) {if ( isset( $meta_field['default'] ) ) {$meta_value = $meta_field['default'];}}
			switch ( $meta_field['type'] ) {
				case 'wysiwyg':
					ob_start();
					wp_editor($meta_value, $meta_field['id']);
					$input = ob_get_contents();
					ob_end_clean();
					break;
				default:
					$input = sprintf(
						'<input %s id="%s" name="%s" type="%s" value="%s">',
						$meta_field['type'] !== 'color' ? 'style="width: 100%"' : '',
						$meta_field['id'],
						$meta_field['id'],
						$meta_field['type'],
						$meta_value
					);
			}
			$output .= $this->format_rows( $label, $input );
		}
		echo '<table class="form-table"><tbody>' . $output . '</tbody></table>';
	}
	public function format_rows( $label, $input ) {
		return '<tr><!-- <th>'.$label.'</th> --><td>'.$input.'</td></tr>';
	}
	public function save_fields( $post_id ) {
		if ( ! isset( $_POST['textodealerta_nonce'] ) )
			return $post_id;
		$nonce = $_POST['textodealerta_nonce'];
		if ( !wp_verify_nonce( $nonce, 'textodealerta_data' ) )
			return $post_id;
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )
			return $post_id;
		foreach ( $this->meta_fields as $meta_field ) {
			if ( isset( $_POST[ $meta_field['id'] ] ) ) {
				switch ( $meta_field['type'] ) {
					case 'email':
						$_POST[ $meta_field['id'] ] = sanitize_email( $_POST[ $meta_field['id'] ] );
						break;
					case 'text':
						$_POST[ $meta_field['id'] ] = sanitize_text_field( $_POST[ $meta_field['id'] ] );
						break;
				}
				update_post_meta( $post_id, $meta_field['id'], $_POST[ $meta_field['id'] ] );
			} else if ( $meta_field['type'] === 'checkbox' ) {
				update_post_meta( $post_id, $meta_field['id'], '0' );
			}
		}
	}
}
if (class_exists('textodealertaMetabox')) {
	new textodealertaMetabox;
};



/* =================================================
	//  data-prefix comparacao-metabox
	//  function    comparacao_Meta_Box
	//  Name        Imagens antes e depois
==================================================*/
class  comparacao_Meta_Box {
	private $screens = array(
		'comparacao',
	);
	private $fields = array(
			array('id' => 'img1','label' => 'Arquivo 1','type' => 'media', 'class' => 'colmd6 colsm6 colxs12'),
			array('id' => 'img2','label' => 'Arquivo 2','type' => 'media', 'class' => 'colmd6 colsm6 colxs12'),
	
	);
	public
	function __construct() {
		add_action( 'add_meta_boxes', array( $this, 'add_meta_boxes' ) );
		add_action( 'admin_footer', array( $this, 'admin_footer' ) );
		add_action( 'save_post', array( $this, 'save_post' ) );
	}
	public
	function add_meta_boxes() {
		foreach ( $this->screens as $screen ) {
			add_meta_box(
				'comparacao-metabox',
				__( 'Imagens antes e depois', 'prefix' ),
				array( $this, 'add_meta_box_callback' ),
				$screen,
				'advanced',
				'default'
			);
		}
	}
	public
	function add_meta_box_callback( $post ) {
		wp_nonce_field( 'comparacao_metabox_data', 'comparacao_metabox_nonce' );
		$this->generate_fields( $post );
	}
	public
	function admin_footer() {
		?>
		<script>
			jQuery(document).ready(function($){
				if ( typeof wp.media !== 'undefined' ) {
					var _custom_media = true,
					_orig_send_attachment = wp.media.editor.send.attachment;
					$('.comparacao_metabox-metabox-media').click(function(e) {
						var send_attachment_bkp = wp.media.editor.send.attachment;
						var button = $(this);
						var id = button.attr('id').replace('_button', '');
						_custom_media = true;
							wp.media.editor.send.attachment = function(props, attachment){
							if ( _custom_media ) {
								$("#"+id).val(attachment.url);
								$('#img-'+id).attr('src', attachment.url);
							} else {
								return _orig_send_attachment.apply( this, [props, attachment] );
							};
						}
						wp.media.editor.open(button);
						return false;
					});
					$('.add_media').on('click', function(){
						_custom_media = false;
					});
				}
			});
		</script>
		<?php
	}
	public
	function generate_fields( $post ) {
		$output = '';
		foreach ( $this->fields as $field ) {
			if($field['class']=='row'){
				$label = '</div><div class="row"><div>';
			} else {
				$label = '<div class="' . $field['class'] . '"><label class="' . $field['id'] . '" for="' . $field['id'] . '">' . $field['label'] . '</label>';
			}
			$db_value = get_post_meta( $post->ID, $field['id'], true );
			switch ( $field['type'] ) {
				case 'checkbox':
					$input = sprintf(
						'<input %s id="%s" name="%s" type="checkbox" value="1">',
						$db_value === '1' ? 'checked' : '',
						$field['id'],
						$field['id']
					);
					break;
				case 'media':
					$input = sprintf(
						'<div class="col100"><img src="%s" id="img-%s" alt="img" class="col100"></div><div class="row"><div class="colmd8 colsm8 colxs12 pr0"><input class="regular-text" id="%s" name="%s" type="text" value="%s"></div><div class="pl0 colmd4 colsm4 colxs12"><input class="button intro_metabox-metabox-media btn col100" id="%s_button" name="%s_button" type="button" value="Upload" /></div></div>',
						$db_value,
						$field['id'],
						$field['id'],
						$field['id'],
						$db_value,
						$field['id'],
						$field['id']
					);
					break;
				case 'radio':
					$input = '<fieldset>';
					$input .= '<legend class="radio screen-reader-text">' . $field['label'] . '</legend>';
					$i = 0;
					foreach ( $field['options'] as $key => $value ) {
						$field_value = !is_numeric( $key ) ? $key : $value;
						$input .= sprintf(
							'<label class="radio"><input %s id="%s" name="%s" type="radio" class="radio" value="%s"> %s</label>%s',
							$db_value === $field_value ? 'checked' : '',
							$field['id'],
							$field['id'],
							$field_value,
							$value,
							$i < count( $field['options'] ) - 1 ? ' &nbsp; ' : ''
						);
						$i++;
					}
					$input .= '</fieldset>';
					break;
				case 'select':
					$input = sprintf(
						'<select id="%s" name="%s">',
						$field['id'],
						$field['id']
					);
					foreach ( $field['options'] as $key => $value ) {
						$field_value = !is_numeric( $key ) ? $key : $value;
						$input .= sprintf(
							'<option %s value="%s">%s</option>',
							$db_value === $field_value ? 'selected' : '',
							$field_value,
							$value
						);
					}
					$input .= '</select>';
					break;
				case 'textarea':
					$input = sprintf(
						'<textarea class="large-text" id="%s" name="%s" rows="5">%s</textarea>',
						$field['id'],
						$field['id'],
						$db_value
					);
					break;
				
				case 'row':
					$input = sprintf(
						'<hr id="%s">',
						$field['id'],
						$db_value
					);
					break;
				case 'wpeditor':
					ob_start();
					//if($db_value == ""){$db_value = '[gallery link="none" columns="9" size="medium" ids="5"]';}
					wp_editor( 
						$db_value, 
						$field['id'], 
						array(
						'textarea_name' => $field['id'],
						'media_buttons' => false,
						//'teeny' => true,
						'tinymce' => true,
						'quicktags' => false,
						'textarea_rows' => 8,
					) );
					$input = ob_get_clean();
					break;
				default:
					$input = sprintf(
						'<input %s id="%s" name="%s" type="%s" value="%s">',
						$field['type'] !== 'color' ? 'class="regular-text"' : '',
						$field['id'],
						$field['id'],
						$field['type'],
						$db_value
					);
			}
			$output .= $this->row_format( $label, $input );
		}
		echo '<div class="row">' . $output . '</div><style>img[src=""]{opacity: 0;visibility: hidden;}img#img-img1, img#img-img2 {height: 280px;width: auto;}div#postimagediv {display: none;}</style>';
	}
	public
	function row_format( $label, $input ) {
		return sprintf(
			' %s %s </div> ',
			$label,
			$input
		);
	}
	public
	function save_post( $post_id ) {
		if ( !isset( $_POST['comparacao_metabox_nonce'] ) )
			return $post_id;
		$nonce = $_POST['comparacao_metabox_nonce'];
		if ( !wp_verify_nonce( $nonce, 'comparacao_metabox_data' ) )
			return $post_id;
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )
			return $post_id;
		foreach ( $this->fields as $field ) {
			if ( isset( $_POST[$field['id']] ) ) {
				switch ( $field['type'] ) {
					case 'email':
						$_POST[$field['id']] = sanitize_email( $_POST[$field['id']] );
						break;
					case 'text':
						$_POST[$field['id']] = sanitize_text_field( $_POST[$field['id']] );
						break;
				}
				update_post_meta( $post_id, $field['id'], $_POST[$field['id']] );
			} else if ( $field['type'] === 'checkbox' ) {
				update_post_meta( $post_id, $field['id'], '0' );
			}
		}
	}
}
new  comparacao_Meta_Box;


/* =================================================
	//  data-prefix DadosEspecialista-metabox
	//  function    DadosEspecialista_Meta_Box
	//  Name        Outros conteúdos desta página
==================================================*/
class DadosEspecialista_Meta_Box {
	private $screens = array(
		'especialista',
	);
	private $fields = array(
			array('id' => 'site','label' => 'Site','type' => 'text', 'class' => 'colmd4 colsm4 colxs12'),
			array('id' => 'email','label' => 'E-mail','type' => 'text', 'class' => 'colmd4 colsm4 colxs12'),
			array('id' => 'cidade','label' => 'Cidade','type' => 'text', 'class' => 'colmd4 colsm4 colxs12'),
			array('id' => 'instagram','label' => 'Instagram','type' => 'text', 'class' => 'colmd6 colsm6 colxs12'),
			array('id' => 'facebook','label' => 'Facebook','type' => 'text', 'class' => 'colmd6 colsm6 colxs12'),
			array('id' => 'crm','label' => 'CRM','type' => 'text', 'class' => 'colmd4 colsm4 colxs12'),
			array('id' => 'rqe','label' => 'RQE','type' => 'text', 'class' => 'colmd4 colsm4 colxs12'),
			array('id' => 'whatsapp','label' => 'Whatsapp','type' => 'text', 'class' => 'colmd4 colsm4 colxs12'),
		
			array('id' => 'endereco','label' => 'Endereço','type' => 'textarea', 'class' => 'colmd12 colsm12 colxs12'),
			array('id' => 'telefones','label' => 'Telefones ( 1 POR LINHA )','type' => 'textarea', 'class' => 'colmd12 colsm12 colxs12'),
			/*
			array('id' => 'texto','label' => 'Texto','type' => 'text', 'class' => 'colmd12 colsm12 colxs12'),
			array('id' => 'textarea','label' => 'Textarea','type' => 'textarea', 'class' => 'colmd6 colsm6 colxs12'),
			array('id' => 'arquivo','label' => 'Arquivo','type' => 'media', 'class' => 'colmd6 colsm6 colxs12'),
			array('id' => 'row','label' => ' ','type' => 'row', 'class' => 'row'),
			array('id' => 'wysiwyg','label' => 'Wysiwyg','type' => 'wpeditor', 'class' => 'colmd12 colsm12 colxs12'),
			array('id' => 'url','label' => 'Url','type' => 'url', 'class' => 'colmd4 colsm4 colxs12'),
			array('id' => 'checkbox','label' => 'Checkbox','type' => 'checkbox', 'class' => 'colmd4 colsm4 colxs12'),
			array('id' => 'color','label' => 'Color','type' => 'color', 'class' => 'colmd4 colsm4 colxs12'),
			array('id' => 'datatime','label' => 'Datatime','type' => 'datetime', 'class' => 'colmd4 colsm4 colxs12'),
			array('id' => 'datatime-local','label' => 'Datatime-local','type' => 'datetime-local', 'class' => 'colmd4 colsm4 colxs12'),
			array('id' => 'email','label' => 'Email','type' => 'email', 'class' => 'colmd4 colsm4 colxs12'),
			array('id' => 'mes','label' => 'Mes','type' => 'month', 'class' => 'colmd4 colsm4 colxs12'),
			array('id' => 'numero','label' => 'Numero','type' => 'number', 'class' => 'colmd4 colsm4 colxs12'),
			array('id' => 'senha','label' => 'Senha','type' => 'password', 'class' => 'colmd4 colsm4 colxs12'),
			array('id' => 'range','label' => 'Range','type' => 'range', 'class' => 'colmd4 colsm4 colxs12'),
			array('id' => 'select','label' => 'Select','type' => 'select','options' => array('select valor 1','select valor 2',), 'class' => 'colmd4 colsm4 colxs12'),
			array('id' => 'telefone','label' => 'Telefone','type' => 'tel', 'class' => 'colmd6 colsm6 colxs12'),
			array('id' => 'time','label' => 'Time','type' => 'time', 'class' => 'colmd6 colsm6 colxs12'),
			array('id' => 'semana','label' => 'Semana','type' => 'week', 'class' => 'colmd6 colsm6 colxs12'),
			array('id' => 'radio','label' => 'Radio','type' => 'radio','options' => array('valor 1','Valor 2',), 'class' => 'colmd4 colsm4 colxs12'),
			*/
	);
	public
	function __construct() {
		add_action( 'add_meta_boxes', array( $this, 'add_meta_boxes' ) );
		add_action( 'admin_footer', array( $this, 'admin_footer' ) );
		add_action( 'save_post', array( $this, 'save_post' ) );
	}
	public
	function add_meta_boxes() {
		foreach ( $this->screens as $screen ) {
			add_meta_box(
				'DadosEspecialista-metabox',
				__( 'Outros conteúdos desta página', 'prefix' ),
				array( $this, 'add_meta_box_callback' ),
				$screen,
				'advanced',
				'default'
			);
		}
	}
	public
	function add_meta_box_callback( $post ) {
		wp_nonce_field( 'DadosEspecialista_metabox_data', 'DadosEspecialista_metabox_nonce' );
		$this->generate_fields( $post );
	}
	public
	function admin_footer() {
		?>
		<script>
			jQuery(document).ready(function($){
				if ( typeof wp.media !== 'undefined' ) {
					var _custom_media = true,
					_orig_send_attachment = wp.media.editor.send.attachment;
					$('.DadosEspecialista_metabox-metabox-media').click(function(e) {
						var send_attachment_bkp = wp.media.editor.send.attachment;
						var button = $(this);
						var id = button.attr('id').replace('_button', '');
						_custom_media = true;
							wp.media.editor.send.attachment = function(props, attachment){
							if ( _custom_media ) {
								$("#"+id).val(attachment.url);
								$('#img-'+id).attr('src', attachment.url);
							} else {
								return _orig_send_attachment.apply( this, [props, attachment] );
							};
						}
						wp.media.editor.open(button);
						return false;
					});
					$('.add_media').on('click', function(){
						_custom_media = false;
					});
				}
			});
		</script>
		<?php
	}
	public
	function generate_fields( $post ) {
		$output = '';
		foreach ( $this->fields as $field ) {
			if($field['class']=='row'){
				$label = '</div><div class="row"><div>';
			} else {
				$label = '<div class="' . $field['class'] . '"><label class="' . $field['id'] . '" for="' . $field['id'] . '">' . $field['label'] . '</label>';
			}
			$db_value = get_post_meta( $post->ID, $field['id'], true );
			switch ( $field['type'] ) {
				case 'checkbox':
					$input = sprintf(
						'<input %s id="%s" name="%s" type="checkbox" value="1">',
						$db_value === '1' ? 'checked' : '',
						$field['id'],
						$field['id']
					);
					break;
				case 'media':
					$input = sprintf(
						'<div class="col100"><img src="%s" id="img-%s" alt="img" class="col100"></div><div class="row"><div class="colmd8 colsm8 colxs12 pr0"><input class="regular-text" id="%s" name="%s" type="text" value="%s"></div><div class="pl0 colmd4 colsm4 colxs12"><input class="button intro_metabox-metabox-media btn col100" id="%s_button" name="%s_button" type="button" value="Upload" /></div></div>',
						$db_value,
						$field['id'],
						$field['id'],
						$field['id'],
						$db_value,
						$field['id'],
						$field['id']
					);
					break;
				case 'radio':
					$input = '<fieldset>';
					$input .= '<legend class="radio screen-reader-text">' . $field['label'] . '</legend>';
					$i = 0;
					foreach ( $field['options'] as $key => $value ) {
						$field_value = !is_numeric( $key ) ? $key : $value;
						$input .= sprintf(
							'<label class="radio"><input %s id="%s" name="%s" type="radio" class="radio" value="%s"> %s</label>%s',
							$db_value === $field_value ? 'checked' : '',
							$field['id'],
							$field['id'],
							$field_value,
							$value,
							$i < count( $field['options'] ) - 1 ? ' &nbsp; ' : ''
						);
						$i++;
					}
					$input .= '</fieldset>';
					break;
				case 'select':
					$input = sprintf(
						'<select id="%s" name="%s">',
						$field['id'],
						$field['id']
					);
					foreach ( $field['options'] as $key => $value ) {
						$field_value = !is_numeric( $key ) ? $key : $value;
						$input .= sprintf(
							'<option %s value="%s">%s</option>',
							$db_value === $field_value ? 'selected' : '',
							$field_value,
							$value
						);
					}
					$input .= '</select>';
					break;
				case 'textarea':
					$input = sprintf(
						'<textarea class="large-text" id="%s" name="%s" rows="5">%s</textarea>',
						$field['id'],
						$field['id'],
						$db_value
					);
					break;
				
				case 'row':
					$input = sprintf(
						'<hr id="%s">',
						$field['id'],
						$db_value
					);
					break;
				case 'wpeditor':
					ob_start();
					//if($db_value == ""){$db_value = '[gallery link="none" columns="9" size="medium" ids="5"]';}
					wp_editor( 
						$db_value, 
						$field['id'], 
						array(
						'textarea_name' => $field['id'],
						'media_buttons' => false,
						//'teeny' => true,
						'tinymce' => true,
						'quicktags' => false,
						'textarea_rows' => 8,
					) );
					$input = ob_get_clean();
					break;
				default:
					$input = sprintf(
						'<input %s id="%s" name="%s" type="%s" value="%s">',
						$field['type'] !== 'color' ? 'class="regular-text"' : '',
						$field['id'],
						$field['id'],
						$field['type'],
						$db_value
					);
			}
			$output .= $this->row_format( $label, $input );
		}
		echo '<div class="row">' . $output . '</div><style>img[src=""]{opacity: 0;visibility: hidden;}</style>';
	}
	public
	function row_format( $label, $input ) {
		return sprintf(
			' %s %s </div> ',
			$label,
			$input
		);
	}
	public
	function save_post( $post_id ) {
		if ( !isset( $_POST['DadosEspecialista_metabox_nonce'] ) )
			return $post_id;
		$nonce = $_POST['DadosEspecialista_metabox_nonce'];
		if ( !wp_verify_nonce( $nonce, 'DadosEspecialista_metabox_data' ) )
			return $post_id;
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )
			return $post_id;
		foreach ( $this->fields as $field ) {
			if ( isset( $_POST[$field['id']] ) ) {
				switch ( $field['type'] ) {
					case 'email':
						$_POST[$field['id']] = sanitize_email( $_POST[$field['id']] );
						break;
					case 'text':
						$_POST[$field['id']] = sanitize_text_field( $_POST[$field['id']] );
						break;
				}
				update_post_meta( $post_id, $field['id'], $_POST[$field['id']] );
			} else if ( $field['type'] === 'checkbox' ) {
				update_post_meta( $post_id, $field['id'], '0' );
			}
		}
	}
}
new DadosEspecialista_Meta_Box;


/*=========================================
//		tratamento especialista
=========================================*/
class tratamentoMetabox {
	private $screen = array(
		'especialista',
	);
	private $meta_fields = array(
		array(
			'label' => 'Tratamento',
			'id' => 'tratamento',
			'type' => 'select',
			'options' => array(
				'Dr.',
				'Dra.',
			),
		),
	);
	public function __construct() {
		add_action( 'add_meta_boxes', array( $this, 'add_meta_boxes' ) );
		add_action( 'save_post', array( $this, 'save_fields' ) );
	}
	public function add_meta_boxes() {
		foreach ( $this->screen as $single_screen ) {
			add_meta_box(
				'tratamento',
				__( 'Tratamento', 'THEME_NS' ),
				array( $this, 'meta_box_callback' ),
				$single_screen,
				'side',
				'high'
			);
		}
	}
	public function meta_box_callback( $post ) {
		wp_nonce_field( 'tratamento_data', 'tratamento_nonce' );
		$this->field_generator( $post );
	}
	public function field_generator( $post ) {
		$output = '';
		foreach ( $this->meta_fields as $meta_field ) {
			$label = '<label for="' . $meta_field['id'] . '">' . $meta_field['label'] . '</label>';
			$meta_value = get_post_meta( $post->ID, $meta_field['id'], true );
			if ( empty( $meta_value ) ) {if ( isset( $meta_field['default'] ) ) {$meta_value = $meta_field['default'];}}
			switch ( $meta_field['type'] ) {
				case 'select':
					$input = sprintf(
						'<select id="%s" name="%s">',
						$meta_field['id'],
						$meta_field['id']
					);
					foreach ( $meta_field['options'] as $key => $value ) {
						$meta_field_value = !is_numeric( $key ) ? $key : $value;
						$input .= sprintf(
							'<option %s value="%s">%s</option>',
							$meta_value === $meta_field_value ? 'selected' : '',
							$meta_field_value,
							$value
						);
					}
					$input .= '</select>';
					break;
				default:
					$input = sprintf(
						'<input %s id="%s" name="%s" type="%s" value="%s">',
						$meta_field['type'] !== 'color' ? 'style="width: 100%"' : '',
						$meta_field['id'],
						$meta_field['id'],
						$meta_field['type'],
						$meta_value
					);
			}
			$output .= $this->format_rows( $label, $input );
		}
		echo '<table class="form-table"><tbody>' . $output . '</tbody></table>';
	}
	public function format_rows( $label, $input ) {
		return '<tr><!-- <th>'.$label.'</th> --><td>'.$input.'</td></tr>';
	}
	public function save_fields( $post_id ) {
		if ( ! isset( $_POST['tratamento_nonce'] ) )
			return $post_id;
		$nonce = $_POST['tratamento_nonce'];
		if ( !wp_verify_nonce( $nonce, 'tratamento_data' ) )
			return $post_id;
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )
			return $post_id;
		foreach ( $this->meta_fields as $meta_field ) {
			if ( isset( $_POST[ $meta_field['id'] ] ) ) {
				switch ( $meta_field['type'] ) {
					case 'email':
						$_POST[ $meta_field['id'] ] = sanitize_email( $_POST[ $meta_field['id'] ] );
						break;
					case 'text':
						$_POST[ $meta_field['id'] ] = sanitize_text_field( $_POST[ $meta_field['id'] ] );
						break;
				}
				update_post_meta( $post_id, $meta_field['id'], $_POST[ $meta_field['id'] ] );
			} else if ( $meta_field['type'] === 'checkbox' ) {
				update_post_meta( $post_id, $meta_field['id'], '0' );
			}
		}
	}
}
if (class_exists('tratamentoMetabox')) {
	new tratamentoMetabox;
};