<?php

/*=========================================
//		
=========================================*/

add_action( 'show_user_profile', 'extra_user_profile_fields' );
add_action( 'edit_user_profile', 'extra_user_profile_fields' );

function extra_user_profile_fields( $user ) {
	?>
	<hr class="mt30">
<h3>
	<?php _e("Outras informações", "blank"); ?>
</h3>
<table class="form-table"><tr><th><label for="especialidade"><?php _e("Especialidade"); ?></label></th><td><input type="text" name="especialidade" id="especialidade" value="<?php echo esc_attr( get_the_author_meta( 'especialidade', $user->ID ) ); ?>" class="regular-text" /></td></tr><tr><th><label for="crm"><?php _e("CRM"); ?></label></th><td><input type="text" name="crm" id="crm" value="<?php echo esc_attr( get_the_author_meta( 'crm', $user->ID ) ); ?>" class="regular-text" /></td></tr><!--<tr><th><label for="doctoralia"><?php _e("Doctoralia"); ?></label></th><td><input type="text" name="doctoralia" id="doctoralia" value="<?php echo esc_attr( get_the_author_meta( 'doctoralia', $user->ID ) ); ?>" class="regular-text" /></td></tr><tr><th><label for="linkedIn"><?php _e("LinkedIn"); ?></label></th><td><input type="text" name="linkedIn" id="linkedIn" value="<?php echo esc_attr( get_the_author_meta( 'linkedIn', $user->ID ) ); ?>" class="regular-text" /><br /></td></tr><tr><th><label for="lattes"><?php _e("Lattes"); ?></label></th><td><input type="text" name="lattes" id="lattes" value="<?php echo esc_attr( get_the_author_meta( 'lattes', $user->ID ) ); ?>" class="regular-text" /></td></tr>--></table>
<?php
}
add_action( 'personal_options_update', 'save_extra_user_profile_fields' );
add_action( 'edit_user_profile_update', 'save_extra_user_profile_fields' );

function save_extra_user_profile_fields( $user_id ) {
    if ( !current_user_can( 'edit_user', $user_id ) ) { 
        return false; 
    }
    update_user_meta( $user_id, 'especialidade', $_POST['especialidade'] );
    update_user_meta( $user_id, 'crm', $_POST['crm'] );
    //update_user_meta( $user_id, 'doctoralia', $_POST['doctoralia'] );
    //update_user_meta( $user_id, 'linkedIn', $_POST['linkedIn'] );
    //update_user_meta( $user_id, 'lattes', $_POST['lattes'] );
}

/* =================================================
 //  
==================================================*/
function display_user_custom_column_init(){
    add_filter( 'manage_users_columns', 'display_user_add_column' );    
    add_action( 'manage_users_custom_column', 'display_user_manage_column', 100, 3 );
}
add_action( 'admin_init', 'display_user_custom_column_init' );
function display_user_add_column( $columns ) {

    unset( $columns['name'] );
    $columns['custom_name']  = 'Nome';        
    return $columns;
}
function display_user_manage_column( $val, $column_name, $user_id ) {
    $last_first = '';
    if ( 'custom_name' == $column_name ):
        $display_name = get_the_author_meta( 'display_name', $user_id );
    endif;
    return $display_name;
}

function getFirstPara($string){
    $string = substr($string,0, strpos($string, "</p>")+4);
    return $string;
}
