<?php
/**
 * Halaman Program Pelatihan: pencarian, filter, pengelompokan
 * Sertifikasi / Non Sertifikasi, pagination per kelompok, dan AJAX.
 *
 * Parameter URL (semua divalidasi dengan whitelist):
 *   ?cari=k3&kategori=k3-safety&metode=online&sertifikasi=sertifikasi&lokasi=yogyakarta&urut=terdekat
 *   &hal_sertifikasi=2&hal_non-sertifikasi=1
 *
 * @package Fresh
 */

defined( 'ABSPATH' ) || exit;

const FRESH_PER_PAGE = 12;

/**
 * Daftar filter: parameter URL => [taksonomi, label tombol].
 *
 * @return array<string, array{0:string,1:string}>
 */
function fresh_filter_taxes() {
	return array(
		'kategori'    => array( 'kategori_pelatihan', __( 'Kategori', 'fresh' ) ),
		'metode'      => array( 'metode', __( 'Metode', 'fresh' ) ),
		'sertifikasi' => array( 'sertifikasi', __( 'Sertifikasi', 'fresh' ) ),
		'lokasi'      => array( 'lokasi', __( 'Lokasi', 'fresh' ) ),
	);
}

/**
 * Pilihan urutan.
 *
 * @return array<string,string>
 */
function fresh_sort_options() {
	return array(
		'terbaru'  => __( 'Terbaru', 'fresh' ),
		'terdekat' => __( 'Jadwal terdekat', 'fresh' ),
		'az'       => __( 'Judul A–Z', 'fresh' ),
	);
}

/**
 * Bersihkan & validasi parameter filter dari array sumber ($_GET).
 *
 * @param array $src Sumber.
 * @return array<string,mixed>
 */
function fresh_parse_filters( array $src ) {
	$f = array(
		'cari' => isset( $src['cari'] ) ? mb_substr( sanitize_text_field( wp_unslash( $src['cari'] ) ), 0, 80 ) : '',
		'urut' => 'terbaru',
		'hal'  => array(),
	);
	foreach ( fresh_filter_taxes() as $param => $t ) {
		$slug        = isset( $src[ $param ] ) ? sanitize_title( wp_unslash( $src[ $param ] ) ) : '';
		$f[ $param ] = ( $slug && term_exists( $slug, $t[0] ) ) ? $slug : '';
	}
	$urut = isset( $src['urut'] ) ? sanitize_key( $src['urut'] ) : '';
	if ( isset( fresh_sort_options()[ $urut ] ) ) {
		$f['urut'] = $urut;
	}
	foreach ( fresh_groups( $f ) as $g ) {
		$key            = 'hal_' . $g->slug;
		$f['hal'][ $g->slug ] = isset( $src[ $key ] ) ? max( 1, absint( $src[ $key ] ) ) : 1;
	}
	return $f;
}

/**
 * Kelompok yang ditampilkan (term sertifikasi). Bila filter sertifikasi dipilih,
 * hanya kelompok itu yang tampil.
 *
 * @param array $f Filter.
 * @return WP_Term[]
 */
function fresh_groups( array $f ) {
	$terms = get_terms(
		array(
			'taxonomy'   => 'sertifikasi',
			'hide_empty' => false,
			'orderby'    => 'term_id',
		)
	);
	if ( is_wp_error( $terms ) ) {
		return array();
	}
	if ( ! empty( $f['sertifikasi'] ) ) {
		$terms = array_values( array_filter( $terms, fn( $t ) => $t->slug === $f['sertifikasi'] ) );
	}
	return $terms;
}

/**
 * Query satu kelompok.
 *
 * @param array   $f     Filter.
 * @param WP_Term $group Term sertifikasi.
 * @return WP_Query
 */
