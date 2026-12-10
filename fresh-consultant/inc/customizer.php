<?php
/**
 * Info perusahaan yang bisa diubah di Tampilan > Sesuaikan.
 *
 * @package Fresh
 */

defined( 'ABSPATH' ) || exit;

/**
 * Nilai bawaan (sesuai desain).
 *
 * @return array<string,string>
 */
function fresh_defaults() {
	return array(
		'fresh_company'   => 'PT FRESH GALANG MANDIRI',
		'fresh_address'   => 'No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162',
		'fresh_phone'     => '(0274) 422-1986',
		'fresh_email'     => 'fresh_consultant@yahoo.com',
		'fresh_whatsapp'  => '',
		'fresh_linkedin'  => '#',
		'fresh_instagram' => '#',
		'fresh_facebook'  => '#',
		'fresh_youtube'   => '#',
		'fresh_tiktok'    => '#',
	);
}

/**
 * Ambil satu pengaturan dengan nilai bawaan.
 *
 * @param string $key Kunci.
 * @return string
 */
function fresh_opt( $key ) {
	$d = fresh_defaults();
	return (string) get_theme_mod( $key, $d[ $key ] ?? '' );
}

add_action( 'customize_register', 'fresh_customize_register' );
/**
 * Panel Customizer "Info Perusahaan".
 *
 * @param WP_Customize_Manager $wp_customize Objek Customizer.
 */
function fresh_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'fresh_company',
		array(
			'title'    => __( 'Info Perusahaan (Footer)', 'fresh' ),
			'priority' => 30,
		)
	);
	$fields = array(
		'fresh_company'   => array( __( 'Nama perusahaan', 'fresh' ), 'text', 'sanitize_text_field' ),
		'fresh_address'   => array( __( 'Alamat', 'fresh' ), 'textarea', 'sanitize_textarea_field' ),
		'fresh_phone'     => array( __( 'Telepon', 'fresh' ), 'text', 'sanitize_text_field' ),
		'fresh_email'     => array( __( 'Email', 'fresh' ), 'email', 'sanitize_email' ),
		'fresh_linkedin'  => array( 'LinkedIn URL', 'url', 'esc_url_raw' ),
		'fresh_instagram' => array( 'Instagram URL', 'url', 'esc_url_raw' ),
		'fresh_facebook'  => array( 'Facebook URL', 'url', 'esc_url_raw' ),
		'fresh_youtube'   => array( 'YouTube URL', 'url', 'esc_url_raw' ),
		'fresh_tiktok'    => array( 'TikTok URL', 'url', 'esc_url_raw' ),
	);
	$d = fresh_defaults();
	foreach ( $fields as $id => $f ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $d[ $id ],
				'sanitize_callback' => $f[2],
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $f[0],
				'section' => 'fresh_company',
				'type'    => $f[1],
			)
		);
	}
}
