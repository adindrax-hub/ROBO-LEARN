# Catatan Perbaikan ROBO-LEARN (kumulatif: tahap 1 + Fase 1 + Fase 2 + aset lokal + Fase 3: editor blok & layout seragam + Fase 4: gerak halus + Fase 5: logo & ikon)

## Cara menerapkan (PowerShell, dari folder proyek `C:\Projects\ROBO-LEARN`)
ZIP ini **tanpa folder pembungkus** (nama berkas: `ROBO-LEARN-fase5.zip`; sesuaikan di perintah di bawah). Cukup ekstrak langsung ke folder proyek:

```powershell
Expand-Archive -Path "$env:USERPROFILE\Downloads\ROBO-LEARN-fase5.zip" -DestinationPath . -Force
```

Hapus file yang sudah tidak dipakai (opsional, aman; tidak ada route yang memakainya):

```powershell
Remove-Item -ErrorAction SilentlyContinue `
  resources\views\auth\register.blade.php, `
  app\Http\Controllers\Auth\RegisteredUserController.php, `
  resources\views\robolearn.blade.php, `
  app\Http\Controllers\RoboLearnController.php, `
  docx_text.txt
```

Lalu:

```powershell
php artisan optimize:clear
php artisan test
```

**Tidak ada migration baru**, jadi database yang sudah berjalan tidak perlu di-migrate ulang.

## Periksa akun admin yang sudah ada (penting)
Seeder lama mengisi `role` lewat mass assignment yang diabaikan, sehingga akun `admin` kemungkinan berperan `siswa`. Di phpMyAdmin:

```sql
SELECT username, role FROM users;
UPDATE users SET role = 'admin' WHERE username = 'admin';
```

Setelah login sebagai admin, buka **Kelola Pengguna** dan **reset password** akun `admin` dan `siswa` (password lama `admin123`/`siswa123` sudah publik di kode).

## Fase 1: apa yang berubah
| Area | Perubahan |
|------|-----------|
| Registrasi | Registrasi publik **ditutup** (sebelumnya error: kolom `username` wajib tapi tidak diisi). Akun dibuat Admin. |
| Kelola Pengguna (admin) | Halaman `/admin/pengguna`: tambah akun, impor CSV siswa (nama,username), reset password, ubah peran, hapus. Password acak tampil sekali + tombol Salin/Cetak. |
| Materi siswa | Halaman `/materi` (login): daftar, cari, dan unduh dokumen. Sebelumnya siswa tidak punya halaman untuk melihat materi. |
| Seeder | Role admin kini benar-benar tersimpan. Password dari `SEED_ADMIN_PASSWORD` atau acak (ditampilkan sekali); seeding ulang tidak mengubah password. Akun demo siswa hanya di environment `local`. |
| Factory | `UserFactory` kini mengisi `username` dan `role`, ditambah state `admin()` dan `guru()`. |
| Tes | Tes login (username) dan registrasi (ditutup) disesuaikan; tes baru: kelola pengguna, impor CSV, materi/unduh, seeder, akses dokumen. |
| Landing page | Kembali ke target **SMK TKJ/TJKT** (sesuai dokumen ADPL). Perbaikan bug teks "Mahamahasiswa" dari patch sebelumnya. Klaim fitur yang belum ada tetap ditulis jujur. |
| Lain-lain | `.env.example` (nama app, variabel seed, catatan produksi), README (akun & pengguna), navigasi dashboard/simulasi (link Materi dan Kelola Pengguna). |

## Yang belum diverifikasi (jujur)
- **PHP tidak tersedia di lingkungan saya**: semua kode PHP dan tes **belum dijalankan**. Saya hanya memeriksa keseimbangan kurung/kurawal dan direktif Blade. Jalankan `php artisan test`; kalau ada yang gagal, kirim keluarannya.
- Tes `test_guru_can_open_document_manager` bergantung pada view dokumen lama; bila gagal, periksa view tersebut.
- Firmware ESP32 masih belum diuji pada perangkat keras (lihat catatan tahap 1 di README).

## Fase 2: perbaikan tampilan
Diukur di Chromium pada lebar 390px (ponsel) dan 768px (tablet): **tidak ada lagi overflow horizontal** di semua halaman, dan teks di bawah 11px sudah nol (sebelumnya 33 elemen di landing).

| Halaman | Perubahan |
|---------|-----------|
| Login | Ditulis ulang dan **responsif** (panel menumpuk di ponsel). Menu sisa template "Tema/Bantuan/Blog" diganti "Beranda/Panduan"; teks panel kini menjelaskan ROBO-LEARN; label field + `autocomplete`; tombol tampilkan/sembunyikan password; tautan "Lupa Kata Sandi" dihapus (email belum dikonfigurasi, ganti dengan "hubungi guru/admin"); animasi garis bawah input kini benar-benar jalan (kelas `peer`); fokus otomatis hanya di layar lebar. |
| Simulasi | Header **dua baris di ponsel** (tombol Materi/Dashboard/Keluar jadi ikon, kontrol IP satu baris penuh), tab menyesuaikan lebar, kelas tab dipusatkan di konstanta JS (sebelumnya `switchTab` menimpa kelas responsif), label aksesibilitas (`aria-label`) pada tombol ikon. |
| Dashboard admin | Sebelumnya **tidak ada navigasi sama sekali di ponsel** (sidebar disembunyikan). Kini ada menu mobile (Robot, Dokumen, Pengguna, Materi, Simulasi) dan tombol Keluar di header. Kartu "WebSocket Aktif" (teks tetap, tidak benar) diganti "Mode Kendali: WebSocket ke ESP32". |
| Kelola Pengguna | Menu mobile + header responsif + `aria-label` pada tombol reset/hapus. |
| Semua halaman | Font minimum 11px (sebelumnya 9-10px); padding menyesuaikan ponsel. |
| Bahasa | Folder `lang/` baru (`id/auth`, `id/validation`, `id/pagination`, `id/passwords`, `id.json`): pesan error login/validasi/pagination berbahasa Indonesia. **Setel `APP_LOCALE=id` di `.env` Anda** (sudah di `.env.example`). |

Catatan jujur Fase 2: tampilan diverifikasi lewat render statis di Chromium (bukan Laravel sungguhan, karena PHP tidak tersedia di lingkungan saya). Halaman admin (dashboard, pengguna) hanya diuji tata letak kasarnya tanpa data dan tanpa Alpine; cek langsung di browser Anda, terutama tombol tab "Robot/Dokumen" di menu mobile dashboard.

Belum ditangani (fase berikutnya): font/ikon masih dari Google Fonts, konfigurasi produksi (`APP_DEBUG=false`), materi masih di disk `public`.

## Fase 2b: aset lokal (tidak lagi bergantung pada CDN)
Gejala: halaman tampil polos (HTML tanpa gaya) karena `cdn.tailwindcss.com` gagal dimuat di jaringan, padahal Google Fonts tetap termuat. Perbaikan:

- Tailwind **dikompilasi ke `public/css/`** (`robolearn-public.css` untuk landing + simulasi, `robolearn-app.css` dengan plugin forms untuk login, dashboard, pengguna, materi). Alpine disalin ke `public/js/alpine.min.js`.
- Tag `<script src="https://cdn.tailwindcss.com...">` dan Alpine CDN diganti `<link>`/`<script>` lokal di 6 view.
- Diverifikasi di Chromium: gaya komputasi setiap elemen **identik** (0 selisih) dengan versi CDN pada 390px dan 1280px, di 7 halaman.

**Penting:** karena CSS kini statis, jalankan **`npm run css:build`** setiap kali Anda menambah/mengubah kelas Tailwind di file Blade, lalu commit `public/css/*.css`. Tanpa itu, kelas baru tidak akan bergaya. Konfigurasinya: `tailwind.public.config.cjs`, `tailwind.forms.config.cjs`, `resources/css/tailwind-static.css`.

Masih dari internet: **font** (Inter, JetBrains Mono) dan **ikon Material Symbols** dari Google Fonts. Di lab tanpa internet, ikon akan tampil sebagai teks. Langkah berikutnya: pasang lewat npm (`@fontsource/inter`, `@fontsource/jetbrains-mono`, `material-symbols`) dan sajikan dari `public/`.

## Fase 3: editor blok "Belajar Coding" + layout panel seragam

### Belajar Coding (tab di Ruang Simulasi) sekarang bisa dipakai
Sebelumnya hanya gambar. Kini editor blok sungguhan (`public/js/robolearn-blocks.js`, tanpa dependensi):

- **Blok:** gerakkan servo ke sudut, posisi preset (Home/Sleep/Pick/Place), tunggu N detik, jika (sudut servo `>`/`<`/`=` nilai), ulangi N kali, ulangi selamanya. Blok wadah bisa bersarang (maks 4 tingkat, 120 blok).
- **Menyusun:** klik blok di palet (masuk ke program utama, atau ke dalam blok wadah yang dipilih), **seret-lepas** di desktop, serta tombol ▲ ▼ ✕ (untuk layar sentuh, karena seret HTML5 tidak jalan di ponsel). Parameter bisa diubah langsung di blok.
- **Jalankan** di simulator dengan gerakan halus + sorotan blok yang aktif; **Hentikan** kapan saja (termasuk "ulangi selamanya"); pilihan kecepatan. Gerakan memakai jalur yang sama dengan slider, jadi **ikut terkirim ke ESP32** bila WebSocket tersambung.
- **Penjelasan otomatis** per blok ("Apa arti blok ini?") dan **Kode Arduino** (ESP32Servo; bisa Salin / Unduh `.ino`). Blok "ulangi selamanya" teratas menjadi `loop()`.
- Program **tersimpan otomatis** di browser (localStorage); data tersimpan yang rusak dibersihkan saat dimuat.
- Kartu di **landing page** kini demo interaktif (klik kategori/blok) dengan tombol "Coba sendiri di Simulasi".

Catatan: ini editor buatan sendiri, **bukan pustaka Google Blockly**. Teks "Blockly" di landing/tab kuganti "blok". Jika laporan ADPL mewajibkan Blockly asli, `npm i blockly` bisa diintegrasikan belakangan (model dan generator kode di sini bisa dipakai ulang).

### Layout panel seragam + tombol kembali
- Sidebar, header, dan menu mobile kini satu sumber: `resources/views/partials/panel/{sidebar,topbar,mobile-nav}.blade.php`, dipakai **Dashboard, Kelola Pengguna, Materi (staf)**. Label menu sama di semua halaman; "Kelola Pengguna" hanya muncul untuk admin.
- **Bug header terjepit diperbaiki** (`shrink-0`): di halaman panjang, header `h-16` ikut menyusut jadi ~20px.
- **Tombol kembali:** Kelola Pengguna dan Materi (staf) -> "Kembali ke Dashboard"; Materi (siswa) -> "Kembali ke Simulasi".
- Materi untuk **siswa** tetap header sederhana (tanpa sidebar); untuk **staf** memakai shell panel.
- Link `/dashboard#dokumen` membuka tab Dokumen; judul header mengikuti tab.

### Pengujian (yang sudah dijalankan di sandbox saya)
| Apa | Hasil |
|-----|-------|
| `npm run test:blocks` (model, batas, generator kode, interpreter, pembatalan) | 13/13 lulus |
| Editor di Chromium: tambah/seret/pindah/hapus blok, ubah parameter, jalankan, hentikan loop tak berujung, kirim WebSocket (palsu), simpan & muat, data rusak | 20/20 lulus |
| Demo landing (klik kategori/blok/penjelasan) | 7/7 lulus |
| Dashboard (tab Alpine, `#dokumen`, menu mobile) | 7/7 lulus |
| Header 64px, sidebar identik, tombol kembali, tanpa overflow 390px (Dashboard/Pengguna/Materi) | lulus |

Dua bug ditemukan oleh tes dan sudah diperbaiki: kunci seperti `constructor`/`__proto__` lolos sebagai tipe blok/nama posisi, dan aturan kedalaman `sanitizeProgram` berbeda dengan `insertBlock`.

**Belum diverifikasi:** PHP/Laravel tidak ada di sandbox saya. Layout panel diuji lewat penerjemah Blade mini (bukan Laravel asli), jadi jalankan `php artisan test` (ada `PanelLayoutTest` baru) dan cek halaman di browser Anda. Editor blok belum diuji dengan ESP32 sungguhan.

**Penting:** CSS sudah dikompilasi ulang di ZIP ini. Setiap menambah kelas Tailwind (termasuk di `robolearn-blocks.js`), jalankan `npm run css:build`.

## Fase 4: gerak halus (simulator dan firmware satu model)

**Pertanyaan: kalau direalisasikan, apakah gerakan robot pasti kaku seperti di simulasi?** Jawaban jujur: dengan desain lama, robot nyata justru **lebih kaku**.
- Animasi lama di layar hanyalah transisi CSS 0,4 detik: 5% jarak pertama ditempuh dalam ~34 ms (puncak ~520°/detik), dan semua sendi selesai dalam 0,4 detik berapa pun jaraknya. Itu sudah terasa mendadak.
- Yang dikirim ke ESP32 adalah **lompatan langsung ke sudut tujuan**, dan firmware memanggil `servos[i].write(target)`. Servo hobi lalu bergerak secepat motornya, mulai dan berhenti tiba-tiba: lengan tersentak, bergetar, dan menarik arus besar sesaat (risiko tegangan jatuh / ESP32 reset bila daya dipakai bersama).

Perbaikan:
- **Mesin gerak** (`public/js/robolearn-motion.js` + `firmware/.../motion.h`, algoritma sama): gerak berwaktu dengan kurva smootherstep (pelan-cepat-pelan), durasi dihitung dari jarak dan pengaturan Kecepatan sehingga kecepatan puncak dibatasi, semua sendi tiba bersamaan; slider memakai penghalusan eksponensial dengan batas kecepatan.
- **Protokol:** preset/makro/blok dikirim sebagai **satu** perintah `move` berwaktu (robot menghitung lintasan sendiri, kebal jitter WiFi); slider tetap `servo`; baru: `stop`.
- **Firmware:** loop non-blok 100 Hz, pulsa servo beresolusi mikrodetik (lebih halus daripada derajat bulat), batas mekanis per sendi (`SERVO_MIN_DEG/MAX_DEG`), perintah `stop`, penguncian antar-task.
- **Simulator:** sakelar **Gerak halus** (matikan untuk melihat servo mentah), pilihan **Kecepatan**, tombol **Berhenti** (dan tombol Esc), makro tidak bisa berjalan dobel dan bisa dihentikan. Kontrol ada di bilah tetap di bawah tab (terlihat di tab Manual maupun Belajar Coding).

Hasil ukur di browser (lompatan 90° pada kecepatan Normal): 5% jarak pertama kini ditempuh dalam ~350 ms (sebelumnya ~34 ms); kecepatan puncak mengikuti pilihan (Lambat/Normal/Cepat = 45/90/180°/detik, puncak maksimal 1,875x); mode servo mentah 5% jarak dalam ~18 ms dan puncak ~400-650°/detik.

| Pengujian | Hasil |
|-----------|-------|
| `npm run test:js` (mesin gerak 11 + editor blok 14) | 25/25 |
| `firmware/test/test_motion.cpp` dikompilasi dengan g++ | 21/21 |
| Paritas lintasan JS vs C++ (moveTo 0->100 dan ikut-target) | selisih < 0,0001° |
| Gerak di browser (halus vs mentah, kecepatan, slider, pesan WebSocket, berhenti/Esc, makro) | 16/16 |
| Editor blok (termasuk Hentikan di tengah gerak -> kirim stop) | 9/9 dan 13/13 |

**Belum diverifikasi:** `.ino` memakai API ESP32/ESPAsyncWebServer sehingga tidak bisa dikompilasi di sandbox saya; hanya `motion.h` yang dikompilasi dan diuji. Coba kompilasi di Arduino IDE. Perilaku dengan servo sungguhan (getaran, arus, kalibrasi 500-2400 us) harus dicoba dan disetel di perangkat.

**Saran perangkat keras:** catu servo 5-6 V terpisah (>= 3 A) dengan GND bersama ESP32; kapasitor 470-1000 uF di jalur daya servo; atur `SERVO_MIN_DEG/MAX_DEG` agar servo tidak mendorong batas mekanis (berdengung = arus besar); batasi sudut capit agar tidak menekan benda terlalu keras; jauhkan tangan saat daya pertama menyala (servo melompat ke posisi awal).

## Fase 5: ikon tab browser (favicon), tanpa mengubah logo
Ikon tab browser (favicon) hanyalah berkas di `public/` ditambah satu tag `<link>` di `<head>`, jadi berfungsi di `127.0.0.1:8000` tanpa hosting. Sebelumnya tab menampilkan ikon globe bawaan karena berkasnya belum ada.

- **Yang ditambahkan:** `public/favicon.ico` (16/32/48 px) dan tag di `resources/views/partials/head-icons.blade.php`, yang dipanggil di `<head>` landing, login, simulasi, materi, dashboard, pengguna, dan layout app.
- **Favicon dibuat dari piksel logo ASLI Anda** (screenshot yang Anda kirim: kotak `#2563EB` + glyph lengan robot). Glyph tidak digambar ulang dan tidak diubah.
- **Logo di dalam halaman TIDAK diubah**: tetap memakai ikon Material `precision_manufacturing` seperti semula, begitu pula tulisan merek ("ROBOLEARN" di sidebar/materi, "ROBO-LEARN" di simulasi/landing).
- **Koreksi:** pada percobaan pertama saya sempat mengganti logo di halaman dengan gambar ulang buatan saya (komponen `brand-mark`) dan menambah manifest serta ikon 180/192/512. Itu tidak diminta dan sudah **dibatalkan/dihapus**; halaman dikembalikan persis ke versi sebelumnya (diverifikasi: selisih terhadap versi sebelum logo hanya satu baris tag ikon).
- **Keterbatasan:** sumber logo hanya 50 px, cukup untuk ikon tab tetapi terlalu kecil untuk ikon layar utama HP (180-512 px) tanpa mengubah bentuknya. Jika ingin ikon layar utama/PWA, kirim berkas logo resolusi tinggi (SVG atau PNG >= 512 px) dan akan dibuatkan dari berkas itu.
- Favicon sering tersimpan di cache browser: tekan **Ctrl+F5** atau tutup lalu buka lagi tab-nya.

## Belum dikerjakan (fase berikut)
1. Tabel `robots` + `ip_address`, pilih robot dari daftar di Simulasi, status otomatis dari telemetri.
2. Arsitektur terhubung saat **di-hosting**: relay MQTT over TLS (browser dan ESP32 sama-sama keluar ke broker), karena halaman HTTPS tidak boleh membuka `ws://` ke ESP32 di LAN.
3. Blockly sungguhan + simpan program siswa; kompilasi/unggah via `arduino-cli`.
4. Firmware: WiFiManager, batas sudut servo, gerakan halus, emergency stop; pengukur latensi.
5. Deployment: Docker/skrip setup, backup, CI.
