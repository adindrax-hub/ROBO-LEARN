# 🤖 ROBO-LEARN: Sistem Trainer Lengan Robot 4-Axis Berbasis IoT

**ROBO-LEARN** adalah platform kendali jarak jauh, simulasi kinematika, dan manajemen materi pembelajaran berbasis web (*IoT Web-Based Trainer*) untuk sistem lengan robot 4-Axis yang ditenagai oleh mikrokontroler **ESP32**. Proyek ini dirancang untuk memfasilitasi praktikum robotika dan otomasi industri secara *real-time* maupun interaktif bagi mahasiswa dan praktisi laboratorium.

---

## 👨‍💻 Informasi Pengembang

* **Nama:** Adindra Hakim Mulyawan
* **NIM:** 2430511048
* **Program Studi:** Teknik Informatika
* **Institusi:** Universitas Muhammadiyah Sukabumi (UMMI)

---

## ✨ Fitur Utama Sistem

### 1. Ekosistem & Antarmuka Pengguna (Landing Page)
* **Visualisasi IoT Modern:** Desain antarmuka responsif berbasis **Tailwind CSS** dengan animasi grid sinyal IoT bertema robotika.
* **Akses Materi Praktikum:** Mahasiswa dapat melihat dan mengunduh modul ajar, skematik rangkaian, serta *source code* firmware yang diunggah oleh administrator.

### 2. Dashboard Administrator Terpusat (*Single-View Tab Switching*)
* **Manajemen Unit Perangkat Robot (CRUD IoT):**
  * Pendaftaran unit lengan robot baru beserta identifikasi *Serial Number (MAC Address)*.
  * Pemantauan status koneksi perangkat (*Connected / Disconnected / Maintenance*) serta kapasitas daya (Watt).
  * Kendali servo langsung dari halaman **Simulasi** ke ESP32 lewat **WebSocket** (firmware contoh di folder `firmware/`).
* **Sistem Manajemen Dokumen Multi-File (CRUD):**
  * Mendukung pengunggahan berbagai format berkas (*PDF, Word, Excel, PowerPoint, Gambar PNG/JPG, Arsip ZIP/RAR, CSV, dan TXT*) hingga ukuran 10 MB.
  * Validasi keamanan *MIME-Type* dan sanitasi nama berkas otomatis untuk mencegah celah keamanan *Path Traversal* maupun eksekusi skrip berbahaya.
  * Deteksi ukuran berkas otomatis (Byte ke KB/MB) dan rendering ikon dinamis berdasarkan ekstensi file menggunakan *Google Material Symbols*.

---

## 🛠️ Arsitektur & Teknologi

* **Backend Framework:** Laravel 13 (PHP 8.3+)
* **Frontend & Interaktivitas:** Blade Template, Tailwind CSS, Alpine.js (Tab Switching & State Management)
* **Database:** MySQL / SQLite
* **Hardware & Mikrokontroler:** ESP32, Motor Servo 4-Axis, Protokol WebSocket / HTTP
* **Ikon & Tipografi:** Google Fonts (*Inter*) & *Material Symbols Outlined*

---

## 📂 Struktur Direktori Penting

```text
ROBO-LEARN/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── RobotController.php      # Mengelola dashboard utama & CRUD unit robot
│   │   │   └── DokumenController.php    # Mengelola upload, download, & hapus multi-file
│   │   └── Middleware/
│   │       └── EnsureUserIsStaff.php    # Proteksi hak akses khusus Admin/Staf Lab
│   └── Models/
│       ├── Robot.php                    # Model entitas perangkat lengan robot
│       └── Dokumen.php                  # Model entitas dokumen & accessor format ukuran/ikon
├── database/
│   └── migrations/                      # Skema tabel users, robots, dan dokumens
├── resources/
│   └── views/
│       ├── welcome.blade.php            # Halaman Landing Page ROBO-LEARN
│       └── admin/
│           └── dashboard.blade.php      # Dashboard Admin terpadu (Tab Robot & Dokumen)
└── routes/
    └── web.php                          # Definisi rute publik, autentikasi, & admin
```

---

## 🚀 Panduan Instalasi & Konfigurasi Lokal

Ikuti langkah-langkah berikut untuk menjalankan proyek ROBO-LEARN di lingkungan pengembangan lokal:

### 1. Clone Repositori & Instal Dependensi
```bash
git clone https://github.com/adindrax-hub/robo-learn.git
cd ROBO-LEARN

# Instal dependensi PHP (Laravel)
composer install

# Instal dependensi frontend (jika diperlukan)
npm install && npm run build
```

### 2. Konfigurasi Environment
Salin file `.env.example` menjadi `.env` dan sesuaikan pengaturan database Anda:
```bash
cp .env.example .env
php artisan key:generate
```

Buka file `.env` dan atur koneksi database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=robolearn_db
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Migrasi Database & Storage Link
Jalankan migrasi untuk membuat seluruh tabel (`users`, `robots`, `dokumens`) dan hubungkan *symbolic link* penyimpanan publik agar fitur unggah/unduh dokumen berfungsi:
```bash
php artisan migrate
php artisan storage:link
```

### 4. Jalankan Server Pengembangan
```bash
php artisan serve
```
Akses aplikasi melalui browser di alamat: `http://127.0.0.1:8000`

---

