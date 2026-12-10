<?php
/**
 * Form pendaftaran pelatihan (form samping halaman detail & form 3 langkah).
 *
 * Alur: kirim (AJAX → admin-ajax.php, atau tanpa JS → admin-post.php)
 *   → nonce → honeypot & waktu isi minimum → batas kiriman per IP
 *   → sanitasi + validasi per kolom → simpan sebagai CPT privat "fr_pendaftaran"
 *   → email notifikasi ke admin → respons JSON (atau redirect + status).
 *
 * @package Fresh
 */

defined( 'ABSPATH' ) || exit;

const FRESH_RATE_LIMIT  = 5;   // Maks. kiriman per IP...
const FRESH_RATE_WINDOW = 600; // ...per 10 menit.

/**
 * Definisi kolom: kunci => [label, wajib, jenis].
 *
 * @return array<string, array{0:string,1:bool,2:string}>
 */
function fresh_form_fields() {
	return array(
		'nama'       => array( __( 'Nama Lengkap', 'fresh' ), true, 'text' ),
		'perusahaan' => array( __( 'Nama Perusahaan', 'fresh' ), true, 'text' ),
		'email'      => array( __( 'Email', 'fresh' ), true, 'email' ),
		'hp'         => array( __( 'No Hp', 'fresh' ), true, 'tel' ),
		'judul'      => array( __( 'Judul Pelatihan', 'fresh' ), true, 'text' ),
		'peserta'    => array( __( 'Jumlah Peserta', 'fresh' ), false, 'number' ),
		'jabatan'    => array( __( 'Jabatan', 'fresh' ), false, 'text' ),
		'kebutuhan'  => array( __( 'Kebutuhan Pelatihan', 'fresh' ), false, 'textarea' ),
		'pesan'      => array( __( 'Pesan', 'fresh' ), false, 'textarea' ),
	);
}

/**
 * Kolom wajib per jenis form.
 *
 * @param string $form detail|daftar|kontak.
 * @return string[]
 */
function fresh_required_fields( $form ) {
	$map = array(
		'daftar' => array( 'judul', 'perusahaan', 'nama', 'email', 'hp' ),
		'kontak' => array( 'nama', 'email', 'hp', 'pesan' ),
		'detail' => array( 'nama', 'perusahaan', 'email', 'hp', 'judul', 'pesan' ),
	);
	return $map[ $form ] ?? $map['detail'];
}

/**
 * Sanitasi & validasi. Mengembalikan [data, errors].
 *
 * @param array  $src  Data mentah.
 * @param string $form Jenis form.
 * @return array{0:array<string,mixed>,1:array<string,string>}
 */
function fresh_validate_form( array $src, $form ) {
	$g    = fn( $k ) => isset( $src[ $k ] ) ? wp_unslash( $src[ $k ] ) : '';
	$data = array(
		'nama'       => sanitize_text_field( $g( 'nama' ) ),
		'perusahaan' => sanitize_text_field( $g( 'perusahaan' ) ),
		'email'      => sanitize_email( $g( 'email' ) ),
		'hp'         => preg_replace( '/[^0-9+]/', '', (string) $g( 'hp' ) ),
		'judul'      => sanitize_text_field( $g( 'judul' ) ),
		'peserta'    => absint( $g( 'peserta' ) ),
		'jabatan'    => sanitize_text_field( $g( 'jabatan' ) ),
		'kebutuhan'  => sanitize_textarea_field( $g( 'kebutuhan' ) ),
		'pesan'      => sanitize_textarea_field( $g( 'pesan' ) ),
		'pelatihan'  => absint( $g( 'pelatihan_id' ) ),
	);
	if ( $data['pelatihan'] && 'pelatihan' !== get_post_type( $data['pelatihan'] ) ) {
		$data['pelatihan'] = 0;
	}

	$errors = array();
	foreach ( fresh_required_fields( $form ) as $key ) {
		if ( '' === (string) $data[ $key ] || ( 'peserta' === $key && ! $data[ $key ] ) ) {
			/* translators: %s: nama kolom. */
			$errors[ $key ] = sprintf( __( '%s wajib diisi.', 'fresh' ), fresh_form_fields()[ $key ][0] );
		}
	}
	if ( ! isset( $errors['nama'] ) && ( mb_strlen( $data['nama'] ) < 3 || mb_strlen( $data['nama'] ) > 80 ) ) {
		$errors['nama'] = __( 'Nama minimal 3 karakter.', 'fresh' );
	}
	if ( ! isset( $errors['email'] ) && ! is_email( $data['email'] ) ) {
		$errors['email'] = __( 'Format email belum benar, contoh: nama@perusahaan.com', 'fresh' );
	}
	if ( ! isset( $errors['hp'] ) && ! preg_match( '/^(\+62|62|0)8[0-9]{7,12}$/', $data['hp'] ) ) {
		$errors['hp'] = __( 'Gunakan nomor HP Indonesia, contoh: 081234567890', 'fresh' );
	}
	if ( $data['peserta'] > 500 ) {
		$errors['peserta'] = __( 'Jumlah peserta maksimal 500.', 'fresh' );
	}
	foreach ( array( 'pesan', 'kebutuhan' ) as $k ) {
		if ( mb_strlen( $data[ $k ] ) > 1500 ) {
			$errors[ $k ] = __( 'Maksimal 1.500 karakter.', 'fresh' );
		}
	}
	return array( $data, $errors );
}

