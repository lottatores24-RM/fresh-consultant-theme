<?php
/**
 * Field detail pelatihan (meta box) — tanggal, kurikulum, persyaratan, dst.
 *
 * Semua field didaftarkan lewat register_post_meta() dengan sanitize_callback
 * dan auth_callback, jadi aman dipakai di meta box maupun REST API.
 *
 * @package Fresh
 */

defined( 'ABSPATH' ) || exit;

/**
 * Definisi field: kunci => [label, tipe, petunjuk].
 *
 * @return array<string, array{0:string,1:string,2:string}>
 */
function fresh_fields() {
	return array(
		'_fr_mulai'      => array( __( 'Tanggal mulai', 'fresh' ), 'date', '' ),
		'_fr_selesai'    => array( __( 'Tanggal selesai', 'fresh' ), 'date', '' ),
		'_fr_tempat'     => array( __( 'Tempat (gedung/hotel, opsional)', 'fresh' ), 'text', 'Hotel Grand Mercure' ),
		'_fr_sertifikat' => array( __( 'Catatan sertifikat (kotak biru di atas)', 'fresh' ), 'text', 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)' ),
		'_fr_modul'      => array( __( 'Modul yang dipelajari — satu baris per modul: Kelompok | Judul modul | JP', 'fresh' ), 'lines', 'Kelompok Dasar | Peraturan Perundang-Undangan K3 | 2' ),
		'_fr_syarat'     => array( __( 'Persyaratan peserta (satu baris per item)', 'fresh' ), 'lines', '' ),
		'_fr_fasilitas'  => array( __( 'Fasilitas (satu baris per item)', 'fresh' ), 'lines', '' ),
		'_fr_metode'     => array( __( 'Training method (satu baris per item)', 'fresh' ), 'lines', '' ),
		'_fr_jadwal'     => array( __( 'Jadwal lain — satu baris: tanggal mulai | tanggal selesai | tempat | kota', 'fresh' ), 'lines', '2026-08-12 | 2026-08-16 | - | Yogyakarta' ),
	);
}

/**
 * Bersihkan nilai sesuai tipe.
 *
 * @param mixed  $value Nilai mentah.
 * @param string $type  Tipe field.
 * @return string
 */
function fresh_sanitize_field( $value, $type ) {
	$value = (string) $value;
	if ( 'date' === $type ) {
		$d = DateTime::createFromFormat( 'Y-m-d', $value );
		return ( $d && $d->format( 'Y-m-d' ) === $value ) ? $value : '';
	}
	if ( 'lines' === $type ) {
		return sanitize_textarea_field( $value );
	}
	return sanitize_text_field( $value );
}

add_action( 'init', 'fresh_register_meta' );
/**
 * Daftarkan post meta pelatihan.
 */
function fresh_register_meta() {
	foreach ( fresh_fields() as $key => $field ) {
		$type = $field[1];
		register_post_meta(
			'pelatihan',
			$key,
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => fn( $v ) => fresh_sanitize_field( $v, $type ),
				'auth_callback'     => fn( $allowed, $meta_key, $post_id ) => current_user_can( 'edit_post', $post_id ),
			)
		);
	}
}

add_action( 'add_meta_boxes_pelatihan', fn() => add_meta_box( 'fresh_detail', __( 'Detail Pelatihan', 'fresh' ), 'fresh_render_box', 'pelatihan', 'normal', 'high' ) );

/**
 * Tampilkan meta box.
 *
 * @param WP_Post $post Pelatihan.
 */
function fresh_render_box( $post ) {
	wp_nonce_field( 'fresh_save_pelatihan', 'fresh_nonce' );
	echo '<style>.fr-mb{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:14px 20px}.fr-mb p{margin:0}.fr-mb label{display:block;font-weight:600;margin-bottom:4px}.fr-mb input,.fr-mb textarea{width:100%}.fr-mb .wide{grid-column:1/-1}</style><div class="fr-mb">';
	foreach ( fresh_fields() as $key => $f ) {
		list( $label, $type, $hint ) = $f;
		$id  = esc_attr( ltrim( $key, '_' ) );
		$val = (string) get_post_meta( $post->ID, $key, true );
		if ( 'lines' === $type ) {
			printf(
				'<p class="wide"><label for="%1$s">%2$s</label><textarea id="%1$s" name="%3$s" rows="5" placeholder="%5$s">%4$s</textarea></p>',
				$id,
				esc_html( $label ),
				esc_attr( $key ),
				esc_textarea( $val ),
				esc_attr( $hint )
			);
		} else {
			printf(
				'<p%6$s><label for="%1$s">%2$s</label><input type="%7$s" id="%1$s" name="%3$s" value="%4$s" placeholder="%5$s"></p>',
				$id,
				esc_html( $label ),
				esc_attr( $key ),
				esc_attr( $val ),
				esc_attr( $hint ),
				'_fr_sertifikat' === $key ? ' class="wide"' : '',
				'date' === $type ? 'date' : 'text'
			);
		}
	}
	echo '</div>';
}

