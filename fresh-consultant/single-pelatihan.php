<?php
/**
 * Detail pelatihan (desain 1.2).
 *
 * @package Fresh
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$fresh_id  = get_the_ID();
	$fresh_p   = fresh_pelatihan( $fresh_id );
	$fresh_mod = fresh_modules( $fresh_id );
	$fresh_req = fresh_lines( $fresh_id, '_fr_syarat' );
	$fresh_fas = fresh_lines( $fresh_id, '_fr_fasilitas' );
	$fresh_met = fresh_lines( $fresh_id, '_fr_metode' );

	// Jadwal: jadwal utama + jadwal lain dari meta.
	$fresh_jadwal = array();
	if ( $fresh_p['mulai'] ) {
		$fresh_jadwal[] = array( $fresh_p['tanggal'], $fresh_p['tempat'] ? $fresh_p['tempat'] : '-', $fresh_p['lokasi'] );
	}
	foreach ( fresh_lines( $fresh_id, '_fr_jadwal' ) as $fresh_line ) {
		$fresh_c        = array_map( 'trim', explode( '|', $fresh_line ) ) + array( '', '', '-', '' );
		$fresh_jadwal[] = array( fresh_date_range( $fresh_c[0], $fresh_c[1] ), $fresh_c[2] ? $fresh_c[2] : '-', $fresh_c[3] );
	}

	$fresh_tabs = array_filter(
		array(
			'overview'        => array( __( 'Overview', 'fresh' ), true ),
			'kurikulum'       => array( __( 'Kurikulum', 'fresh' ), (bool) $fresh_mod ),
			'persyaratan'     => array( __( 'Persyaratan', 'fresh' ), (bool) $fresh_req ),
			'fasilitas'       => array( __( 'Fasilitas', 'fresh' ), (bool) $fresh_fas ),
			'training-method' => array( __( 'Training Method', 'fresh' ), (bool) $fresh_met ),
			'jadwal'          => array( __( 'Jadwal', 'fresh' ), (bool) $fresh_jadwal ),
		),
		fn( $t ) => $t[1]
	);
	$fresh_daftar = add_query_arg( 'pelatihan', $fresh_id, home_url( '/pendaftaran-pelatihan/' ) );
	?>

	<section class="det-hero">
		<div class="container det-hero-grid">
			<div class="det-hero-text">
				<h1 class="det-title"><?php the_title(); ?></h1>
				<?php if ( $fresh_p['sertifikat'] ) : ?>
					<p class="det-cert"><?php echo fresh_icon( 'check', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $fresh_p['sertifikat'] ); ?></span></p>
				<?php endif; ?>
				<a class="btn btn-primary btn-lg det-cta" href="<?php echo esc_url( $fresh_daftar ); ?>"><?php esc_html_e( 'Daftar Pelatihan Sekarang', 'fresh' ); ?></a>
			</div>
			<figure class="det-photo">
				<?php
				if ( has_post_thumbnail() ) {
					the_post_thumbnail(
						'fresh-detail',
						array(
							'loading'       => 'eager',
							'fetchpriority' => 'high',
							'alt'           => '',
						)
					);
				} else {
					printf( '<img src="%s" alt="" width="976" height="712">', esc_url( fresh_img( 'pelatihan-default.jpg' ) ) );
				}
				?>
			</figure>
		</div>
	</section>

	<section class="det-info" aria-label="<?php esc_attr_e( 'Info singkat pelatihan', 'fresh' ); ?>">
		<div class="container det-info-grid">
			<?php if ( $fresh_p['tanggal'] ) : ?>
				<div class="det-info-item"><?php echo fresh_icon( 'calendar', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $fresh_p['tanggal'] ); ?></span></div>
			<?php endif; ?>
			<?php if ( $fresh_p['metode'] ) : ?>
				<div class="det-info-item"><?php echo fresh_icon( 'book', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $fresh_p['metode'] ); ?></span></div>
			<?php endif; ?>
			<?php if ( $fresh_p['lokasi'] ) : ?>
				<div class="det-info-item"><?php echo fresh_icon( 'pin', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $fresh_p['lokasi'] ); ?></span></div>
			<?php endif; ?>
		</div>
	</section>

	<nav class="det-tabs" aria-label="<?php esc_attr_e( 'Bagian halaman', 'fresh' ); ?>" data-det-tabs>
		<div class="container">
			<ul>
				<?php
				$fresh_first = true;
				foreach ( $fresh_tabs as $fresh_key => $fresh_t ) :
					?>
					<li><a href="#<?php echo esc_attr( $fresh_key ); ?>" class="<?php echo $fresh_first ? 'is-active' : ''; ?>" data-tab-link><?php echo esc_html( $fresh_t[0] ); ?></a></li>
					<?php
					$fresh_first = false;
				endforeach;
				?>
			</ul>
		</div>
	</nav>

	<div class="container det-layout">
		<article class="det-content">
			<section class="det-section" id="overview">
				<h2><?php esc_html_e( 'Tentang Pelatihan', 'fresh' ); ?></h2>
				<div class="det-prose"><?php the_content(); ?></div>
			</section>

			<?php if ( $fresh_mod ) : ?>
				<section class="det-section" id="kurikulum">
					<h2><?php esc_html_e( 'Modul yang Dipelajari', 'fresh' ); ?></h2>
					<div class="det-modules">
						<?php
						foreach ( $fresh_mod as $fresh_group => $fresh_items ) :
							$fresh_jp = array_sum( wp_list_pluck( $fresh_items, 'jp' ) );
							?>
							<details class="det-module" open>
								<summary>
									<span><?php echo esc_html( $fresh_group ); ?></span>
									<small><?php echo esc_html( sprintf( /* translators: 1: jumlah modul, 2: jumlah JP */ __( '%1$d modul · %2$d JP', 'fresh' ), count( $fresh_items ), $fresh_jp ) ); ?></small>
									<?php echo fresh_icon( 'chevron', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
								</summary>
								<ul class="check-list">
									<?php foreach ( $fresh_items as $fresh_m ) : ?>
										<li><?php echo fresh_icon( 'check', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $fresh_m['judul'] . ( $fresh_m['jp'] ? ' (' . $fresh_m['jp'] . 'JP)' : '' ) ); ?></span></li>
									<?php endforeach; ?>
								</ul>
							</details>
						<?php endforeach; ?>
					</div>
				</section>
			<?php endif; ?>

			<?php
			$fresh_lists = array(
				'persyaratan'     => array( __( 'Persyaratan Peserta', 'fresh' ), $fresh_req ),
				'fasilitas'       => array( __( 'Fasilitas', 'fresh' ), $fresh_fas ),
				'training-method' => array( __( 'Training Method', 'fresh' ), $fresh_met ),
			);
			foreach ( $fresh_lists as $fresh_key => $fresh_l ) :
				if ( ! $fresh_l[1] ) {
					continue;
				}
				?>
				<section class="det-section" id="<?php echo esc_attr( $fresh_key ); ?>">
					<h2><?php echo esc_html( $fresh_l[0] ); ?></h2>
					<ul class="check-list check-list--box">
						<?php foreach ( $fresh_l[1] as $fresh_item ) : ?>
							<li><?php echo fresh_icon( 'check', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $fresh_item ); ?></span></li>
						<?php endforeach; ?>
					</ul>
				</section>
			<?php endforeach; ?>

			<?php if ( $fresh_jadwal ) : ?>
				<section class="det-section" id="jadwal">
					<h2><?php esc_html_e( 'Jadwal Pelatihan Tersedia', 'fresh' ); ?></h2>
					<div class="det-table" role="table" aria-label="<?php esc_attr_e( 'Jadwal pelatihan', 'fresh' ); ?>">
						<div class="det-table-head" role="row">
							<span role="columnheader"><?php esc_html_e( 'Tanggal', 'fresh' ); ?></span>
							<span role="columnheader"><?php esc_html_e( 'Tempat', 'fresh' ); ?></span>
							<span role="columnheader"><?php esc_html_e( 'Kota', 'fresh' ); ?></span>
						</div>
						<?php foreach ( $fresh_jadwal as $fresh_row ) : ?>
							<div class="det-table-row" role="row">
								<span role="cell" data-label="<?php esc_attr_e( 'Tanggal', 'fresh' ); ?>"><?php echo esc_html( $fresh_row[0] ); ?></span>
								<span role="cell" data-label="<?php esc_attr_e( 'Tempat', 'fresh' ); ?>"><?php echo esc_html( $fresh_row[1] ); ?></span>
								<span role="cell" data-label="<?php esc_attr_e( 'Kota', 'fresh' ); ?>"><?php echo esc_html( $fresh_row[2] ); ?></span>
							</div>
						<?php endforeach; ?>
					</div>
				</section>
			<?php endif; ?>
		</article>

		<aside class="det-aside" id="form-daftar">
			<form class="det-form fresh-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate data-fresh-form data-endpoint="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>">
				<?php fresh_form_status_notice(); ?>
				<?php fresh_form_hidden( 'detail' ); ?>
				<input type="hidden" name="pelatihan_id" value="<?php echo esc_attr( (string) $fresh_id ); ?>">
				<?php
				$fresh_fields = array(
					'nama'       => array( __( 'Nama Lengkap', 'fresh' ), 'text', __( 'Masukkan nama lengkap Anda', 'fresh' ), 'name' ),
					'perusahaan' => array( __( 'Nama Perusahaan', 'fresh' ), 'text', __( 'Masukkan nama perusahaan', 'fresh' ), 'organization' ),
					'email'      => array( __( 'Email', 'fresh' ), 'email', __( 'Masukkan email Anda', 'fresh' ), 'email' ),
					'hp'         => array( __( 'No Hp', 'fresh' ), 'tel', __( 'Masukkan nomor HP Anda', 'fresh' ), 'tel' ),
					'judul'      => array( __( 'Judul Pelatihan', 'fresh' ), 'text', __( 'Masukkan judul pelatihan', 'fresh' ), 'off' ),
					'pesan'      => array( __( 'Pesan', 'fresh' ), 'textarea', __( 'Tulis pesan Anda', 'fresh' ), 'off' ),
				);
				foreach ( $fresh_fields as $fresh_k => $fresh_f ) :
					$fresh_val = 'judul' === $fresh_k ? get_the_title() : '';
					?>
					<p class="field">
						<label for="det-<?php echo esc_attr( $fresh_k ); ?>"><?php echo esc_html( $fresh_f[0] ); ?> <span class="req" aria-hidden="true">*</span></label>
						<?php if ( 'textarea' === $fresh_f[1] ) : ?>
							<textarea id="det-<?php echo esc_attr( $fresh_k ); ?>" name="<?php echo esc_attr( $fresh_k ); ?>" rows="1" required maxlength="1500" placeholder="<?php echo esc_attr( $fresh_f[2] ); ?>" data-autogrow></textarea>
						<?php else : ?>
							<input id="det-<?php echo esc_attr( $fresh_k ); ?>" name="<?php echo esc_attr( $fresh_k ); ?>" type="<?php echo esc_attr( $fresh_f[1] ); ?>" required placeholder="<?php echo esc_attr( $fresh_f[2] ); ?>" autocomplete="<?php echo esc_attr( $fresh_f[3] ); ?>" value="<?php echo esc_attr( $fresh_val ); ?>"<?php echo 'tel' === $fresh_f[1] ? ' inputmode="tel" pattern="(\+62|62|0)8[0-9]{7,12}"' : ''; ?><?php echo 'nama' === $fresh_k ? ' minlength="3"' : ''; ?>>
						<?php endif; ?>
					</p>
				<?php endforeach; ?>
				<button class="btn btn-primary btn-block" type="submit" data-submit><?php esc_html_e( 'Daftar Pelatihan Sekarang', 'fresh' ); ?></button>
			</form>
		</aside>
	</div>

	<?php
	// Pelatihan terkait: kategori sama dulu, lalu dilengkapi pelatihan lain.
	$fresh_kat    = wp_get_object_terms( $fresh_id, 'kategori_pelatihan', array( 'fields' => 'ids' ) );
	$fresh_rel    = new WP_Query(
		array(
			'post_type'      => 'pelatihan',
			'posts_per_page' => 3,
			'post__not_in'   => array( $fresh_id ), // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams
			'no_found_rows'  => true,
			'tax_query'      => $fresh_kat ? array( array( 'taxonomy' => 'kategori_pelatihan', 'terms' => $fresh_kat ) ) : array(), // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	if ( $fresh_rel->post_count < 3 ) {
		$fresh_rel = new WP_Query(
			array(
				'post_type'      => 'pelatihan',
				'posts_per_page' => 3,
				'post__not_in'   => array( $fresh_id ), // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams
				'no_found_rows'  => true,
			)
		);
	}
	if ( $fresh_rel->have_posts() ) :
		?>
		<section class="det-related">
			<div class="container">
				<h2 class="pel-group-title"><?php esc_html_e( 'Pelatihan yang Mungkin Anda Butuhkan', 'fresh' ); ?></h2>
				<div class="card-grid">
					<?php
					while ( $fresh_rel->have_posts() ) :
						$fresh_rel->the_post();
						get_template_part( 'template-parts/card-pelatihan' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<div class="det-mobile-cta" data-mobile-cta>
		<div><small><?php echo esc_html( $fresh_p['tanggal'] ); ?></small><strong><?php echo esc_html( $fresh_p['lokasi'] ); ?></strong></div>
		<a class="btn btn-primary" href="#form-daftar"><?php esc_html_e( 'Daftar', 'fresh' ); ?></a>
	</div>
	<?php
endwhile;

get_footer();
