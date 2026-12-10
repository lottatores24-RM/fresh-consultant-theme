<?php
/**
 * Fungsi bantu tampilan: ikon SVG, tanggal, menu cadangan.
 *
 * @package Fresh
 */

defined( 'ABSPATH' ) || exit;

/**
 * Ikon SVG inline (garis 1,8 px seperti di desain).
 *
 * @param string $name  Nama ikon.
 * @param int    $size  Ukuran px.
 * @return string SVG statis (aman, bukan input pengguna).
 */
function fresh_icon( $name, $size = 20 ) {
	$p = array(
		'search'    => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
		'chevron'   => '<path d="m6 9 6 6 6-6"/>',
		'chev-l'    => '<path d="m15 18-6-6 6-6"/>',
		'chev-r'    => '<path d="m9 18 6-6-6-6"/>',
		'calendar'  => '<rect x="3.5" y="5" width="17" height="15.5" rx="2"/><path d="M3.5 10h17M8 3v4M16 3v4"/><path d="M8 14h.01M12 14h.01M16 14h.01M8 17h.01M12 17h.01"/>',
		'book'      => '<path d="M6 3h11a1 1 0 0 1 1 1v14H7a2 2 0 0 0-2 2V5a2 2 0 0 1 1-2z"/><path d="M5 20a2 2 0 0 0 2 1h11v-3"/>',
		'pin'       => '<path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>',
		'check'     => '<path d="M21 11.1V12a9 9 0 1 1-5.3-8.2"/><path d="m21 5-9 9-3-3"/>',
		'check-sm'  => '<path d="m5 12.5 4.2 4L19 7"/>',
		'phone'     => '<path d="M5 4h3l2 5-2.5 1.5a11 11 0 0 0 6 6L15 14l5 2v3a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/><path d="M15 3a6 6 0 0 1 6 6M15 7a2 2 0 0 1 2 2"/>',
		'mail'      => '<path d="M3 10 12 4l9 6v9a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z"/><path d="m3 10 9 6 9-6"/>',
		'menu'      => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close'     => '<path d="M6 6l12 12M18 6 6 18"/>',
		'arrow-r'   => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'filter'    => '<path d="M4 6h16M7 12h10M10 18h4"/>',
		'users'     => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.8-3.5 3.4-5.5 6.5-5.5s5.7 2 6.5 5.5"/><path d="M16 4.6a3.5 3.5 0 0 1 0 6.8M18.5 14.8c1.6.8 2.6 2.6 3 5.2"/>',
		'info'      => '<circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/>',
		'x-circle'  => '<circle cx="12" cy="12" r="9"/><path d="m9 9 6 6M15 9l-6 6"/>',
	);
	if ( ! isset( $p[ $name ] ) ) {
		return '';
	}
	return sprintf(
		'<svg class="icon icon-%1$s" viewBox="0 0 24 24" width="%2$d" height="%2$d" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%3$s</svg>',
		esc_attr( $name ),
		(int) $size,
		$p[ $name ]
	);
}

/**
 * Ikon media sosial (isi penuh).
 *
 * @param string $name linkedin|instagram|facebook|youtube|tiktok.
 * @return string
 */
