<?php
/**
 * Template Name: Aktivitas (galeri kegiatan)
 *
 * Halaman tambahan di luar desain HRD. Data diambil dari menu admin "Aktivitas".
 *
 * @package Fresh
 */

defined( 'ABSPATH' ) || exit;

get_header();

fresh_page_head(
	__( 'Aktivitas', 'fresh' ),
	__( 'Dokumentasi Kegiatan Pelatihan', 'fresh' ),
	has_excerpt() ? get_the_excerpt() : __( 'Momen pelatihan, uji kompetensi, dan simulasi bersama peserta dari berbagai perusahaan.', 'fresh' )
);

$fresh_akt = new WP_Query(
	array(
		'post_type'      => 'aktivitas',
		'posts_per_page' => 24,
		'no_found_rows'  => true,
	)
);
?>
<section class="akt">
	<div class="container">
		<?php if ( $fresh_akt->have_posts() ) : ?>
			<div class="akt-grid" data-gallery>
				<?php
				while ( $fresh_akt->have_posts() ) :
					$fresh_akt->the_post();
					$fresh_lok = (string) get_post_meta( get_the_ID(), '_fr_akt_lokasi', true );
					$fresh_tgl = (string) get_post_meta( get_the_ID(), '_fr_akt_tanggal', true );
					$fresh_pst = (string) get_post_meta( get_the_ID(), '_fr_akt_peserta', true );
					$fresh_img = get_the_post_thumbnail_url( get_the_ID(), 'large' );
					?>
					<figure class="akt-card" data-reveal>
						<button type="button" class="akt-open" data-full="<?php echo esc_url( (string) $fresh_img ); ?>" data-title="<?php the_title_attribute(); ?>" data-caption="<?php echo esc_attr( get_the_excerpt() ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: judul */ __( 'Lihat foto: %s', 'fresh' ), get_the_title() ) ); ?>">
							<?php the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy', 'alt' => '' ) ); ?>
						</button>
						<figcaption>
							<h2><?php the_title(); ?></h2>
							<p class="akt-meta">
								<?php if ( $fresh_lok ) : ?>
									<span><?php echo fresh_icon( 'pin', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( $fresh_lok ); ?></span>
								<?php endif; ?>
								<?php if ( $fresh_tgl ) : ?>
									<span><?php echo fresh_icon( 'calendar', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( date_i18n( 'j F Y', strtotime( $fresh_tgl ) ) ); ?></span>
								<?php endif; ?>
								<?php if ( $fresh_pst ) : ?>
									<span><?php echo fresh_icon( 'users', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( sprintf( /* translators: %s: jumlah */ __( '%s peserta', 'fresh' ), $fresh_pst ) ); ?></span>
								<?php endif; ?>
							</p>
						</figcaption>
					</figure>
				<?php endwhile; ?>
				<?php wp_reset_postdata(); ?>
			</div>
		<?php else : ?>
			<div class="empty-state"><?php echo fresh_icon( 'info', 28 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><p><strong><?php esc_html_e( 'Belum ada dokumentasi kegiatan.', 'fresh' ); ?></strong></p></div>
		<?php endif; ?>
	</div>
</section>

<dialog class="lightbox" data-lightbox aria-label="<?php esc_attr_e( 'Foto kegiatan', 'fresh' ); ?>">
	<button type="button" class="lightbox-close icon-btn" data-lightbox-close aria-label="<?php esc_attr_e( 'Tutup', 'fresh' ); ?>"><?php echo fresh_icon( 'close', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
	<button type="button" class="lightbox-nav is-prev icon-btn" data-lightbox-prev aria-label="<?php esc_attr_e( 'Sebelumnya', 'fresh' ); ?>"><?php echo fresh_icon( 'chev-l', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
	<figure>
		<img src="" alt="" data-lightbox-img>
		<figcaption><strong data-lightbox-title></strong><span data-lightbox-caption></span></figcaption>
	</figure>
	<button type="button" class="lightbox-nav is-next icon-btn" data-lightbox-next aria-label="<?php esc_attr_e( 'Berikutnya', 'fresh' ); ?>"><?php echo fresh_icon( 'chev-r', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
</dialog>
<?php
get_footer();
