# CLAUDE.md — Panduan Pengembangan ROBO-LEARN

Dokumen ini berisi panduan teknis, standar arsitektur, dan instruksi operasional bagi AI Assistant (Claude) saat membantu mengembangkan proyek **ROBO-LEARN**.

---

## 1. Identitas & Ruang Lingkup Proyek
- **Nama Aplikasi**: ROBO-LEARN (IoT Educational Platform for Vocational High Schools / SMK TKJ).
- **Target Pengguna**: Siswa SMK TKJ dan Instruktur/Guru Praktikum.
- **Tujuan Utama**: Menghadirkan antarmuka web modern yang responsif untuk mengontrol lengan robot 4-axis berbasis ESP32 secara nirkabel, lengkap dengan fitur autentikasi, editor Blockly, dan telemetri perangkat keras.

---

## 2. Standar Struktur & Teknologi Koding
- **Framework Utama**: Laravel 11 dengan *Blade Templating*.
- **Desain UI/UX**: Tailwind CSS murni (dikombinasikan via CDN plugin untuk fleksibilitas styling tanpa merusak layout kustom) dan *Google Material Symbols*.
- **Database**: MySQL dengan pendekatan konvensi Laravel Eloquent ORM.
- **Single-File / Modular Balance**: Pastikan halaman dashboard utama tetap bersih, rapi, dan terintegrasi penuh di dalam file view utama (`resources/views/robolearn.blade.php`), sementara sistem otentikasi mengikuti struktur standar Laravel Breeze (`resources/views/auth/`).

---

## 3. Aturan Keamanan & Autentikasi
- Sistem *login* menggunakan **Username** (bukan *email*) demi kemudahan akses bagi siswa di laboratorium komputer sekolah.
- Semua rute kontrol perangkat keras (`/dashboard`, endpoint API telemetri, dan perintah servo) **wajib diproteksi** menggunakan Laravel Middleware `['auth']`.
- Setiap pengiriman formulir (*form submission*) di dalam Blade wajib menyertakan direktif `@csrf` guna mencegah serangan *Cross-Site Request Forgery*.

---

## 4. Panduan Penanganan Error & Perbaikan UI
- **Hindari AI Slop**: Jangan pernah mengubah desain modern Tailwind menjadi struktur CSS mentah yang merusak estetika *card*, *shadow*, atau *sidebar*. Pertahankan palet warna konsisten (`primary: #3b82f6`, `slate` series, dan latar belakang bermotif titik / `dot-bg`).
- **Komunikasi Hardware (ESP32)**: Fitur koneksi IP Address dan simulasi telemetri harus bersifat asinkron (`fetch` / WebSocket ready) agar tidak membekukan antarmuka peramban pengguna saat terjadi latensi jaringan lokal.

---

## 5. Perintah Umum Pengembangan (CLI Reference)
- Menjalankan server lokal: `php artisan serve`
- Kompilasi aset frontend: `npm run build` / `npm run dev`
- Reset database & migrasi ulang: `php artisan migrate:fresh`
- Manajemen data via Tinker: `php artisan tinker`