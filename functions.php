<?php
function hybrid_theme_setup() {
	/**
	 * Add diverse common support
	 *
	 * 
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