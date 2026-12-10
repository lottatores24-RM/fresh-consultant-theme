<?php
/**
 * Tampilan admin yang lebih mudah dipahami:
 * - Editor pelatihan klasik + form "Detail Pelatihan" bertab dengan baris tambah/hapus
 * - Kategori, Metode, Sertifikasi, Lokasi sebagai pilihan tunggal (radio)
 * - Daftar pelatihan dengan foto, kolom info, filter, dan urutan tanggal
 * - Widget ringkasan di Dasbor, halaman login & warna bermerek FRESH
 *
 * Data tetap disimpan di meta yang sama (lihat inc/meta.php), jadi tema depan
 * tidak berubah. Tanpa JavaScript, kotak teks asli tetap bisa diisi.
 *
 * @package Fresh
 */

defined( 'ABSPATH' ) || exit;

/* ---------- Editor klasik untuk pelatihan (lebih sederhana untuk admin) ---------- */
add_filter( 'use_block_editor_for_post_type', fn( $use, $type ) => 'pelatihan' === $type ? false : $use, 10, 2 );

add_filter(
	'enter_title_here',
	fn( $text, $post ) => 'pelatihan' === $post->post_type ? __( 'Tulis judul pelatihan, mis. Pelatihan Ahli K3 Umum', 'fresh' ) : $text,
	10,
	2
);

add_action(
	'edit_form_after_title',
	function ( $post ) {
		if ( 'pelatihan' === $post->post_type ) {
			echo '<h2 class="fr-editor-label">' . esc_html__( 'Tentang Pelatihan', 'fresh' ) . ' <span>' . esc_html__( '— paragraf deskripsi yang tampil di bagian "Overview" halaman detail', 'fresh' ) . '</span></h2>';
		}
	}
);

add_action( 'admin_enqueue_scripts', 'fresh_admin_assets' );
/**
 * Muat CSS/JS admin.
 *
 * @param string $hook Halaman admin.
 */
function fresh_admin_assets( $hook ) {
	$css = FRESH_DIR . '/assets/admin/admin.css';
	$js  = FRESH_DIR . '/assets/admin/admin.js';
	wp_enqueue_style( 'fresh-admin', FRESH_URI . '/assets/admin/admin.css', array(), (string) filemtime( $css ) );
	$screen = get_current_screen();
	if ( $screen && 'pelatihan' === $screen->post_type && in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		wp_enqueue_script( 'fresh-admin', FRESH_URI . '/assets/admin/admin.js', array( 'jquery-ui-sortable' ), (string) filemtime( $js ), true );
	}
}

/* ---------- Meta box "Detail Pelatihan" bertab ---------- */
add_action(
	'add_meta_boxes_pelatihan',
	function () {
		add_meta_box( 'fresh_detail', __( 'Detail Pelatihan', 'fresh' ), 'fresh_admin_detail_box', 'pelatihan', 'normal', 'high' );
		remove_meta_box( 'postexcerpt', 'pelatihan', 'normal' );
		add_meta_box( 'postexcerpt', __( 'Ringkasan singkat (opsional)', 'fresh' ), 'post_excerpt_meta_box', 'pelatihan', 'normal', 'low' );
	}
);

/**
 * Isi meta box bertab.
 *
 * @param WP_Post $post Pelatihan.
 */
