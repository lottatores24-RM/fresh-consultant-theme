<?php
/**
 * Perintah WP-CLI untuk mengisi konten demo sesuai desain.
 *
 *   wp fresh seed
 *
 * Aman dijalankan berulang (konten dengan slug yang sama dilewati).
 *
 * @package Fresh
 */

defined( 'ABSPATH' ) || exit;

/**
 * Konten demo FRESH Consultant.
 */
class Fresh_Seed_Command {

	/**
	 * ID lampiran foto pelatihan default.
	 *
	 * @var int
	 */
	private $thumb = 0;

	/**
	 * Mengisi pelatihan, taksonomi, halaman, dan menu.
	 *
	 * @param array $args       Argumen posisi.
	 * @param array $assoc_args Argumen bernama.
	 */
	public function seed( $args, $assoc_args ) {
		require_once ABSPATH . 'wp-admin/includes/image.php';
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';

		$this->thumb = $this->import_image( FRESH_DIR . '/assets/img/pelatihan-default.jpg', 'fresh-pelatihan-default', 'Dua pekerja konstruksi meninjau tablet di depan gedung' );
		$terms       = $this->seed_terms();
		$this->seed_pelatihan( $terms );
		$pages = $this->seed_pages();
		$this->seed_menus( $pages, $terms );
		$this->seed_artikel();
		$this->seed_aktivitas();
		update_option( 'blogdescription', 'Pelatihan & Sertifikasi K3' );
		flush_rewrite_rules();
		WP_CLI::success( 'Konten demo FRESH Consultant selesai dibuat.' );
	}

	/**
	 * Impor gambar ke Media Library (sekali saja).
	 *
	 * @param string $file Path berkas.
	 * @param string $slug Slug lampiran.
	 * @param string $alt  Teks alternatif.
	 * @return int
	 */
	private function import_image( $file, $slug, $alt ) {
		$found = get_posts(
			array(
				'post_type'   => 'attachment',
				'name'        => $slug,
				'numberposts' => 1,
				'fields'      => 'ids',
			)
		);
		if ( $found ) {
			return (int) $found[0];
		}
		$tmp = wp_tempnam( basename( $file ) );
		copy( $file, $tmp );
		$id = media_handle_sideload(
			array(
				'name'     => $slug . '.jpg',
				'tmp_name' => $tmp,
			),
			0,
			$alt,
			array( 'post_name' => $slug )
		);
		if ( is_wp_error( $id ) ) {
			WP_CLI::warning( $id->get_error_message() );
			return 0;
		}
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
		return (int) $id;
	}

	/**
	 * Taksonomi filter.
	 *
	 * @return array<string, array<string,int>>
	 */
	private function seed_terms() {
		$list = array(
			'kategori_pelatihan' => array( 'K3 & Safety', 'Lingkungan', 'Sistem Manajemen', 'Operator & Teknik' ),
			'metode'             => array( 'Online', 'Tatap Muka (Offline)' ),
			'sertifikasi'        => array( 'Sertifikasi', 'Non Sertifikasi' ),
			'lokasi'             => array( 'Yogyakarta', 'Jakarta', 'Surabaya', 'Semarang', 'Bandung' ),
		);
		$out  = array();
		foreach ( $list as $tax => $names ) {
			foreach ( $names as $name ) {
				$t = term_exists( $name, $tax );
				if ( ! $t ) {
					$t = wp_insert_term( $name, $tax );
				}
				$out[ $tax ][ $name ] = (int) $t['term_id'];
			}
		}
		return $out;
	}

