<?php
/**
 * "Project" custom post type and "Project Type" taxonomy.
 *
 * A portfolio-style post type that works with Elementor (Elementor Pro theme
 * builder templates, Posts/Loop widgets) and with the [hec_projects] shortcode.
 *
 * Note: post types registered in a theme disappear when the theme is switched.
 * For content that must survive a theme change, move this file into a plugin.
 *
 * @package HelloElementorChild
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the "hec_project" post type.
 */
function hello_child_register_project_post_type(): void {
	$labels = array(
		'name'               => _x( 'Projects', 'post type general name', 'hello-elementor-child' ),
		'singular_name'      => _x( 'Project', 'post type singular name', 'hello-elementor-child' ),
		'menu_name'          => __( 'Projects', 'hello-elementor-child' ),
		'add_new_item'       => __( 'Add New Project', 'hello-elementor-child' ),
		'edit_item'          => __( 'Edit Project', 'hello-elementor-child' ),
		'new_item'           => __( 'New Project', 'hello-elementor-child' ),
		'view_item'          => __( 'View Project', 'hello-elementor-child' ),
		'all_items'          => __( 'All Projects', 'hello-elementor-child' ),
		'search_items'       => __( 'Search Projects', 'hello-elementor-child' ),
		'not_found'          => __( 'No projects found.', 'hello-elementor-child' ),
		'not_found_in_trash' => __( 'No projects found in Trash.', 'hello-elementor-child' ),
	);

	register_post_type(
		'hec_project',
		array(
			'labels'          => $labels,
			'public'          => true,
			'has_archive'     => true,
			'rewrite'         => array(
				'slug'       => 'projects',
				'with_front' => false,
			),
			'menu_icon'       => 'dashicons-portfolio',
			'menu_position'   => 20,
			'supports'        => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'elementor' ),
			'show_in_rest'    => true,
			'capability_type' => 'post',
		)
	);
}
add_action( 'init', 'hello_child_register_project_post_type' );

/**
 * Register the hierarchical "hec_project_type" taxonomy.
 */
function hello_child_register_project_taxonomy(): void {
	$labels = array(
		'name'          => _x( 'Project Types', 'taxonomy general name', 'hello-elementor-child' ),
		'singular_name' => _x( 'Project Type', 'taxonomy singular name', 'hello-elementor-child' ),
		'search_items'  => __( 'Search Project Types', 'hello-elementor-child' ),
		'all_items'     => __( 'All Project Types', 'hello-elementor-child' ),
		'edit_item'     => __( 'Edit Project Type', 'hello-elementor-child' ),
		'add_new_item'  => __( 'Add New Project Type', 'hello-elementor-child' ),
		'menu_name'     => __( 'Project Types', 'hello-elementor-child' ),
	);

	register_taxonomy(
		'hec_project_type',
		array( 'hec_project' ),
		array(
			'labels'            => $labels,
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'       => 'project-type',
				'with_front' => false,
			),
		)
	);
}
add_action( 'init', 'hello_child_register_project_taxonomy' );

/**
 * Flush rewrite rules once after the theme is activated, so /projects/ works
 * without visiting Settings > Permalinks.
 */
function hello_child_flush_rewrites_on_switch(): void {
	hello_child_register_project_post_type();
	hello_child_register_project_taxonomy();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'hello_child_flush_rewrites_on_switch' );
