<?php
/**
 * Kartu artikel (gaya mengikuti kartu pelatihan: sudut 20 px, bayangan lembut).
 *
 * Argumen: featured (bool) untuk kartu besar.
 *
 * @package Fresh
 */

defined( 'ABSPATH' ) || exit;

$fresh_cat = get_the_category();
$fresh_big = ! empty( $args['featured'] );
?>
<article class="art-card<?php echo $fresh_big ? ' art-card--featured' : ''; ?>" data-reveal>
	<a class="art-card-media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( $fresh_big ? 'fresh-detail' : 'medium_large', array( 'loading' => 'lazy', 'alt' => '' ) );
		}
		?>
	</a>
	<div class="art-card-body">
		<p class="art-card-meta">
			<?php if ( $fresh_cat ) : ?>
				<span class="art-tag"><?php echo esc_html( $fresh_cat[0]->name ); ?></span>
			<?php endif; ?>
			<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></time>
			<span aria-hidden="true">·</span>
			<span><?php echo esc_html( sprintf( /* translators: %d: menit */ __( '%d menit baca', 'fresh' ), fresh_read_time( get_the_ID() ) ) ); ?></span>
		</p>
		<h3 class="art-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p class="art-card-excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<a class="art-card-more" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: judul */ __( 'Baca selengkapnya: %s', 'fresh' ), get_the_title() ) ); ?>"><?php esc_html_e( 'Baca selengkapnya', 'fresh' ); ?><?php echo fresh_icon( 'arrow-r', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
	</div>
</article>
