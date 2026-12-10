/**
 * Hello Elementor Child Starter: general site scripts (jQuery).
 *
 * Loaded in the footer with "defer" on every front-end page.
 * Put Elementor-specific code in elementor-init.js instead.
 */
( function ( $ ) {
	'use strict';

	var reduceMotion = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	$( function () {
		var $body = $( 'body' );

		// Add "hec-scrolled" to <body> after 50px, for sticky-header styles in custom.css.
		var onScroll = function () {
			$body.toggleClass( 'hec-scrolled', $( window ).scrollTop() > 50 );
		};
		$( window ).on( 'scroll.hec', onScroll );
		onScroll();

		// Smooth scroll for same-page anchor links, e.g. <a href="#contact">.
		$( document ).on( 'click.hec', 'a[href^="#"]:not([href="#"])', function ( event ) {
			var id = this.getAttribute( 'href' ).slice( 1 );
			var target = document.getElementById( id );

			if ( ! target ) {
				return;
			}

			event.preventDefault();

			$( 'html, body' ).animate(
				{ scrollTop: $( target ).offset().top - 80 },
				reduceMotion ? 0 : 400,
				function () {
					// Move keyboard focus to the target for screen reader and keyboard users.
					if ( ! target.hasAttribute( 'tabindex' ) ) {
						target.setAttribute( 'tabindex', '-1' );
					}
					target.focus( { preventScroll: true } );
				}
			);
		} );
	} );
}( jQuery ) );
