<?php
/**
 * Smoke tests for Hello Elementor Child Starter.
 *
 * Runs without WordPress or Elementor: the WordPress and Elementor functions
 * the theme calls are replaced by small stubs below, so the checks focus on
 * the theme's own logic (escaping, sanitizing, capability checks, hooks).
 *
 * Run: php tests/smoke-test.php
 *
 * @package HelloElementorChild
 */

// phpcs:ignoreFile -- Test harness with stubs, not theme code.

declare( strict_types=1 );

namespace {

	define( 'ABSPATH', __DIR__ . '/' );

	$GLOBALS['t_hooks']   = array();
	$GLOBALS['t_styles']  = array();
	$GLOBALS['t_scripts'] = array();
	$GLOBALS['t_caps']    = array();
	$GLOBALS['t_logged']  = false;
	$GLOBALS['t_posts']   = array();
	$GLOBALS['t_actions'] = array();
	$GLOBALS['t_fails']   = 0;
	$GLOBALS['t_passes']  = 0;

	final class Test_Redirect extends \Exception {}

	// ---- WordPress stubs -------------------------------------------------
	function get_stylesheet_directory() { return dirname( __DIR__ ); }
	function get_stylesheet_directory_uri() { return 'https://example.test/wp-content/themes/hello-elementor-child-starter'; }
	function add_action( $hook, $cb, $prio = 10, $args = 1 ) { $GLOBALS['t_hooks'][ $hook ][] = $cb; return true; }
	function add_filter( $hook, $cb, $prio = 10, $args = 1 ) { $GLOBALS['t_hooks'][ $hook ][] = $cb; return true; }
	function remove_action( $hook, $cb ) { return true; }
	function apply_filters( $hook, $value, ...$args ) {
		foreach ( $GLOBALS['t_hooks'][ $hook ] ?? array() as $cb ) { $value = $cb( $value, ...$args ); }
		return $value;
	}
	function did_action( $hook ) { return $GLOBALS['t_actions'][ $hook ] ?? 0; }
	function __( $t, $d = null ) { return $t; }
	function _x( $t, $c, $d = null ) { return $t; }
	function esc_html__( $t, $d = null ) { return esc_html( $t ); }
	function esc_html( $t ) { return htmlspecialchars( (string) $t, ENT_QUOTES, 'UTF-8' ); }
	function esc_attr( $t ) { return htmlspecialchars( (string) $t, ENT_QUOTES, 'UTF-8' ); }
	function esc_url( $u ) { return preg_match( '#^https?://#', (string) $u ) ? htmlspecialchars( (string) $u, ENT_QUOTES, 'UTF-8' ) : ''; }
	function wp_kses_post( $h ) { return preg_replace( '#<script\b[^>]*>.*?</script>#is', '', (string) $h ); }
	function wpautop( $t ) { return '<p>' . $t . '</p>'; }
	function wp_strip_all_tags( $t ) { return strip_tags( (string) $t ); }
	function absint( $n ) { return abs( (int) $n ); }
	function sanitize_title( $t ) { return trim( preg_replace( '/[^a-z0-9_-]+/', '-', strtolower( strip_tags( (string) $t ) ) ), '-' ); }
	function sanitize_text_field( $t ) { return trim( strip_tags( (string) $t ) ); }
	function wp_unslash( $v ) { return is_string( $v ) ? stripslashes( $v ) : $v; }
	function shortcode_atts( $pairs, $atts, $name = '' ) {
		$out = array();
		foreach ( $pairs as $k => $v ) { $out[ $k ] = array_key_exists( $k, $atts ) ? $atts[ $k ] : $v; }
		return $out;
	}
	function add_shortcode( $tag, $cb ) { $GLOBALS['t_shortcodes'][ $tag ] = $cb; }
	function wp_style_is( $h, $list = 'enqueued' ) { return 'hello-elementor' === $h; }
	function wp_enqueue_style( $h, $src, $deps = array(), $ver = false ) { $GLOBALS['t_styles'][ $h ] = compact( 'src', 'deps', 'ver' ); }
	function wp_enqueue_script( $h, $src, $deps = array(), $ver = false, $args = array() ) { $GLOBALS['t_scripts'][ $h ] = compact( 'src', 'deps', 'ver', 'args' ); }
	function current_user_can( $cap ) { return in_array( $cap, $GLOBALS['t_caps'], true ); }
	function is_admin() { return false; }
	function is_user_logged_in() { return $GLOBALS['t_logged']; }
	function home_url( $p = '' ) { return 'https://example.test' . $p; }
	function wp_safe_redirect( $url, $status = 302 ) { throw new Test_Redirect( $url . ' ' . $status ); }
	function load_child_theme_textdomain( $d, $p ) { return true; }
	function add_image_size( ...$a ) {}
	function register_nav_menus( $m ) {}
	function register_post_type( $t, $a ) { $GLOBALS['t_cpt'][ $t ] = $a; }
	function register_taxonomy( $t, $o, $a ) { $GLOBALS['t_tax'][ $t ] = $a; }
	function flush_rewrite_rules() {}
	function has_post_thumbnail() { return false; }
	function get_the_post_thumbnail( ...$a ) { return ''; }
	function get_permalink() { return $GLOBALS['t_current']['url']; }
	function get_the_title() { return $GLOBALS['t_current']['title']; }
	function get_the_excerpt() { return $GLOBALS['t_current']['excerpt']; }
	function wp_reset_postdata() {}

