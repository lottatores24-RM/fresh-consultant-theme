<?php
/**
 * Template Name: Pendaftaran Pelatihan (3 langkah)
 *
 * Form pendaftaran bertahap (desain 1.3). Desain hanya menampilkan langkah 1;
 * langkah 2 (penanggung jawab) dan 3 (konfirmasi) dibuat dengan gaya yang sama.
 * Tanpa JavaScript semua langkah tampil sekaligus dan tetap bisa dikirim.
 *
 * @package Fresh
 */

defined( 'ABSPATH' ) || exit;

get_header();

// Pelatihan yang dipilih dari tombol "Daftar Pelatihan Sekarang" (?program=ID).
$fresh_pid   = isset( $_GET['program'] ) ? absint( $_GET['program'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification -- hanya mengisi nilai awal.
$fresh_judul = ( $fresh_pid && 'pelatihan' === get_post_type( $fresh_pid ) && 'publish' === get_post_status( $fresh_pid ) ) ? get_the_title( $fresh_pid ) : '';
if ( ! $fresh_judul ) {
	$fresh_pid = 0;
}
$fresh_all = get_posts(
	array(
		'post_type'      => 'pelatihan',
		'posts_per_page' => 100,
		'orderby'        => 'title',
		'order'          => 'ASC',
		'no_found_rows'  => true,
		'fields'         => 'ids',
	)
);

$fresh_steps = array(
	1 => array( __( 'Kebutuhan Pelatihan', 'fresh' ), __( 'Informasi Pelatihan', 'fresh' ) ),
	2 => array( __( 'Data Penanggung Jawab', 'fresh' ), __( 'Penanggung Jawab (PIC)', 'fresh' ) ),
	3 => array( __( 'Konfirmasi', 'fresh' ), __( 'Periksa & Kirim', 'fresh' ) ),
);
?>
<section class="reg">
	<div class="container">
		<div class="reg-card">
			<aside class="reg-panel" style="background-image:url('<?php echo esc_url( fresh_img( 'daftar-panel.jpg' ) ); ?>')">
				<h1><?php esc_html_e( 'Pendaftaran Pelatihan', 'fresh' ); ?></h1>
				<p><?php esc_html_e( 'Lengkapi data secara bertahap', 'fresh' ); ?></p>
			</aside>

			<div class="reg-main">
				<h2 class="reg-title"><?php esc_html_e( 'Daftarkan kebutuhan pelatihan Anda', 'fresh' ); ?></h2>
				<div class="reg-progress" aria-hidden="true">
					<?php foreach ( $fresh_steps as $fresh_n => $fresh_s ) : ?>
						<span class="reg-bar<?php echo 1 === $fresh_n ? ' is-done' : ''; ?>" data-bar="<?php echo esc_attr( (string) $fresh_n ); ?>"></span>
					<?php endforeach; ?>
				</div>
				<p class="reg-status">
					<span data-step-count aria-live="polite"><?php esc_html_e( 'Langkah 1 dari 3', 'fresh' ); ?></span>
					<span data-step-name><?php echo esc_html( $fresh_steps[1][0] ); ?></span>
				</p>

				<form class="reg-form fresh-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate data-fresh-form data-reg-form data-before-submit="freshRegBeforeSubmit" data-endpoint="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>">
					<?php fresh_form_status_notice(); ?>
					<?php fresh_form_hidden( 'daftar' ); ?>
					<input type="hidden" name="pelatihan_id" value="<?php echo esc_attr( (string) $fresh_pid ); ?>" data-pelatihan-id>

					<fieldset class="reg-step is-active" data-step="1" data-name="<?php echo esc_attr( $fresh_steps[1][0] ); ?>">
						<legend class="reg-legend"><?php echo esc_html( $fresh_steps[1][1] ); ?></legend>
						<div class="reg-grid">
							<p class="field">
								<label for="reg-judul"><?php esc_html_e( 'Judul Pelatihan', 'fresh' ); ?> <span class="req" aria-hidden="true">*</span></label>
								<input id="reg-judul" name="judul" type="text" list="reg-judul-list" required placeholder="<?php esc_attr_e( 'Masukkan judul pelatihan', 'fresh' ); ?>" value="<?php echo esc_attr( $fresh_judul ); ?>" autocomplete="off" data-judul>
								<datalist id="reg-judul-list">
									<?php foreach ( $fresh_all as $fresh_id ) : ?>
										<option value="<?php echo esc_attr( get_the_title( $fresh_id ) ); ?>" data-id="<?php echo esc_attr( (string) $fresh_id ); ?>"></option>
									<?php endforeach; ?>
								</datalist>
							</p>
							<p class="field">
								<label for="reg-peserta"><?php esc_html_e( 'Jumlah Peserta', 'fresh' ); ?></label>
								<input id="reg-peserta" name="peserta" type="number" min="1" max="500" inputmode="numeric" placeholder="<?php esc_attr_e( 'Contoh: 10 peserta', 'fresh' ); ?>">
							</p>
							<p class="field field-wide">
								<label for="reg-perusahaan"><?php esc_html_e( 'Nama Perusahaan', 'fresh' ); ?> <span class="req" aria-hidden="true">*</span></label>
								<input id="reg-perusahaan" name="perusahaan" type="text" required autocomplete="organization" placeholder="<?php esc_attr_e( 'Masukkan nama perusahaan', 'fresh' ); ?>">
							</p>
						</div>
					</fieldset>

					<fieldset class="reg-step" data-step="2" data-name="<?php echo esc_attr( $fresh_steps[2][0] ); ?>">
						<legend class="reg-legend"><?php echo esc_html( $fresh_steps[2][1] ); ?></legend>
						<div class="reg-grid">
							<p class="field">
								<label for="reg-nama"><?php esc_html_e( 'Nama Lengkap', 'fresh' ); ?> <span class="req" aria-hidden="true">*</span></label>
								<input id="reg-nama" name="nama" type="text" required minlength="3" autocomplete="name" placeholder="<?php esc_attr_e( 'Masukkan nama lengkap Anda', 'fresh' ); ?>">
							</p>
							<p class="field">
								<label for="reg-jabatan"><?php esc_html_e( 'Jabatan', 'fresh' ); ?></label>
								<input id="reg-jabatan" name="jabatan" type="text" autocomplete="organization-title" placeholder="<?php esc_attr_e( 'Contoh: HSE Manager', 'fresh' ); ?>">
							</p>
							<p class="field">
								<label for="reg-email"><?php esc_html_e( 'Email', 'fresh' ); ?> <span class="req" aria-hidden="true">*</span></label>
								<input id="reg-email" name="email" type="email" required autocomplete="email" placeholder="<?php esc_attr_e( 'Masukkan email Anda', 'fresh' ); ?>">
							</p>
							<p class="field">
								<label for="reg-hp"><?php esc_html_e( 'No Hp', 'fresh' ); ?> <span class="req" aria-hidden="true">*</span></label>
								<input id="reg-hp" name="hp" type="tel" required inputmode="tel" autocomplete="tel" pattern="(\+62|62|0)8[0-9]{7,12}" placeholder="<?php esc_attr_e( 'Contoh: 081234567890', 'fresh' ); ?>">
							</p>
						</div>
					</fieldset>

					<fieldset class="reg-step" data-step="3" data-name="<?php echo esc_attr( $fresh_steps[3][0] ); ?>">
						<legend class="reg-legend"><?php echo esc_html( $fresh_steps[3][1] ); ?></legend>
						<p class="field field-wide">
							<label for="reg-kebutuhan"><?php esc_html_e( 'Catatan kebutuhan (opsional)', 'fresh' ); ?></label>
							<textarea id="reg-kebutuhan" name="kebutuhan" rows="3" maxlength="1500" placeholder="<?php esc_attr_e( 'Contoh: preferensi jadwal, lokasi in-house, kebutuhan sertifikasi khusus', 'fresh' ); ?>" data-autogrow></textarea>
						</p>
						<dl class="reg-summary" data-summary></dl>
					</fieldset>

					<div class="reg-actions">
						<button class="btn btn-outline reg-back" type="button" data-prev hidden><?php echo fresh_icon( 'chev-l', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php esc_html_e( 'Sebelumnya', 'fresh' ); ?></button>
						<button class="btn btn-primary reg-next" type="button" data-next><?php esc_html_e( 'Selanjutnya', 'fresh' ); ?><?php echo fresh_icon( 'chev-r', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
						<button class="btn btn-primary reg-next" type="submit" data-submit hidden><?php esc_html_e( 'Kirim Pendaftaran', 'fresh' ); ?></button>
					</div>
					<p class="reg-draft" data-draft-note hidden><?php echo fresh_icon( 'info', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php esc_html_e( 'Isian sebelumnya dipulihkan otomatis.', 'fresh' ); ?></span> <button type="button" class="link-btn" data-draft-clear><?php esc_html_e( 'Mulai dari awal', 'fresh' ); ?></button></p>
				</form>
			</div>
		</div>
	</div>
</section>
<?php
get_footer();
