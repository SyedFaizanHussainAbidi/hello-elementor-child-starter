<?php
/**
 * Custom Elementor module: registers the "Info Box" widget.
 *
 * Nothing in this file runs unless Elementor is active: the widget class is
 * only loaded inside Elementor's own "elementor/widgets/register" hook, so the
 * theme never fatals when Elementor is deactivated.
 *
 * Add more widgets by creating a class in inc/widgets/ and adding it to the
 * list in hello_child_register_elementor_widgets().
 *
 * @package HelloElementorChild
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add a "Child Theme" category to the Elementor widget panel.
 *
 * @param object $elements_manager Elementor\Elements_Manager instance.
 */
function hello_child_register_elementor_category( $elements_manager ): void {
	$elements_manager->add_category(
		'hec-widgets',
		array(
			'title' => esc_html__( 'Child Theme', 'hello-elementor-child' ),
			'icon'  => 'eicon-folder',
		)
	);
}
add_action( 'elementor/elements/categories_registered', 'hello_child_register_elementor_category' );

/**
 * Load and register the child theme widgets.
 *
 * @param object $widgets_manager Elementor\Widgets_Manager instance.
 */
function hello_child_register_elementor_widgets( $widgets_manager ): void {
	$widgets = array(
		'class-hello-child-info-box-widget.php' => 'Hello_Child_Info_Box_Widget',
	);

	foreach ( $widgets as $file => $class_name ) {
		$path = HELLO_CHILD_DIR . '/inc/widgets/' . $file;
		if ( ! is_readable( $path ) ) {
			continue;
		}
		require_once $path;
		if ( class_exists( $class_name ) ) {
			$widgets_manager->register( new $class_name() );
		}
	}
}
add_action( 'elementor/widgets/register', 'hello_child_register_elementor_widgets' );