function fresh_admin_detail_box( $post ) {
	wp_nonce_field( 'fresh_save_pelatihan', 'fresh_nonce' );
	$v = fn( $key ) => (string) get_post_meta( $post->ID, $key, true );

	$tabs = array(
		'info'      => array( __( 'Jadwal & Info', 'fresh' ), 'calendar-alt' ),
		'modul'     => array( __( 'Kurikulum', 'fresh' ), 'welcome-learn-more' ),
		'syarat'    => array( __( 'Persyaratan', 'fresh' ), 'id' ),
		'fasilitas' => array( __( 'Fasilitas', 'fresh' ), 'awards' ),
		'metode'    => array( __( 'Training Method', 'fresh' ), 'groups' ),
		'jadwal'    => array( __( 'Jadwal Lain', 'fresh' ), 'list-view' ),
	);
	echo '<div class="fr-box" data-fr-box><nav class="fr-tabs" role="tablist">';
	$first = true;
	foreach ( $tabs as $id => $t ) {
		printf(
			'<button type="button" class="fr-tab%1$s" role="tab" aria-selected="%2$s" aria-controls="fr-panel-%3$s" data-fr-tab="%3$s"><span class="dashicons dashicons-%4$s" aria-hidden="true"></span>%5$s<span class="fr-count" data-fr-count="%3$s"></span></button>',
			$first ? ' is-active' : '',
			$first ? 'true' : 'false',
			esc_attr( $id ),
			esc_attr( $t[1] ),
			esc_html( $t[0] )
		);
		$first = false;
	}
	echo '</nav>';

	// Tab 1: jadwal & info.
	?>
	<section class="fr-panel is-active" id="fr-panel-info" role="tabpanel">
		<p class="fr-help"><?php esc_html_e( 'Tanggal & lokasi utama. Tampil di kartu pelatihan dan di bar info halaman detail.', 'fresh' ); ?></p>
		<div class="fr-grid">
			<p><label for="fr_mulai"><?php esc_html_e( 'Tanggal mulai', 'fresh' ); ?> <span class="req">*</span></label><input type="date" id="fr_mulai" name="_fr_mulai" value="<?php echo esc_attr( $v( '_fr_mulai' ) ); ?>"></p>
			<p><label for="fr_selesai"><?php esc_html_e( 'Tanggal selesai', 'fresh' ); ?></label><input type="date" id="fr_selesai" name="_fr_selesai" value="<?php echo esc_attr( $v( '_fr_selesai' ) ); ?>"><small><?php esc_html_e( 'Kosongkan bila pelatihan 1 hari.', 'fresh' ); ?></small></p>
			<p class="wide"><label for="fr_tempat"><?php esc_html_e( 'Tempat (opsional)', 'fresh' ); ?></label><input type="text" id="fr_tempat" name="_fr_tempat" value="<?php echo esc_attr( $v( '_fr_tempat' ) ); ?>" placeholder="<?php esc_attr_e( 'Contoh: Hotel Tentrem, Ruang Kencana', 'fresh' ); ?>"></p>
			<p class="wide"><label for="fr_sertifikat"><?php esc_html_e( 'Catatan sertifikat', 'fresh' ); ?></label><input type="text" id="fr_sertifikat" name="_fr_sertifikat" value="<?php echo esc_attr( $v( '_fr_sertifikat' ) ); ?>" placeholder="<?php esc_attr_e( 'Contoh: Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)', 'fresh' ); ?>"><small><?php esc_html_e( 'Tampil di kotak biru bertanda centang di bawah judul. Kosongkan untuk pelatihan non sertifikasi.', 'fresh' ); ?></small></p>
		</div>
	</section>
	<?php
	// Tab 2–6: daftar dinamis (repeater). Kotak teks asli tetap ada sebagai cadangan tanpa JS.
	$lists = array(
		'modul'     => array( '_fr_modul', __( 'Modul dikelompokkan: Kelompok Dasar, Kelompok Inti, Kelompok Penunjang. Isi jumlah JP (jam pelajaran) bila ada. Seret ⋮⋮ untuk mengubah urutan.', 'fresh' ), __( 'Tambah modul', 'fresh' ), 'modul' ),
		'syarat'    => array( '_fr_syarat', __( 'Syarat yang harus dipenuhi peserta. Satu syarat per baris.', 'fresh' ), __( 'Tambah persyaratan', 'fresh' ), 'list' ),
		'fasilitas' => array( '_fr_fasilitas', __( 'Fasilitas yang diterima peserta, mis. Training Kit, Sertifikat, Makan Siang.', 'fresh' ), __( 'Tambah fasilitas', 'fresh' ), 'list' ),
		'metode'    => array( '_fr_metode', __( 'Metode pembelajaran, mis. Pre Test, Presentation, Case Study.', 'fresh' ), __( 'Tambah metode', 'fresh' ), 'list' ),
		'jadwal'    => array( '_fr_jadwal', __( 'Jadwal pelaksanaan lain untuk pelatihan yang sama (tampil di tabel "Jadwal Pelatihan Tersedia"). Jadwal utama dari tab Jadwal & Info otomatis ikut ditampilkan.', 'fresh' ), __( 'Tambah jadwal', 'fresh' ), 'jadwal' ),
	);
	foreach ( $lists as $id => $l ) {
		printf(
			'<section class="fr-panel" id="fr-panel-%1$s" role="tabpanel" hidden><p class="fr-help">%2$s</p><div class="fr-rows" data-fr-rows="%3$s" data-type="%5$s"></div><button type="button" class="button fr-add" data-fr-add="%3$s"><span class="dashicons dashicons-plus-alt2" aria-hidden="true"></span>%4$s</button><textarea class="fr-source large-text" name="%3$s" rows="6">%6$s</textarea></section>',
			esc_attr( $id ),
			esc_html( $l[1] ),
			esc_attr( $l[0] ),
			esc_html( $l[2] ),
			esc_attr( $l[3] ),
			esc_textarea( $v( $l[0] ) )
		);
	}
	echo '</div>';
}

