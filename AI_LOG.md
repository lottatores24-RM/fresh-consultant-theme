# Log Penggunaan AI

Tes ini **boleh memakai AI** dengan syarat kandidat menjelaskan bagian mana yang dibantu AI dan apa yang diperbaiki sendiri. File ini dicatat **per fase, bersamaan dengan commit-nya**, supaya bisa dicocokkan dengan riwayat Git.

- **AI yang dipakai:** Claude Code (Anthropic) untuk menulis kode, skrip, dan dokumentasi; dijalankan di laptop dengan WordPress lokal (Laragon).
- **Cara kerja:** saya (Riki) menentukan rencana & prioritas, AI menulis draf kode per fase, lalu saya cek hasilnya di browser terhadap desain, minta perbaikan, atau mengubah sendiri. Setiap commit yang dibantu AI diberi baris `Co-Authored-By: Claude`.

| Fase | Dikerjakan dengan bantuan AI | Dicek / diperbaiki sendiri oleh Riki |
|---|---|---|
| 0. Persiapan | Membaca 3 desain, mengukur warna (`#1d4ea3`, `#000d27`, `#e8eef8`, `#f8fafc`, `#19c357`) & font (Montserrat + Inter), skrip `tools/extract_assets.py` untuk memotong logo/foto dari PNG desain dan menghapus teks yang menempel di foto (inpainting), setup WordPress lokal & Apache | Meminta roadmap dulu sebelum mulai, meninjau & menyetujui daftar fitur serta asumsi yang diusulkan AI (langkah 2–3 pendaftaran dibuat sendiri, typo desain diperbaiki) |
| 1. Header & footer | Header (logo, menu, ikon cari, tombol "Hubungi Kami") dengan 2 varian: transparan di atas foto & putih; dropdown menu, menu HP, overlay pencarian; footer 4 kolom sesuai desain; Customizer info perusahaan; fungsi toast notifikasi; skrip screenshot otomatis | *(menunggu review Riki: bandingkan footer dengan desain 1.1)* |
| 2. Data pelatihan | Custom post type `pelatihan` & `fr_pendaftaran` (privat), taksonomi Kategori/Metode/Sertifikasi/Lokasi, meta box (tanggal, catatan sertifikat, modul per kelompok + JP, persyaratan, fasilitas, training method, jadwal), perintah `wp fresh seed` (31 pelatihan, halaman, menu). Teks "Tentang Pelatihan" TKBT diambil dari desain lalu typo-nya dirapikan | *(menunggu review Riki: cek isi demo & coba tambah 1 pelatihan dari wp-admin)* |
| 3. Program Pelatihan | Template arsip (hero, pencarian, 5 filter dropdown, kelompok Sertifikasi/Non Sertifikasi, kartu, pagination per kelompok), filter AJAX tanpa reload + URL bisa dibagikan + tombol back browser, pencarian langsung saat mengetik. Ukuran font dikalibrasi dengan membandingkan lebar teks di PNG desain (mis. judul hero ternyata 36 px, bukan 32 px) | *(menunggu review Riki: coba filter, pencarian, pagination; bandingkan dengan desain 1.1)* |
