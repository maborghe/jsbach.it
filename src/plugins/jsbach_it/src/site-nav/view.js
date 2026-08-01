/**
 * Frontend interactions for the shared site navigation.
 */
document.addEventListener( 'DOMContentLoaded', () => {
	const desktopQuery = window.matchMedia( '(min-width: 961px)' );
	const focusableSelector =
		'a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])';

	const getFocusableElements = ( container ) =>
		Array.from( container.querySelectorAll( focusableSelector ) ).filter(
			( element ) =>
				! element.closest( '[hidden]' ) &&
				! element.hasAttribute( 'disabled' ) &&
				element.getClientRects().length > 0
		);

	const trapFocus = ( event, container ) => {
		const focusableElements = getFocusableElements( container );

		if ( ! focusableElements.length ) {
			return;
		}

		const firstElement = focusableElements[ 0 ];
		const lastElement =
			focusableElements[ focusableElements.length - 1 ];

		if ( event.shiftKey && document.activeElement === firstElement ) {
			event.preventDefault();
			lastElement.focus();
			return;
		}

		if (
			! event.shiftKey &&
			( document.activeElement === lastElement ||
				! container.contains( document.activeElement ) )
		) {
			event.preventDefault();
			firstElement.focus();
		}
	};

	document.querySelectorAll( '.jsbach-site-nav' ).forEach( ( nav ) => {
		nav.classList.add( 'is-enhanced' );

		const desktopItems = nav.querySelectorAll(
			'.jsbach-nav-item.has-submenu'
		);
		const drawer = nav.querySelector( '.jsbach-nav-drawer' );
		const drawerPanel = nav.querySelector( '.jsbach-nav-drawer__panel' );
		const toggle = nav.querySelector( '.jsbach-nav-toggle' );
		const backdrop = nav.querySelector( '[data-jsbach-nav-backdrop]' );
		const closeButton = nav.querySelector( '[data-jsbach-nav-close]' );
		const mobileToggles = nav.querySelectorAll(
			'.jsbach-nav-mobile-toggle'
		);
		let isMobileOpen = false;

		const updateDesktopState = () => {
			desktopItems.forEach( ( item ) => {
				const trigger = item.querySelector( '.jsbach-nav-link' );

				if ( ! trigger ) {
					return;
				}

				if ( ! desktopQuery.matches ) {
					trigger.setAttribute( 'aria-expanded', 'false' );
					return;
				}

				const isOpen =
					item.matches( ':hover' ) ||
					item.querySelector( ':focus' ) !== null;

				trigger.setAttribute( 'aria-expanded', String( isOpen ) );
			} );
		};

		const setDrawerToggleLabel = ( isOpen ) => {
			if ( ! toggle ) {
				return;
			}

			toggle.setAttribute( 'aria-expanded', String( isOpen ) );
			toggle.setAttribute(
				'aria-label',
				isOpen ? toggle.dataset.closeLabel : toggle.dataset.openLabel
			);
		};

		const setMobileSubmenuState = ( button, isExpanded ) => {
			const submenuId = button.getAttribute( 'aria-controls' );
			const submenu = submenuId
				? nav.querySelector( `#${ submenuId }` )
				: null;

			button.setAttribute( 'aria-expanded', String( isExpanded ) );
			button.setAttribute(
				'aria-label',
				isExpanded ? button.dataset.closeLabel : button.dataset.openLabel
			);

			if ( submenu ) {
				submenu.hidden = ! isExpanded;
			}
		};

		const collapseMobileSubmenus = () => {
			mobileToggles.forEach( ( button ) => {
				setMobileSubmenuState( button, false );
			} );
		};

		const openDrawer = () => {
			if ( ! drawer || ! drawerPanel ) {
				return;
			}

			isMobileOpen = true;
			nav.classList.add( 'is-mobile-open' );
			drawer.removeAttribute( 'inert' );
			drawer.setAttribute( 'aria-hidden', 'false' );
			document.body.classList.add( 'jsbach-mobile-nav-open' );
			setDrawerToggleLabel( true );

			const firstFocusable = getFocusableElements( drawerPanel )[ 0 ];
			firstFocusable?.focus();
		};

		const closeDrawer = ( { restoreFocus = true } = {} ) => {
			if ( ! drawer ) {
				return;
			}

			isMobileOpen = false;
			nav.classList.remove( 'is-mobile-open' );
			drawer.setAttribute( 'aria-hidden', 'true' );
			drawer.setAttribute( 'inert', '' );
			document.body.classList.remove( 'jsbach-mobile-nav-open' );
			setDrawerToggleLabel( false );
			collapseMobileSubmenus();

			if ( restoreFocus ) {
				toggle?.focus();
			}
		};

		toggle?.addEventListener( 'click', () => {
			if ( isMobileOpen ) {
				closeDrawer( { restoreFocus: false } );
				return;
			}

			openDrawer();
		} );

		backdrop?.addEventListener( 'click', () => {
			closeDrawer( { restoreFocus: false } );
		} );

		closeButton?.addEventListener( 'click', () => {
			closeDrawer();
		} );

		nav
			.querySelectorAll(
				'.jsbach-nav-mobile-link, .jsbach-nav-mobile-submenu-link'
			)
			.forEach( ( link ) => {
				link.addEventListener( 'click', () => {
					closeDrawer( { restoreFocus: false } );
				} );
			} );

		mobileToggles.forEach( ( button ) => {
			setMobileSubmenuState( button, false );

			button.addEventListener( 'click', () => {
				const isExpanded =
					button.getAttribute( 'aria-expanded' ) === 'true';

				mobileToggles.forEach( ( otherButton ) => {
					if ( otherButton !== button ) {
						setMobileSubmenuState( otherButton, false );
					}
				} );

				setMobileSubmenuState( button, ! isExpanded );
			} );
		} );

		nav.addEventListener( 'keydown', ( event ) => {
			if ( event.key === 'Escape' ) {
				if ( isMobileOpen ) {
					event.preventDefault();
					closeDrawer();
					return;
				}

				const link =
					document.activeElement
						?.closest( '.jsbach-nav-item' )
						?.querySelector( '.jsbach-nav-link' );
				link?.focus();
				return;
			}

			if (
				event.key === 'Tab' &&
				isMobileOpen &&
				drawerPanel
			) {
				trapFocus( event, drawerPanel );
			}
		} );

		desktopItems.forEach( ( item ) => {
			item.addEventListener( 'mouseenter', updateDesktopState );
			item.addEventListener( 'mouseleave', updateDesktopState );
			item.addEventListener( 'focusin', updateDesktopState );
			item.addEventListener( 'focusout', updateDesktopState );
		} );

		const syncViewportState = ( query ) => {
			if ( query.matches && isMobileOpen ) {
				closeDrawer( { restoreFocus: false } );
			}

			updateDesktopState();
		};

		if ( desktopQuery.addEventListener ) {
			desktopQuery.addEventListener( 'change', syncViewportState );
		} else {
			desktopQuery.addListener( syncViewportState );
		}

		updateDesktopState();
	} );
} );
