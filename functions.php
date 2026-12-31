<?php
add_action( 'wp_enqueue_scripts', 'chashnibazar_woodmart_child_styles', 10010 );
function chashnibazar_woodmart_child_styles() {
    wp_enqueue_style(
        'woodmart-child-style',
        get_stylesheet_directory_uri() . '/style.css',
        array( 'woodmart-style' ),
        wp_get_theme()->get( 'Version' )
    );
}
