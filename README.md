# ROBO-LEARN: Media Praktik Lengan Robotik 4-Axis berbasis ESP32

**ROBO-LEARN** adalah platform web IoT edukatif yang dirancang khusus untuk siswa SMK Teknik Komputer dan Jaringan (TKJ). Aplikasi ini memfasilitasi pembelajaran praktis robotika dan Internet of Things (IoT) secara interaktif, real-time, dan tanpa hambatan sintaks melalui antarmuka visual berbasis *Blockly* serta kontrol manual langsung ke mikrokontroler ESP32.

---

## Fitur Utama

1. **Autentikasi Aman Berbasis *Username***: Sistem masuk (*login*) khusus instruktur dan siswa yang terlindungi menggunakan *Laravel Breeze* dengan kredensial berbasis *username*.
2. **Dashboard Kontrol Servo Manual (Real-time)**: Panel interaktif untuk mengontrol 4 motor servo (Base, Shoulder, Elbow, Gripper) menggunakan *slider* presisi tinggi, tombol posisi cepat (*preset*), dan visualisasi kanvas 2D kinematika lengan robot secara langsung.
3. **Perekam Gerakan (Latihan Makro)**: Fitur untuk merekam serangkaian gerakan servo secara berurutan dan memutarnya kembali secara otomatis.
4. **Visual Editor (Blockly)**: Lingkungan pemrograman visual balok untuk menyusun logika program mikrokontroler ESP32 secara intuitif.
5. **ESP32 Telemetry Monitor**: Pemantauan langsung kondisi perangkat keras meliputi *CPU load*, penggunaan RAM, latensi jaringan, dan status tegangan baterai.
6. **Communication Bus Terminal**: Terminal log bawaan untuk memantau trafik komunikasi paket data antara server Laravel dan board ESP32 secara transparan.

---

## Spesifikasi Teknis & Stack Teknologi

- **Backend Framework**: Laravel 11 (PHP 8.2+)
- **Frontend / Styling**: Tailwind CSS (melalui CDN & Vite), Google Material Symbols, Inter Font
- **Database**: MySQL (`robolearn_db`)
- **Hardware Integrasi**: ESP32 NodeMCU, Servo SG90 (4-axis), Komunikasi WebSocket / HTTP Protocol

---

## Panduan Instalasi & Menjalankan Proyek (Local Development)

Ikuti langkah-langkah di bawah ini untuk menjalankan proyek di komputer Anda (menggunakan environment Laragon / VS Code):

1. **Kloning atau Buka Folder Proyek**
   Pastikan Anda berada di direktori proyek `ROBOLEARN_TMP` melalui terminal VS Code.

2. **Konfigurasi Environment Database**
   Pastikan server MySQL di Laragon Anda aktif, lalu buat database baru bernama `robolearn_db`. Sesuaikan file `.env` Anda:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=robolearn_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. **Instalasi Dependensi PHP & Node.js**
   Jalankan perintah berikut di terminal:
   ```bash
   composer install
   npm install
   npm run build
   ```

4. **Jalankan Migrasi Database**
   ```bash
   php artisan migrate
   ```

5. **Buat Akun Administrator Pertama**
   Masuk ke terminal interaktif Laravel Tinker:
   ```bash
   php artisan tinker
   ```
   Lalu daftarkan akun admin Anda:
   ```php
   App\Models\User::create(['name' => 'Admin Guru', 'username' => 'admin', 'password' => Hash::make('robolearn2026')]);
   ```
   Ketik `exit` untuk keluar.

6. **Jalankan Server Lokal**
   ```bash
   php artisan serve
   ```
   Buka peramban web (*browser*) dan akses: **`http://127.0.0.1:8000`**

---

## Lisensi
Proyek ini dikembangkan untuk keperluan pembelajaran vokasi SMK dan bersifat open-source di bawah lisensi MIT.