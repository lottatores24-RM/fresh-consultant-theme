<?php
/**
 * Halaman Kontak (slug "kontak"): info kontak, peta, dan form pesan.
 * Halaman tambahan di luar desain HRD; form memakai handler aman yang sama.
 *
 * @package Fresh
 */

defined( 'ABSPATH' ) || exit;

get_header();

fresh_page_head(
	__( 'Kontak', 'fresh' ),
	__( 'Konsultasikan Kebutuhan Pelatihan Anda', 'fresh' ),
	__( 'Tim kami siap membantu memilih program, menyusun jadwal in-house, atau menjawab pertanyaan seputar sertifikasi.', 'fresh' )
);
$fresh_items = array(
	array( 'phone', __( 'Telepon', 'fresh' ), fresh_opt( 'fresh_phone' ), 'tel:' . preg_replace( '/[^0-9+]/', '', fresh_opt( 'fresh_phone' ) ) ),
	array( 'mail', __( 'Email', 'fresh' ), antispambot( fresh_opt( 'fresh_email' ) ), 'mailto:' . antispambot( fresh_opt( 'fresh_email' ) ) ),
	array( 'pin', __( 'Alamat', 'fresh' ), fresh_opt( 'fresh_address' ), '' ),
	array( 'calendar', __( 'Jam operasional', 'fresh' ), __( 'Senin–Jumat, 08.00–16.00 WIB', 'fresh' ), '' ),
);
?>
<section class="contact">
	<div class="container contact-grid">
		<div class="contact-info">
			<ul class="contact-cards">
				<?php foreach ( $fresh_items as $fresh_c ) : ?>
					<li data-reveal>
						<span class="why-icon"><?php echo fresh_icon( $fresh_c[0], 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
						<span>
							<strong><?php echo esc_html( $fresh_c[1] ); ?></strong>
							<?php if ( $fresh_c[3] ) : ?>
								<a href="<?php echo esc_url( $fresh_c[3] ); ?>"><?php echo esc_html( $fresh_c[2] ); ?></a>
							<?php else : ?>
								<span><?php echo esc_html( $fresh_c[2] ); ?></span>
							<?php endif; ?>
						</span>
					</li>
				<?php endforeach; ?>
			</ul>
			<div class="contact-map">
				<iframe title="<?php esc_attr_e( 'Peta lokasi kantor', 'fresh' ); ?>" src="<?php echo esc_url( 'https://maps.google.com/maps?q=' . rawurlencode( 'Perum Nitikan Jaya Residence, Sorosutan, Umbulharjo, Yogyakarta' ) . '&z=15&output=embed' ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
			</div>
		</div>

		<div class="contact-form-card">
			<h2><?php esc_html_e( 'Kirim pesan', 'fresh' ); ?></h2>
			<p class="muted"><?php esc_html_e( 'Isi form berikut, kami balas maksimal 1×24 jam kerja.', 'fresh' ); ?></p>
			<form class="fresh-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate data-fresh-form data-endpoint="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>">
				<?php fresh_form_status_notice(); ?>
				<?php fresh_form_hidden( 'kontak' ); ?>
				<div class="reg-grid">
					<p class="field">
						<label for="ct-nama"><?php esc_html_e( 'Nama Lengkap', 'fresh' ); ?> <span class="req" aria-hidden="true">*</span></label>
						<input id="ct-nama" name="nama" type="text" required minlength="3" autocomplete="name" placeholder="<?php esc_attr_e( 'Masukkan nama lengkap Anda', 'fresh' ); ?>">
					</p>
					<p class="field">
						<label for="ct-perusahaan"><?php esc_html_e( 'Nama Perusahaan', 'fresh' ); ?></label>
						<input id="ct-perusahaan" name="perusahaan" type="text" autocomplete="organization" placeholder="<?php esc_attr_e( 'Opsional', 'fresh' ); ?>">
					</p>
					<p class="field">
						<label for="ct-email"><?php esc_html_e( 'Email', 'fresh' ); ?> <span class="req" aria-hidden="true">*</span></label>
						<input id="ct-email" name="email" type="email" required autocomplete="email" placeholder="<?php esc_attr_e( 'Masukkan email Anda', 'fresh' ); ?>">
					</p>
					<p class="field">
						<label for="ct-hp"><?php esc_html_e( 'No Hp', 'fresh' ); ?> <span class="req" aria-hidden="true">*</span></label>
						<input id="ct-hp" name="hp" type="tel" required inputmode="tel" autocomplete="tel" pattern="(\+62|62|0)8[0-9]{7,12}" placeholder="<?php esc_attr_e( 'Contoh: 081234567890', 'fresh' ); ?>">
					</p>
					<p class="field field-wide">
						<label for="ct-pesan"><?php esc_html_e( 'Pesan', 'fresh' ); ?> <span class="req" aria-hidden="true">*</span></label>
						<textarea id="ct-pesan" name="pesan" rows="4" required maxlength="1500" placeholder="<?php esc_attr_e( 'Tulis pertanyaan atau kebutuhan pelatihan Anda', 'fresh' ); ?>" data-autogrow></textarea>
					</p>
				</div>
				<button class="btn btn-primary btn-block" type="submit" data-submit><?php esc_html_e( 'Kirim Pesan', 'fresh' ); ?></button>
			</form>
		</div>
	</div>
</section>
<?php
get_footer();
