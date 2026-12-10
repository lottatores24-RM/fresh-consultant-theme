<?php
/**
 * Template Name: Tentang Kami
 *
 * Halaman tambahan di luar desain HRD. Teks utama bisa diubah dari editor
 * halaman; bagian angka, keunggulan, dan sertifikasi adalah blok tema.
 *
 * @package Fresh
 */

defined( 'ABSPATH' ) || exit;

get_header();

$fresh_count = (int) wp_count_posts( 'pelatihan' )->publish;
fresh_page_head(
	__( 'Tentang Kami', 'fresh' ),
	__( 'Mitra Pelatihan & Sertifikasi K3 Terpercaya', 'fresh' ),
	has_excerpt() ? get_the_excerpt() : ''
);
?>
<section class="about">
	<div class="container about-grid">
		<div class="about-text det-prose" data-reveal>
			<h2><?php esc_html_e( 'Siapa kami', 'fresh' ); ?></h2>
			<?php
			while ( have_posts() ) :
				the_post();
				the_content();
			endwhile;
			?>
			<p><?php esc_html_e( 'Kami percaya keselamatan kerja dimulai dari orang-orang yang kompeten. Karena itu setiap program dirancang praktis, berbasis kasus nyata di lapangan, dan dibawakan instruktur yang berpengalaman di industri.', 'fresh' ); ?></p>
		</div>
		<figure class="about-photo" data-reveal>
			<img src="<?php echo esc_url( fresh_img( 'pelatihan-default.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Dua pekerja konstruksi meninjau rencana kerja', 'fresh' ); ?>" width="976" height="712" loading="lazy">
		</figure>
	</div>

	<div class="container">
		<ul class="about-stats">
			<?php
			$fresh_stats = array(
				array( '15+', __( 'Tahun pengalaman', 'fresh' ) ),
				array( (string) $fresh_count, __( 'Program pelatihan aktif', 'fresh' ) ),
				array( '5.000+', __( 'Alumni peserta', 'fresh' ) ),
				array( '300+', __( 'Perusahaan klien', 'fresh' ) ),
			);
			foreach ( $fresh_stats as $fresh_s ) :
				?>
				<li data-reveal><strong><?php echo esc_html( $fresh_s[0] ); ?></strong><span><?php echo esc_html( $fresh_s[1] ); ?></span></li>
			<?php endforeach; ?>
		</ul>
		<p class="about-note"><?php esc_html_e( '*Angka pencapaian adalah contoh untuk keperluan demo tema.', 'fresh' ); ?></p>
	</div>
</section>

<section class="pel-group pel-group--alt about-why">
	<div class="container">
		<h2 class="pel-group-title"><?php esc_html_e( 'Kenapa memilih FRESH Consultant', 'fresh' ); ?></h2>
		<div class="why-grid">
			<?php
			$fresh_why = array(
				array( 'check', __( 'Bersertifikat resmi', 'fresh' ), __( 'Program pembinaan bersama KEMNAKER RI dengan sertifikat yang diakui secara nasional.', 'fresh' ) ),
				array( 'users', __( 'Instruktur praktisi', 'fresh' ), __( 'Instruktur berpengalaman di lapangan, bukan sekadar membacakan materi.', 'fresh' ) ),
				array( 'calendar', __( 'Jadwal fleksibel', 'fresh' ), __( 'Kelas reguler online maupun tatap muka, atau in-house sesuai jadwal perusahaan.', 'fresh' ) ),
				array( 'book', __( 'Materi aplikatif', 'fresh' ), __( 'Studi kasus dan praktik langsung agar ilmu bisa diterapkan sejak hari pertama.', 'fresh' ) ),
			);
			foreach ( $fresh_why as $fresh_w ) :
				?>
				<div class="why-card" data-reveal>
					<span class="why-icon"><?php echo fresh_icon( $fresh_w[0], 24 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					<h3><?php echo esc_html( $fresh_w[1] ); ?></h3>
					<p><?php echo esc_html( $fresh_w[2] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
	<svg class="pel-group-deco" viewBox="0 0 400 260" aria-hidden="true" focusable="false"><circle cx="330" cy="250" r="150" fill="none" stroke="currentColor" stroke-width="22"/><circle cx="420" cy="150" r="150" fill="none" stroke="currentColor" stroke-width="22"/></svg>
</section>

<section class="about-cert">
	<div class="container about-cert-inner">
		<div>
			<h2><?php esc_html_e( 'Terdaftar & tersertifikasi', 'fresh' ); ?></h2>
			<p><?php esc_html_e( 'Terdaftar di ALPK3 Indonesia serta menerapkan sistem manajemen mutu ISO 9001:2015 dan K3 ISO 45001:2018.', 'fresh' ); ?></p>
		</div>
		<div class="about-badges">
			<img src="<?php echo esc_url( fresh_img( 'badge-alpk3.png' ) ); ?>" alt="ALPK3 Indonesia" width="140" height="48" loading="lazy">
			<img src="<?php echo esc_url( fresh_img( 'badge-iso-9001.png' ) ); ?>" alt="ISO 9001:2015" width="48" height="48" loading="lazy">
			<img src="<?php echo esc_url( fresh_img( 'badge-iso-45001.png' ) ); ?>" alt="ISO 45001:2018" width="48" height="48" loading="lazy">
		</div>
	</div>
</section>

<section class="cta-band">
	<div class="container cta-inner">
		<div>
			<h2><?php esc_html_e( 'Siap tingkatkan kompetensi tim Anda?', 'fresh' ); ?></h2>
			<p><?php esc_html_e( 'Pilih program yang sesuai atau konsultasikan kebutuhan pelatihan perusahaan Anda.', 'fresh' ); ?></p>
		</div>
		<div class="cta-actions">
			<a class="btn btn-light" href="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ); ?>"><?php esc_html_e( 'Lihat Program Pelatihan', 'fresh' ); ?></a>
			<a class="btn btn-ghost" href="<?php echo esc_url( home_url( '/kontak/' ) ); ?>"><?php esc_html_e( 'Hubungi Kami', 'fresh' ); ?></a>
		</div>
	</div>
</section>
<?php
get_footer();
