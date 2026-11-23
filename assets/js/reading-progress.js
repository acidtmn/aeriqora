( function () {
	'use strict';

	var content = document.querySelector( '.aeriqora-prose' );
	if ( ! content ) {
		return;
	}

	var bar = document.createElement( 'div' );
	bar.className = 'aeriqora-progress';
	bar.setAttribute( 'aria-hidden', 'true' );

	var fill = document.createElement( 'span' );
	bar.appendChild( fill );
	document.body.appendChild( bar );

	var ticking = false;

	function update() {
		ticking = false;
		var rect = content.getBoundingClientRect();
		var start = rect.top + window.scrollY;
		var viewport = window.innerHeight;
		var length = Math.max( 1, content.offsetHeight - viewport * 0.4 );
		var progress = ( window.scrollY - start + viewport * 0.4 ) / length;

		progress = Math.max( 0, Math.min( 1, progress ) );
		fill.style.transform = 'scaleX(' + progress.toFixed( 4 ) + ')';
		document.body.classList.toggle( 'aeriqora-progress-active', window.scrollY > 0 );
	}

	function onScroll() {
		if ( ! ticking ) {
			ticking = true;
			window.requestAnimationFrame( update );
		}
	}

	window.addEventListener( 'scroll', onScroll, { passive: true } );
	window.addEventListener( 'resize', onScroll );
	update();
} )();
