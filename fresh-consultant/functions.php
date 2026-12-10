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
require FRESH_DIR . '/inc/post-types.php';     // CPT pelatihan & pendaftaran, taksonomi filter.
require FRESH_DIR . '/inc/meta.php';           // Field detail pelatihan.
require FRESH_DIR . '/inc/archive.php';        // Pencarian, filter, pengelompokan, AJAX.
require FRESH_DIR . '/inc/forms.php';          // Form pendaftaran: validasi, keamanan, simpan, notifikasi.
require FRESH_DIR . '/inc/seo.php';            // Meta description, Open Graph, JSON-LD Course.
require FRESH_DIR . '/inc/admin.php';          // Tampilan admin yang mudah dipahami.

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require FRESH_DIR . '/inc/cli-seed.php';   // Perintah `wp fresh seed` untuk konten demo.
}
