<?php
/**
 * Template cadangan: daftar konten & halaman biasa.
 *
 * @package Fresh
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="page-head">
	<div class="container">
		<h1><?php echo esc_html( is_singular() ? get_the_title() : wp_strip_all_tags( get_the_archive_title() ) ); ?></h1>
	</div>
</section>
<section class="section">
	<div class="container prose">
		<?php
		while ( have_posts() ) :
			the_post();
			if ( is_singular() ) {
				the_content();
			} else {
				printf( '<h2><a href="%s">%s</a></h2>', esc_url( get_permalink() ), esc_html( get_the_title() ) );
				the_excerpt();
			}
		endwhile;
		?>
	</div>
</section>
<?php
get_footer();
