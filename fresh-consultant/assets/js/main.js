/**
 * FRESH Consultant: interaksi umum (tanpa jQuery).
 * - Menu mobile, header saat scroll, overlay pencarian
 * - Notifikasi toast global: window.freshToast( 'success'|'error', judul, pesan )
 * - Animasi muncul saat elemen terlihat
 */
( () => {
	'use strict';

	document.documentElement.classList.add( 'js' );

	/* ---------- Menu mobile ---------- */
	const toggle = document.querySelector( '[data-nav-toggle]' );
	const nav = document.querySelector( '[data-nav]' );
	const setNav = ( open ) => {
		if ( ! nav || ! toggle ) {
			return;
		}
		nav.classList.toggle( 'is-open', open );
		document.body.classList.toggle( 'nav-open', open );
		toggle.setAttribute( 'aria-expanded', String( open ) );
	};
	toggle?.addEventListener( 'click', () => setNav( ! nav.classList.contains( 'is-open' ) ) );

	/* ---------- Overlay pencarian ---------- */
	const sToggle = document.querySelector( '[data-search-toggle]' );
	const sOverlay = document.querySelector( '[data-search-overlay]' );
	const setSearch = ( open ) => {
		if ( ! sOverlay || ! sToggle ) {
			return;
		}
		sOverlay.hidden = ! open;
		sToggle.setAttribute( 'aria-expanded', String( open ) );
		if ( open ) {
			setNav( false );
			sOverlay.querySelector( 'input' )?.focus();
		}
	};
	sToggle?.addEventListener( 'click', () => setSearch( sOverlay.hidden ) );
	document.querySelector( '[data-search-close]' )?.addEventListener( 'click', () => setSearch( false ) );

	document.addEventListener( 'keydown', ( e ) => {
		if ( 'Escape' !== e.key ) {
			return;
		}
		if ( sOverlay && ! sOverlay.hidden ) {
			setSearch( false );
			sToggle.focus();
		} else if ( nav?.classList.contains( 'is-open' ) ) {
			setNav( false );
			toggle.focus();
		}
	} );

	/* ---------- Header saat scroll ---------- */
	const header = document.querySelector( '[data-header]' );
	let ticking = false;
	const onScroll = () => {
		header?.classList.toggle( 'is-scrolled', window.scrollY > 12 );
		ticking = false;
	};
	window.addEventListener( 'scroll', () => {
		if ( ! ticking ) {
			requestAnimationFrame( onScroll );
			ticking = true;
		}
	}, { passive: true } );
	onScroll();

	/* ---------- Toast ---------- */
	const region = document.querySelector( '[data-toasts]' );
	const icons = {
		success: '<svg class="icon" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.1V12a9 9 0 1 1-5.3-8.2"/><path d="m21 5-9 9-3-3"/></svg>',
		error: '<svg class="icon" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m9 9 6 6M15 9l-6 6"/></svg>',
	};
	window.freshToast = ( type, title, message = '', ms = 5000 ) => {
		if ( ! region ) {
			return;
		}
		const el = document.createElement( 'div' );
		el.className = 'toast' + ( 'error' === type ? ' is-error' : '' );
		el.setAttribute( 'role', 'error' === type ? 'alert' : 'status' );
		el.innerHTML = icons[ 'error' === type ? 'error' : 'success' ] + '<div><strong></strong><p></p></div>';
		el.querySelector( 'strong' ).textContent = title;
		el.querySelector( 'p' ).textContent = message;
		region.appendChild( el );
		setTimeout( () => {
			el.classList.add( 'is-leaving' );
			el.addEventListener( 'animationend', () => el.remove(), { once: true } );
		}, ms );
	};

	/* ---------- Animasi muncul ---------- */
	window.freshReveal = ( root = document ) => {
		const items = root.querySelectorAll( '[data-reveal]:not(.reveal)' );
		if ( ! ( 'IntersectionObserver' in window ) ) {
			return;
		}
		const io = new IntersectionObserver( ( entries ) => {
			entries.forEach( ( entry ) => {
				if ( entry.isIntersecting ) {
					entry.target.classList.add( 'is-in' );
					io.unobserve( entry.target );
				}
			} );
		}, { rootMargin: '0px 0px -6% 0px' } );
		items.forEach( ( el, i ) => {
			el.classList.add( 'reveal' );
			el.style.transitionDelay = ( i % 3 ) * 70 + 'ms';
			io.observe( el );
		} );
	};
	window.freshReveal();
} )();