function fresh_social_icon( $name ) {
	$p = array(
		'linkedin'  => '<path d="M6.9 8.6H3.8V20h3.1V8.6zM5.3 3.5a1.8 1.8 0 1 0 0 3.6 1.8 1.8 0 0 0 0-3.6zM20.2 13.4c0-3-.6-5.1-4.1-5.1-1.7 0-2.8.9-3.3 1.8V8.6H9.9V20H13v-5.6c0-1.5.3-2.9 2.1-2.9 1.8 0 1.9 1.7 1.9 3V20h3.2v-6.6z"/>',
		'instagram' => '<path d="M12 7.3A4.7 4.7 0 1 0 12 16.7 4.7 4.7 0 0 0 12 7.3zm0 7.7a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm6-7.9a1.1 1.1 0 1 1-2.2 0 1.1 1.1 0 0 1 2.2 0zM12 3.6c2.7 0 3 0 4.1.1 2.7.1 4 1.4 4.1 4.1.1 1.1.1 1.4.1 4.1s0 3-.1 4.1c-.1 2.7-1.4 4-4.1 4.1-1.1.1-1.4.1-4.1.1s-3 0-4.1-.1c-2.7-.1-4-1.4-4.1-4.1C3.7 15 3.6 14.7 3.6 12s0-3 .1-4.1C3.8 5.2 5.1 3.9 7.8 3.8 9 3.7 9.3 3.6 12 3.6z"/>',
		'facebook'  => '<path d="M13.5 21v-7.6h2.6l.4-3h-3V8.5c0-.9.3-1.5 1.5-1.5h1.6V4.3c-.3 0-1.2-.1-2.3-.1-2.3 0-3.9 1.4-3.9 4v2.2H7.8v3h2.6V21h3.1z"/>',
		'youtube'   => '<path d="M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.3 5 12 5 12 5s-6.3 0-7.8.4A2.5 2.5 0 0 0 2.4 7.2C2 8.8 2 12 2 12s0 3.2.4 4.8a2.5 2.5 0 0 0 1.8 1.8C5.7 19 12 19 12 19s6.3 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8c.4-1.6.4-4.8.4-4.8s0-3.2-.4-4.8zM10 15V9l5.2 3L10 15z"/>',
		'tiktok'    => '<path d="M16.6 5.8A4.3 4.3 0 0 1 15.5 3h-3.1v12.4a2.6 2.6 0 1 1-1.8-2.5V9.7a5.8 5.8 0 1 0 5 5.7V9.1a7.4 7.4 0 0 0 4.3 1.4V7.4a4.3 4.3 0 0 1-3.3-1.6z"/>',
	);
	return isset( $p[ $name ] ) ? '<svg class="icon" viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true" focusable="false">' . $p[ $name ] . '</svg>' : '';
}

/**
 * URL aset gambar tema.
 *
 * @param string $file Nama berkas di assets/img.
 * @return string
 */
function fresh_img( $file ) {
	return FRESH_URI . '/assets/img/' . $file;
}

/**
 * Format rentang tanggal: "2 - 4 September 2026" / "30 Agustus - 2 September 2026".
 *
 * @param string $start Y-m-d.
 * @param string $end   Y-m-d (opsional).
 * @return string
 */
function fresh_date_range( $start, $end = '' ) {
	$s = $start ? strtotime( $start ) : 0;
	if ( ! $s ) {
		return '';
	}
	$e = $end ? strtotime( $end ) : 0;
	if ( ! $e || $e === $s ) {
		return date_i18n( 'j F Y', $s );
	}
	if ( wp_date( 'mY', $s ) === wp_date( 'mY', $e ) ) {
		return date_i18n( 'j', $s ) . ' - ' . date_i18n( 'j F Y', $e );
	}
	if ( wp_date( 'Y', $s ) === wp_date( 'Y', $e ) ) {
		return date_i18n( 'j F', $s ) . ' - ' . date_i18n( 'j F Y', $e );
	}
	return date_i18n( 'j F Y', $s ) . ' - ' . date_i18n( 'j F Y', $e );
}

/**
 * Menu cadangan bila admin belum membuat menu (urutan sesuai desain).
 */
function fresh_menu_fallback() {
	$items = array(
		array( __( 'Beranda', 'fresh' ), home_url( '/' ) ),
		array( __( 'Tentang Kami', 'fresh' ), home_url( '/tentang-kami/' ) ),
		array( __( 'Pelatihan', 'fresh' ), home_url( '/pelatihan/' ) ),
		array( __( 'Artikel', 'fresh' ), home_url( '/artikel/' ) ),
		array( __( 'Aktivitas', 'fresh' ), home_url( '/aktivitas/' ) ),
		array( __( 'Kontak', 'fresh' ), home_url( '/kontak/' ) ),
	);
	echo '<ul class="menu">';
	foreach ( $items as $i ) {
		printf( '<li class="menu-item"><a href="%s">%s</a></li>', esc_url( $i[1] ), esc_html( $i[0] ) );
	}
	echo '</ul>';
}

