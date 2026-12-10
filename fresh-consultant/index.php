<?php
/**
 * Template cadangan: arsip & hasil pencarian umum.
 *
 * @package Fresh
 */

defined( 'ABSPATH' ) || exit;

get_header();

if ( is_search() ) {
	/* translators: %s: kata kunci. */
	$fresh_title = sprintf( __( 'Hasil pencarian: %s', 'fresh' ), get_search_query() );
} elseif ( is_404() ) {
	$fresh_title = __( 'Halaman tidak ditemukan', 'fresh' );
} else {
	$fresh_title = wp_strip_all_tags( get_the_archive_title() );
}
fresh_page_head( get_bloginfo( 'name' ), $fresh_title );
?>
<section class="art-list">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="art-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'pelatihan' === get_post_type() ? 'template-parts/card-pelatihan' : 'template-parts/card-artikel' );
				endwhile;
				?>
			</div>
			<?php fresh_main_pagination(); ?>
		<?php else : ?>
			<div class="empty-state"><?php echo fresh_icon( 'search', 28 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><p><strong><?php esc_html_e( 'Konten tidak ditemukan.', 'fresh' ); ?></strong><br><a href="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ); ?>"><?php esc_html_e( 'Lihat Program Pelatihan', 'fresh' ); ?></a></p></div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