/* ---------- Taksonomi sebagai pilihan tunggal (radio) ---------- */
add_filter( 'register_taxonomy_args', 'fresh_radio_taxonomies', 10, 2 );
/**
 * Ganti kotak checklist taksonomi dengan radio + tombol tambah cepat.
 *
 * @param array  $args     Argumen taksonomi.
 * @param string $taxonomy Taksonomi.
 * @return array
 */
function fresh_radio_taxonomies( $args, $taxonomy ) {
	if ( in_array( $taxonomy, array( 'kategori_pelatihan', 'metode', 'sertifikasi', 'lokasi' ), true ) ) {
		$args['meta_box_cb'] = 'fresh_radio_box';
	}
	return $args;
}

/**
 * Meta box radio untuk satu taksonomi.
 *
 * @param WP_Post $post Post.
 * @param array   $box  Info box.
 */
function fresh_radio_box( $post, $box ) {
	$tax   = $box['args']['taxonomy'];
	$terms = get_terms(
		array(
			'taxonomy'   => $tax,
			'hide_empty' => false,
		)
	);
	$cur   = wp_get_object_terms( $post->ID, $tax, array( 'fields' => 'ids' ) );
	$cur   = $cur ? (int) $cur[0] : 0;
	$name  = 'tax_input[' . $tax . '][]';
	echo '<div class="fr-radio-list">';
	printf( '<input type="hidden" name="%s" value="0">', esc_attr( $name ) );
	foreach ( (array) $terms as $t ) {
		printf(
			'<label class="fr-radio"><input type="radio" name="%1$s" value="%2$d" %3$s><span>%4$s</span></label>',
			esc_attr( $name ),
			(int) $t->term_id,
			checked( $cur, $t->term_id, false ),
			esc_html( $t->name )
		);
	}
	echo '</div>';
	printf(
		'<p class="fr-radio-manage"><a href="%s">%s</a></p>',
		esc_url( admin_url( 'edit-tags.php?taxonomy=' . $tax . '&post_type=pelatihan' ) ),
		esc_html__( 'Kelola pilihan', 'fresh' ) . ' &rarr;'
	);
}

/* ---------- Daftar pelatihan: kolom, filter, urutan ---------- */
add_filter(
	'manage_pelatihan_posts_columns',
	function () {
		return array(
			'cb'          => '<input type="checkbox">',
			'fr_thumb'    => '<span class="screen-reader-text">' . esc_html__( 'Foto', 'fresh' ) . '</span>',
			'title'       => __( 'Pelatihan', 'fresh' ),
			'fr_tanggal'  => __( 'Jadwal', 'fresh' ),
			'fr_metode'   => __( 'Metode', 'fresh' ),
			'fr_sert'     => __( 'Sertifikasi', 'fresh' ),
			'fr_lokasi'   => __( 'Lokasi', 'fresh' ),
			'fr_kategori' => __( 'Kategori', 'fresh' ),
		);
	},
	20
);

add_action(
	'manage_pelatihan_posts_custom_column',
	function ( $col, $post_id ) {
		$p = fresh_pelatihan( $post_id );
		switch ( $col ) {
			case 'fr_thumb':
				echo get_the_post_thumbnail( $post_id, array( 56, 56 ), array( 'class' => 'fr-thumb' ) ) ?: '<span class="fr-thumb fr-thumb--empty dashicons dashicons-format-image"></span>'; // phpcs:ignore WordPress.Security.EscapeOutput
				break;
			case 'fr_tanggal':
				if ( $p['tanggal'] ) {
					$soon = $p['mulai'] && strtotime( $p['mulai'] ) >= strtotime( 'today' );
					printf( '<span class="fr-date%s">%s</span>', $soon ? '' : ' is-past', esc_html( $p['tanggal'] ) );
				} else {
					echo '<span class="fr-muted">' . esc_html__( 'Belum diisi', 'fresh' ) . '</span>';
				}
				break;
			case 'fr_metode':
				echo $p['metode'] ? '<span class="fr-pill' . ( 'Online' === $p['metode'] ? ' is-blue' : '' ) . '">' . esc_html( $p['metode'] ) . '</span>' : '—'; // phpcs:ignore WordPress.Security.EscapeOutput
				break;
			case 'fr_sert':
				echo $p['sertifikasi'] ? '<span class="fr-pill' . ( 'Sertifikasi' === $p['sertifikasi'] ? ' is-green' : '' ) . '">' . esc_html( $p['sertifikasi'] ) . '</span>' : '—'; // phpcs:ignore WordPress.Security.EscapeOutput
				break;
			case 'fr_lokasi':
				echo esc_html( $p['lokasi'] ? $p['lokasi'] : '—' );
				break;
			case 'fr_kategori':
				echo esc_html( $p['kategori'] ? $p['kategori'] : '—' );
				break;
		}
	},
	20,
	2
);