	/**
	 * Pelatihan demo: 1 pelatihan lengkap sesuai desain 1.2 + variasi lainnya.
	 *
	 * @param array $terms Term ID per taksonomi.
	 */
	private function seed_pelatihan( $terms ) {
		$syarat_kemnaker = "Berpendidikan sekurang-kurangnya berpendidikan SD\nBerbadan sehat\nBerkelakuan baik\nBekerja penuh di instansi yang bersangkutan";
		$fasilitas       = "Training Kit\nHandout\nSertifikat\n1x Makan Siang & 2x Coffee Break\nSouvenir";
		$metode          = "Pre Test\nPresentation\nDiscussion\nCase Study\nPost Test\nEvaluation";

		$tkbt_modul = implode(
			"\n",
			array(
				'Kelompok Dasar | Peraturan Perundang-Undangan K3 dalam Pekerjaan Pada Ketinggian | 2',
				'Kelompok Inti | Karakteristik Lantai Kerja Tetap dan Lantai Kerja Sementara | 1',
				'Kelompok Inti | Alat Pencegah dan Penahan Jatuh Kolektif serta Alat Pembatas Gerak | 1',
				'Kelompok Inti | Prinsip Penerapan Faktor Jatuh | 1',
				'Kelompok Inti | Teori dan Praktek Bergerak Horizontal atau Vertikal Menggunakan Struktur Bangunan | 4',
				'Kelompok Inti | Teori dan Praktek Teknik Bekerja Aman pada Struktur Bangunan dan Bekerja dengan Posisi Miring dan Struktur Miring | 1',
				'Kelompok Inti | Teori dan Praktek Teknik Menaikkan dan Menurunkan Barang dengan Sistem Katrol | 1',
				'Kelompok Penunjang | Teori dan Praktek Upaya Penyelamatan dalam Keadaan Darurat | 2',
			)
		);
		$tkbt_about = "Terjatuh dari ketinggian adalah salah satu penyebab kematian paling umum di lokasi konstruksi, tetapi dalam setiap jenis usaha, bekerja di ketinggian adalah kegiatan berisiko tinggi. Bekerja dari tangga, perancah, dan platform adalah contoh yang jelas, tetapi ada banyak kegiatan yang lebih di mana orang dituntut untuk bekerja di ketinggian. Contohnya termasuk bekerja pada atap dan di atas tangki, lubang, dan struktur. Bahkan mengganti lampu langit-langit di kantor melibatkan bekerja di ketinggian. Pelatihan Kesadaran \"Bekerja di Ketinggian\" dirancang untuk menyediakan personel dengan kemampuan untuk mengenali potensi cedera serius saat bekerja di ketinggian dan menentukan metode aman yang tersedia untuk meminimalkan risiko. Mengurangi kecelakaan di tempat kerja adalah praktik manajemen yang baik. Bukan hanya membuat tenaga kerja Anda bahagia, tetapi Anda juga akan menghemat uang melalui meningkatnya output dan berkurangnya risiko denda serta klaim kompensasi. Aktivitas kerja banyak yang melibatkan bekerja di ketinggian. Pelatihan ini dirancang untuk membekali pekerja dengan pengetahuan dan keterampilan untuk bekerja dengan aman dalam setiap situasi ketinggian.";

		$items = array(
			array(
				'slug'    => 'pembinaan-sertifikasi-tkbt-tingkat-2',
				'title'   => 'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 by KEMNAKER RI',
				'about'   => $tkbt_about,
				'kat'     => 'K3 & Safety',
				'met'     => 'Tatap Muka (Offline)',
				'ser'     => 'Sertifikasi',
				'lok'     => 'Yogyakarta',
				'mulai'   => '2026-09-02',
				'selesai' => '2026-09-04',
				'cert'    => 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)',
				'modul'   => $tkbt_modul,
				'jadwal'  => "2026-08-12 | 2026-08-16 | - | Yogyakarta\n2026-10-14 | 2026-10-16 | Hotel Tentrem | Yogyakarta",
			),
		);

