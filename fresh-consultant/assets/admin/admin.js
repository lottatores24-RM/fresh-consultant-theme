/**
 * Form "Detail Pelatihan" di admin: tab + baris dinamis (tambah, hapus, seret).
 *
 * Isi baris disalin ke <textarea> asli (format "a | b | c" per baris) setiap
 * kali berubah, jadi penyimpanan di server tetap sama seperti tanpa JS.
 */
( ( $ ) => {
	'use strict';

	const box = document.querySelector( '[data-fr-box]' );
	if ( ! box ) {
		return;
	}
	box.classList.add( 'is-enhanced' );

	/* ---------- Tab ---------- */
	const tabs = [ ...box.querySelectorAll( '[data-fr-tab]' ) ];
	const show = ( id ) => {
		tabs.forEach( ( t ) => {
			const on = t.dataset.frTab === id;
			t.classList.toggle( 'is-active', on );
			t.setAttribute( 'aria-selected', String( on ) );
		} );
		box.querySelectorAll( '.fr-panel' ).forEach( ( p ) => {
			const on = p.id === 'fr-panel-' + id;
			p.hidden = ! on;
			p.classList.toggle( 'is-active', on );
		} );
	};
	tabs.forEach( ( t ) => t.addEventListener( 'click', () => show( t.dataset.frTab ) ) );

	/* ---------- Definisi kolom per jenis daftar ---------- */
	const groups = [ 'Kelompok Dasar', 'Kelompok Inti', 'Kelompok Penunjang' ];
	const types = {
		list: [ { key: 'text', label: 'Isi', type: 'text', placeholder: 'Tulis satu item…', grow: true } ],
		modul: [
			{ key: 'group', label: 'Kelompok', type: 'select', options: groups },
			{ key: 'title', label: 'Judul modul', type: 'text', placeholder: 'Mis. Prinsip Penerapan Faktor Jatuh', grow: true },
			{ key: 'jp', label: 'JP', type: 'number', placeholder: '2', small: true },
		],
		jadwal: [
			{ key: 'start', label: 'Mulai', type: 'date' },
			{ key: 'end', label: 'Selesai', type: 'date' },
			{ key: 'place', label: 'Tempat', type: 'text', placeholder: 'Mis. Hotel Tentrem (atau -)', grow: true },
			{ key: 'city', label: 'Kota', type: 'text', placeholder: 'Yogyakarta' },
		],
	};

	const esc = ( s ) => String( s ).replace( /[&<>"']/g, ( c ) => ( { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ c ] ) );

	box.querySelectorAll( '[data-fr-rows]' ).forEach( ( wrap ) => {
		const panel = wrap.closest( '.fr-panel' );
		const source = panel.querySelector( '.fr-source' );
		const cols = types[ wrap.dataset.type ];
		const tabId = panel.id.replace( 'fr-panel-', '' );
		const counter = box.querySelector( `[data-fr-count="${ tabId }"]` );

		const head = document.createElement( 'div' );
		head.className = 'fr-row fr-row--head';
		head.innerHTML = '<span></span>' + cols.map( ( c ) => `<span class="${ c.grow ? 'grow' : '' }${ c.small ? ' small' : '' }">${ esc( c.label ) }</span>` ).join( '' ) + '<span></span>';
		wrap.before( head );

		const rowHtml = ( values = {} ) => {
			const cells = cols.map( ( c ) => {
				const val = values[ c.key ] ?? '';
				let input;
				if ( 'select' === c.type ) {
					const opts = c.options.includes( val ) || ! val ? c.options : [ ...c.options, val ];
					input = `<select data-key="${ c.key }">${ opts.map( ( o ) => `<option${ o === val ? ' selected' : '' }>${ esc( o ) }</option>` ).join( '' ) }</select>`;
				} else {
					input = `<input type="${ c.type }" data-key="${ c.key }" value="${ esc( val ) }" placeholder="${ esc( c.placeholder || '' ) }"${ 'number' === c.type ? ' min="0" max="99"' : '' } aria-label="${ esc( c.label ) }">`;
				}
				return `<span class="${ c.grow ? 'grow' : '' }${ c.small ? ' small' : '' }">${ input }</span>`;
			} ).join( '' );
			return `<span class="fr-handle dashicons dashicons-menu" title="Seret untuk mengubah urutan" aria-hidden="true"></span>${ cells }<button type="button" class="fr-remove" aria-label="Hapus baris"><span class="dashicons dashicons-trash" aria-hidden="true"></span></button>`;
		};

		const addRow = ( values, focus = false ) => {
			const row = document.createElement( 'div' );
			row.className = 'fr-row';
			row.innerHTML = rowHtml( values );
			wrap.appendChild( row );
			if ( focus ) {
				row.querySelector( 'input, select' )?.focus();
			}
		};

		// Isi awal dari textarea.
		source.value.split( /\r?\n/ ).map( ( l ) => l.trim() ).filter( Boolean ).forEach( ( line ) => {
			const parts = line.split( '|' ).map( ( p ) => p.trim() );
			const values = {};
			if ( 'modul' === wrap.dataset.type && parts.length < 2 ) {
				parts.unshift( groups[ 0 ] );
			}
			cols.forEach( ( c, i ) => {
				values[ c.key ] = parts[ i ] ?? '';
			} );
			addRow( values );
		} );
		if ( ! wrap.children.length ) {
			addRow();
		}

		const sync = () => {
			const lines = [ ...wrap.querySelectorAll( '.fr-row' ) ].map( ( row ) => {
				const vals = cols.map( ( c ) => row.querySelector( `[data-key="${ c.key }"]` ).value.replace( /\|/g, '/' ).trim() );
				return vals.some( ( v, i ) => v && ! ( 'select' === cols[ i ].type ) ) ? vals.join( ' | ' ).replace( /( \| )+$/, '' ) : '';
			} ).filter( Boolean );
			source.value = lines.join( '\n' );
			if ( counter ) {
				counter.textContent = lines.length ? lines.length : '';
			}
		};

		wrap.addEventListener( 'input', sync );
		wrap.addEventListener( 'change', sync );
		wrap.addEventListener( 'click', ( e ) => {
			const btn = e.target.closest( '.fr-remove' );
			if ( btn ) {
				btn.closest( '.fr-row' ).remove();
				if ( ! wrap.children.length ) {
					addRow();
				}
				sync();
			}
		} );
		wrap.addEventListener( 'keydown', ( e ) => {
			// Enter di kolom terakhir = tambah baris baru (cepat untuk mengetik daftar).
			if ( 'Enter' === e.key && 'INPUT' === e.target.tagName ) {
				e.preventDefault();
				const row = e.target.closest( '.fr-row' );
				if ( row === wrap.lastElementChild ) {
					addRow( 'modul' === wrap.dataset.type ? { group: row.querySelector( 'select' )?.value } : {}, true );
				} else {
					row.nextElementSibling.querySelector( 'input, select' )?.focus();
				}
			}
		} );
		panel.querySelector( '[data-fr-add]' ).addEventListener( 'click', () => {
			const last = wrap.lastElementChild;
			addRow( 'modul' === wrap.dataset.type && last ? { group: last.querySelector( 'select' )?.value } : {}, true );
		} );

		if ( $ && $.fn.sortable ) {
			$( wrap ).sortable( { handle: '.fr-handle', axis: 'y', update: sync } );
		}
		sync();
	} );
} )( window.jQuery );