add_filter( 'manage_edit-pelatihan_sortable_columns', fn( $c ) => $c + array( 'fr_tanggal' => 'fr_tanggal' ) );

add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( is_admin() && $q->is_main_query() && 'fr_tanggal' === $q->get( 'orderby' ) ) {
			$q->set( 'meta_key', '_fr_mulai' ); // phpcs:ignore WordPress.DB.SlowDBQuery
			$q->set( 'orderby', 'meta_value' );
		}
	}
);

add_action(
	'restrict_manage_posts',
	function ( $post_type ) {
		if ( 'pelatihan' !== $post_type ) {
			return;
		}
		foreach ( array( 'kategori_pelatihan', 'metode', 'sertifikasi', 'lokasi' ) as $tax ) {
			$obj = get_taxonomy( $tax );
			wp_dropdown_categories(
				array(
					/* translators: %s: nama taksonomi. */
					'show_option_none'  => sprintf( __( 'Semua %s', 'fresh' ), strtolower( $obj->labels->name ) ),
					'option_none_value' => '',
					'taxonomy'        => $tax,
					'name'            => $tax,
					'value_field'     => 'slug',
					'selected'        => isset( $_GET[ $tax ] ) ? sanitize_title( wp_unslash( $_GET[ $tax ] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification
					'hide_empty'      => false,
					'hierarchical'    => true,
				)
			);
		}
	}
);

/* ---------- Dasbor: ringkasan & aksi cepat ---------- */
add_action( 'wp_dashboard_setup', 'fresh_dashboard_widget' );
/**
 * Widget ringkasan FRESH di posisi teratas dasbor.
 */
function fresh_dashboard_widget() {
	wp_add_dashboard_widget( 'fresh_overview', __( 'Ringkasan FRESH Consultant', 'fresh' ), 'fresh_dashboard_render' );
	remove_meta_box( 'dashboard_primary', 'dashboard', 'side' );   // Berita WordPress.
	remove_meta_box( 'dashboard_quick_press', 'dashboard', 'side' );
	global $wp_meta_boxes;
	$w = $wp_meta_boxes['dashboard']['normal']['core']['fresh_overview'] ?? null;
	if ( $w ) {
		unset( $wp_meta_boxes['dashboard']['normal']['core']['fresh_overview'] );
		$wp_meta_boxes['dashboard']['normal']['high']['fresh_overview'] = $w; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
	}
}

/**
 * Isi widget dasbor.
 */
function fresh_dashboard_render() {
	$count   = wp_count_posts( 'pelatihan' );
	$reg     = wp_count_posts( 'fr_pendaftaran' );
	$sert    = get_term_by( 'slug', 'sertifikasi', 'sertifikasi' );
	$upcoming = get_posts(
		array(
			'post_type'      => 'pelatihan',
			'posts_per_page' => 5,
			'meta_key'       => '_fr_mulai', // phpcs:ignore WordPress.DB.SlowDBQuery
			'orderby'        => 'meta_value',
			'order'          => 'ASC',
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'key'     => '_fr_mulai',
					'value'   => wp_date( 'Y-m-d' ),
					'compare' => '>=',
				),
			),
		)
	);
	?>
	<div class="fr-dash">
		<div class="fr-stats">
			<a class="fr-stat" href="<?php echo esc_url( admin_url( 'edit.php?post_type=pelatihan' ) ); ?>"><strong><?php echo esc_html( number_format_i18n( (int) $count->publish ) ); ?></strong><span><?php esc_html_e( 'Pelatihan aktif', 'fresh' ); ?></span></a>
			<a class="fr-stat" href="<?php echo esc_url( admin_url( 'edit.php?post_type=pelatihan&sertifikasi=sertifikasi' ) ); ?>"><strong><?php echo esc_html( number_format_i18n( $sert ? (int) $sert->count : 0 ) ); ?></strong><span><?php esc_html_e( 'Bersertifikasi', 'fresh' ); ?></span></a>
			<a class="fr-stat" href="<?php echo esc_url( admin_url( 'edit.php?post_type=fr_pendaftaran' ) ); ?>"><strong><?php echo esc_html( number_format_i18n( (int) ( $reg->private ?? 0 ) ) ); ?></strong><span><?php esc_html_e( 'Pendaftaran masuk', 'fresh' ); ?></span></a>
		</div>
		<div class="fr-actions">
			<a class="button button-primary" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=pelatihan' ) ); ?>"><span class="dashicons dashicons-plus-alt2"></span><?php esc_html_e( 'Tambah Pelatihan', 'fresh' ); ?></a>
			<a class="button" href="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ); ?>" target="_blank" rel="noopener"><span class="dashicons dashicons-external"></span><?php esc_html_e( 'Lihat halaman Program Pelatihan', 'fresh' ); ?></a>
			<a class="button" href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>"><span class="dashicons dashicons-admin-customizer"></span><?php esc_html_e( 'Ubah info perusahaan', 'fresh' ); ?></a>
		</div>
		<h3><?php esc_html_e( 'Jadwal terdekat', 'fresh' ); ?></h3>
		<?php if ( $upcoming ) : ?>
			<ul class="fr-upcoming">
				<?php foreach ( $upcoming as $u ) : ?>
					<?php $p = fresh_pelatihan( $u->ID ); ?>
					<li><a href="<?php echo esc_url( get_edit_post_link( $u->ID ) ); ?>"><?php echo esc_html( get_the_title( $u ) ); ?></a><span><?php echo esc_html( $p['tanggal'] . ( $p['lokasi'] ? ' · ' . $p['lokasi'] : '' ) ); ?></span></li>
				<?php endforeach; ?>
			</ul>
		<?php else : ?>
			<p class="fr-muted"><?php esc_html_e( 'Belum ada jadwal mendatang.', 'fresh' ); ?></p>
		<?php endif; ?>
	</div>
	<?php
}

