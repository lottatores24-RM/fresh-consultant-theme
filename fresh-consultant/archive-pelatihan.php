<?php
/**
 * Halaman Program Pelatihan (desain 1.1).
 *
 * Tanpa JavaScript, pencarian & filter tetap jalan lewat form GET biasa.
 * Dengan JavaScript, hasil diperbarui lewat AJAX tanpa memuat ulang halaman.
 *
 * @package Fresh
 */

defined( 'ABSPATH' ) || exit;

get_header();

$fresh_f   = fresh_parse_filters( $_GET ); // phpcs:ignore WordPress.Security.NonceVerification -- filter publik, hanya baca.
$fresh_res = fresh_render_results( $fresh_f );
?>

<section class="pel-hero" data-hero>
	<div class="pel-hero-media" aria-hidden="true">
		<img class="pel-hero-bg" src="<?php echo esc_url( fresh_img( 'hero-pelatihan.jpg' ) ); ?>" alt="" width="1920" height="864" fetchpriority="high">
	</div>
	<span class="pel-hero-light" aria-hidden="true"></span>
	<div class="container pel-hero-inner" data-hero-text>
		<p class="pel-hero-eyebrow"><?php esc_html_e( 'Program Pelatihan', 'fresh' ); ?></p>
		<h1 class="pel-hero-title"><?php esc_html_e( 'Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional', 'fresh' ); ?></h1>
	</div>
</section>

<section class="pel-search">
	<form class="container" method="get" action="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ); ?>" role="search" data-filter-form>
		<div class="search-row">
			<label class="search-field">
				<?php echo fresh_icon( 'search', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<span class="screen-reader-text"><?php esc_html_e( 'Cari pelatihan', 'fresh' ); ?></span>
				<input type="search" name="cari" value="<?php echo esc_attr( $fresh_f['cari'] ); ?>" placeholder="<?php esc_attr_e( 'Cari pelatihan atau kompetensi...', 'fresh' ); ?>" autocomplete="off" data-search-input>
			</label>
			<button class="btn btn-primary btn-search" type="submit"><?php esc_html_e( 'Cari Pelatihan', 'fresh' ); ?></button>
		</div>

		<div class="filter-row">
			<?php
			foreach ( fresh_filter_taxes() as $fresh_param => $fresh_t ) :
				$fresh_terms = get_terms(
					array(
						'taxonomy'   => $fresh_t[0],
						'hide_empty' => true,
					)
				);
				$fresh_terms = is_wp_error( $fresh_terms ) ? array() : $fresh_terms;
				$fresh_sel   = $fresh_f[ $fresh_param ];
				$fresh_label = $fresh_t[1];
				foreach ( $fresh_terms as $fresh_term ) {
					if ( $fresh_term->slug === $fresh_sel ) {
						$fresh_label = $fresh_term->name;
					}
				}
				?>
				<div class="filter<?php echo $fresh_sel ? ' is-active' : ''; ?>" data-filter>
					<button class="chip" type="button" aria-expanded="false" aria-haspopup="true" data-filter-toggle data-default="<?php echo esc_attr( $fresh_t[1] ); ?>">
						<span data-filter-label><?php echo esc_html( $fresh_label ); ?></span><?php echo fresh_icon( 'chevron', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					</button>
					<div class="filter-menu" role="group" aria-label="<?php echo esc_attr( $fresh_t[1] ); ?>">
						<label class="filter-opt"><input type="radio" name="<?php echo esc_attr( $fresh_param ); ?>" value="" <?php checked( '', $fresh_sel ); ?>><span><?php echo esc_html( sprintf( /* translators: %s: nama filter */ __( 'Semua %s', 'fresh' ), strtolower( $fresh_t[1] ) ) ); ?></span></label>
						<?php foreach ( $fresh_terms as $fresh_term ) : ?>
							<label class="filter-opt"><input type="radio" name="<?php echo esc_attr( $fresh_param ); ?>" value="<?php echo esc_attr( $fresh_term->slug ); ?>" <?php checked( $fresh_term->slug, $fresh_sel ); ?>><span><?php echo esc_html( $fresh_term->name ); ?></span><small><?php echo esc_html( (string) $fresh_term->count ); ?></small></label>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endforeach; ?>

			<div class="filter<?php echo 'terbaru' !== $fresh_f['urut'] ? ' is-active' : ''; ?>" data-filter>
				<button class="chip" type="button" aria-expanded="false" aria-haspopup="true" data-filter-toggle data-default="<?php esc_attr_e( 'Urutkan', 'fresh' ); ?>">
					<span data-filter-label><?php echo esc_html( 'terbaru' === $fresh_f['urut'] ? __( 'Urutkan', 'fresh' ) : fresh_sort_options()[ $fresh_f['urut'] ] ); ?></span><?php echo fresh_icon( 'chevron', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</button>
				<div class="filter-menu" role="group" aria-label="<?php esc_attr_e( 'Urutkan', 'fresh' ); ?>">
					<?php foreach ( fresh_sort_options() as $fresh_v => $fresh_l ) : ?>
						<label class="filter-opt"><input type="radio" name="urut" value="<?php echo esc_attr( $fresh_v ); ?>" <?php checked( $fresh_v, $fresh_f['urut'] ); ?>><span><?php echo esc_html( $fresh_l ); ?></span></label>
					<?php endforeach; ?>
				</div>
			</div>

			<a class="filter-reset" href="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ); ?>" data-filter-reset <?php echo ( $fresh_f['cari'] || array_filter( array_intersect_key( $fresh_f, fresh_filter_taxes() ) ) || 'terbaru' !== $fresh_f['urut'] ) ? '' : 'hidden'; ?>><?php esc_html_e( 'Reset filter', 'fresh' ); ?></a>
			<noscript><button class="btn btn-outline" type="submit"><?php esc_html_e( 'Terapkan', 'fresh' ); ?></button></noscript>
		</div>
		<p class="result-count" aria-live="polite" data-result-count <?php echo ( $fresh_f['cari'] || array_filter( array_intersect_key( $fresh_f, fresh_filter_taxes() ) ) ) ? '' : 'hidden'; ?>>
			<?php
			/* translators: %s: jumlah pelatihan. */
			echo esc_html( sprintf( _n( '%s pelatihan ditemukan', '%s pelatihan ditemukan', $fresh_res['total'], 'fresh' ), number_format_i18n( $fresh_res['total'] ) ) );
			?>
		</p>
	</form>
</section>

<div class="pel-results" data-results data-endpoint="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>">
	<?php echo $fresh_res['html']; // phpcs:ignore WordPress.Security.EscapeOutput -- HTML dibangun dari template yang sudah di-escape. ?>
</div>

<?php
get_footer();
