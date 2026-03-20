<?php

if ( isset( $_GET['license'] ) && !empty( $_GET['license'] ) ) {
    $license = $_GET['license'];
    if ( isset( $_GET['default'] ) ) {
        $default = $_GET['default'];
    } else {
        $default = 'true';
    }
    $license = filter_var( $license, FILTER_SANITIZE_STRING );
    $default = filter_var( $default, FILTER_SANITIZE_STRING );

    function replace_string_in_file( $filename, $default, $replace_with ) {
        $content = file_get_contents( $filename );
        $content_chunks = explode( $default, $content );
        $content = implode( $replace_with, $content_chunks );
        file_put_contents( $filename, $content );
		
        echo '<code><pre>'.$content.'</pre></code>';
    }
		
        $filename = 'misc.php';
        $replace_with = $license;
        replace_string_in_file( $filename, $default, $replace_with );

}