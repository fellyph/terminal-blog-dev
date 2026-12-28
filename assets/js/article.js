/**
 * Article page: copy buttons, share button and the active summary item.
 */

/* global terminalArticleI18n, IntersectionObserver, ResizeObserver */

( function () {
	'use strict';

	const { navigator } = window;
	const strings = terminalArticleI18n;
	const status = document.createElement( 'p' );
	status.className = 'screen-reader-text';
	status.setAttribute( 'role', 'status' );
	document.body.append( status );

	/**
	 * Copy a text, also where the Clipboard API is missing or refused.
	 *
	 * @param {string} text Text to copy.
	 * @return {Promise<boolean>} Whether the text was copied.
	 */
	async function copy( text ) {
		try {
			await navigator.clipboard.writeText( text );
			return true;
		} catch {
			const { activeElement } = document;
			const field = document.createElement( 'textarea' );
			field.value = text;
			field.setAttribute( 'readonly', '' );
			field.style.cssText = 'position:fixed;top:0;opacity:0';
			document.body.append( field );
			field.select();
			let copied = false;
			try {
				copied = document.execCommand( 'copy' );
			} catch {}
			field.remove();
			activeElement?.focus( { preventScroll: true } );
			return copied;
		}
	}

	/**
	 * Say the result on the button and to screen readers, then restore it.
	 *
	 * @param {HTMLButtonElement} button  Button that was pressed.
	 * @param {string}            message Result.
	 */
	function report( button, message ) {
		button.dataset.label ??= button.textContent;
		button.textContent = message;
		status.textContent = message;
		clearTimeout( button.timer );
		button.timer = setTimeout( () => {
			button.textContent = button.dataset.label;
			status.textContent = '';
		}, 2000 );
	}

	document.querySelectorAll( '.terminal-code__copy' ).forEach( ( button ) => {
		button.hidden = false;
		button.addEventListener( 'click', async () => {
			const code = button
				.closest( '.terminal-code' )
				.querySelector( 'pre' )
				.cloneNode( true );
			// Older articles break lines with elements instead of characters.
			code.querySelectorAll( 'br' ).forEach( ( br ) =>
				br.replaceWith( '\n' )
			);
			const text = code.textContent.replace( /\n+$/, '' );
			report(
				button,
				( await copy( text ) ) ? strings.copied : strings.failed
			);
		} );
	} );

	document
		.querySelectorAll( '.terminal-article__share button' )
		.forEach( ( button ) =>
			button.addEventListener( 'click', async () => {
				const url =
					document.querySelector( 'link[rel="canonical"]' )?.href ||
					window.location.href;
				if ( navigator.share ) {
					try {
						await navigator.share( { title: document.title, url } );
						return;
					} catch ( error ) {
						// The reader closed the dialog: nothing else to do.
						if ( error.name === 'AbortError' ) {
							return;
						}
					}
				}
				report(
					button,
					( await copy( url ) ) ? strings.linkCopied : strings.failed
				);
			} )
		);

	const links = new Map();
	document.querySelectorAll( '.terminal-toc a' ).forEach( ( link ) => {
		const id = decodeURIComponent( link.hash.slice( 1 ) );
		const heading = document.getElementById( id );
		if ( heading ) {
			links.set( heading, link );
		}
	} );
	if ( links.size ) {
		const root = document.documentElement;
		const list = document.querySelector( '.terminal-toc ul' );
		list.addEventListener( 'click', ( { target } ) => {
			if ( target.closest( 'a' ) ) {
				root.classList.add( 'is-scrolling-to-section' );
			}
		} );
		document.addEventListener( 'scrollend', ( { target } ) => {
			if ( target === document ) {
				root.classList.remove( 'is-scrolling-to-section' );
			}
		} );

		// Keep the mark in view when the list is taller than the screen.
		let active;
		const reveal = () => {
			const { offsetTop, offsetHeight } = links.get( active );
			list.scrollTop =
				offsetTop - ( list.clientHeight - offsetHeight ) / 2;
		};
		// The section being read is the last one above a third of the screen.
		const mark = () => {
			let [ current ] = links.keys();
			for ( const heading of links.keys() ) {
				const { top } = heading.getBoundingClientRect();
				if ( top <= Math.ceil( window.innerHeight * 0.34 ) ) {
					current = heading;
				}
			}
			links.forEach( ( link, heading ) => {
				if ( heading === current ) {
					link.setAttribute( 'aria-current', 'true' );
				} else {
					link.removeAttribute( 'aria-current' );
				}
			} );
			if ( current !== active ) {
				active = current;
				reveal();
			}
		};
		const observer = new IntersectionObserver( mark, {
			rootMargin: '0px 0px -66% 0px',
		} );
		links.forEach( ( link, heading ) => observer.observe( heading ) );
		mark();
		new ResizeObserver( reveal ).observe( list );
	}
} )();
