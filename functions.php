<?php
function hybrid_theme_setup() {
	/**
	 * Add diverse common support
	 */
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);

	register_nav_menus(
		array(
			'main' => esc_html__( 'Primary', 'me-starter' ),
		)
	);
}
add_action( 'after_setup_theme', 'hybrid_theme_setup' );

// register entry points
function hybrid_theme_register() {
    wp_register_style( 'maincss', get_template_directory_uri() . '/dist/css/main.css');
    wp_register_script( 'mainjs', get_template_directory_uri() . '/dist/js/main.js','','1.0', true );
}
add_action( 'wp_enqueue_scripts', 'hybrid_theme_register' );

// enqueue new entry points
function hybrid_theme_enqueue() {
    wp_enqueue_style('maincss');
    wp_enqueue_script('mainjs');
}
add_action('wp_enqueue_scripts', 'hybrid_theme_enqueue');



function register_custom_block_style()
{
    register_block_style(
        'core/image',
            array(
                'name' => 'rounded',
                'label' => ('Rounded'),
            )
    );
}
;
add_action('init', 'register_custom_block_style');


/* 
* disable file editor 
*/
define( 'DISALLOW_FILE_EDIT', true );

?>