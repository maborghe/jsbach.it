/**
 * view.js — minimal keyboard accessibility for site-nav dropdowns.
 * Runs on the frontend only (viewScript).
 */
document.addEventListener( 'DOMContentLoaded', () => {
	const nav = document.querySelector( '.jsbach-site-nav' );
	if ( ! nav ) return;

	// Close open submenus when Escape is pressed
	nav.addEventListener( 'keydown', ( e ) => {
		if ( e.key !== 'Escape' ) return;
		const link = document.activeElement?.closest( '.jsbach-nav-item' )?.querySelector( '.jsbach-nav-link' );
		link?.focus();
	} );

	// Update aria-expanded on the trigger link as submenu opens/closes
	nav.querySelectorAll( '.jsbach-nav-item.has-submenu' ).forEach( ( item ) => {
		const trigger = item.querySelector( '.jsbach-nav-link' );
		const update = () => {
			const open = item.matches( ':hover' ) || item.querySelector( ':focus' ) !== null;
			trigger.setAttribute( 'aria-expanded', String( open ) );
		};
		item.addEventListener( 'mouseenter', update );
		item.addEventListener( 'mouseleave', update );
		item.addEventListener( 'focusin', update );
		item.addEventListener( 'focusout', update );
	} );
} );
