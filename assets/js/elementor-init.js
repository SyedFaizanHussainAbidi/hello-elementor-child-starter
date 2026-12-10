/**
 * Hello Elementor Child Starter: Elementor frontend scripts.
 *
 * Enqueued from inc/enqueue.php on "elementor/frontend/before_enqueue_scripts",
 * so this file is printed before Elementor's own frontend script. That matters:
 * Elementor triggers the "elementor/frontend/init" event on window once, while
 * it starts up. A listener added after that moment never runs.
 *
 * Inside the init callback, "elementorFrontend" exists and widget handlers can
 * be added with elementorFrontend.hooks.addAction(). Handlers run on page load
 * and again each time a widget is re-rendered in the Elementor editor preview.
 */
( function ( $ ) {
	'use strict';

	/**
	 * "Read more" toggle for the Info Box widget (inc/widgets/class-hello-child-info-box-widget.php).
	 *
	 * @param {jQuery} $scope The widget wrapper element.
	 */
	var infoBoxHandler = function ( $scope ) {
		var $box = $scope.find( '.hec-info-box--collapsible' );
		var $text = $box.find( '.hec-info-box__text' );
		var $toggle = $box.find( '.hec-info-box__toggle' );

		if ( ! $box.length || ! $text.length || ! $toggle.length ) {
			return;
		}

		var setOpen = function ( open ) {
			$text.prop( 'hidden', ! open );
			$toggle.attr( 'aria-expanded', open ? 'true' : 'false' );
			$toggle.text( open ? 'Read less' : 'Read more' );
		};

		// Start collapsed only once JS is running, so the text is never lost without JS.
		$toggle.prop( 'hidden', false ).off( 'click.hec' ).on( 'click.hec', function () {
			setOpen( 'true' !== $toggle.attr( 'aria-expanded' ) );
		} );
		setOpen( false );
	};

	$( window ).on( 'elementor/frontend/init', function () {
		elementorFrontend.hooks.addAction( 'frontend/element_ready/hec-info-box.default', infoBoxHandler );

		// Example: run code for every widget, section and container when it is ready.
		// elementorFrontend.hooks.addAction( 'frontend/element_ready/global', function ( $scope ) {} );
	} );
}( jQuery ) );
