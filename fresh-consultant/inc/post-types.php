<?php
/**
 * Custom post type & taksonomi.
 *
 * - pelatihan        : program pelatihan (publik, arsip /pelatihan/)
 * - fr_pendaftaran   : data pendaftaran masuk (privat, hanya admin)
 * - kategori_pelatihan, metode, sertifikasi, lokasi : filter di halaman Program Pelatihan
 *
 * @package Fresh
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'fresh_register_types' );
/**
 * Mendaftarkan CPT dan taksonomi.
 */
function fresh_register_types() {
	register_post_type(
		'pelatihan',
		array(
			'labels'        => array(
				'name'          => __( 'Pelatihan', 'fresh' ),
				'singular_name' => __( 'Pelatihan', 'fresh' ),
				'add_new_item'  => __( 'Tambah Pelatihan', 'fresh' ),
				'edit_item'     => __( 'Ubah Pelatihan', 'fresh' ),
				'all_items'     => __( 'Semua Pelatihan', 'fresh' ),
				'search_items'  => __( 'Cari Pelatihan', 'fresh' ),
				'not_found'     => __( 'Belum ada pelatihan.', 'fresh' ),
			),
			'public'        => true,
			'has_archive'   => 'pelatihan',
			'rewrite'       => array( 'slug' => 'pelatihan', 'with_front' => false ),
			'menu_icon'     => 'dashicons-welcome-learn-more',
			'menu_position' => 5,
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
			'show_in_rest'  => true,
		)
	);

	register_post_type(
		'fr_pendaftaran',
		array(
			'labels'          => array(
				'name'          => __( 'Pendaftaran Masuk', 'fresh' ),
				'singular_name' => __( 'Pendaftaran', 'fresh' ),
				'edit_item'     => __( 'Detail Pendaftaran', 'fresh' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_rest'    => false,
			'menu_icon'       => 'dashicons-clipboard',
			'menu_position'   => 6,
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);

	$taxes = array(
		'kategori_pelatihan' => array( __( 'Kategori', 'fresh' ), 'kategori', true ),
		'metode'             => array( __( 'Metode', 'fresh' ), 'metode', true ),
		'sertifikasi'        => array( __( 'Sertifikasi', 'fresh' ), 'sertifikasi', true ),
		'lokasi'             => array( __( 'Lokasi', 'fresh' ), 'lokasi', true ),
	);
	foreach ( $taxes as $tax => $t ) {
		register_taxonomy(
			$tax,
			array( 'pelatihan' ),
			array(
				'labels'            => array(
					'name'          => $t[0],
					'singular_name' => $t[0],
					/* translators: %s: nama taksonomi. */
					'add_new_item'  => sprintf( __( 'Tambah %s', 'fresh' ), $t[0] ),
				),
				'hierarchical'      => $t[2],
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => array( 'slug' => 'pelatihan-' . $t[1], 'with_front' => false ),
			)
		);
	}
}

add_action( 'after_switch_theme', 'fresh_flush_rewrite' );
/**
 * Perbarui permalink saat tema diaktifkan.
 */
function fresh_flush_rewrite() {
	fresh_register_types();
	flush_rewrite_rules();
}

/**
 * Nama term pertama sebuah taksonomi pada pelatihan.
 *
 * @param int    $post_id  ID pelatihan.
 * @param string $taxonomy Taksonomi.
 * @return string
 */
function fresh_term_name( $post_id, $taxonomy ) {
	$terms = get_the_terms( $post_id, $taxonomy );
	return ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
}