function fresh_group_query( array $f, WP_Term $group ) {
	$tax = array(
		'relation' => 'AND',
		array(
			'taxonomy' => 'sertifikasi',
			'field'    => 'term_id',
			'terms'    => $group->term_id,
		),
	);
	foreach ( fresh_filter_taxes() as $param => $t ) {
		if ( 'sertifikasi' !== $param && ! empty( $f[ $param ] ) ) {
			$tax[] = array(
				'taxonomy' => $t[0],
				'field'    => 'slug',
				'terms'    => $f[ $param ],
			);
		}
	}
	$args = array(
		'post_type'      => 'pelatihan',
		'post_status'    => 'publish',
		'posts_per_page' => FRESH_PER_PAGE,
		'paged'          => $f['hal'][ $group->slug ] ?? 1,
		'tax_query'      => $tax, // phpcs:ignore WordPress.DB.SlowDBQuery
		's'              => $f['cari'],
	);
	if ( 'terdekat' === $f['urut'] ) {
		$args['meta_key'] = '_fr_mulai'; // phpcs:ignore WordPress.DB.SlowDBQuery
		$args['orderby']  = array(
			'meta_value' => 'ASC',
			'title'      => 'ASC',
		);
	} elseif ( 'az' === $f['urut'] ) {
		$args['orderby'] = 'title';
		$args['order']   = 'ASC';
	}
	return new WP_Query( $args );
}

/**
 * URL halaman arsip dengan filter saat ini (+ perubahan).
 *
 * @param array $f       Filter.
 * @param array $changes Perubahan parameter.
 * @return string
 */
function fresh_filter_url( array $f, array $changes = array() ) {
	$q = array();
	if ( $f['cari'] ) {
		$q['cari'] = $f['cari'];
	}
	foreach ( array_keys( fresh_filter_taxes() ) as $p ) {
		if ( ! empty( $f[ $p ] ) ) {
			$q[ $p ] = $f[ $p ];
		}
	}
	if ( 'terbaru' !== $f['urut'] ) {
		$q['urut'] = $f['urut'];
	}
	foreach ( $f['hal'] as $slug => $n ) {
		if ( $n > 1 ) {
			$q[ 'hal_' . $slug ] = $n;
		}
	}
	foreach ( $changes as $k => $v ) {
		if ( null === $v || '' === $v ) {
			unset( $q[ $k ] );
		} else {
			$q[ $k ] = $v;
		}
	}
	$base = get_post_type_archive_link( 'pelatihan' );
	return $q ? add_query_arg( array_map( 'rawurlencode', $q ), $base ) : $base;
}

/**
 * Pagination bulat (‹ 1 2 3 ›) per kelompok.
 *
 * @param array   $f     Filter.
 * @param WP_Term $group Kelompok.
 * @param int     $pages Total halaman.
 */