// Panel sambutan WordPress diganti widget ringkasan (dihapus setelah admin-filters dimuat).
add_action( 'admin_init', fn() => remove_action( 'welcome_panel', 'wp_welcome_panel' ) );

/* ---------- Menu admin yang lebih ringkas ---------- */
add_action(
	'admin_menu',
	function () {
		remove_menu_page( 'edit-comments.php' ); // Komentar tidak dipakai di situs ini.
		global $menu;
		foreach ( (array) $menu as $i => $item ) {
			if ( 'edit.php' === ( $item[2] ?? '' ) ) {
				$menu[ $i ][0] = __( 'Artikel', 'fresh' ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
			}
		}
	},
	99
);
add_action( 'admin_bar_menu', fn( $bar ) => $bar->remove_node( 'comments' ), 99 );
add_filter( 'admin_footer_text', fn() => esc_html__( 'Tema FRESH Consultant · dibuat oleh Riki Hamdan Sucipto', 'fresh' ) );

/* ---------- Halaman login bermerek ---------- */
add_action(
	'login_enqueue_scripts',
	function () {
		printf(
			'<style>body.login{background:#f8fafc}body.login div#login h1 a{background-image:url(%1$s)!important;background-size:contain!important;background-position:center!important;width:180px!important;height:92px!important}.login form{border:1px solid #e5e7eb;border-radius:14px;box-shadow:0 18px 40px -20px rgba(15,23,42,.25)}.login .button-primary{background:#1d4ea3!important;border-color:#1d4ea3!important;border-radius:999px!important;padding:0 18px!important}.login .button-primary:hover{background:#183f86!important;border-color:#183f86!important}.login #backtoblog a,.login #nav a{color:#1d4ea3}input:focus{border-color:#1d4ea3!important;box-shadow:0 0 0 1px #1d4ea3!important}</style>',
			esc_url( fresh_img( 'logo-fresh.png' ) )
		);
	}
);
add_filter( 'login_headerurl', fn() => home_url( '/' ) );
add_filter( 'login_headertext', fn() => get_bloginfo( 'name' ) );
