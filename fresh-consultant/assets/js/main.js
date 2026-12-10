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

	/* ---------- Indikator menu yang meluncur ke item yang di-hover ---------- */
	const indicator = document.querySelector( '[data-nav-indicator]' );
	const menu = nav?.querySelector( '.menu' );
	if ( indicator && menu && window.matchMedia( '(min-width: 1080px)' ).matches ) {
		const links = [ ...menu.querySelectorAll( ':scope > li > a' ) ];
		const current = menu.querySelector( ':scope > .current-menu-item > a, :scope > .current-menu-ancestor > a, :scope > .current_page_item > a' );
		const moveTo = ( a ) => {
			if ( ! a ) {
				indicator.classList.remove( 'is-visible' );
				return;
			}
			const n = nav.getBoundingClientRect();
			const r = a.getBoundingClientRect();
			const textW = a.firstChild?.nodeType === 3 ? ( () => {
				const range = document.createRange();
				range.selectNodeContents( a.firstChild );
				return range.getBoundingClientRect().width;
			} )() : r.width;
			indicator.style.width = textW + 'px';
			indicator.style.transform = `translate(${ r.left - n.left }px, ${ r.bottom - n.top + 4 }px)`;
			indicator.classList.add( 'is-visible' );
		};
		links.forEach( ( a ) => {
			a.addEventListener( 'mouseenter', () => moveTo( a ) );
			a.addEventListener( 'focus', () => moveTo( a ) );
		} );
		menu.addEventListener( 'mouseleave', () => moveTo( current ) );
		window.addEventListener( 'resize', () => moveTo( current ) );
		document.fonts?.ready.then( () => moveTo( current ) );
	}

	/* ---------- Foto hero ikut kursor (parallax) + cahaya ---------- */
	const hero = document.querySelector( '[data-hero]' );
	const canHover = window.matchMedia( '(hover: hover) and (pointer: fine)' ).matches;
	const calm = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	if ( hero && canHover && ! calm ) {
		const media = hero.querySelector( '.pel-hero-media' );
		const text = hero.querySelector( '[data-hero-text]' );
		// Posisi target dari kursor, lalu didekati pelan-pelan (lerp) supaya gerakan halus.
		const target = { x: 0, y: 0 };
		const now = { x: 0, y: 0 };
		let running = false;
		const tick = () => {
			now.x += ( target.x - now.x ) * 0.06;
			now.y += ( target.y - now.y ) * 0.06;
			media.style.transform = `translate(${ -now.x * 10 }px, ${ -now.y * 6 }px) rotateX(${ now.y * 0.8 }deg) rotateY(${ -now.x * 0.8 }deg)`;
			text.style.transform = `translate(${ now.x * 3 }px, ${ now.y * 2 }px)`;
			hero.style.setProperty( '--mx', ( now.x + 0.5 ) * 100 + '%' );
			hero.style.setProperty( '--my', ( now.y + 0.5 ) * 100 + '%' );
			if ( Math.abs( target.x - now.x ) > 0.001 || Math.abs( target.y - now.y ) > 0.001 ) {
				requestAnimationFrame( tick );
			} else {
				running = false;
			}
		};
		const start = () => {
			if ( ! running ) {
				running = true;
				requestAnimationFrame( tick );
			}
		};
		media.style.transition = 'none';
		text.style.transition = 'none';
		hero.addEventListener( 'mousemove', ( e ) => {
			const r = hero.getBoundingClientRect();
			target.x = ( e.clientX - r.left ) / r.width - 0.5;
			target.y = ( e.clientY - r.top ) / r.height - 0.5;
			start();
		} );
		hero.addEventListener( 'mouseenter', () => hero.classList.add( 'is-hovering' ) );
		hero.addEventListener( 'mouseleave', () => {
			hero.classList.remove( 'is-hovering' );
			target.x = 0;
			target.y = 0;
			start();
		} );
	}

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

	/* ---------- Filter Program Pelatihan (AJAX) ---------- */
	const form = document.querySelector( '[data-filter-form]' );
	const results = document.querySelector( '[data-results]' );
	if ( form && results ) {
		const count = form.querySelector( '[data-result-count]' );
		const reset = form.querySelector( '[data-filter-reset]' );
		const filters = [ ...form.querySelectorAll( '[data-filter]' ) ];
		let controller;

		const closeAll = ( except ) => filters.forEach( ( f ) => {
			if ( f !== except ) {
				f.classList.remove( 'is-open' );
				f.querySelector( '[data-filter-toggle]' ).setAttribute( 'aria-expanded', 'false' );
			}
		} );

		filters.forEach( ( f ) => {
			const btn = f.querySelector( '[data-filter-toggle]' );
			btn.addEventListener( 'click', ( e ) => {
				e.stopPropagation();
				const open = ! f.classList.contains( 'is-open' );
				closeAll( f );
				f.classList.toggle( 'is-open', open );
				btn.setAttribute( 'aria-expanded', String( open ) );
				if ( open ) {
					( f.querySelector( 'input:checked' ) || f.querySelector( 'input' ) )?.focus( { preventScroll: true } );
				}
			} );
		} );
		document.addEventListener( 'click', ( e ) => {
			if ( ! e.target.closest( '[data-filter]' ) ) {
				closeAll();
			}
		} );
		document.addEventListener( 'keydown', ( e ) => {
			if ( 'Escape' === e.key ) {
				const open = filters.find( ( f ) => f.classList.contains( 'is-open' ) );
				if ( open ) {
					closeAll();
					open.querySelector( '[data-filter-toggle]' ).focus();
				}
			}
		} );

		const syncLabels = () => filters.forEach( ( f ) => {
			const checked = f.querySelector( 'input:checked' );
			const label = f.querySelector( '[data-filter-label]' );
			const def = f.querySelector( '[data-filter-toggle]' ).dataset.default;
			const active = checked && checked.value && 'terbaru' !== checked.value;
			label.textContent = active ? checked.parentElement.querySelector( 'span' ).textContent : def;
			f.classList.toggle( 'is-active', !! active );
		} );

		const paramsFromForm = () => {
			const p = new URLSearchParams();
			new FormData( form ).forEach( ( v, k ) => {
				if ( v && ! ( 'urut' === k && 'terbaru' === v ) ) {
					p.set( k, v );
				}
			} );
			return p;
		};

		const load = async ( params, { push = true, scrollTo = null } = {} ) => {
			controller?.abort();
			controller = new AbortController();
			results.classList.add( 'is-loading' );
			results.setAttribute( 'aria-busy', 'true' );
			try {
				const q = new URLSearchParams( params );
				q.set( 'action', 'fresh_filter' );
				const res = await fetch( results.dataset.endpoint + '?' + q.toString(), { signal: controller.signal, headers: { Accept: 'application/json' } } );
				const json = await res.json();
				if ( ! json.success ) {
					throw new Error( 'bad response' );
				}
				results.innerHTML = json.data.html;
				count.textContent = json.data.total + ' pelatihan ditemukan';
				const filtered = [ ...params.keys() ].some( ( k ) => ! k.startsWith( 'hal_' ) );
				if ( reset ) {
					reset.hidden = ! filtered;
				}
				count.hidden = ! filtered;
				if ( push ) {
					history.pushState( { fresh: true }, '', json.data.url );
				}
				window.freshReveal?.( results );
				if ( scrollTo ) {
					results.querySelector( '#grup-' + scrollTo )?.scrollIntoView( { behavior: 'smooth', block: 'start' } );
				}
			} catch ( err ) {
				if ( 'AbortError' !== err.name ) {
					window.freshToast?.( 'error', 'Gagal memuat pelatihan', 'Periksa koneksi lalu coba lagi.' );
				}
			} finally {
				results.classList.remove( 'is-loading' );
				results.removeAttribute( 'aria-busy' );
			}
		};

		form.addEventListener( 'change', ( e ) => {
			if ( 'radio' === e.target.type ) {
				syncLabels();
				closeAll();
				e.target.closest( '[data-filter]' )?.querySelector( '[data-filter-toggle]' ).focus();
				load( paramsFromForm() );
			}
		} );
		form.addEventListener( 'submit', ( e ) => {
			e.preventDefault();
			load( paramsFromForm() );
		} );
		let typing;
		form.querySelector( '[data-search-input]' )?.addEventListener( 'input', () => {
			clearTimeout( typing );
			typing = setTimeout( () => load( paramsFromForm() ), 450 );
		} );
		reset?.addEventListener( 'click', ( e ) => {
			e.preventDefault();
			form.reset();
			form.querySelectorAll( 'input[type=radio]' ).forEach( ( r ) => {
				r.checked = '' === r.value || 'terbaru' === r.value;
			} );
			form.querySelector( '[data-search-input]' ).value = '';
			syncLabels();
			load( new URLSearchParams() );
		} );
		results.addEventListener( 'click', ( e ) => {
			const a = e.target.closest( '[data-page-link]' );
			if ( ! a ) {
				return;
			}
			e.preventDefault();
			const group = a.closest( '[data-group]' )?.dataset.group;
			load( new URL( a.href ).searchParams, { scrollTo: group } );
		} );
		// Tombol back/forward: samakan isian form & label chip dengan URL, lalu muat hasil.
		window.addEventListener( 'popstate', () => {
			const params = new URLSearchParams( location.search );
			form.querySelectorAll( 'input[type=radio]' ).forEach( ( r ) => {
				const v = params.get( r.name ) || ( 'urut' === r.name ? 'terbaru' : '' );
				r.checked = r.value === v;
			} );
			form.querySelector( '[data-search-input]' ).value = params.get( 'cari' ) || '';
			syncLabels();
			load( params, { push: false } );
		} );
	}

	/* ---------- Detail: tab menempel + penanda bagian yang sedang dibaca ---------- */
	const detTabs = document.querySelector( '[data-det-tabs]' );
	if ( detTabs ) {
		const links = [ ...detTabs.querySelectorAll( '[data-tab-link]' ) ];
		const sections = links.map( ( a ) => document.querySelector( a.getAttribute( 'href' ) ) ).filter( Boolean );
		let clickLock = 0;
		const activate = ( id ) => {
			links.forEach( ( a ) => {
				const on = a.getAttribute( 'href' ) === '#' + id;
				a.classList.toggle( 'is-active', on );
				if ( on ) {
					a.setAttribute( 'aria-current', 'true' );
					// Geser hanya daftar tab (di HP), bukan halaman: scrollIntoView ikut menggulir jendela.
					const list = a.closest( 'ul' );
					if ( list && list.scrollWidth > list.clientWidth ) {
						list.scrollTo( { left: a.offsetLeft - ( list.clientWidth - a.offsetWidth ) / 2, behavior: 'smooth' } );
					}
				} else {
					a.removeAttribute( 'aria-current' );
				}
			} );
		};
		links.forEach( ( a ) => a.addEventListener( 'click', () => {
			activate( a.getAttribute( 'href' ).slice( 1 ) );
			clickLock = Date.now();
		} ) );
		const spy = () => {
			if ( Date.now() - clickLock < 900 ) {
				return;
			}
			const line = detTabs.getBoundingClientRect().bottom + 40;
			let current = sections[ 0 ];
			sections.forEach( ( sec ) => {
				if ( sec.getBoundingClientRect().top <= line ) {
					current = sec;
				}
			} );
			if ( window.scrollY > 0 && window.innerHeight + window.scrollY >= document.body.scrollHeight - 4 ) {
				current = sections[ sections.length - 1 ];
			}
			activate( current.id );
			const stickyTop = parseFloat( getComputedStyle( detTabs ).top ) || 0;
			detTabs.classList.toggle( 'is-stuck', detTabs.getBoundingClientRect().top <= stickyTop + 1 );
		};
		// Dibatasi ±12x per detik, tanpa requestAnimationFrame supaya tetap akurat di tab latar.
		let last = 0;
		let trailing;
		window.addEventListener( 'scroll', () => {
			const now = Date.now();
			clearTimeout( trailing );
			if ( now - last > 80 ) {
				last = now;
				spy();
			}
			trailing = setTimeout( spy, 120 );
		}, { passive: true } );
		spy();
	}

	const mobileCta = document.querySelector( '[data-mobile-cta]' );
	if ( mobileCta ) {
		const formEl = document.getElementById( 'form-daftar' );
		const toggleCta = () => {
			const r = formEl?.getBoundingClientRect();
			const formVisible = r && r.top < window.innerHeight && r.bottom > 0;
			mobileCta.classList.toggle( 'is-visible', window.scrollY > 500 && ! formVisible );
		};
		window.addEventListener( 'scroll', toggleCta, { passive: true } );
	}

	document.querySelectorAll( 'textarea[data-autogrow]' ).forEach( ( t ) => {
		const grow = () => {
			t.style.height = 'auto';
			t.style.height = t.scrollHeight + 2 + 'px';
		};
		t.addEventListener( 'input', grow );
	} );

	/* ---------- Form pendaftaran: validasi langsung + kirim AJAX + notifikasi ---------- */
	const msgs = {
		valueMissing: 'Kolom ini wajib diisi.',
		typeMismatch: 'Format email belum benar, contoh: nama@perusahaan.com',
		patternMismatch: 'Gunakan nomor HP Indonesia, contoh: 081234567890',
		tooShort: 'Isian terlalu pendek.',
		rangeUnderflow: 'Nilai terlalu kecil.',
		rangeOverflow: 'Nilai terlalu besar.',
	};
	const setError = ( field, message ) => {
		const wrap = field.closest( '.field' );
		wrap?.querySelector( '.field-error' )?.remove();
		field.classList.toggle( 'is-invalid', !! message );
		field.classList.toggle( 'is-valid', ! message && !! field.value );
		if ( message ) {
			const err = document.createElement( 'span' );
			err.className = 'field-error';
			err.id = 'err-' + ( field.id || field.name );
			err.textContent = message;
			field.setAttribute( 'aria-invalid', 'true' );
			field.setAttribute( 'aria-describedby', err.id );
			wrap?.appendChild( err );
		} else {
			field.removeAttribute( 'aria-invalid' );
			field.removeAttribute( 'aria-describedby' );
		}
	};
	const checkField = ( field ) => {
		const key = Object.keys( msgs ).find( ( k ) => field.validity[ k ] );
		setError( field, key ? msgs[ key ] : '' );
		return ! key;
	};
	window.freshCheckFields = ( fields ) => {
		let first = null;
		fields.forEach( ( f ) => {
			if ( ! checkField( f ) && ! first ) {
				first = f;
			}
		} );
		first?.focus();
		return ! first;
	};

	document.querySelectorAll( '[data-fresh-form]' ).forEach( ( form ) => {
		const fields = () => [ ...form.querySelectorAll( '.field input, .field textarea, .field select' ) ];
		form.addEventListener( 'focusout', ( e ) => {
			if ( e.target.matches( '.field input, .field textarea, .field select' ) && ( e.target.value || e.target.classList.contains( 'is-invalid' ) ) ) {
				checkField( e.target );
			}
		} );
		form.addEventListener( 'input', ( e ) => {
			if ( e.target.classList.contains( 'is-invalid' ) ) {
				checkField( e.target );
			}
		} );

		form.addEventListener( 'submit', async ( e ) => {
			e.preventDefault();
			if ( form.dataset.beforeSubmit && ! window[ form.dataset.beforeSubmit ]?.( form ) ) {
				return;
			}
			if ( ! window.freshCheckFields( fields() ) ) {
				window.freshToast( 'error', 'Data belum lengkap', 'Periksa kolom yang ditandai merah.' );
				return;
			}
			const btn = form.querySelector( '[data-submit]' );
			const label = btn.innerHTML;
			btn.disabled = true;
			btn.classList.add( 'is-loading' );
			btn.innerHTML = '<span class="spinner" aria-hidden="true"></span> Mengirim…';
			try {
				const res = await fetch( form.dataset.endpoint, { method: 'POST', body: new FormData( form ), headers: { Accept: 'application/json' } } );
				const json = await res.json();
				if ( json.success ) {
					window.freshToast( 'success', 'kontak' === form.querySelector( '[name=form]' )?.value ? 'Pesan terkirim' : 'Pendaftaran terkirim', json.message );
					form.dispatchEvent( new CustomEvent( 'fresh:success', { detail: json } ) );
					const done = document.createElement( 'div' );
					done.className = 'form-success';
					done.setAttribute( 'tabindex', '-1' );
					done.innerHTML = '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.1V12a9 9 0 1 1-5.3-8.2"/><path d="m21 5-9 9-3-3"/></svg><h3>Terima kasih!</h3><p></p><button type="button" class="btn btn-outline">Kirim pendaftaran lain</button>';
					done.querySelector( 'p' ).textContent = json.message;
					form.hidden = true;
					form.after( done );
					done.focus();
					done.querySelector( 'button' ).addEventListener( 'click', () => {
						form.reset();
						fields().forEach( ( f ) => f.classList.remove( 'is-valid' ) );
						form.hidden = false;
						done.remove();
						form.querySelector( 'input:not([type=hidden])' )?.focus();
					} );
				} else {
					Object.entries( json.errors || {} ).forEach( ( [ name, message ] ) => {
						const f = form.querySelector( `[name="${ name }"]` );
						if ( f ) {
							setError( f, message );
						}
					} );
					form.querySelector( '.is-invalid' )?.focus();
					window.freshToast( 'error', 'Pendaftaran gagal dikirim', json.message || 'Silakan coba lagi.' );
					form.dispatchEvent( new CustomEvent( 'fresh:error', { detail: json } ) );
				}
			} catch ( err ) {
				window.freshToast( 'error', 'Koneksi bermasalah', 'Pendaftaran belum terkirim. Periksa koneksi internet lalu coba lagi.' );
			} finally {
				btn.disabled = false;
				btn.classList.remove( 'is-loading' );
				btn.innerHTML = label;
			}
		} );
	} );

	/* ---------- Pendaftaran 3 langkah ---------- */
	const reg = document.querySelector( '[data-reg-form]' );
	if ( reg ) {
		const steps = [ ...reg.querySelectorAll( '[data-step]' ) ];
		const bars = [ ...document.querySelectorAll( '[data-bar]' ) ];
		const countEl = document.querySelector( '[data-step-count]' );
		const nameEl = document.querySelector( '[data-step-name]' );
		const prev = reg.querySelector( '[data-prev]' );
		const next = reg.querySelector( '[data-next]' );
		const submit = reg.querySelector( '[data-submit]' );
		const summary = reg.querySelector( '[data-summary]' );
		const judul = reg.querySelector( '[data-judul]' );
		const pid = reg.querySelector( '[data-pelatihan-id]' );
		const KEY = 'fresh-pendaftaran-draft';
		let current = 1;

		const fieldsOf = ( n ) => [ ...steps[ n - 1 ].querySelectorAll( '.field input, .field textarea' ) ];
		const labelOf = ( f ) => f.closest( '.field' )?.querySelector( 'label' )?.childNodes[ 0 ]?.textContent.trim() || f.name;

		const buildSummary = () => {
			summary.innerHTML = '';
			[ 1, 2 ].forEach( ( n ) => fieldsOf( n ).forEach( ( f ) => {
				const dt = document.createElement( 'dt' );
				dt.textContent = labelOf( f );
				const dd = document.createElement( 'dd' );
				const val = document.createElement( 'span' );
				val.textContent = f.value || '—';
				const edit = document.createElement( 'button' );
				edit.type = 'button';
				edit.className = 'link-btn';
				edit.textContent = 'Ubah';
				edit.addEventListener( 'click', () => {
					go( n );
					f.focus();
				} );
				dd.append( val, edit );
				summary.append( dt, dd );
			} ) );
		};

		const go = ( n, focus = true ) => {
			const back = n < current;
			current = n;
			steps.forEach( ( s, i ) => {
				const on = i + 1 === n;
				s.classList.toggle( 'is-active', on );
				s.classList.toggle( 'from-left', on && back );
				s.disabled = false;
			} );
			bars.forEach( ( b, i ) => b.classList.toggle( 'is-done', i < n ) );
			countEl.textContent = `Langkah ${ n } dari ${ steps.length }`;
			nameEl.textContent = steps[ n - 1 ].dataset.name;
			prev.hidden = 1 === n;
			next.hidden = n === steps.length;
			submit.hidden = n !== steps.length;
			if ( n === steps.length ) {
				buildSummary();
			}
			if ( focus ) {
				steps[ n - 1 ].querySelector( 'input, textarea' )?.focus( { preventScroll: true } );
			}
			const top = reg.closest( '.reg-card' ).getBoundingClientRect().top;
			if ( top < 0 ) {
				reg.closest( '.reg-card' ).scrollIntoView( { behavior: 'smooth', block: 'start' } );
			}
		};

		next.addEventListener( 'click', () => {
			if ( window.freshCheckFields( fieldsOf( current ) ) ) {
				go( current + 1 );
			} else {
				window.freshToast( 'error', 'Lengkapi dulu langkah ini', 'Periksa kolom yang ditandai merah.' );
			}
		} );
		prev.addEventListener( 'click', () => go( current - 1 ) );
		// Enter di langkah 1–2 = lanjut, bukan kirim.
		reg.addEventListener( 'keydown', ( e ) => {
			if ( 'Enter' === e.key && 'INPUT' === e.target.tagName && current < steps.length ) {
				e.preventDefault();
				next.click();
			}
		} );
		// Sebelum kirim: semua langkah wajib valid; kalau ada yang salah, buka langkahnya.
		window.freshRegBeforeSubmit = () => {
			for ( let n = 1; n <= steps.length; n++ ) {
				const bad = fieldsOf( n ).find( ( f ) => ! f.validity.valid );
				if ( bad ) {
					go( n );
					window.freshCheckFields( fieldsOf( n ) );
					return false;
				}
			}
			return true;
		};

		// Cocokkan judul dengan pelatihan yang ada (isi ID tersembunyi).
		judul?.addEventListener( 'input', () => {
			const opt = [ ...document.querySelectorAll( '#reg-judul-list option' ) ].find( ( o ) => o.value === judul.value );
			pid.value = opt ? opt.dataset.id : '';
		} );

		// Simpan draf di perangkat pengguna supaya isian tidak hilang saat halaman dimuat ulang.
		const note = reg.querySelector( '[data-draft-note]' );
		const save = () => {
			const data = {};
			reg.querySelectorAll( '.field input, .field textarea' ).forEach( ( f ) => {
				data[ f.name ] = f.value;
			} );
			data._step = current;
			try {
				localStorage.setItem( KEY, JSON.stringify( data ) );
			} catch ( err ) {}
		};
		reg.addEventListener( 'input', save );
		try {
			const draft = JSON.parse( localStorage.getItem( KEY ) || 'null' );
			if ( draft && Object.entries( draft ).some( ( [ k, v ] ) => '_step' !== k && v ) ) {
				reg.querySelectorAll( '.field input, .field textarea' ).forEach( ( f ) => {
					if ( draft[ f.name ] && ! ( 'judul' === f.name && f.value ) ) {
						f.value = draft[ f.name ];
					}
				} );
				judul?.dispatchEvent( new Event( 'input' ) );
				note.hidden = false;
			}
		} catch ( err ) {}
		reg.querySelector( '[data-draft-clear]' )?.addEventListener( 'click', () => {
			localStorage.removeItem( KEY );
			reg.reset();
			note.hidden = true;
			reg.querySelectorAll( '.is-invalid, .is-valid' ).forEach( ( f ) => f.classList.remove( 'is-invalid', 'is-valid' ) );
			reg.querySelectorAll( '.field-error' ).forEach( ( e ) => e.remove() );
			go( 1 );
		} );
		reg.addEventListener( 'fresh:success', () => {
			localStorage.removeItem( KEY );
			bars.forEach( ( b ) => b.classList.add( 'is-done' ) );
			countEl.textContent = 'Selesai';
			nameEl.textContent = 'Pendaftaran terkirim';
		} );
		reg.addEventListener( 'reset', () => setTimeout( () => go( 1 ) ) );

		go( 1, false );
	}

	/* ---------- Galeri aktivitas: lightbox dengan tombol & panah keyboard ---------- */
	const box = document.querySelector( '[data-lightbox]' );
	if ( box && box.showModal ) {
		const items = [ ...document.querySelectorAll( '[data-gallery] .akt-open' ) ];
		const img = box.querySelector( '[data-lightbox-img]' );
		let idx = 0;
		let opener;
		const show = ( i ) => {
			idx = ( i + items.length ) % items.length;
			const it = items[ idx ];
			img.src = it.dataset.full;
			img.alt = it.dataset.title;
			box.querySelector( '[data-lightbox-title]' ).textContent = it.dataset.title;
			box.querySelector( '[data-lightbox-caption]' ).textContent = it.dataset.caption;
		};
		items.forEach( ( it, i ) => it.addEventListener( 'click', () => {
			opener = it;
			show( i );
			box.showModal();
		} ) );
		box.querySelector( '[data-lightbox-close]' ).addEventListener( 'click', () => box.close() );
		box.querySelector( '[data-lightbox-prev]' ).addEventListener( 'click', () => show( idx - 1 ) );
		box.querySelector( '[data-lightbox-next]' ).addEventListener( 'click', () => show( idx + 1 ) );
		box.addEventListener( 'keydown', ( e ) => {
			if ( 'ArrowLeft' === e.key ) {
				show( idx - 1 );
			} else if ( 'ArrowRight' === e.key ) {
				show( idx + 1 );
			}
		} );
		box.addEventListener( 'click', ( e ) => {
			if ( e.target === box ) {
				box.close();
			}
		} );
		box.addEventListener( 'close', () => opener?.focus() );
	}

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
