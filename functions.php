<?php
/**
 * Hello Elementor Child Starter: theme bootstrap.
 *
 * This file only defines constants, sets up the Classic Editor and loads
 * small single-purpose modules from inc/. Feature code lives in those
 * modules, so functions.php stays short and easy to review.
 *
 * @package HelloElementorChild
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Block direct access.
}

define( 'HELLO_CHILD_VERSION', '1.0.0' );
define( 'HELLO_CHILD_DIR', get_stylesheet_directory() );
define( 'HELLO_CHILD_URI', get_stylesheet_directory_uri() );

/*
 * -------------------------------------------------------------------------
 * Classic Editor setup
 * -------------------------------------------------------------------------
 * Many Elementor sites edit page layouts in Elementor and only need a simple
 * editor for posts. These two filters switch WordPress back to the Classic
 * Editor for posts and the classic Widgets screen, without installing the
 * Classic Editor plugins.
 *
 * To keep the block editor, add this to a small plugin or mu-plugin:
 *     add_filter( 'hello_child_enable_classic_editor', '__return_false' );
 */

/**
 * Whether the Classic Editor should be used.
 */
function hello_child_classic_editor_enabled(): bool {
	return (bool) apply_filters( 'hello_child_enable_classic_editor', true );
}

/**
 * Use the Classic Editor for posts, pages and custom post types.
 *
 * @param bool $use_block_editor Whether the block editor would be used.
 */
function hello_child_use_block_editor_for_post( bool $use_block_editor ): bool {
	return hello_child_classic_editor_enabled() ? false : $use_block_editor;
}
add_filter( 'use_block_editor_for_post', 'hello_child_use_block_editor_for_post', 100 );

/**
 * Use the classic Widgets screen instead of the block-based one.
 *
 * @param bool $use_widgets_block_editor Whether the widgets block editor would be used.
 */
function hello_child_use_widgets_block_editor( bool $use_widgets_block_editor ): bool {
	return hello_child_classic_editor_enabled() ? false : $use_widgets_block_editor;
}
add_filter( 'use_widgets_block_editor', 'hello_child_use_widgets_block_editor', 100 );

/*
 * -------------------------------------------------------------------------
 * Modules
 * -------------------------------------------------------------------------
 * Each file in inc/ does one job. Remove a line here to turn a feature off.
 */
$hello_child_modules = array(
	'theme-setup.php',      // Translations, image sizes, menus.
	'enqueue.php',          // CSS and JavaScript loading.
	'security.php',         // Small hardening tweaks.
	'create-post.php',      // "Project" post type and "Project Type" taxonomy.
	'create-shortcode.php', // [hec_projects] shortcode.
	'create-module.php',    // Custom Elementor widget (loads only with Elementor).
);

foreach ( $hello_child_modules as $hello_child_module ) {
	$hello_child_path = HELLO_CHILD_DIR . '/inc/' . $hello_child_module;
	if ( is_readable( $hello_child_path ) ) {
		require_once $hello_child_path;
	}
}
unset( $hello_child_modules, $hello_child_module, $hello_child_path );
