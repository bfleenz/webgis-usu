# 🗺️ Panduan Lengkap Setup & Penggunaan Web GIS USU

Dokumen ini berisi panduan lengkap langkah demi langkah untuk melakukan instalasi, menjalankan backend, mengelola database spasial (PostGIS), menggunakan perintah kustom, serta menghubungkannya dengan aplikasi **Flutter (Mobile)**.

---

## 📋 Prasyarat Sistem
Sebelum memulai, pastikan komputer Anda telah terinstal:
1. **PHP 8.1 / 8.2**
2. **PostgreSQL** + Ekstensi **PostGIS** (Wajib untuk GIS Spasial)
3. **Composer** (Dependency Manager PHP)
4. **Flutter SDK** (Untuk pengembangan versi Mobile)

---

## 🛠️ Langkah 1: Setup Database Spasial (PostgreSQL + PostGIS)

Aplikasi ini menggunakan database spasial PostgreSQL untuk menyimpan koordinat koordinat titik (`geom`) secara presisi. Kita akan menggunakan **pgAdmin 4** untuk membuatnya:

1. Buka aplikasi **pgAdmin 4** di komputer Anda.
2. Masukkan password master PostgreSQL Anda.
3. Di panel sebelah kiri, klik kanan pada **Databases** -> Pilih **Create** -> **Database...**
4. Isi nama database dengan: `webgis_usu`
5. Klik **Save**.
6. Klik database `webgis_usu` yang baru dibuat untuk membukanya.
7. Di menu bagian atas pgAdmin, klik ikon **Query Tool** (gambar database dengan logo petir).
8. Ketikkan perintah SQL berikut:
   ```sql
   CREATE EXTENSION postgis;
   ```
9. Klik tombol **Play / Execute (F5)**.
   > **PENTING:** Ekstensi PostGIS wajib diaktifkan agar sistem spasial Laravel dapat mengenali tipe data koordinat titik (`geom`) tempat ibadah.

---

## ⚙️ Langkah 2: Konfigurasi Lingkungan (`.env`)

Sekarang hubungkan aplikasi Laravel ke database PostgreSQL Anda:

1. Di root folder proyek ini, temukan file bernama `.env`.
2. Cari baris pengaturan database (`DB_`) sekitar baris 11.
3. Ubah sesuai dengan password PostgreSQL Anda:
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=webgis_usu
   DB_USERNAME=postgres
   DB_PASSWORD=masukkan_password_postgresql_anda
   ```
4. Simpan perubahan file (`Ctrl + S`).

---

## 🏗️ Langkah 3: Migrasi & Seeding Data Spasial

Gunakan perintah Artisan berikut untuk mengimpor tabel, trigger spasial otomatis, dan dataset riil 60+ lokasi di sekitar USU dan Gg. Susuk:

1. Buka Terminal di VS Code (**Terminal > New Terminal**).
2. Jalankan perintah berikut:
   ```bash
   php artisan migrate:fresh --seed
   ```
3. Proses ini akan otomatis:
   - Membuat tabel users, activity_logs, dan worship_places.
   - Membuat kolom geometry spasial (`geom`) dan trigger auto-sync koordinat.
   - Mengisi database dengan **RealWorshipPlaceSeeder** (60+ lokasi berkoordinat riil sekitar USU).

---

## 🚀 Langkah 4: Menjalankan Server Backend

Untuk menjalankan server pengembangan lokal agar dapat diakses oleh browser maupun emulator mobile:

1. Di terminal VS Code, jalankan perintah:
   ```bash
   php -S 127.0.0.1:8000 -t public
   ```
2. Biarkan terminal tersebut tetap terbuka.
3. Buka browser Anda dan kunjungi **http://127.0.0.1:8000** untuk melihat aplikasi Web GIS.

---

## 🔐 Akun Login Administrator (Default)

Untuk masuk ke dashboard Admin Web GIS maupun melakukan autentikasi API di Flutter, gunakan akun berikut yang telah ter-seed otomatis:

* **Akun Utama (Rekomendasi):**
  - **Email:** `admin@webgisusu.com`
  - **Password:** `admin123`
* **Akun Tambahan (Seeder):**
  - **Email:** `admin@sacredusu.com`
  - **Password:** `password`

---

## ⚡ Perintah Konsol Kustom (Artisan Command)

Untuk memudahkan pengelolaan data di masa depan, kami telah merapikan skrip dan memindahkannya ke dalam perintah resmi Laravel. Anda dapat menghasilkan daftar markdown lokasi terbaru secara dinamis dari database menggunakan:

```bash
php artisan app:generate-location-markdown
```
*Perintah ini akan otomatis memperbarui file [DATA_LOKASI.md](file:///d:/other/Downloads/webgis-usu/DATA_LOKASI.md) berdasarkan data terbaru dari database.*

---

## 📱 Integrasi Aplikasi Mobile (Flutter)

Agar aplikasi Flutter Anda dapat terintegrasi sempurna dengan backend ini tanpa masalah:

### 1. Endpoint Update untuk Flutter (`POST` Multipart)
PHP/Laravel membatasi parsing file upload lewat request `PUT`. Oleh karena itu, untuk update data tempat ibadah yang menyertakan foto baru dari Flutter, gunakan:
* **Endpoint:** `POST /api/worship-places/{id}`
* **Content-Type:** `multipart/form-data`
*(Metode `PUT /api/worship-places/{id}` tetap aktif untuk pembaruan data teks murni tanpa upload file).*

### 2. URL Gambar Otomatis (`photo_url`)
Aplikasi Flutter tidak perlu lagi merangkai URL gambar secara manual. Respon JSON tempat ibadah sekarang telah dilengkapi dengan field `"photo_url"` (contoh: `http://localhost:8000/storage/worship_places/contoh.png`) yang langsung menunjuk ke file gambar publik, siap dimasukkan ke widget `Image.network` atau `CachedNetworkImage`.