## 🖼️ Ikon tab (favicon)

`public/favicon.ico` dibuat dari logo ROBO-LEARN asli; tag-nya ada di `resources/views/partials/head-icons.blade.php`. Tidak perlu hosting: berfungsi juga di `127.0.0.1:8000`. Logo di dalam halaman tidak diubah.

## 🦾 Gerak halus

Servo yang diperintah langsung ke sudut tujuan bergerak secepat motornya (kira-kira 300–600°/detik), mulai dan berhenti mendadak. Karena itu gerakan diubah menjadi lintasan **pelan-cepat-pelan** dengan batas kecepatan, baik di simulator (`public/js/robolearn-motion.js`) maupun di firmware (`firmware/robo_learn_esp32/motion.h`); keduanya memakai model yang sama sehingga yang tampil di layar sama dengan gerak robot. Pengaturan **Gerak halus**, **Kecepatan**, dan tombol **Berhenti** (juga tombol Esc) ada di bawah tab simulasi.

```bash
npm run test:js                 # tes mesin gerak + editor blok (Node)
g++ -std=c++17 -O2 firmware/test/test_motion.cpp -o test_motion && ./test_motion   # tes motion.h (opsional)
```

## 🧩 Belajar Coding (editor blok)

Tab **Belajar Coding** di `/simulasi`: susun blok (gerak, tunggu, jika, ulangi), jalankan di simulator (ikut ke ESP32 bila tersambung), lihat penjelasan, lalu salin/unduh kode Arduino. Kode ada di `public/js/robolearn-blocks.js`; tes logikanya:

```bash
npm run test:js
```

## 🎨 Gaya (Tailwind)

CSS dikompilasi statis ke `public/css/`. Setelah mengubah kelas Tailwind di file Blade, jalankan:

```bash
npm run css:build
```

lalu commit `public/css/*.css`.

## 👥 Akun & Pengguna

Registrasi publik **ditutup**. Akun dibuat oleh Admin:

1. Buat admin pertama: isi `SEED_ADMIN_PASSWORD` di `.env` (atau kosongkan agar acak), lalu `php artisan db:seed`.
2. Login sebagai admin, buka **Kelola Pengguna** untuk menambah akun satu per satu atau **impor CSV** (kolom: nama, username).
3. Password acak hanya ditampilkan sekali setelah akun dibuat/direset; salin atau cetak saat itu juga.

Peran: **admin** (semua fitur, termasuk kelola pengguna), **guru** (robot & dokumen), **siswa** (simulasi & unduh materi di `/materi`).

## 🔌 Firmware ESP32 & Kendali WebSocket

1. Buka `firmware/robo_learn_esp32/robo_learn_esp32.ino` di Arduino IDE.
2. Pasang library: **ESP32Servo**, **ArduinoJson (v7)**, **ESPAsyncWebServer** + **AsyncTCP** (fork ESP32Async).
3. Isi `WIFI_SSID` dan `WIFI_PASS`, pilih board ESP32, lalu unggah. Catat IP yang tampil di Serial Monitor.
4. Buka `http://127.0.0.1:8000/simulasi`, isi IP ESP32, tekan **Sambungkan**, lalu geser slider.

Pin servo bawaan: Base 13, Shoulder 14, Elbow 26, Gripper 27. Beri daya servo dari sumber 5V terpisah dengan GND bersama.
Halaman harus dibuka lewat `http://` (bukan `https://`) karena browser memblokir `ws://` dari halaman aman.

Protokol JSON (browser → ESP32):

| Perintah | Fungsi |
|----------|--------|
| `{"cmd":"servo","s":[b,s,e,g]}` | ikuti target dengan halus (dipakai slider) |
| `{"cmd":"move","s":[b,s,e,g],"ms":800,"ease":true}` | gerak berwaktu pelan-cepat-pelan (preset, makro, blok); robot menghitung lintasan sendiri |
| `{"cmd":"stop"}` | berhenti di posisi saat ini (tombol Berhenti / Esc) |

ESP32 → browser: `{"type":"hello"|"telemetry","s":[posisi saat ini],"moving":false,"rssi":-55,"heap":..,"uptime":..}`.
Berkas `motion.h` harus satu folder dengan `robo_learn_esp32.ino`.

## ✅ Status Fitur

| Fitur | Status |
|-------|--------|
| CRUD robot & dokumen, hak akses Admin/Guru | Selesai |
| Kelola pengguna (admin), impor CSV, halaman materi siswa | Selesai (perlu diuji) |
| Simulasi 4-axis, rekam & putar makro | Selesai |
| Kendali WebSocket ke ESP32 | Diimplementasi, perlu diuji pada perangkat keras |
| Belajar Coding: editor blok (jalan di simulator, kode Arduino, simpan otomatis) | Selesai (diuji di browser; belum dengan ESP32) |
| Kompilasi & unggah otomatis ke ESP32 | Belum ada (kode Arduino bisa disalin/diunduh) |

## 🧪 Pengujian
```bash
php artisan test
```

## 🔒 Catatan Keamanan Repositori
Pastikan file berikut **tidak pernah** di-commit ke repositori publik (sudah terkonfigurasi di `.gitignore`):
* `.env` (berisi kunci aplikasi dan kredensial database)
* `/vendor` dan `/node_modules`
* `/public/storage`