/**
 * Apakah header tampil transparan di atas foto hero (halaman Program Pelatihan & beranda).
 *
 * @return bool
 */
function fresh_header_overlay() {
	return is_front_page() || is_post_type_archive( 'pelatihan' ) || is_tax( array( 'kategori_pelatihan', 'metode', 'sertifikasi', 'lokasi' ) );
}

/**
 * Menu footer cadangan (urutan sesuai desain: Beranda, Tentang Kami, Kontak, Artikel, Aktivitas).
 */
function fresh_footer_menu_fallback() {
	$items = array(
		array( __( 'Beranda', 'fresh' ), home_url( '/' ) ),
		array( __( 'Tentang Kami', 'fresh' ), home_url( '/tentang-kami/' ) ),
		array( __( 'Kontak', 'fresh' ), home_url( '/kontak/' ) ),
		array( __( 'Artikel', 'fresh' ), home_url( '/artikel/' ) ),
		array( __( 'Aktivitas', 'fresh' ), home_url( '/aktivitas/' ) ),
	);
	echo '<ul class="footer-links">';
	foreach ( $items as $i ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $i[1] ), esc_html( $i[0] ) );
	}
	echo '</ul>';
}

/**
 * Judul halaman (dipakai halaman di luar desain: Artikel, Aktivitas, Tentang, Kontak).
 * Gaya mengikuti desain: latar biru muda + lengkung dekoratif seperti bagian
 * "Non Sertifikasi", label kecil, judul Montserrat, dan paragraf pengantar.
 *
 * @param string $eyebrow Label kecil di atas judul.
 * @param string $title   Judul.
 * @param string $lead    Paragraf pengantar (opsional).
 */
function fresh_page_head( $eyebrow, $title, $lead = '' ) {
	?>
	<section class="page-hero">
		<div class="container">
			<p class="page-hero-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
			<h1 class="page-hero-title"><?php echo esc_html( $title ); ?></h1>
			<?php if ( $lead ) : ?>
				<p class="page-hero-lead"><?php echo esc_html( $lead ); ?></p>
			<?php endif; ?>
		</div>
		<svg class="page-hero-deco" viewBox="0 0 400 260" aria-hidden="true" focusable="false"><circle cx="330" cy="250" r="150" fill="none" stroke="currentColor" stroke-width="22"/><circle cx="420" cy="150" r="150" fill="none" stroke="currentColor" stroke-width="22"/></svg>
	</section>
	<?php
}

/**
 * Estimasi waktu baca (menit).
 *
 * @param int $post_id ID post.
 * @return int
 */
function fresh_read_time( $post_id ) {
	return max( 1, (int) ceil( str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ) ) / 200 ) );
}

/**
 * Pagination bulat untuk query utama (artikel).
 */
function fresh_main_pagination() {
	$links = paginate_links(
		array(
			'type'      => 'array',
			'prev_text' => fresh_icon( 'chev-l', 18 ),
			'next_text' => fresh_icon( 'chev-r', 18 ),
		)
	);
	if ( ! $links ) {
		return;
	}
	echo '<nav class="pager" aria-label="' . esc_attr__( 'Halaman artikel', 'fresh' ) . '"><ul>';
	foreach ( $links as $l ) {
		$l = str_replace( array( 'prev page-numbers', 'next page-numbers', 'page-numbers current' ), array( 'pager-arrow', 'pager-arrow', 'is-current' ), $l );
		echo '<li>' . wp_kses_post( $l ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</ul></nav>';
}
