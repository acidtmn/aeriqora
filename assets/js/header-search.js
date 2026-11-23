/**
 * Header search disclosure.
 *
 * The panel is a native <details> element, so it works without JavaScript.
 * This file only adds the conveniences visitors expect: the field receives
 * focus when the panel opens, and Escape or a click outside closes it.
 */
( function () {
	var root = document.querySelector( '.aeriqora-search' );
	if ( ! root ) {
		return;
	}

	var field = root.querySelector( 'input[type="search"], input[name="s"]' );

	function close() {
		if ( root.open ) {
			root.open = false;
			var summary = root.querySelector( 'summary' );
			if ( summary ) {
				summary.focus( { preventScroll: true } );
			}
		}
	}

	root.addEventListener( 'toggle', function () {
		if ( ! root.open || ! field ) {
			return;
		}
		// The browser focuses <summary> as part of the click itself, so the
		// field is focused on the next frame to win that race.
		requestAnimationFrame( function () {
			field.focus( { preventScroll: true } );
		} );
	} );

	document.addEventListener( 'keydown', function ( event ) {
		if ( 'Escape' === event.key && root.open ) {
			close();
		}
	} );

	document.addEventListener( 'click', function ( event ) {
		if ( root.open && ! root.contains( event.target ) ) {
			root.open = false;
		}
	} );
}() );
