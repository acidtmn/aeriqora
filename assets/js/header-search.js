/**
 * Header search disclosure.
 *
 * The panel is a native <details> element, so it works without JavaScript.
 * This file only adds the conveniences visitors expect: the field receives
 * focus when the panel opens, and Escape or a click outside closes it.
 */
( function () {
	'use strict';

	var panels = document.querySelectorAll( 'details.aeriqora-search' );
	if ( ! panels.length ) {
		return;
	}

	panels.forEach( function ( panel ) {
		var field = panel.querySelector( 'input[type="search"], input[name="s"]' );
		panel.addEventListener( 'toggle', function () {
			if ( ! panel.open || ! field ) {
				return;
			}
			// The user may have already dismissed the panel before the next frame.
			requestAnimationFrame( function () {
				if ( panel.open ) {
					field.focus( { preventScroll: true } );
				}
			} );
		} );
	} );

	document.addEventListener( 'keydown', function ( event ) {
		if ( 'Escape' !== event.key ) {
			return;
		}
		panels.forEach( function ( panel ) {
			if ( panel.open ) {
				panel.open = false;
				var summary = panel.querySelector( 'summary' );
				if ( summary ) {
					summary.focus( { preventScroll: true } );
				}
			}
		} );
	} );

	document.addEventListener( 'click', function ( event ) {
		panels.forEach( function ( panel ) {
			if ( panel.open && ! panel.contains( event.target ) ) {
				panel.open = false;
			}
		} );
	} );
}() );
