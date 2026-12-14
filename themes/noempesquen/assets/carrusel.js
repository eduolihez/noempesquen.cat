/**
 * Carrusel de la portada: botons anterior/següent sobre una pista amb scroll-snap.
 * Sense JS, la pista es pot desplaçar amb el dit, la roda o el teclat (té tabindex).
 * No hi ha reproducció automàtica.
 */
( function () {
	'use strict';

	var redueix = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	document.querySelectorAll( '[data-nep-carrusel]' ).forEach( function ( carrusel ) {
		var pista = carrusel.querySelector( '.nep-carrusel__pista' );
		var ant = carrusel.querySelector( '[data-nep-ant]' );
		var seg = carrusel.querySelector( '[data-nep-seg]' );
		var controls = carrusel.querySelector( '.nep-carrusel__controls' );
		if ( ! pista || ! ant || ! seg || ! controls ) {
			return;
		}
		controls.hidden = false;

		function pas() {
			var targeta = pista.querySelector( '.nep-carrusel__targeta' );
			var estil = window.getComputedStyle( pista );
			var buit = parseFloat( estil.columnGap ) || 0;
			return targeta ? targeta.getBoundingClientRect().width + buit : pista.clientWidth;
		}

		function actualitza() {
			var max = pista.scrollWidth - pista.clientWidth - 2;
			ant.setAttribute( 'aria-disabled', pista.scrollLeft <= 2 ? 'true' : 'false' );
			seg.setAttribute( 'aria-disabled', pista.scrollLeft >= max ? 'true' : 'false' );
		}

		function mou( direccio ) {
			return function () {
				if ( this.getAttribute( 'aria-disabled' ) === 'true' ) {
					return;
				}
				pista.scrollBy( { left: direccio * pas(), behavior: redueix ? 'auto' : 'smooth' } );
			};
		}

		ant.addEventListener( 'click', mou( -1 ) );
		seg.addEventListener( 'click', mou( 1 ) );
		pista.addEventListener( 'scroll', actualitza, { passive: true } );
		window.addEventListener( 'resize', actualitza );
		actualitza();
	} );
} )();