	class WP_Query {
		public array $args;
		private int $i = 0;
		public function __construct( array $args ) { $this->args = $args; $GLOBALS['t_last_query'] = $args; }
		public function have_posts(): bool { return $this->i < count( $GLOBALS['t_posts'] ); }
		public function the_post(): void { $GLOBALS['t_current'] = $GLOBALS['t_posts'][ $this->i++ ]; }
	}

	// ---- Helpers -------------------------------------------------------
	function check( bool $ok, string $label ): void {
		if ( $ok ) { $GLOBALS['t_passes']++; echo "PASS  $label\n"; }
		else { $GLOBALS['t_fails']++; echo "FAIL  $label\n"; }
	}
	function run_hook( string $hook, ...$args ) {
		foreach ( $GLOBALS['t_hooks'][ $hook ] ?? array() as $cb ) { $cb( ...$args ); }
	}
}

// ---- Elementor stubs -----------------------------------------------------
namespace Elementor {
	class Controls_Manager {
		const TAB_CONTENT = 'content';
		const TEXT        = 'text';
		const TEXTAREA    = 'textarea';
		const SWITCHER    = 'switcher';
		const URL         = 'url';
	}
	abstract class Widget_Base {
		public array $t_settings = array();
		public array $t_controls = array();
		private array $attrs     = array();
		public function get_id() { return 'abc123'; }
		public function get_settings_for_display() { return $this->t_settings; }
		public function start_controls_section( $id, $args ) {}
		public function end_controls_section() {}
		public function add_control( $id, $args ) { $this->t_controls[ $id ] = $args; }
		public function add_link_attributes( $key, $link ) { $this->attrs[ $key ]['href'] = esc_url( $link['url'] ); }
		public function add_render_attribute( $key, $attr, $value ) { $this->attrs[ $key ][ $attr ] = esc_attr( $value ); }
		public function print_render_attribute_string( $key ) {
			foreach ( $this->attrs[ $key ] ?? array() as $a => $v ) { echo $a . '="' . $v . '" '; }
		}
		public function t_render(): string { ob_start(); $this->render(); return (string) ob_get_clean(); }
		public function t_register_controls(): void { $this->register_controls(); }
		abstract protected function render();
	}
}

namespace {
	require dirname( __DIR__ ) . '/functions.php';

	echo "Hello Elementor Child Starter smoke tests\n\n";

	// Classic Editor.
	check( false === apply_filters( 'use_block_editor_for_post', true ), 'Classic Editor is used for posts by default' );
	check( false === apply_filters( 'use_widgets_block_editor', true ), 'Classic Widgets screen is used by default' );
	add_filter( 'hello_child_enable_classic_editor', '__return_false_stub' );
	function __return_false_stub() { return false; }
	check( true === hello_child_use_block_editor_for_post( true ), 'hello_child_enable_classic_editor filter can turn the Classic Editor off' );
	$GLOBALS['t_hooks']['hello_child_enable_classic_editor'] = array();

	// Enqueue.
	run_hook( 'wp_enqueue_scripts' );
	check( array( 'hello-elementor' ) === ( $GLOBALS['t_styles']['hec-custom']['deps'] ?? null ), 'custom.css depends only on registered parent handles' );
	check( array( 'hec-custom' ) === ( $GLOBALS['t_styles']['hec-responsive']['deps'] ?? null ), 'responsive.css loads after custom.css' );
	check( array( 'jquery' ) === ( $GLOBALS['t_scripts']['hec-custom']['deps'] ?? null ), 'custom.js depends on jQuery' );
	check( ! isset( $GLOBALS['t_scripts']['hec-elementor-init'] ), 'elementor-init.js is not loaded on wp_enqueue_scripts' );
	run_hook( 'elementor/frontend/before_enqueue_scripts' );
	$init = $GLOBALS['t_scripts']['hec-elementor-init'] ?? array();
	check( array( 'jquery' ) === ( $init['deps'] ?? null ), 'elementor-init.js loads on Elementor pages and does not depend on elementor-frontend' );
	check( empty( $init['args']['strategy'] ), 'elementor-init.js is not deferred (must run before Elementor init)' );

	// Post type and taxonomy.
	run_hook( 'init' );
	check( isset( $GLOBALS['t_cpt']['hec_project'] ) && 'post' === $GLOBALS['t_cpt']['hec_project']['capability_type'], 'Project post type registered with standard post capabilities' );
	check( isset( $GLOBALS['t_tax']['hec_project_type'] ), 'Project Type taxonomy registered' );

