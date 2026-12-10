<?php
/**
 * Small, low-risk hardening tweaks.
 *
 * These do not replace a security plugin, server hardening or updates.
 *
 * @package HelloElementorChild
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Hide the WordPress version from the page source and RSS feeds.
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

/**
 * Block anonymous access to the REST "users" endpoints to reduce
 * username enumeration. Logged-in users with list_users keep access.
 *
 * @param array<string, mixed> $endpoints Registered REST routes.
 * @return array<string, mixed>
 */
function hello_child_restrict_user_endpoints( array $endpoints ): array {
	if ( current_user_can( 'list_users' ) ) {
		return $endpoints;
	}
	foreach ( array_keys( $endpoints ) as $route ) {
		if ( str_starts_with( (string) $route, '/wp/v2/users' ) ) {
			unset( $endpoints[ $route ] );
		}
	}
	return $endpoints;
}
add_filter( 'rest_endpoints', 'hello_child_restrict_user_endpoints' );

/**
 * Stop "?author=1" redirects from revealing usernames to anonymous visitors.
 */
function hello_child_block_author_scan(): void {
	if ( is_admin() || is_user_logged_in() ) {
		return;
	}
	// Read-only check of a public query var; no data is stored or echoed.
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$author = isset( $_GET['author'] ) ? sanitize_text_field( wp_unslash( $_GET['author'] ) ) : '';
	if ( '' !== $author && ctype_digit( $author ) ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'hello_child_block_author_scan', 1 );
