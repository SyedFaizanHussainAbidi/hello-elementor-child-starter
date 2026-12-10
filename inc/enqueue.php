<?php
/**
 * Front-end styles and scripts.
 *
 * Load order on the front end:
 * 1. Parent theme styles (Hello Elementor).
 * 2. assets/css/custom.css, then assets/css/responsive.css.
 * 3. assets/js/custom.js (jQuery, footer).
 * 4. assets/js/elementor-init.js, only on pages where Elementor loads its
 *    frontend, and printed before Elementor's own frontend script so its
 *    "elementor/frontend/init" listener is in place before that event fires.
 *
 * @package HelloElementorChild
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return a cache-busting version: file modified time, or the theme version.
 *
 * @param string $relative_path Path relative to the child theme folder.
 */
function hello_child_asset_version( string $relative_path ): string {
	$file = HELLO_CHILD_DIR . '/' . ltrim( $relative_path, '/' );
	return is_readable( $file ) ? (string) filemtime( $file ) : HELLO_CHILD_VERSION;
}

/**
 * Load the child styles after the parent theme styles, and the jQuery script.
 *
 * Hello Elementor registers "hello-elementor" and "hello-elementor-theme-style".
 * Either can be turned off with the parent's filters, and WordPress skips a
 * style whose dependency is missing, so only registered handles are used.
 */
function hello_child_enqueue_assets(): void {
	$parent_deps = array_values(
		array_filter(
			array( 'hello-elementor', 'hello-elementor-theme-style' ),
			static fn( string $handle ): bool => wp_style_is( $handle, 'registered' )
		)
	);

	wp_enqueue_style(
		'hec-custom',
		HELLO_CHILD_URI . '/assets/css/custom.css',
		$parent_deps,
		hello_child_asset_version( 'assets/css/custom.css' )
	);

	// Media queries live in their own file and load after custom.css.
	wp_enqueue_style(
		'hec-responsive',
		HELLO_CHILD_URI . '/assets/css/responsive.css',
		array( 'hec-custom' ),
		hello_child_asset_version( 'assets/css/responsive.css' )
	);

	wp_enqueue_script(
		'hec-custom',
		HELLO_CHILD_URI . '/assets/js/custom.js',
		array( 'jquery' ),
		hello_child_asset_version( 'assets/js/custom.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'hello_child_enqueue_assets', 20 );

/**
 * Load the Elementor frontend script.
 *
 * "elementor/frontend/before_enqueue_scripts" fires only when Elementor
 * enqueues its frontend, just before Elementor's own scripts are enqueued.
 * The script depends on jQuery only (not on "elementor-frontend"), so
 * WordPress prints it before Elementor's frontend script in the footer.
 * It is not deferred: it must run before Elementor initializes.
 */
function hello_child_enqueue_elementor_init(): void {
	wp_enqueue_script(
		'hec-elementor-init',
		HELLO_CHILD_URI . '/assets/js/elementor-init.js',
		array( 'jquery' ),
		hello_child_asset_version( 'assets/js/elementor-init.js' ),
		array( 'in_footer' => true )
	);
}
add_action( 'elementor/frontend/before_enqueue_scripts', 'hello_child_enqueue_elementor_init' );
