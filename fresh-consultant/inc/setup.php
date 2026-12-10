<?php
/**
 * Pengaturan dasar tema dan pemuatan aset.
 *
 * @package Fresh
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', 'fresh_setup' );
/**
 * Mendaftarkan fitur yang didukung tema.
 */
function fresh_setup() {
	load_theme_textdomain( 'fresh', FRESH_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'custom-logo', array( 'height' => 64, 'width' => 128, 'flex-width' => true, 'flex-height' => true ) );
	add_post_type_support( 'page', 'excerpt' );

	register_nav_menus(
		array(
			'primary' => __( 'Menu Utama', 'fresh' ),
			'footer'  => __( 'Menu Footer (Navigasi)', 'fresh' ),
		)
	);

	// Thumbnail kartu (rasio desain ±1:1,1) dan foto hero detail (±1,37:1).
	add_image_size( 'fresh-card', 240, 220, true );
	add_image_size( 'fresh-detail', 984, 720, true );
}

add_action( 'wp_enqueue_scripts', 'fresh_assets' );
/**
 * Memuat font, CSS, dan JS. Tanpa jQuery; skrip dimuat dengan strategi defer.
 */
function fresh_assets() {
	wp_enqueue_style(
		'fresh-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:wght@500;600;700&display=swap',
		array(),
		null // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- versi diatur Google Fonts.
	);
	$css = FRESH_DIR . '/assets/css/main.css';
	$js  = FRESH_DIR . '/assets/js/main.js';
	wp_enqueue_style( 'fresh-main', FRESH_URI . '/assets/css/main.css', array( 'fresh-fonts' ), (string) filemtime( $css ) );
	wp_enqueue_script(
		'fresh-main',
		FRESH_URI . '/assets/js/main.js',
		array(),
		(string) filemtime( $js ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}

add_filter( 'wp_resource_hints', 'fresh_resource_hints', 10, 2 );
/**
 * Preconnect ke Google Fonts supaya font tampil lebih cepat.
 *
 * @param array  $urls          URL hint.
 * @param string $relation_type Jenis hint.
 * @return array
 */
function fresh_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
		$urls[] = 'https://fonts.googleapis.com';
	}
	return $urls;
}

// Emoji bawaan WordPress tidak diperlukan.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
