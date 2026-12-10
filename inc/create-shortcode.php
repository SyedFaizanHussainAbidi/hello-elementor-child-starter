<?php
/**
 * [hec_projects] shortcode: a responsive grid of recent projects.
 *
 * Usage (in an Elementor Shortcode widget, the Classic Editor or a template):
 *     [hec_projects]
 *     [hec_projects count="6" type="web-design" columns="3"]
 *
 * Attributes:
 * - count   Number of projects, 1-24. Default 3.
 * - type    Project Type slug to filter by. Default: all.
 * - columns Grid columns on desktop, 1-4. Default 3.
 *
 * @package HelloElementorChild
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Clean and limit the shortcode attributes.
 *
 * @param array<string, mixed>|string $atts Raw attributes from the editor.
 * @return array{count: int, type: string, columns: int}
 */
function hello_child_projects_shortcode_atts( $atts ): array {
	$atts = shortcode_atts(
		array(
			'count'   => 3,
			'type'    => '',
			'columns' => 3,
		),
		is_array( $atts ) ? $atts : array(),
		'hec_projects'
	);

	return array(
		'count'   => min( 24, max( 1, (int) $atts['count'] ) ),
		'type'    => sanitize_title( (string) $atts['type'] ),
		'columns' => min( 4, max( 1, (int) $atts['columns'] ) ),
	);
}

/**
 * Render the [hec_projects] shortcode.
 *
 * Shortcodes must return their HTML, not echo it. Every dynamic value is
 * escaped at output.
 *
 * @param array<string, mixed>|string $atts Raw attributes.
 */
function hello_child_projects_shortcode( $atts = array() ): string {
	$args = hello_child_projects_shortcode_atts( $atts );

	$query_args = array(
		'post_type'           => 'hec_project',
		'post_status'         => 'publish',
		'posts_per_page'      => $args['count'],
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true, // No pagination, so skip the count query.
	);

	if ( '' !== $args['type'] ) {
		// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Single term filter on a small post type.
		$query_args['tax_query'] = array(
			array(
				'taxonomy' => 'hec_project_type',
				'field'    => 'slug',
				'terms'    => $args['type'],
			),
		);
	}

	$projects = new WP_Query( $query_args );

	if ( ! $projects->have_posts() ) {
		return '<p class="hec-projects__empty">' . esc_html__( 'No projects found.', 'hello-elementor-child' ) . '</p>';
	}

	$html = '<div class="hec-projects hec-projects--cols-' . esc_attr( (string) $args['columns'] ) . '">';

	while ( $projects->have_posts() ) {
		$projects->the_post();

		$html .= '<article class="hec-projects__item">';
		$html .= '<a class="hec-projects__link" href="' . esc_url( get_permalink() ) . '">';

		if ( has_post_thumbnail() ) {
			$html .= get_the_post_thumbnail(
				null,
				'hec-card',
				array(
					'class'   => 'hec-projects__image',
					'loading' => 'lazy',
				)
			);
		}

		$html .= '<h3 class="hec-projects__title">' . esc_html( get_the_title() ) . '</h3>';
		$html .= '</a>';
		$html .= '<p class="hec-projects__excerpt">' . esc_html( wp_strip_all_tags( get_the_excerpt() ) ) . '</p>';
		$html .= '</article>';
	}

	$html .= '</div>';

	wp_reset_postdata();

	return $html;
}
add_shortcode( 'hec_projects', 'hello_child_projects_shortcode' );