		// Variasi pelatihan lain (judul nyata bidang K3, dipakai untuk kartu & filter).
		$catalog = array(
			array( 'Pelatihan Ahli K3 Umum', 'K3 & Safety', 'Sertifikasi', 'Termasuk Sertifikat & Lisensi Ahli K3 Umum KEMNAKER RI' ),
			array( 'Pelatihan Ahli K3 Listrik', 'K3 & Safety', 'Sertifikasi', 'Termasuk Sertifikat Kompetensi Ahli K3 Listrik KEMNAKER RI' ),
			array( 'Petugas Pertolongan Pertama pada Kecelakaan (P3K)', 'K3 & Safety', 'Sertifikasi', 'Termasuk Sertifikat & Lisensi Petugas P3K KEMNAKER RI' ),
			array( 'Petugas Peran Kebakaran Kelas D', 'K3 & Safety', 'Sertifikasi', 'Termasuk Sertifikat Petugas Peran Kebakaran KEMNAKER RI' ),
			array( 'Operator Forklift Kelas II', 'Operator & Teknik', 'Sertifikasi', 'Termasuk Surat Izin Operator (SIO) KEMNAKER RI' ),
			array( 'Juru Ikat (Rigger) Tingkat II', 'Operator & Teknik', 'Sertifikasi', 'Termasuk Sertifikat Kompetensi Rigger KEMNAKER RI' ),
			array( 'Ahli K3 Kimia', 'K3 & Safety', 'Sertifikasi', 'Termasuk Sertifikat & Lisensi Ahli K3 Kimia KEMNAKER RI' ),
			array( 'Auditor SMK3 PP 50 Tahun 2012', 'Sistem Manajemen', 'Sertifikasi', 'Termasuk Sertifikat Auditor SMK3' ),
			array( 'Supervisor Perancah (Scaffolding)', 'Operator & Teknik', 'Sertifikasi', 'Termasuk Sertifikat Kompetensi Scaffolding KEMNAKER RI' ),
			array( 'Operator Pesawat Uap Kelas II', 'Operator & Teknik', 'Sertifikasi', 'Termasuk Surat Izin Operator (SIO) KEMNAKER RI' ),
			array( 'Ahli K3 Konstruksi Muda', 'K3 & Safety', 'Sertifikasi', 'Termasuk Sertifikat Kompetensi Kerja (SKK) LPJK' ),
			array( 'Petugas K3 Ruang Terbatas (Confined Space)', 'K3 & Safety', 'Sertifikasi', 'Termasuk Sertifikat Kompetensi KEMNAKER RI' ),
			array( 'Teknisi K3 Listrik', 'Operator & Teknik', 'Sertifikasi', 'Termasuk Sertifikat Kompetensi Teknisi K3 Listrik' ),
			array( 'Operator Crane Mobil Kelas II', 'Operator & Teknik', 'Sertifikasi', 'Termasuk Surat Izin Operator (SIO) KEMNAKER RI' ),
			array( 'Ahli K3 Lingkungan Kerja', 'Lingkungan', 'Sertifikasi', 'Termasuk Sertifikat & Lisensi Ahli K3 Lingkungan Kerja' ),
			array( 'Basic Safety Training', 'K3 & Safety', 'Non Sertifikasi', '' ),
			array( 'Identifikasi Bahaya & Penilaian Risiko (HIRADC)', 'K3 & Safety', 'Non Sertifikasi', '' ),
			array( 'Awareness ISO 45001:2018', 'Sistem Manajemen', 'Non Sertifikasi', '' ),
			array( 'Internal Audit ISO 9001:2015', 'Sistem Manajemen', 'Non Sertifikasi', '' ),
			array( 'Tanggap Darurat & Evakuasi', 'K3 & Safety', 'Non Sertifikasi', '' ),
			array( 'Pengelolaan Limbah B3', 'Lingkungan', 'Non Sertifikasi', '' ),
			array( 'Defensive Driving Training', 'K3 & Safety', 'Non Sertifikasi', '' ),
			array( 'Ergonomi di Tempat Kerja', 'K3 & Safety', 'Non Sertifikasi', '' ),
			array( 'Investigasi Kecelakaan Kerja', 'K3 & Safety', 'Non Sertifikasi', '' ),
			array( 'Awareness ISO 14001:2015', 'Lingkungan', 'Non Sertifikasi', '' ),
			array( 'Job Safety Analysis (JSA)', 'K3 & Safety', 'Non Sertifikasi', '' ),
			array( 'Lock Out Tag Out (LOTO)', 'Operator & Teknik', 'Non Sertifikasi', '' ),
			array( 'Keselamatan Bekerja di Ketinggian (Awareness)', 'K3 & Safety', 'Non Sertifikasi', '' ),
			array( 'Manajemen Risiko K3 untuk Supervisor', 'Sistem Manajemen', 'Non Sertifikasi', '' ),
			array( 'Pengendalian Kebisingan & Getaran', 'Lingkungan', 'Non Sertifikasi', '' ),
		);
		$cities  = array( 'Yogyakarta', 'Yogyakarta', 'Jakarta', 'Surabaya', 'Semarang', 'Bandung' );
		$methods = array( 'Online', 'Online', 'Tatap Muka (Offline)' );
		foreach ( $catalog as $i => $c ) {
			$start   = gmdate( 'Y-m-d', strtotime( '2027-01-12 +' . ( ( $i * 9 ) % 150 ) . ' days' ) );
			$items[] = array(
				'slug'    => sanitize_title( $c[0] ),
				'title'   => $c[0],
				'about'   => sprintf( 'Program %1$s membekali peserta dengan pemahaman regulasi, teknik pengendalian risiko, dan praktik kerja aman yang dapat langsung diterapkan di perusahaan. Materi disampaikan oleh instruktur berpengalaman dengan studi kasus industri nyata.', $c[0] ),
				'kat'     => $c[1],
				'met'     => $methods[ $i % 3 ],
				'ser'     => $c[2],
				'lok'     => $cities[ $i % count( $cities ) ],
				'mulai'   => $start,
				'selesai' => gmdate( 'Y-m-d', strtotime( $start . ' +' . ( 'Sertifikasi' === $c[2] ? 4 : 1 ) . ' days' ) ),
				'cert'    => $c[3],
				'modul'   => "Kelompok Dasar | Peraturan Perundang-Undangan K3 | 2\nKelompok Dasar | Kebijakan dan Sistem Manajemen K3 | 2\nKelompok Inti | Identifikasi Bahaya dan Pengendalian Risiko | 4\nKelompok Inti | Praktik Lapangan dan Studi Kasus | 4\nKelompok Penunjang | Evaluasi dan Ujian Akhir | 2",
				'jadwal'  => '',
			);
		}

