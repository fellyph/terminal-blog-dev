( function () {
	'use strict';

	const art = document.querySelector(
		'.terminal-welcome .terminal-workstation'
	);
	if ( ! art || ! window.IntersectionObserver || art.querySelector( 'a' ) ) {
		return;
	}

	const welcome = art.closest( '.terminal-welcome' );
	const reduced = window.matchMedia( '(prefers-reduced-motion: reduce)' );
	const control = document.createElement( 'button' );
	control.type = 'button';
	control.className = 'terminal-motion';
	let paused = false;
	let visible = false;

	function update() {
		control.hidden = reduced.matches;
		control.setAttribute(
			'aria-label',
			paused ? 'Animar cursor' : 'Pausar cursor'
		);
		welcome.classList.toggle(
			'is-blinking',
			visible && ! document.hidden && ! reduced.matches && ! paused
		);
	}

	control.addEventListener( 'click', function () {
		paused = ! paused;
		update();
	} );
	const observer = new window.IntersectionObserver( function ( entries ) {
		visible = entries[ 0 ].isIntersecting;
		update();
	} );
	observer.observe( art );
	reduced.addEventListener( 'change', update );
	document.addEventListener( 'visibilitychange', update );
	update();
	art.appendChild( control );
} )();
