<?php
/**
 * SEO dasar tanpa plugin: meta description, Open Graph, dan data terstruktur
 * (JSON-LD) Course untuk halaman detail pelatihan. Nonaktif otomatis bila
 * plugin SEO (Yoast / Rank Math) aktif.
 *
 * @package Fresh
 */

defined( 'ABSPATH' ) || exit;

/**
 * Teks polos maks. 160 karakter.
 *
 * @param string $text Teks.
 * @return string
 */
function fresh_plain( $text ) {
	$text = trim( preg_replace( '/\s+/', ' ', html_entity_decode( wp_strip_all_tags( (string) $text ), ENT_QUOTES, 'UTF-8' ) ) );
	return mb_strlen( $text ) > 160 ? mb_substr( $text, 0, 157 ) . '…' : $text;
}

/**
 * Deskripsi halaman saat ini.
 *
 * @return string
 */
function fresh_meta_description() {
	if ( is_front_page() || is_post_type_archive( 'pelatihan' ) ) {
		return __( 'Program pelatihan & sertifikasi K3 FRESH Consultant: Ahli K3 Umum, TKBT, P3K, operator, dan sistem manajemen. Kelas online, tatap muka, dan in-house.', 'fresh' );
	}
	if ( is_singular() ) {
		$id   = get_queried_object_id();
		$desc = fresh_plain( has_excerpt( $id ) ? get_the_excerpt( $id ) : get_post_field( 'post_content', $id ) );
		if ( '' === $desc && is_page( 'pendaftaran-pelatihan' ) ) {
			$desc = __( 'Daftarkan perusahaan atau tim Anda ke program pelatihan K3 FRESH Consultant dalam 3 langkah singkat.', 'fresh' );
		}
		if ( '' !== $desc ) {
			return $desc;
		}
	}
	if ( is_home() ) {
		return __( 'Artikel K3 dari FRESH Consultant: tips praktis, pembaruan regulasi, dan panduan sertifikasi.', 'fresh' );
	}
	if ( is_category() || is_tax() ) {
		return fresh_plain( term_description() ? term_description() : single_term_title( '', false ) );
	}
	$desc = fresh_plain( get_bloginfo( 'description' ) );
	return '' !== $desc ? $desc : __( 'FRESH Consultant — lembaga pelatihan dan sertifikasi K3 di Yogyakarta.', 'fresh' );
}

add_action( 'wp_head', 'fresh_seo_head', 2 );
/**
 * Cetak meta description & Open Graph.
 */
function fresh_seo_head() {
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) ) {
		return;
	}
	$desc  = fresh_meta_description();
	$image = is_singular() && has_post_thumbnail() ? get_the_post_thumbnail_url( null, 'large' ) : fresh_img( 'hero-pelatihan.jpg' );
	$url   = is_singular() ? get_permalink() : home_url( add_query_arg( array() ) );
	printf( "<meta name=\"description\" content=\"%s\">\n", esc_attr( $desc ) );
	printf( "<meta property=\"og:type\" content=\"%s\">\n", is_singular( 'post' ) ? 'article' : 'website' );
	printf( "<meta property=\"og:title\" content=\"%s\">\n", esc_attr( wp_get_document_title() ) );
	printf( "<meta property=\"og:description\" content=\"%s\">\n", esc_attr( $desc ) );
	printf( "<meta property=\"og:url\" content=\"%s\">\n", esc_url( $url ) );
	printf( "<meta property=\"og:image\" content=\"%s\">\n", esc_url( $image ) );
	printf( "<meta property=\"og:site_name\" content=\"%s\">\n", esc_attr( get_bloginfo( 'name' ) ) );
	echo "<meta name=\"twitter:card\" content=\"summary_large_image\">\n";
}

add_action( 'wp_head', 'fresh_course_schema', 20 );
/**
 * JSON-LD Course + CourseInstance untuk detail pelatihan (bisa tampil di Google).
 */
function fresh_course_schema() {
	if ( ! is_singular( 'pelatihan' ) || defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) ) {
		return;
	}
	$id     = get_queried_object_id();
	$p      = fresh_pelatihan( $id );
	$course = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'Course',
		'name'        => html_entity_decode( get_the_title( $id ), ENT_QUOTES, 'UTF-8' ),
		'description' => fresh_meta_description(),
		'url'         => get_permalink( $id ),
		'provider'    => array(
			'@type' => 'Organization',
			'name'  => fresh_opt( 'fresh_company' ),
			'url'   => home_url( '/' ),
		),
	);
	if ( $p['mulai'] ) {
		$course['hasCourseInstance'] = array(
			'@type'      => 'CourseInstance',
			'courseMode' => 'Online' === $p['metode'] ? 'Online' : 'Onsite',
			'startDate'  => $p['mulai'],
			'endDate'    => $p['selesai'] ? $p['selesai'] : $p['mulai'],
			'location'   => $p['lokasi'],
		);
	}
	echo '<script type="application/ld+json">' . wp_json_encode( $course, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . "</script>\n";
}