### 3. Konfigurasi Base URL di Flutter
Saat menghubungkan aplikasi Flutter (emulator) ke server lokal Anda:
- **Android Emulator:** Gunakan `http://10.0.2.2:8000/api`
- **iOS Simulator:** Gunakan `http://127.0.0.1:8000/api`
- **Device Fisik:** Gunakan IP komputer Anda dalam jaringan Wi-Fi yang sama (contoh: `http://192.168.1.100:8000/api`).

---

## 📁 Struktur Folder yang Rapi & Masa Depan

Kami telah merapikan struktur file untuk memastikan proyek ini dapat dikembangkan dengan mudah di masa depan (*highly scalable*):

```
webgis-usu/
├── app/
│   ├── Console/Commands/
│   │   └── GenerateLocationMarkdown.php  <-- Perintah kustom artisan
│   ├── Http/Controllers/
│   │   ├── Api/                          <-- Pengendali API untuk Flutter
│   │   │   ├── AuthController.php
│   │   │   └── WorshipPlaceController.php
│   │   └── WorshipPlaceController.php     <-- Pengendali Web/Blade
│   └── Models/
│       ├── WorshipPlace.php              <-- Model Spasial & Getter URL Foto
│       └── User.php
├── database/
│   ├── migrations/                       <-- Migrasi & Trigger Spasial
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── RealWorshipPlaceSeeder.php     <-- Dataset Spasial Riil USU
│       └── UserSeeder.php
├── routes/
│   ├── api.php                           <-- Jalur API Mobile (Sanctum)
│   └── web.php                           <-- Jalur Aplikasi Web/Admin
├── Tempat_Ibadah_QGIS/                   <-- File Proyek Mentah Desktop QGIS
│   ├── Tempat Ibadah.qgs
│   └── VMLaXM_styles.db
├── API_DOCUMENTATION.md                  <-- Dokumentasi REST API Lengkap
├── FLUTTER_INTEGRATION.md                <-- Panduan Integrasi Dart & Flutter
└── DATA_LOKASI.md                        <-- List Markdown Tempat Ibadah
```
Dengan struktur yang terstandarisasi ini, kode backend tetap bersih dan siap dikembangkan lebih lanjut baik untuk platform Web maupun Mobile.
