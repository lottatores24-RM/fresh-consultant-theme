# FRESH Consultant: Tema WordPress Pelatihan K3

<p>
  <a href="https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/lottatores24-RM/fresh-consultant-theme/main/blueprint.json"><img src="https://img.shields.io/badge/%E2%96%B6%20Live%20Demo-WordPress%20Playground-21759B?style=for-the-badge&logo=wordpress&logoColor=white" alt="Live Demo"></a>
  <img src="https://img.shields.io/badge/WordPress-6.4%2B-21759B?style=for-the-badge&logo=wordpress&logoColor=white" alt="WordPress 6.4+">
  <img src="https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.1+">
</p>

Tema WordPress custom yang dibuat dari 3 desain tes rekrutmen **Fullstack Website Developer, PT Arena Wisata Mandiri**:

| Desain | Halaman | Template |
|---|---|---|
| 1.1 | Program Pelatihan (daftar, cari, filter) | `archive-pelatihan.php` (juga dipakai sebagai beranda) |
| 1.2 | Detail Pelatihan | `single-pelatihan.php` |
| 1.3 | Pendaftaran Pelatihan (3 langkah) | `page-pendaftaran.php` |

Tema ini ditulis dari nol tanpa page builder, tanpa jQuery di sisi pengunjung, dan tanpa plugin wajib. Semua konten (program, jadwal, modul, pendaftar) dikelola dari wp-admin.

> **Live demo:** klik tombol **Live Demo** di atas. WordPress asli akan berjalan langsung di browser lewat WordPress Playground, lengkap dengan tema dan data contoh.
> - Pemuatan pertama ±30–60 detik.
> - Anda otomatis masuk sebagai admin, jadi bisa langsung membuka menu **Pelatihan** dan **Pendaftaran Masuk** di dashboard.
> - Data kembali ke awal setiap kali link dibuka.

---

## Tampilan

| Program Pelatihan (1.1) | Detail Pelatihan (1.2) | Pendaftaran (1.3) |
|---|---|---|
| <img src="docs/screenshots/pelatihan-desktop.png" width="300"> | <img src="docs/screenshots/detail-desktop.png" width="300"> | <img src="docs/screenshots/daftar-desktop.png" width="300"> |

<details>
<summary><b>Tampilan HP (390px) dan tablet (768px)</b></summary>

| | Program | Detail | Pendaftaran |
|---|---|---|---|
| HP | <img src="docs/screenshots/pelatihan-mobile.png" width="180"> | <img src="docs/screenshots/detail-mobile.png" width="180"> | <img src="docs/screenshots/daftar-mobile.png" width="180"> |
| Tablet | <img src="docs/screenshots/pelatihan-tablet.png" width="220"> | <img src="docs/screenshots/detail-tablet.png" width="220"> | <img src="docs/screenshots/daftar-tablet.png" width="220"> |

Halaman tambahan (Artikel, Aktivitas, Tentang Kami, Kontak) ada di [`docs/screenshots/`](docs/screenshots).
</details>

---

## Fitur

### Sesuai desain
- **Program Pelatihan (1.1)**
  - Hero dengan foto, kolom cari, dan 5 dropdown filter: Kategori, Metode, Sertifikasi, Lokasi, Urutkan.
  - Kartu pelatihan dikelompokkan per kategori, dengan pagination bulat per kelompok.
- **Detail Pelatihan (1.2)**
  - Hero dengan catatan sertifikat dan tombol daftar, plus bar info (tanggal, metode, lokasi).
  - Tab menempel (Overview, Kurikulum, Persyaratan, Fasilitas, Training Method, Jadwal) yang otomatis menandai bagian yang sedang dibaca.
  - Modul per kelompok yang bisa dibuka-tutup, lengkap dengan total JP.
  - Tabel jadwal, form pendaftaran di samping, dan daftar pelatihan terkait.
