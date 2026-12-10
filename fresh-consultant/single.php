<?php
/**
 * Halaman baca artikel (tambahan di luar desain HRD).
 *
 * @package Fresh
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$fresh_cat = get_the_category();
	?>
	<article class="post-read">
		<header class="post-head">
			<div class="container post-head-inner">
				<a class="post-back" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>"><?php echo fresh_icon( 'chev-l', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php esc_html_e( 'Semua artikel', 'fresh' ); ?></a>
				<p class="art-card-meta">
					<?php if ( $fresh_cat ) : ?>
						<a class="art-tag" href="<?php echo esc_url( get_category_link( $fresh_cat[0] ) ); ?>"><?php echo esc_html( $fresh_cat[0]->name ); ?></a>
					<?php endif; ?>
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></time>
					<span aria-hidden="true">·</span>
					<span><?php echo esc_html( sprintf( /* translators: %d: menit */ __( '%d menit baca', 'fresh' ), fresh_read_time( get_the_ID() ) ) ); ?></span>
				</p>
				<h1 class="post-title"><?php the_title(); ?></h1>
			</div>
		</header>

		<div class="container post-layout">
			<div class="post-main">
				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="post-cover"><?php the_post_thumbnail( 'fresh-detail', array( 'loading' => 'eager', 'alt' => '' ) ); ?></figure>
				<?php endif; ?>
				<div class="post-body det-prose"><?php the_content(); ?></div>
			</div>

			<aside class="post-aside">
				<div class="post-cta">
					<p class="post-cta-eyebrow"><?php esc_html_e( 'Butuh pelatihan K3?', 'fresh' ); ?></p>
					<h2><?php esc_html_e( 'Tingkatkan kompetensi tim Anda bersama instruktur bersertifikat', 'fresh' ); ?></h2>
					<a class="btn btn-primary btn-block" href="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ); ?>"><?php esc_html_e( 'Lihat Program Pelatihan', 'fresh' ); ?></a>
				</div>
				<?php
				$fresh_rel = new WP_Query(
					array(
						'post_type'      => 'pelatihan',
						'posts_per_page' => 3,
						'no_found_rows'  => true,
						'meta_key'       => '_fr_mulai', // phpcs:ignore WordPress.DB.SlowDBQuery
						'orderby'        => 'meta_value',
						'order'          => 'ASC',
						'meta_query'     => array( array( 'key' => '_fr_mulai', 'value' => wp_date( 'Y-m-d' ), 'compare' => '>=' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
					)
				);
				if ( $fresh_rel->have_posts() ) :
					?>
					<h2 class="post-aside-title"><?php esc_html_e( 'Jadwal terdekat', 'fresh' ); ?></h2>
					<div class="post-aside-list">
						<?php
						while ( $fresh_rel->have_posts() ) :
							$fresh_rel->the_post();
							get_template_part( 'template-parts/card-pelatihan' );
						endwhile;
						wp_reset_postdata();
						?>
					</div>
				<?php endif; ?>
			</aside>
		</div>
	</article>

	<?php
	$fresh_more = new WP_Query(
		array(
			'post_type'      => 'post',
			'posts_per_page' => 3,
			'post__not_in'   => array( get_the_ID() ), // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams
			'no_found_rows'  => true,
		)
	);
	if ( $fresh_more->have_posts() ) :
		?>
		<section class="det-related">
			<div class="container">
				<h2 class="pel-group-title"><?php esc_html_e( 'Artikel Lainnya', 'fresh' ); ?></h2>
				<div class="art-grid">
					<?php
					while ( $fresh_more->have_posts() ) :
						$fresh_more->the_post();
						get_template_part( 'template-parts/card-artikel' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
		<?php
	endif;
endwhile;

get_footer();
