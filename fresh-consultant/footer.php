<?php
/**
 * Footer situs sesuai desain: info perusahaan, logo sertifikasi, navigasi,
 * kontak, copyright, dan media sosial.
 *
 * @package Fresh
 */

defined( 'ABSPATH' ) || exit;
?>
</main>

<footer class="site-footer">
	<div class="container footer-top">
		<div class="footer-company">
			<img class="footer-logo" src="<?php echo esc_url( fresh_img( 'logo-fresh-white.png' ) ); ?>" width="127" height="66" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" loading="lazy">
			<h2 class="footer-company-name"><?php echo esc_html( fresh_opt( 'fresh_company' ) ); ?></h2>
			<p class="footer-address"><?php echo esc_html( fresh_opt( 'fresh_address' ) ); ?></p>
			<div class="footer-badges">
				<div>
					<p class="footer-label"><?php esc_html_e( 'Terdaftar di', 'fresh' ); ?></p>
					<img src="<?php echo esc_url( fresh_img( 'badge-alpk3.png' ) ); ?>" width="140" height="48" alt="ALPK3 Indonesia" loading="lazy">
				</div>
				<div>
					<p class="footer-label"><?php esc_html_e( 'Tersertifikasi', 'fresh' ); ?></p>
					<div class="footer-iso">
						<img src="<?php echo esc_url( fresh_img( 'badge-iso-9001.png' ) ); ?>" width="48" height="48" alt="ISO 9001:2015" loading="lazy">
						<img src="<?php echo esc_url( fresh_img( 'badge-iso-45001.png' ) ); ?>" width="48" height="48" alt="ISO 45001:2018" loading="lazy">
					</div>
				</div>
			</div>
		</div>

		<nav class="footer-nav" aria-label="<?php esc_attr_e( 'Navigasi footer', 'fresh' ); ?>">
			<h2 class="footer-title"><?php esc_html_e( 'Navigasi', 'fresh' ); ?></h2>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'footer-links',
					'depth'          => 1,
					'fallback_cb'    => 'fresh_footer_menu_fallback',
				)
			);
			?>
		</nav>

		<div class="footer-contact">
			<h2 class="footer-title"><?php esc_html_e( 'Butuh bantuan?', 'fresh' ); ?></h2>
			<ul>
				<li>
					<span class="contact-icon"><?php echo fresh_icon( 'phone', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					<span><strong><?php esc_html_e( 'Kontak', 'fresh' ); ?></strong><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', fresh_opt( 'fresh_phone' ) ) ); ?>"><?php echo esc_html( fresh_opt( 'fresh_phone' ) ); ?></a></span>
				</li>
				<li>
					<span class="contact-icon"><?php echo fresh_icon( 'mail', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					<span><strong><?php esc_html_e( 'Email', 'fresh' ); ?></strong><a href="mailto:<?php echo esc_attr( antispambot( fresh_opt( 'fresh_email' ) ) ); ?>"><?php echo esc_html( antispambot( fresh_opt( 'fresh_email' ) ) ); ?></a></span>
				</li>
			</ul>
		</div>
	</div>

	<div class="container footer-bottom">
		<p>
			<?php
			/* translators: 1: tahun, 2: nama perusahaan. */
			echo esc_html( sprintf( __( 'Copyright %1$s. %2$s', 'fresh' ), wp_date( 'Y' ), fresh_opt( 'fresh_company' ) ) );
			?>
		</p>
		<ul class="socials">
			<?php foreach ( array( 'linkedin', 'instagram', 'facebook', 'youtube', 'tiktok' ) as $fresh_s ) : ?>
				<li><a href="<?php echo esc_url( fresh_opt( 'fresh_' . $fresh_s ) ); ?>" aria-label="<?php echo esc_attr( ucfirst( $fresh_s ) ); ?>" target="_blank" rel="noopener"><?php echo fresh_social_icon( $fresh_s ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a></li>
			<?php endforeach; ?>
		</ul>
	</div>
</footer>

<div class="toast-region" aria-live="polite" aria-atomic="false" data-toasts></div>

<?php wp_footer(); ?>
</body>
</html>
