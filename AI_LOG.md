# Log Penggunaan AI

Tes ini **boleh memakai AI** dengan syarat kandidat menjelaskan bagian mana yang dibantu AI dan apa yang diperbaiki sendiri. File ini dicatat **per fase, bersamaan dengan commit-nya**, supaya bisa dicocokkan dengan riwayat Git.

- **AI yang dipakai:** Claude Code (Anthropic) untuk menulis kode, skrip, dan dokumentasi; dijalankan di laptop dengan WordPress lokal (Laragon).
- **Cara kerja:** saya (Riki) menentukan rencana & prioritas, AI menulis draf kode per fase, lalu saya cek hasilnya di browser terhadap desain, minta perbaikan, atau mengubah sendiri. Setiap commit yang dibantu AI diberi baris `Co-Authored-By: Claude`.

| Fase | Dikerjakan dengan bantuan AI | Dicek / diperbaiki sendiri oleh Riki |
|---|---|---|
| 0. Persiapan | Membaca 3 desain, mengukur warna (`#1d4ea3`, `#000d27`, `#e8eef8`, `#f8fafc`, `#19c357`) & font (Montserrat + Inter), skrip `tools/extract_assets.py` untuk memotong logo/foto dari PNG desain dan menghapus teks yang menempel di foto (inpainting), setup WordPress lokal & Apache | Menyusun roadmap & daftar fitur bersama AI, memutuskan asumsi (langkah 2–3 pendaftaran, typo desain diperbaiki) |
| 1. Header & footer | Header (logo, menu, ikon cari, tombol "Hubungi Kami") dengan 2 varian: transparan di atas foto & putih; dropdown menu, menu HP, overlay pencarian; footer 4 kolom sesuai desain; Customizer info perusahaan; fungsi toast notifikasi; skrip screenshot otomatis | *(menunggu review Riki: bandingkan footer dengan desain 1.1)* |