- **Pendaftaran (1.3)**
  - 3 langkah dengan progres: **Informasi Pelatihan** → **Data Penanggung Jawab** → **Kebutuhan & Ringkasan**.
  - Judul pelatihan terisi otomatis dari halaman detail.
- **Header & footer** mengikuti desain.
  - Header transparan di atas foto dan header putih di halaman lain.
  - Footer 4 kolom dengan badge ALPK3/ISO.

### Nilai tambah (bonus yang diminta)
| Bonus | Implementasi |
|---|---|
| **Animasi** | Elemen muncul halus saat di-scroll (IntersectionObserver), indikator menu yang mengikuti kursor, efek parallax lembut di foto hero, hover pada kartu |
| **Transisi** | Hasil filter berganti tanpa memuat ulang halaman (AJAX + `history.pushState`, tombol back tetap jalan); langkah pendaftaran bergeser maju/mundur; modul buka-tutup |
| **Validasi form** | Cek langsung di browser (wajib isi, format email, nomor HP Indonesia `08…/62…/+62…`) **dan** dicek ulang di server; pesan galat tampil di bawah tiap kolom |
| **Notifikasi sukses/gagal** | Toast di pojok layar + kartu terima kasih; pesan khusus bila terlalu sering mengirim; tetap jalan tanpa JavaScript (fallback `admin-post.php`) |

Animasi otomatis dimatikan bila pengguna memilih *reduce motion* di sistemnya.

### Tambahan lain
- **Panel admin yang rapi & efisien**
  - Form "Detail Pelatihan" bertab. Baris modul dan jadwal bisa ditambah, dihapus, dan diseret.
  - Pilihan kategori, metode, sertifikasi, dan lokasi berupa radio.
  - Daftar pelatihan menampilkan foto, jadwal (bisa diurutkan), dan filter.
  - Widget ringkasan di Dasbor, serta halaman login dengan logo FRESH.
- **Pendaftaran Masuk**
  - Setiap kiriman form tersimpan sebagai data privat di wp-admin dan dikirim ke email admin.
  - Ada tombol untuk menghubungi pendaftar lewat WhatsApp.
- **Halaman pelengkap** dengan gaya yang sama: Artikel (+ halaman baca), Aktivitas (galeri + lightbox), Tentang Kami, dan Kontak (peta + form).
- **SEO dasar**: meta description, Open Graph, dan data terstruktur `Course` (JSON-LD). Fitur ini nonaktif otomatis bila Yoast atau Rank Math terpasang.
- **Customizer**: nama perusahaan, alamat, telepon, email, dan media sosial bisa diubah tanpa menyentuh kode.

---

## Cara install

### Opsi A: Upload zip (paling cepat)
1. Unduh [`dist/fresh-consultant.zip`](dist/fresh-consultant.zip).
2. Di wp-admin buka **Tampilan → Tema → Tambah Baru → Unggah Tema**, pilih file zip, lalu **Aktifkan**.
3. Buka **Pengaturan → Permalink**, pilih **Nama pos**, lalu **Simpan**.
4. (Opsional) isi data contoh dengan WP-CLI:
   ```bash
   wp fresh seed
   ```
   Perintah ini membuat 31 program pelatihan, halaman (Beranda, Tentang Kami, Artikel, Aktivitas, Kontak, Pendaftaran), menu, 6 artikel, dan 6 aktivitas. Aman dijalankan berulang kali karena data yang sudah ada tidak diduplikasi.

### Opsi B: Clone repo (untuk pengembangan)
```bash
git clone https://github.com/lottatores24-RM/fresh-consultant-theme.git
# salin / symlink folder tema ke WordPress
cp -r fresh-consultant-theme/fresh-consultant /path/ke/wordpress/wp-content/themes/
cd /path/ke/wordpress
wp theme activate fresh-consultant
wp rewrite structure '/%postname%/' --hard
wp fresh seed
```

### Opsi C: Tanpa install
Buka [Live Demo](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/lottatores24-RM/fresh-consultant-theme/main/blueprint.json). Konfigurasinya ada di [`blueprint.json`](blueprint.json).