	// Shortcode attribute sanitizing.
	$atts = hello_child_projects_shortcode_atts( array( 'count' => '999', 'type' => '<script>x</script>Web Design', 'columns' => '-7' ) );
	check( 24 === $atts['count'], 'count is capped at 24' );
	check( 1 === $atts['columns'], 'columns is clamped to 1-4' );
	check( false === strpos( $atts['type'], '<' ), 'type is sanitized to a slug' );

	// Shortcode output escaping.
	$GLOBALS['t_posts'] = array(
		array( 'title' => '<img src=x onerror=alert(1)>', 'url' => 'javascript:alert(1)', 'excerpt' => '<b>Hi</b>' ),
	);
	$html = $GLOBALS['t_shortcodes']['hec_projects']( array( 'type' => 'branding' ) );
	check( false === strpos( $html, '<img src=x' ), 'shortcode escapes post titles' );
	check( false === strpos( $html, 'javascript:' ), 'shortcode escapes URLs' );
	check( 'publish' === $GLOBALS['t_last_query']['post_status'], 'shortcode only queries published projects' );
	check( 'branding' === $GLOBALS['t_last_query']['tax_query'][0]['terms'], 'shortcode filters by sanitized type slug' );
	$GLOBALS['t_posts'] = array();
	check( false !== strpos( $GLOBALS['t_shortcodes']['hec_projects']( '' ), 'No projects found.' ), 'shortcode handles empty results and string attributes' );

	// Security: REST users endpoints.
	$routes = array( '/wp/v2/users' => 1, '/wp/v2/users/(?P<id>[\d]+)' => 1, '/wp/v2/posts' => 1 );
	$GLOBALS['t_caps'] = array();
	$out = hello_child_restrict_user_endpoints( $routes );
	check( array( '/wp/v2/posts' ) === array_keys( $out ), 'anonymous users cannot reach /wp/v2/users routes' );
	$GLOBALS['t_caps'] = array( 'list_users' );
	check( 3 === count( hello_child_restrict_user_endpoints( $routes ) ), 'users with list_users keep /wp/v2/users routes' );
	$GLOBALS['t_caps'] = array();

	// Security: author scan.
	$_GET['author'] = '1';
	try {
		hello_child_block_author_scan();
		check( false, 'anonymous ?author=1 is redirected' );
	} catch ( Test_Redirect $e ) {
		check( 'https://example.test/ 301' === $e->getMessage(), 'anonymous ?author=1 is redirected to the home page' );
	}
	$GLOBALS['t_logged'] = true;
	try {
		hello_child_block_author_scan();
		check( true, 'logged-in users are not redirected' );
	} catch ( Test_Redirect $e ) {
		check( false, 'logged-in users are not redirected' );
	}
	$GLOBALS['t_logged'] = false;
	$_GET['author']      = 'admin';
	try {
		hello_child_block_author_scan();
		check( true, 'non-numeric author values are ignored' );
	} catch ( Test_Redirect $e ) {
		check( false, 'non-numeric author values are ignored' );
	}
	unset( $_GET['author'] );

	// Elementor module.
	$registered = array();
	$manager    = new class( $registered ) {
		public array $list;
		public function __construct( array &$list ) { $this->list = &$list; }
		public function register( $widget ) { $this->list[] = $widget; }
	};
	run_hook( 'elementor/widgets/register', $manager );
	check( 1 === count( $manager->list ) && $manager->list[0] instanceof Hello_Child_Info_Box_Widget, 'Info Box widget is registered with Elementor' );
	$widget = $manager->list[0];
	check( 'hec-info-box' === $widget->get_name(), 'widget name matches the JS handler (hec-info-box)' );
	$widget->t_register_controls();
	check( isset( $widget->t_controls['title'], $widget->t_controls['link'] ), 'widget registers its controls' );

	$widget->t_settings = array(
		'title'       => '<script>alert(1)</script>Title',
		'text'        => 'Hello <script>alert(2)</script>world',
		'collapsible' => 'yes',
		'link_text'   => 'Go"><b>',
		'link'        => array( 'url' => 'javascript:alert(3)' ),
	);
	$out = $widget->t_render();
	check( false === strpos( $out, '<script>' ), 'widget output contains no script tags' );
	check( false === strpos( $out, 'javascript:' ), 'widget strips unsafe link URLs' );
	check( false === strpos( $out, '"><b>' ), 'widget escapes link text' );
	check( false !== strpos( $out, 'aria-controls="hec-info-box-text-abc123"' ), 'toggle button is linked to the text with aria-controls' );

	$widget->t_settings = array(
		'title'     => 'T',
		'text'      => '',
		'link_text' => 'Read the case study',
		'link'      => array( 'url' => 'https://example.test/case' ),
	);
	$out = $widget->t_render();
	check( false !== strpos( $out, 'href="https://example.test/case"' ), 'widget renders a safe link' );
	check( false === strpos( $out, 'hec-info-box__toggle' ), 'no toggle is rendered when collapsing is off' );

	echo "\n{$GLOBALS['t_passes']} passed, {$GLOBALS['t_fails']} failed\n";
	exit( $GLOBALS['t_fails'] > 0 ? 1 : 0 );
}