function fresh_pagination( array $f, WP_Term $group, $pages ) {
	if ( $pages < 2 ) {
		return;
	}
	$cur = $f['hal'][ $group->slug ] ?? 1;
	$key = 'hal_' . $group->slug;
	echo '<nav class="pager" aria-label="' . esc_attr( sprintf( /* translators: %s: nama kelompok */ __( 'Halaman %s', 'fresh' ), $group->name ) ) . '"><ul>';
	if ( $cur > 1 ) {
		printf( '<li><a class="pager-arrow" href="%s" data-page-link aria-label="%s">%s</a></li>', esc_url( fresh_filter_url( $f, array( $key => $cur - 1 > 1 ? $cur - 1 : null ) ) ), esc_attr__( 'Sebelumnya', 'fresh' ), fresh_icon( 'chev-l', 18 ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	} else {
		printf( '<li><span class="pager-arrow is-disabled" aria-hidden="true">%s</span></li>', fresh_icon( 'chev-l', 18 ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
	for ( $i = 1; $i <= $pages; $i++ ) {
		if ( $i === $cur ) {
			printf( '<li><span class="is-current" aria-current="page">%d</span></li>', (int) $i );
		} else {
			printf( '<li><a href="%s" data-page-link>%d</a></li>', esc_url( fresh_filter_url( $f, array( $key => $i > 1 ? $i : null ) ) ), (int) $i );
		}
	}
	if ( $cur < $pages ) {
		printf( '<li><a class="pager-arrow" href="%s" data-page-link aria-label="%s">%s</a></li>', esc_url( fresh_filter_url( $f, array( $key => $cur + 1 ) ) ), esc_attr__( 'Berikutnya', 'fresh' ), fresh_icon( 'chev-r', 18 ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	} else {
		printf( '<li><span class="pager-arrow is-disabled" aria-hidden="true">%s</span></li>', fresh_icon( 'chev-r', 18 ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</ul></nav>';
}

/**
 * Render semua kelompok hasil (dipakai saat muat halaman & AJAX).
 *
 * @param array $f Filter.
 * @return array{html:string,total:int}
 */
function fresh_render_results( array $f ) {
	$total = 0;
	ob_start();
	foreach ( fresh_groups( $f ) as $i => $group ) {
		$q      = fresh_group_query( $f, $group );
		$total += (int) $q->found_posts;
		$alt    = 1 === $i % 2;
		?>
		<section class="pel-group<?php echo $alt ? ' pel-group--alt' : ''; ?>" id="grup-<?php echo esc_attr( $group->slug ); ?>" data-group="<?php echo esc_attr( $group->slug ); ?>">
			<div class="container">
				<h2 class="pel-group-title"><?php echo esc_html( $group->name ); ?></h2>
				<?php if ( $q->have_posts() ) : ?>
					<div class="card-grid">
						<?php
						while ( $q->have_posts() ) :
							$q->the_post();
							get_template_part( 'template-parts/card-pelatihan' );
						endwhile;
						wp_reset_postdata();
						?>
					</div>
					<?php fresh_pagination( $f, $group, (int) $q->max_num_pages ); ?>
				<?php else : ?>
					<div class="empty-state">
						<?php echo fresh_icon( 'search', 28 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<p><strong><?php esc_html_e( 'Belum ada pelatihan yang cocok.', 'fresh' ); ?></strong><br><?php esc_html_e( 'Coba ubah kata kunci atau filter.', 'fresh' ); ?></p>
					</div>
				<?php endif; ?>
			</div>
			<?php if ( $alt ) : ?>
				<svg class="pel-group-deco" viewBox="0 0 400 260" aria-hidden="true" focusable="false"><circle cx="330" cy="250" r="150" fill="none" stroke="currentColor" stroke-width="22"/><circle cx="420" cy="150" r="150" fill="none" stroke="currentColor" stroke-width="22"/></svg>
			<?php endif; ?>
		</section>
		<?php
	}
	return array(
		'html'  => (string) ob_get_clean(),
		'total' => $total,
	);
}

add_action( 'wp_ajax_fresh_filter', 'fresh_ajax_filter' );
add_action( 'wp_ajax_nopriv_fresh_filter', 'fresh_ajax_filter' );
/**
 * AJAX: kembalikan HTML hasil filter (hanya baca, tanpa efek samping).
 */
function fresh_ajax_filter() {
	$f   = fresh_parse_filters( $_GET ); // phpcs:ignore WordPress.Security.NonceVerification -- hanya membaca data publik.
	$res = fresh_render_results( $f );
	wp_send_json_success(
		array(
			'html'  => $res['html'],
			'total' => $res['total'],
			'url'   => fresh_filter_url( $f ),
		)
	);
}

add_action( 'pre_get_posts', 'fresh_light_main_query' );
/**
 * Query utama arsip tidak dipakai (hasil dibangun per kelompok), jadi dibuat seringan mungkin.
 *
 * @param WP_Query $q Query utama.
 */
function fresh_light_main_query( $q ) {
	if ( ! is_admin() && $q->is_main_query() && $q->is_post_type_archive( 'pelatihan' ) ) {
		$q->set( 'posts_per_page', 1 );
		$q->set( 'no_found_rows', true );
	}
}
