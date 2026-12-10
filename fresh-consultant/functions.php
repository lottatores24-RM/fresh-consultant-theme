<?php
/**
 * FRESH Consultant: berkas utama tema.
 *
 * Setiap fitur dipisah per berkas di folder inc/.
 *
 * @package Fresh
 */

defined( 'ABSPATH' ) || exit;

define( 'FRESH_VERSION', '0.1.0' );
define( 'FRESH_DIR', get_template_directory() );
define( 'FRESH_URI', get_template_directory_uri() );

require FRESH_DIR . '/inc/setup.php';          // Theme support, menu, font, aset.
require FRESH_DIR . '/inc/customizer.php';     // Info perusahaan di footer.
require FRESH_DIR . '/inc/template-tags.php';  // Ikon, tanggal, menu cadangan.
