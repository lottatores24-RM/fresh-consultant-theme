<?php
/**
 * Halaman Artikel (daftar postingan). Halaman tambahan di luar desain HRD,
 * gaya mengikuti desain (kartu, warna, tipografi, pagination bulat).
 *
 * @package Fresh
 */

defined( 'ABSPATH' ) || exit;

get_header();

$fresh_cur = is_category() ? get_queried_object_id() : 0;
fresh_page_head(
	__( 'Artikel', 'fresh' ),
	is_category() ? single_cat_title( '', false ) : __( 'Wawasan K3 untuk Tempat Kerja yang Lebih Aman', 'fresh' ),
	is_category() && category_description() ? wp_strip_all_tags( category_description() ) : __( 'Tips praktis, pembaruan regulasi, dan panduan sertifikasi dari tim instruktur FRESH Consultant.', 'fresh' )
);
$fresh_cats = get_categories( array( 'hide_empty' => true ) );
?>
<section class="art-list">
	<div class="container">
		<nav class="chip-row" aria-label="<?php esc_attr_e( 'Kategori artikel', 'fresh' ); ?>">
			<a class="chip<?php echo $fresh_cur ? '' : ' is-current'; ?>" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>"><?php esc_html_e( 'Semua', 'fresh' ); ?></a>
			<?php foreach ( $fresh_cats as $fresh_c ) : ?>
				<a class="chip<?php echo $fresh_cur === $fresh_c->term_id ? ' is-current' : ''; ?>" href="<?php echo esc_url( get_category_link( $fresh_c ) ); ?>"><?php echo esc_html( $fresh_c->name ); ?> <small><?php echo esc_html( (string) $fresh_c->count ); ?></small></a>
			<?php endforeach; ?>
		</nav>

		<?php if ( have_posts() ) : ?>
			<div class="art-grid">
				<?php
				$fresh_i = 0;
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/card-artikel', null, array( 'featured' => 0 === $fresh_i && ! is_paged() && ! $fresh_cur ) );
					++$fresh_i;
				endwhile;
				?>
			</div>
			<?php fresh_main_pagination(); ?>
		<?php else : ?>
			<div class="empty-state"><?php echo fresh_icon( 'info', 28 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><p><strong><?php esc_html_e( 'Belum ada artikel.', 'fresh' ); ?></strong></p></div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
