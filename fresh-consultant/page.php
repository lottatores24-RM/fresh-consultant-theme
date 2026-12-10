<?php
/**
 * Halaman biasa (mis. kebijakan privasi) dengan judul bergaya tema.
 *
 * @package Fresh
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	fresh_page_head( get_bloginfo( 'name' ), get_the_title(), has_excerpt() ? get_the_excerpt() : '' );
	?>
	<section class="section">
		<div class="container det-prose prose"><?php the_content(); ?></div>
	</section>
	<?php
endwhile;

get_footer();