add_action( 'save_post_pelatihan', 'fresh_save_meta' );
/**
 * Simpan meta: cek nonce, autosave, dan hak akses.
 *
 * @param int $post_id ID pelatihan.
 */
function fresh_save_meta( $post_id ) {
	if ( ! isset( $_POST['fresh_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['fresh_nonce'] ), 'fresh_save_pelatihan' ) ) {
		return;
	}
	if ( wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( array_keys( fresh_fields() ) as $key ) {
		$raw = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- disanitasi lewat register_post_meta.
		if ( '' === $raw ) {
			delete_post_meta( $post_id, $key );
		} else {
			update_post_meta( $post_id, $key, $raw );
		}
	}
}

/**
 * Pecah textarea "satu item per baris" jadi array.
 *
 * @param int    $post_id ID.
 * @param string $key     Meta key.
 * @return string[]
 */
function fresh_lines( $post_id, $key ) {
	$raw = (string) get_post_meta( $post_id, $key, true );
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $raw ) ) ) );
}

/**
 * Modul dikelompokkan: [ 'Kelompok Dasar' => [ ['judul'=>..., 'jp'=>2], ... ], ... ].
 *
 * @param int $post_id ID.
 * @return array<string, array<int, array{judul:string, jp:int}>>
 */
function fresh_modules( $post_id ) {
	$groups = array();
	foreach ( fresh_lines( $post_id, '_fr_modul' ) as $line ) {
		$p = array_map( 'trim', explode( '|', $line ) );
		if ( count( $p ) < 2 ) {
			array_unshift( $p, __( 'Materi', 'fresh' ) );
		}
		$groups[ $p[0] ][] = array(
			'judul' => $p[1],
			'jp'    => isset( $p[2] ) ? absint( $p[2] ) : 0,
		);
	}
	return $groups;
}

/**
 * Data ringkas pelatihan untuk kartu & detail.
 *
 * @param int $post_id ID.
 * @return array<string,string>
 */
function fresh_pelatihan( $post_id ) {
	$mulai   = (string) get_post_meta( $post_id, '_fr_mulai', true );
	$selesai = (string) get_post_meta( $post_id, '_fr_selesai', true );
	return array(
		'mulai'       => $mulai,
		'selesai'     => $selesai,
		'tanggal'     => fresh_date_range( $mulai, $selesai ),
		'tanggal_1'   => $mulai ? date_i18n( 'j F Y', strtotime( $mulai ) ) : '',
		'kategori'    => fresh_term_name( $post_id, 'kategori_pelatihan' ),
		'metode'      => fresh_term_name( $post_id, 'metode' ),
		'sertifikasi' => fresh_term_name( $post_id, 'sertifikasi' ),
		'lokasi'      => fresh_term_name( $post_id, 'lokasi' ),
		'tempat'      => (string) get_post_meta( $post_id, '_fr_tempat', true ),
		'sertifikat'  => (string) get_post_meta( $post_id, '_fr_sertifikat', true ),
	);
}

/* Kolom tanggal di daftar pelatihan (admin). */
add_filter(
	'manage_pelatihan_posts_columns',
	function ( $cols ) {
		$new = array();
		foreach ( $cols as $k => $v ) {
			$new[ $k ] = $v;
			if ( 'title' === $k ) {
				$new['fr_tanggal'] = __( 'Tanggal', 'fresh' );
			}
		}
		return $new;
	}
);
add_action(
	'manage_pelatihan_posts_custom_column',
	function ( $col, $post_id ) {
		if ( 'fr_tanggal' === $col ) {
			echo esc_html( fresh_pelatihan( $post_id )['tanggal'] );
		}
	},
	10,
	2
);