**Kebutuhan:** WordPress 6.4+ dan PHP 8.1+. Sudah diuji di WordPress 7.1 dengan PHP 8.3, MySQL 8.4, dan Apache 2.4 (Laragon).

---

## Mengelola konten

| Yang ingin diubah | Tempatnya di wp-admin |
|---|---|
| Program pelatihan, jadwal, modul, syarat, fasilitas | **Pelatihan → Semua Pelatihan** (meta box "Detail Pelatihan") |
| Kategori, metode, sertifikasi, lokasi (isi dropdown filter) | **Pelatihan → Kategori / Metode / Sertifikasi / Lokasi** |
| Data pendaftar & pesan kontak | **Pendaftaran Masuk** |
| Foto kegiatan | **Aktivitas** |
| Nama perusahaan, alamat, kontak, media sosial | **Tampilan → Sesuaikan → Info Perusahaan (Footer)** |
| Menu header & footer | **Tampilan → Menu** |

---

## Struktur folder

```
fresh-consultant-theme/
├── fresh-consultant/          ← folder tema (ini yang dipasang di WordPress)
│   ├── inc/
│   │   ├── setup.php          theme support, menu, ukuran gambar, enqueue
│   │   ├── post-types.php     CPT pelatihan, fr_pendaftaran, aktivitas + taksonomi
│   │   ├── meta.php           field detail pelatihan (register_post_meta + sanitasi)
│   │   ├── archive.php        query, filter, pagination, endpoint AJAX filter
│   │   ├── forms.php          validasi & penyimpanan form, endpoint AJAX form
│   │   ├── admin.php          tampilan wp-admin (meta box bertab, kolom, dasbor, login)
│   │   ├── seo.php            meta description, Open Graph, JSON-LD
│   │   ├── customizer.php     info perusahaan
│   │   ├── template-tags.php  helper tampilan (ikon, tanggal, pagination)
│   │   └── cli-seed.php       perintah `wp fresh seed`
│   ├── template-parts/        kartu pelatihan & artikel
│   ├── assets/css|js|img|admin
│   └── *.php                  template halaman
├── dist/fresh-consultant.zip  tema siap unggah
├── blueprint.json             konfigurasi live demo Playground
├── tools/                     skrip potong aset dari desain, screenshot, build zip
├── docs/screenshots/          screenshot 9 halaman × 3 ukuran
└── AI_LOG.md                  log penggunaan AI per fase
```

---

## Keamanan

- **Form**
  - Nonce WordPress.
  - Honeypot dan waktu isi minimum 3 detik untuk menahan bot.
  - Batas 5 kiriman per 10 menit per IP. IP disimpan dalam bentuk hash HMAC, bukan IP asli.
  - Semua input disanitasi dan divalidasi ulang di server.
- **Output**: semua data yang tampil di-escape (`esc_html`, `esc_attr`, `esc_url`, `wp_kses`).
- **Data pendaftar**: disimpan sebagai post type privat yang tidak bisa diakses publik, tidak bisa dibuat manual dari admin, dan tidak ikut di REST API.
- **Parameter filter di URL**: dicocokkan dengan daftar nilai yang diizinkan sebelum dipakai di query.

---

## Asumsi & keputusan

1. **Langkah 2 dan 3 pendaftaran tidak ada di desain.** Desain 1.3 hanya menampilkan langkah 1, jadi langkah 2 (Data Penanggung Jawab) dan langkah 3 (Kebutuhan & Ringkasan) dibuat dengan gaya yang sama.
2. **Typo di teks desain dirapikan.** Contohnya teks "Tentang Pelatihan" TKBT. Struktur dan isinya tidak diubah.
3. **Beranda memakai halaman Program Pelatihan.** Desain tidak menyertakan halaman beranda terpisah.
4. **Halaman di luar desain** (Artikel, Aktivitas, Tentang Kami, Kontak) dibuat supaya semua link di menu dan footer tidak mengarah ke halaman kosong. Angka di halaman Tentang Kami adalah contoh untuk demo.
5. **Ada penyesuaian kecil demi aksesibilitas.** Beberapa teks abu-abu kecil dibuat sedikit lebih gelap dari desain agar memenuhi kontras WCAG AA.
6. **Aset gambar** (logo, foto, badge) diambil dari PNG desain dengan `tools/extract_assets.py`, termasuk menghapus teks yang menempel di foto.