/**
 * Hash IP pengunjung (IP asli tidak disimpan).
 *
 * @return string
 */
function fresh_visitor_hash() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '0.0.0.0';
	return substr( hash_hmac( 'sha256', $ip, wp_salt( 'nonce' ) ), 0, 32 );
}

/**
 * Proses satu kiriman. Mengembalikan [status, pesan, errors].
 *
 * @return array{0:string,1:string,2:array<string,string>}
 */
function fresh_process_form() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- nonce diverifikasi di baris pertama.
	if ( ! isset( $_POST['fresh_form_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['fresh_form_nonce'] ), 'fresh_form' ) ) {
		return array( 'expired', __( 'Sesi formulir kedaluwarsa. Muat ulang halaman lalu kirim kembali.', 'fresh' ), array() );
	}
	$form = isset( $_POST['form'] ) ? sanitize_key( $_POST['form'] ) : 'detail';
	$form = in_array( $form, array( 'detail', 'daftar', 'kontak' ), true ) ? $form : 'detail';

	// Honeypot & waktu isi minimum: bot dianggap berhasil supaya tidak mencoba lagi.
	$started = absint( $_POST['fresh_started'] ?? 0 );
	if ( ! empty( $_POST['website'] ) || ( $started && time() - $started < 3 ) ) {
		return array( 'ok', __( 'Terima kasih! Pendaftaran Anda sudah kami terima.', 'fresh' ), array() );
	}

	$rate_key = 'fresh_rl_' . fresh_visitor_hash();
	$count    = (int) get_transient( $rate_key );
	if ( $count >= FRESH_RATE_LIMIT ) {
		return array( 'limit', __( 'Terlalu banyak kiriman dalam waktu singkat. Coba lagi 10 menit lagi atau hubungi kami.', 'fresh' ), array() );
	}

	list( $data, $errors ) = fresh_validate_form( $_POST, $form );
	// phpcs:enable
	if ( $errors ) {
		return array( 'invalid', __( 'Ada data yang perlu diperbaiki. Cek kolom yang ditandai merah.', 'fresh' ), $errors );
	}
	set_transient( $rate_key, $count + 1, FRESH_RATE_WINDOW );

	$post_id = wp_insert_post(
		array(
			'post_type'   => 'fr_pendaftaran',
			'post_status' => 'private',
			'post_title'  => $data['nama'] . ( $data['perusahaan'] ? ' — ' . $data['perusahaan'] : '' ),
		),
		true
	);
	if ( is_wp_error( $post_id ) ) {
		return array( 'error', __( 'Terjadi kendala saat menyimpan. Silakan coba lagi atau hubungi kami.', 'fresh' ), array() );
	}
	foreach ( $data as $key => $value ) {
		update_post_meta( $post_id, '_fr_' . $key, $value );
	}
	$sources = array(
		'daftar' => __( 'Form Pendaftaran 3 Langkah', 'fresh' ),
		'kontak' => __( 'Form Kontak', 'fresh' ),
		'detail' => __( 'Form Halaman Detail', 'fresh' ),
	);
	update_post_meta( $post_id, '_fr_sumber', $sources[ $form ] );

	$body = '';
	foreach ( fresh_form_fields() as $key => $f ) {
		if ( '' !== (string) $data[ $key ] && 0 !== $data[ $key ] ) {
			$body .= $f[0] . ': ' . $data[ $key ] . "\n";
		}
	}
	$body .= "\n" . admin_url( 'post.php?post=' . $post_id . '&action=edit' );
	wp_mail(
		get_option( 'admin_email' ),
		/* translators: %s: nama pendaftar. */
		sprintf( 'kontak' === $form ? __( '[Pesan Kontak] %s', 'fresh' ) : __( '[Pendaftaran Pelatihan] %s', 'fresh' ), $data['nama'] ),
		$body,
		array( 'Reply-To: ' . $data['nama'] . ' <' . $data['email'] . '>' )
	);

	$done = 'kontak' === $form
		? __( 'Terima kasih! Pesan Anda sudah kami terima. Tim kami akan membalas maksimal 1×24 jam kerja.', 'fresh' )
		: __( 'Terima kasih! Pendaftaran Anda sudah kami terima. Tim kami akan menghubungi Anda maksimal 1×24 jam kerja.', 'fresh' );
	return array( 'ok', $done, array() );
}

add_action( 'wp_ajax_fresh_form', 'fresh_ajax_form' );
add_action( 'wp_ajax_nopriv_fresh_form', 'fresh_ajax_form' );
/**
 * Endpoint AJAX: respons JSON untuk notifikasi & error per kolom.
 */
function fresh_ajax_form() {
	list( $status, $message, $errors ) = fresh_process_form();
	$ok = 'ok' === $status;
	wp_send_json(
		array(
			'success' => $ok,
			'status'  => $status,
			'message' => $message,
			'errors'  => (object) $errors,
		),
		$ok || 'invalid' === $status ? 200 : ( 'limit' === $status ? 429 : 400 )
	);
}

add_action( 'admin_post_fresh_form', 'fresh_post_form' );
add_action( 'admin_post_nopriv_fresh_form', 'fresh_post_form' );
/**
 * Cadangan tanpa JavaScript: redirect kembali dengan status.
 */
function fresh_post_form() {
	list( $status, , $errors ) = fresh_process_form();
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$args = array( 'fresh_status' => $status );
	if ( $errors ) {
		$args['fresh_err'] = implode( ',', array_keys( $errors ) );
	}
	wp_safe_redirect( add_query_arg( $args, remove_query_arg( array( 'fresh_status', 'fresh_err' ), $back ) ) . '#form-daftar' );
	exit;
}

/**
 * Field tersembunyi wajib di setiap form (nonce, honeypot, waktu mulai).
 *
 * @param string $form detail|daftar.
 */
function fresh_form_hidden( $form ) {
	printf( '<input type="hidden" name="action" value="fresh_form"><input type="hidden" name="form" value="%s"><input type="hidden" name="fresh_started" value="%d">', esc_attr( $form ), (int) time() );
	wp_nonce_field( 'fresh_form', 'fresh_form_nonce', false );
	echo '<div class="hp-field" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>';
}

/**
 * Pesan status untuk mode tanpa JavaScript.
 */
function fresh_form_status_notice() {
	$st  = isset( $_GET['fresh_status'] ) ? sanitize_key( wp_unslash( $_GET['fresh_status'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$map = array(
		'ok'      => array( 'success', __( 'Terima kasih! Pendaftaran Anda sudah kami terima.', 'fresh' ) ),
		'invalid' => array( 'error', __( 'Ada data yang perlu diperbaiki. Silakan lengkapi kolom bertanda *.', 'fresh' ) ),
		'expired' => array( 'error', __( 'Sesi formulir kedaluwarsa. Muat ulang halaman lalu kirim kembali.', 'fresh' ) ),
		'limit'   => array( 'error', __( 'Terlalu banyak kiriman. Coba lagi 10 menit lagi.', 'fresh' ) ),
		'error'   => array( 'error', __( 'Terjadi kendala. Silakan coba lagi.', 'fresh' ) ),
	);
	if ( isset( $map[ $st ] ) ) {
		printf( '<div class="form-notice is-%1$s" role="status">%2$s</div>', esc_attr( $map[ $st ][0] ), esc_html( $map[ $st ][1] ) );
	}
}

/* ---------- Admin: detail & kolom pendaftaran masuk ---------- */
add_action(
	'add_meta_boxes_fr_pendaftaran',
	fn() => add_meta_box( 'fresh_reg', __( 'Data Pendaftar', 'fresh' ), 'fresh_reg_box', 'fr_pendaftaran', 'normal', 'high' )
);

/**
 * Tabel data pendaftar (hanya baca).
 *
 * @param WP_Post $post Pendaftaran.
 */
function fresh_reg_box( $post ) {
	echo '<table class="widefat striped fr-reg"><tbody>';
	printf( '<tr><th>%s</th><td>%s</td></tr>', esc_html__( 'Sumber', 'fresh' ), esc_html( (string) get_post_meta( $post->ID, '_fr_sumber', true ) ) );
	foreach ( fresh_form_fields() as $key => $f ) {
		$val = (string) get_post_meta( $post->ID, '_fr_' . $key, true );
		if ( '' === $val || '0' === $val ) {
			continue;
		}
		if ( 'email' === $key ) {
			$val = sprintf( '<a href="mailto:%1$s">%1$s</a>', esc_attr( $val ) );
		} elseif ( 'hp' === $key ) {
			$wa  = preg_replace( '/^0/', '62', $val );
			$val = sprintf( '%1$s &nbsp; <a class="button button-small" href="%2$s" target="_blank" rel="noopener">%3$s</a>', esc_html( $val ), esc_url( 'https://wa.me/' . $wa ), esc_html__( 'Chat WhatsApp', 'fresh' ) );
		} else {
			$val = nl2br( esc_html( $val ) );
		}
		printf( '<tr><th style="width:180px">%s</th><td>%s</td></tr>', esc_html( $f[0] ), $val ); // phpcs:ignore WordPress.Security.EscapeOutput -- di-escape di atas.
	}
	$pid = (int) get_post_meta( $post->ID, '_fr_pelatihan', true );
	if ( $pid ) {
		printf( '<tr><th>%s</th><td><a href="%s" target="_blank">%s</a></td></tr>', esc_html__( 'Halaman pelatihan', 'fresh' ), esc_url( get_permalink( $pid ) ), esc_html( get_the_title( $pid ) ) );
	}
	echo '</tbody></table>';
}

add_filter(
	'manage_fr_pendaftaran_posts_columns',
	fn( $c ) => array(
		'cb'         => $c['cb'],
		'title'      => __( 'Pendaftar — Perusahaan', 'fresh' ),
		'fr_judul'   => __( 'Pelatihan', 'fresh' ),
		'fr_kontak'  => __( 'Kontak', 'fresh' ),
		'fr_sumber'  => __( 'Sumber', 'fresh' ),
		'date'       => __( 'Masuk', 'fresh' ),
	)
);
add_action(
	'manage_fr_pendaftaran_posts_custom_column',
	function ( $col, $id ) {
		if ( 'fr_judul' === $col ) {
			echo esc_html( (string) get_post_meta( $id, '_fr_judul', true ) );
		} elseif ( 'fr_kontak' === $col ) {
			echo esc_html( get_post_meta( $id, '_fr_email', true ) . ' · ' . get_post_meta( $id, '_fr_hp', true ) );
		} elseif ( 'fr_sumber' === $col ) {
			echo '<span class="fr-pill">' . esc_html( (string) get_post_meta( $id, '_fr_sumber', true ) ) . '</span>';
		}
	},
	10,
	2
);
add_action(
	'admin_menu',
	function () {
		$n = (int) ( wp_count_posts( 'fr_pendaftaran' )->private ?? 0 );
		if ( ! $n ) {
			return;
		}
		global $menu;
		foreach ( (array) $menu as $i => $item ) {
			if ( 'edit.php?post_type=fr_pendaftaran' === ( $item[2] ?? '' ) ) {
				$menu[ $i ][0] .= ' <span class="awaiting-mod">' . absint( $n ) . '</span>'; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
			}
		}
	}
);
