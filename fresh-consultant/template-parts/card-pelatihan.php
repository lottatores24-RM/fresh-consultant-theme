<?php
/**
 * Kartu pelatihan (desain 1.1): foto + label metode, judul, kategori | kota, tanggal.
 *
 * @package Fresh
 */

defined( 'ABSPATH' ) || exit;

$fresh_p = fresh_pelatihan( get_the_ID() );
?>
<article class="pel-card" data-reveal>
	<a class="pel-card-link" href="<?php the_permalink(); ?>">
		<span class="pel-card-thumb">
			<?php
			if ( has_post_thumbnail() ) {
				the_post_thumbnail(
					'fresh-card',
					array(
						'loading'  => 'lazy',
						'decoding' => 'async',
						'alt'      => '',
					)
				);
			} else {
				printf( '<img src="%s" alt="" loading="lazy" width="240" height="220">', esc_url( fresh_img( 'pelatihan-thumb.jpg' ) ) );
			}
			?>
			<?php if ( $fresh_p['metode'] ) : ?>
				<span class="badge"><?php echo esc_html( 'Online' === $fresh_p['metode'] ? 'Online' : __( 'Offline', 'fresh' ) ); ?></span>
			<?php endif; ?>
		</span>
		<span class="pel-card-body">
			<h3 class="pel-card-title"><?php the_title(); ?></h3>
			<span class="pel-card-meta">
				<?php echo esc_html( $fresh_p['kategori'] ); ?>
				<?php if ( $fresh_p['kategori'] && $fresh_p['lokasi'] ) : ?>
					<span class="sep" aria-hidden="true">|</span>
				<?php endif; ?>
				<?php echo esc_html( $fresh_p['lokasi'] ); ?>
			</span>
			<?php if ( $fresh_p['tanggal_1'] ) : ?>
				<span class="pel-card-date"><?php echo fresh_icon( 'calendar', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><time datetime="<?php echo esc_attr( $fresh_p['mulai'] ); ?>"><?php echo esc_html( $fresh_p['tanggal_1'] ); ?></time></span>
			<?php endif; ?>
		</span>
	</a>
</article>
