<?php
/**
 * Theme setup: translations, image sizes, menus and body classes.
 *
 * @package HelloElementorChild
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register translations, a custom image size and a footer menu location.
 *
 * Priority 20 runs after the parent theme's own setup.
 */
function hello_child_theme_setup(): void {
	load_child_theme_textdomain( 'hello-elementor-child', HELLO_CHILD_DIR . '/languages' );

	// Card thumbnail for blog and project grids (hard crop).
	add_image_size( 'hec-card', 600, 400, true );

	// Extra menu location that Elementor's Nav Menu widget can use.
	register_nav_menus(
		array(
			'hec-footer' => esc_html__( 'Footer Menu (Child)', 'hello-elementor-child' ),
		)
	);
}
add_action( 'after_setup_theme', 'hello_child_theme_setup', 20 );

/**
 * Show the custom image size in the media "Size" dropdown.
 *
 * @param array<string, string> $sizes Existing size labels.
 * @return array<string, string>
 */
function hello_child_image_size_names( array $sizes ): array {
	$sizes['hec-card'] = __( 'Card (600x400)', 'hello-elementor-child' );
	return $sizes;
}
add_filter( 'image_size_names_choose', 'hello_child_image_size_names' );

/**
 * Add a body class only when Elementor is active, so CSS can target it safely.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function hello_child_body_class( array $classes ): array {
	if ( did_action( 'elementor/loaded' ) ) {
		$classes[] = 'hec-elementor-active';
	}
	return $classes;
}
add_filter( 'body_class', 'hello_child_body_class' );