		$n = 0;
		foreach ( $items as $k => $p ) {
			if ( get_page_by_path( $p['slug'], OBJECT, 'pelatihan' ) ) {
				continue;
			}
			$id = wp_insert_post(
				array(
					'post_type'    => 'pelatihan',
					'post_status'  => 'publish',
					'post_name'    => $p['slug'],
					'post_title'   => $p['title'],
					'post_content' => '<p>' . $p['about'] . '</p>',
					'post_excerpt' => wp_trim_words( $p['about'], 24, '…' ),
					'post_date'    => gmdate( 'Y-m-d H:i:s', time() - $k * HOUR_IN_SECONDS ),
				)
			);
			wp_set_object_terms( $id, $terms['kategori_pelatihan'][ $p['kat'] ], 'kategori_pelatihan' );
			wp_set_object_terms( $id, $terms['metode'][ $p['met'] ], 'metode' );
			wp_set_object_terms( $id, $terms['sertifikasi'][ $p['ser'] ], 'sertifikasi' );
			wp_set_object_terms( $id, $terms['lokasi'][ $p['lok'] ], 'lokasi' );
			$meta = array(
				'_fr_mulai'      => $p['mulai'],
				'_fr_selesai'    => $p['selesai'],
				'_fr_sertifikat' => $p['cert'],
				'_fr_modul'      => $p['modul'],
				'_fr_syarat'     => $syarat_kemnaker,
				'_fr_fasilitas'  => $fasilitas,
				'_fr_metode'     => $metode,
				'_fr_jadwal'     => $p['jadwal'],
			);
			foreach ( $meta as $key => $val ) {
				if ( '' !== $val ) {
					update_post_meta( $id, $key, $val );
				}
			}
			if ( $this->thumb ) {
				set_post_thumbnail( $id, $this->thumb );
			}
			++$n;
		}
		WP_CLI::log( 'Pelatihan baru: ' . $n );
	}

	/**
	 * Halaman statis.
	 *
	 * @return array<string,int>
	 */
	private function seed_pages() {
		$pages = array(
			'beranda'               => array( 'Beranda', '', '' ),
			'tentang-kami'          => array( 'Tentang Kami', 'Mitra pelatihan dan sertifikasi K3 terpercaya sejak 2010.', '<p>PT FRESH GALANG MANDIRI (FRESH Consultant) adalah lembaga pelatihan dan konsultan K3 di Yogyakarta yang terdaftar di ALPK3 Indonesia dan tersertifikasi ISO 9001:2015 serta ISO 45001:2018. Kami membantu perusahaan menyiapkan tenaga kerja yang kompeten dan bersertifikat melalui program pembinaan bersama KEMNAKER RI.</p>' ),
			'artikel'               => array( 'Artikel', '', '' ),
			'aktivitas'             => array( 'Aktivitas', 'Dokumentasi kegiatan pelatihan dan sertifikasi bersama klien kami.', '<p>Halaman ini berisi dokumentasi kegiatan pelatihan. (Konten contoh untuk keperluan tes.)</p>' ),
			'kontak'                => array( 'Kontak', 'Konsultasikan kebutuhan pelatihan perusahaan Anda.', '' ),
			'pendaftaran-pelatihan' => array( 'Pendaftaran Pelatihan', '', '' ),
		);
		$ids   = array();
		foreach ( $pages as $slug => $p ) {
			$page = get_page_by_path( $slug );
			if ( $page ) {
				$ids[ $slug ] = $page->ID;
				continue;
			}
			$ids[ $slug ] = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_name'    => $slug,
					'post_title'   => $p[0],
					'post_excerpt' => $p[1],
					'post_content' => $p[2],
				)
			);
		}
		update_post_meta( $ids['pendaftaran-pelatihan'], '_wp_page_template', 'page-pendaftaran.php' );
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['beranda'] );
		update_option( 'page_for_posts', $ids['artikel'] );
		foreach ( array( 'sample-page', 'contoh-halaman' ) as $s ) {
			$sp = get_page_by_path( $s );
			if ( $sp ) {
				wp_trash_post( $sp->ID );
			}
		}
		return $ids;
	}

	/**
	 * Menu utama (dengan sub-menu kategori pelatihan) & menu footer.
	 *
	 * @param array $pages Halaman.
	 * @param array $terms Term.
	 */
	private function seed_menus( $pages, $terms ) {
		update_post_meta( $pages['tentang-kami'], '_wp_page_template', 'page-tentang.php' );
		update_post_meta( $pages['aktivitas'], '_wp_page_template', 'page-aktivitas.php' );
		$loc = get_theme_mod( 'nav_menu_locations', array() );
		if ( ! empty( $loc['primary'] ) && wp_get_nav_menu_object( $loc['primary'] ) ) {
			return;
		}
		$page_item = fn( $menu, $slug, $parent = 0 ) => wp_update_nav_menu_item(
			$menu,
			0,
			array(
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $pages[ $slug ],
				'menu-item-type'      => 'post_type',
				'menu-item-parent-id' => $parent,
				'menu-item-status'    => 'publish',
			)
		);

		$main = wp_create_nav_menu( 'Menu Utama' );
		$page_item( $main, 'beranda' );
		$page_item( $main, 'tentang-kami' );
		$pel = wp_update_nav_menu_item( $main, 0, array( 'menu-item-title' => 'Pelatihan', 'menu-item-object' => 'pelatihan', 'menu-item-type' => 'post_type_archive', 'menu-item-status' => 'publish' ) );
		wp_update_nav_menu_item( $main, 0, array( 'menu-item-title' => 'Semua Program Pelatihan', 'menu-item-object' => 'pelatihan', 'menu-item-type' => 'post_type_archive', 'menu-item-parent-id' => $pel, 'menu-item-status' => 'publish' ) );
		foreach ( $terms['kategori_pelatihan'] as $name => $tid ) {
			wp_update_nav_menu_item(
				$main,
				0,
				array(
					'menu-item-title'     => $name,
					'menu-item-url'       => add_query_arg( 'kategori', get_term( $tid )->slug, home_url( '/pelatihan/' ) ),
					'menu-item-type'      => 'custom',
					'menu-item-parent-id' => $pel,
					'menu-item-status'    => 'publish',
				)
			);
		}
		wp_update_nav_menu_item( $main, 0, array( 'menu-item-title' => 'Pendaftaran Pelatihan', 'menu-item-object' => 'page', 'menu-item-object-id' => $pages['pendaftaran-pelatihan'], 'menu-item-type' => 'post_type', 'menu-item-parent-id' => $pel, 'menu-item-status' => 'publish' ) );
		$page_item( $main, 'artikel' );
		$page_item( $main, 'aktivitas' );
		$page_item( $main, 'kontak' );

		$foot = wp_create_nav_menu( 'Menu Footer' );
		foreach ( array( 'beranda', 'tentang-kami', 'kontak', 'artikel', 'aktivitas' ) as $slug ) {
			$page_item( $foot, $slug );
		}
		set_theme_mod(
			'nav_menu_locations',
			array(
				'primary' => $main,
				'footer'  => $foot,
			)
		);
	}

	/**
	 * Tiga foto yang tersedia (dari desain) untuk artikel & aktivitas.
	 *
	 * @return int[]
	 */
	private function photos() {
		return array_values(
			array_filter(
				array(
					$this->thumb,
					$this->import_image( FRESH_DIR . '/assets/img/hero-pelatihan.jpg', 'fresh-foto-pelatihan-kelas', 'Instruktur dan peserta berdiskusi di lokasi proyek' ),
					$this->import_image( FRESH_DIR . '/assets/img/daftar-panel.jpg', 'fresh-foto-peserta-tablet', 'Peserta pelatihan memakai helm dan kacamata keselamatan' ),
				)
			)
		);
	}

	/**
	 * Artikel contoh seputar K3.
	 */
	private function seed_artikel() {
		$cats = array();
		foreach ( array( 'Tips K3', 'Regulasi', 'Sertifikasi' ) as $c ) {
			$t            = term_exists( $c, 'category' );
			$t            = $t ? $t : wp_insert_term( $c, 'category' );
			$cats[ $c ] = (int) $t['term_id'];
		}
		$photos = $this->photos();
		$items  = array(
			array( 'apd-wajib-bekerja-di-ketinggian', '5 APD Wajib Saat Bekerja di Ketinggian', 'Tips K3', 'Bekerja di ketinggian menuntut perlengkapan yang tepat. Kenali lima alat pelindung diri yang wajib digunakan sebelum naik ke perancah atau atap.', array( 'Full body harness dengan dua lanyard, supaya pekerja tetap terhubung ke titik tambat saat berpindah posisi.', 'Helm keselamatan dengan tali dagu, karena helm tanpa tali mudah terlepas ketika pekerja terjatuh atau membungkuk.', 'Sepatu keselamatan bersol antiselip untuk menjaga pijakan pada permukaan licin atau miring.', 'Sarung tangan kerja yang memberi cengkeraman kuat saat memanjat dan memegang material.', 'Rompi reflektif agar pekerja mudah terlihat oleh operator alat berat dan rekan kerja.' ), 'Ingat: APD adalah lapisan perlindungan terakhir. Rencana kerja, pemasangan pagar pengaman, dan pemeriksaan peralatan tetap harus dilakukan sebelum pekerjaan dimulai.' ),
			array( 'beda-ahli-k3-umum-dan-ahli-k3-listrik', 'Beda Ahli K3 Umum dan Ahli K3 Listrik: Mana yang Dibutuhkan Perusahaan Anda?', 'Sertifikasi', 'Keduanya sama-sama ditunjuk Kemnaker, tetapi ruang lingkup tugasnya berbeda. Ini cara memilih sertifikasi yang paling sesuai.', array( 'Ahli K3 Umum mengawasi penerapan K3 secara menyeluruh: identifikasi bahaya, investigasi kecelakaan, hingga penyusunan program K3 perusahaan.', 'Ahli K3 Listrik berfokus pada instalasi listrik: pemeriksaan, pengujian, dan pengawasan keselamatan sistem kelistrikan.', 'Perusahaan dengan risiko utama di area produksi umum biasanya memulai dari Ahli K3 Umum.', 'Perusahaan dengan instalasi listrik besar, seperti pabrik atau gedung bertingkat, sebaiknya juga memiliki Ahli K3 Listrik.' ), 'Konsultasikan profil risiko perusahaan Anda kepada tim kami untuk menentukan kombinasi sertifikasi yang paling efisien.' ),
			array( 'langkah-menyusun-hiradc', 'Langkah Praktis Menyusun HIRADC untuk Pemula', 'Tips K3', 'HIRADC membantu perusahaan memetakan bahaya, menilai risiko, dan menentukan pengendalian. Berikut alur sederhananya.', array( 'Uraikan setiap aktivitas kerja menjadi langkah-langkah kecil.', 'Identifikasi bahaya pada tiap langkah, misalnya terjatuh, tersengat listrik, atau terpapar bahan kimia.', 'Nilai risiko berdasarkan kemungkinan dan keparahan dampaknya.', 'Tentukan pengendalian mengikuti hierarki: eliminasi, substitusi, rekayasa, administrasi, lalu APD.', 'Tinjau ulang HIRADC secara berkala atau setiap ada perubahan proses.' ), 'Dokumen HIRADC yang baik adalah dokumen hidup yang benar-benar dipakai di lapangan, bukan sekadar arsip.' ),
			array( 'mengenal-smk3', 'Mengenal SMK3 dan Manfaatnya bagi Perusahaan', 'Regulasi', 'Sistem Manajemen K3 (SMK3) membantu perusahaan mengelola keselamatan secara terstruktur sekaligus memenuhi kewajiban regulasi.', array( 'SMK3 diatur dalam PP Nomor 50 Tahun 2012 tentang Penerapan Sistem Manajemen Keselamatan dan Kesehatan Kerja.', 'Penerapannya mencakup penetapan kebijakan, perencanaan, pelaksanaan, pemantauan, serta peninjauan kinerja K3.', 'Manfaatnya: angka kecelakaan menurun, produktivitas meningkat, dan kepercayaan klien bertambah.', 'Audit SMK3 dapat menjadi bukti komitmen perusahaan saat mengikuti tender.' ), 'Tim auditor kami siap mendampingi perusahaan Anda dari tahap persiapan hingga audit.' ),
			array( 'tips-lulus-ujian-sertifikasi-kemnaker', 'Tips Lulus Ujian Sertifikasi K3 Kemnaker', 'Sertifikasi', 'Ujian sertifikasi menguji pemahaman regulasi dan praktik. Persiapan yang tepat membuat peluang lulus jauh lebih besar.', array( 'Pelajari kembali regulasi dasar, terutama UU Nomor 1 Tahun 1970 tentang Keselamatan Kerja.', 'Ikuti sesi praktik dengan sungguh-sungguh karena penilaian tidak hanya teori.', 'Kerjakan latihan soal dari modul setiap selesai materi.', 'Jaga kondisi tubuh: tidur cukup sebelum hari ujian dan datang tepat waktu.' ), 'Instruktur kami menyediakan sesi tanya jawab tambahan menjelang ujian untuk peserta yang membutuhkan.' ),
			array( 'budaya-k3-di-tempat-kerja', 'Membangun Budaya K3 Dimulai dari Hal Kecil', 'Tips K3', 'Budaya keselamatan tidak lahir dari poster, tetapi dari kebiasaan sehari-hari yang konsisten di semua level.', array( 'Mulai rapat dengan safety talk singkat selama lima menit.', 'Apresiasi pekerja yang melaporkan kondisi tidak aman.', 'Pastikan pimpinan ikut memakai APD saat meninjau lapangan.', 'Tindak lanjuti setiap laporan agar pekerja percaya laporan mereka didengar.' ), 'Kebiasaan kecil yang dilakukan bersama-sama akan menjadi budaya yang menekan angka kecelakaan secara berkelanjutan.' ),
		);
		$n = 0;
		foreach ( $items as $i => $a ) {
			if ( get_page_by_path( $a[0], OBJECT, 'post' ) ) {
				continue;
			}
			$body  = '<p>' . esc_html( $a[3] ) . '</p><h2>Poin penting</h2><ol>';
			foreach ( $a[4] as $li ) {
				$body .= '<li>' . esc_html( $li ) . '</li>';
			}
			$body .= '</ol><p>' . esc_html( $a[5] ) . '</p>';
			$id    = wp_insert_post(
				array(
					'post_status'   => 'publish',
					'post_name'     => $a[0],
					'post_title'    => $a[1],
					'post_excerpt'  => $a[3],
					'post_content'  => $body,
					'post_category' => array( $cats[ $a[2] ] ),
					'post_date'     => gmdate( 'Y-m-d H:i:s', strtotime( '2026-12-08 09:00 -' . ( $i * 6 ) . ' days' ) ),
				)
			);
			if ( $photos ) {
				set_post_thumbnail( $id, $photos[ $i % count( $photos ) ] );
			}
			++$n;
		}
		WP_CLI::log( 'Artikel baru: ' . $n );
	}

	/**
	 * Dokumentasi aktivitas contoh.
	 */
	private function seed_aktivitas() {
		if ( wp_count_posts( 'aktivitas' )->publish ) {
			return;
		}
		$photos = $this->photos();
		$items  = array(
			array( 'Pembinaan TKBT Tingkat 2 Batch 12', 'Yogyakarta', '2026-11-18', '24', 'Praktik bergerak horizontal dan vertikal menggunakan struktur bangunan bersama instruktur bersertifikat.' ),
			array( 'In-House Training Ahli K3 Umum', 'Semarang', '2026-11-04', '30', 'Pelatihan khusus untuk tim HSE perusahaan konstruksi, dilanjutkan simulasi investigasi kecelakaan.' ),
			array( 'Pelatihan Petugas P3K', 'Jakarta', '2026-10-21', '40', 'Peserta berlatih penanganan luka, pembidaian, dan resusitasi jantung paru.' ),
			array( 'Simulasi Tanggap Darurat Kebakaran', 'Surabaya', '2026-10-07', '55', 'Latihan evakuasi dan penggunaan APAR bersama petugas peran kebakaran.' ),
			array( 'Workshop Penyusunan HIRADC', 'Bandung', '2026-09-23', '18', 'Peserta menyusun HIRADC dari proses kerja nyata di perusahaan masing-masing.' ),
			array( 'Uji Kompetensi Operator Forklift', 'Yogyakarta', '2026-09-09', '16', 'Uji praktik dan teori untuk calon pemegang Surat Izin Operator (SIO).' ),
		);
		foreach ( $items as $i => $a ) {
			$id = wp_insert_post(
				array(
					'post_type'    => 'aktivitas',
					'post_status'  => 'publish',
					'post_title'   => $a[0],
					'post_excerpt' => $a[4],
					'post_date'    => $a[2] . ' 09:00:00',
				)
			);
			update_post_meta( $id, '_fr_akt_lokasi', $a[1] );
			update_post_meta( $id, '_fr_akt_tanggal', $a[2] );
			update_post_meta( $id, '_fr_akt_peserta', $a[3] );
			if ( $photos ) {
				set_post_thumbnail( $id, $photos[ $i % count( $photos ) ] );
			}
		}
		WP_CLI::log( 'Aktivitas: ' . count( $items ) );
	}
}

WP_CLI::add_command( 'fresh', 'Fresh_Seed_Command' );