---

## Pengujian

Pengujian dilakukan manual dan dengan skrip di WordPress lokal:
- **Tampilan**: 9 halaman di desktop (1440px), tablet (768px), dan HP (390px). Tidak ada halaman yang melebar ke samping, lihat [`docs/screenshots/`](docs/screenshots).
- **Link**: crawler mengecek 99 URL internal, semuanya merespons 200. Halaman yang tidak ada merespons 404 dengan halaman khusus.
- **Form**: kiriman kosong, format salah, tanpa nonce (400), bot/honeypot (tidak disimpan), input berisi tag HTML (dibuang), dan kiriman ke-6 dalam 10 menit (429).
- **Filter**: filter gabungan, pencarian, urutan A–Z, pagination AJAX, serta tombol back/forward browser.
- **Error**: tidak ada error JavaScript di console dan tidak ada notice/warning PHP (`WP_DEBUG` aktif).
- **Lighthouse (HP)**
  - Aksesibilitas, Best Practices, dan SEO: 100 di halaman Program Pelatihan dan Kontak.
  - LCP 1,9 detik dan CLS 0 dengan CPU diperlambat 4× dan jaringan 4G.

---

## Penggunaan AI

Tes ini mengizinkan pemakaian AI dengan syarat dijelaskan. Saya memakai **Claude Code (Anthropic)**. Rincian per fase ada di **[AI_LOG.md](AI_LOG.md)**. Setiap commit yang dibantu AI diberi baris `Co-Authored-By: Claude`, jadi bisa dicocokkan dengan riwayat Git.

**Dibantu AI:**
- Menulis kode tema (PHP, CSS, JS).
- Mengukur warna dan font dari PNG desain.
- Skrip pemotong aset dan screenshot.
- Data contoh (`wp fresh seed`).
- Pengujian otomatis dan dokumentasi.

**Yang saya kerjakan sendiri:**
- Menentukan alur kerja: roadmap dulu, daftar fitur disetujui, baru dieksekusi per fase, dan di-push bertahap setelah saya cek.
- Mengecek tiap fase: membandingkan halaman Program, Detail, dan footer dengan desain; mencoba filter, pencarian, menu HP, dan form; login ke wp-admin lalu menambah/mengubah pelatihan.
- Dari pengecekan itu, saya memberi masukan:
  - Meminta animasi hover di menu dan efek pada foto hero, lalu meminta dibuat lebih lembut.
  - Menilai tampilan wp-admin kurang profesional, lalu meminta dirapikan agar lebih efisien digunakan.
  - Menemukan bug tombol "Daftar Pelatihan Sekarang" yang malah membuka arsip. Penyebabnya: parameter `?pelatihan=` bentrok dengan query var WordPress.
  - Melihat halaman Artikel kosong bertuliskan "Arsip", lalu memutuskan halaman pelengkap diisi memakai foto yang sudah ada.

Perbaikan yang lahir dari pengecekan saya tercatat di AI_LOG dan di pesan commit yang ditandai *(permintaan/temuan/masukan Riki)*.

---

## Kredit

- **Desain, logo, nama, dan konten brand:** milik FRESH Consultant / PT FRESH GALANG MANDIRI, diberikan untuk keperluan tes rekrutmen.
- **Kode tema:** Riki Hamdan Sucipto ([@lottatores24-RM](https://github.com/lottatores24-RM)), lisensi GPL v2 atau lebih baru.
- **Font:** Montserrat & Inter (Google Fonts, SIL Open Font License).
