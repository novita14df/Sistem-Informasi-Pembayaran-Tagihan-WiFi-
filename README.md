<div align="center">

# 🌐 SIWIFI
**Sistem Informasi Layanan Internet, Pendaftaran Pemasangan & Pembayaran Tagihan Wi-Fi**

![SIWIFI Banner](thumbnail.png?raw=true)

<br/>
<br/>

<p>
  <a href="#tentang-siwifi">Tentang SIWIFI</a> •
  <a href="#fitur-utama">Fitur Utama</a> •
  <a href="#arsitektur--alur-sistem">Arsitektur</a> •
  <a href="#role--akses">Role & Akses</a> •
  <a href="#instalasi-lokal">Instalasi</a> •
  <a href="#pengujian-perangkat-lunak">Testing</a>
</p>

![Laravel](https://img.shields.io/badge/Laravel_12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP_8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Status](https://img.shields.io/badge/Status-Completed-2EA44F?style=for-the-badge)

</div>

> [!NOTE]
> Repository ini memuat **source code penuh aplikasi web Laravel (`SIWIFI`)** beserta dokumentasi pengujian perangkat lunak (**Black-Box & White-Box Testing**) yang dibangun untuk memenuhi tugas mata kuliah **Rekayasa Perangkat Lunak**.

---

| 👥 Role Pengguna | 🧩 Modul Utama | 🗄️ Entitas Database | ⚙️ Arsitektur |
| :---: | :---: | :---: | :---: |
| **2 Role** (Pelanggan Publik & Admin Tunggal) | **4 Modul** | **3 Tabel Utama** (`users`, `registrations`, `bills`) | **Monolith MVC (Laravel + MySQL)** |

## Daftar Isi

- [Tentang SIWIFI](#tentang-siwifi)
- [Fitur Utama](#fitur-utama)
- [Tampilan Aplikasi](#tampilan-aplikasi)
- [Arsitektur & Alur Sistem](#arsitektur--alur-sistem)
- [Role & Akses](#role--akses)
- [Keamanan](#keamanan)
- [Tech Stack](#tech-stack)
- [Struktur Proyek](#struktur-proyek)
- [Instalasi Lokal](#instalasi-lokal)
- [Pengujian Perangkat Lunak](#pengujian-perangkat-lunak)
- [Pengembang](#pengembang)

---

## Tentang SIWIFI

Proses pendaftaran pemasangan jaringan internet (Wi-Fi) dan pengecekan tagihan bulanan secara manual melalui pesan singkat sering kali menyebabkan data calon pelanggan tercecer, keterlambatan verifikasi pemasangan, serta kesulitan pelanggan dalam mengetahui rincian tagihan aktif.

**SIWIFI** hadir sebagai portal layanan terintegrasi berbasis web yang memudahkan calon pelanggan untuk melihat pilihan paket internet, mengajukan pemasangan baru secara daring tanpa perlu membuat akun terlebih dahulu, serta mengecek dan mengonfirmasi pembayaran tagihan bulanan hanya menggunakan **Nomor WhatsApp** atau **ID Pelanggan**. Di sisi pengelola, seluruh pengajuan dan verifikasi pembayaran dipusatkan dalam satu **Dashboard Administrator**.

---

## Fitur Utama

| Modul | Deskripsi Fungsional |
| :--- | :--- |
| 🏠 **Landing Page & Katalog Paket** | Menampilkan informasi layanan, pilihan paket kecepatan internet (`Home Basic 10 Mbps`, `Family Stream 30 Mbps`, `Ultimate Pro 100 Mbps`), serta keunggulan layanan SIWIFI |
| 📝 **Pendaftaran Pemasangan Baru** | Formulir pengajuan pemasangan Wi-Fi dengan pilihan paket, metode pembayaran awal, serta unggah bukti transfer opsional (format `JPG/PNG`, maks `2 MB`) |
| 💳 **Portal Cek & Bayar Tagihan** | Pencarian profil dan daftar tagihan bulanan pelanggan menggunakan No. WhatsApp atau ID (`SW-...`), dilengkapi modal instruksi pembayaran (`QRIS`, `Transfer BCA`, `Transfer Mandiri`) dan konfirmasi bayar |
| 🔐 **Autentikasi Admin Tunggal** | Sistem login terproteksi khusus untuk akun administrator tunggal (`admin@siwifi.com`) menggunakan middleware autentikasi Laravel |
| 🛠️ **Dashboard & Verifikasi Admin** | Ringkasan statistik pelanggan aktif & pendapatan, persetujuan (`ACC`) / penolakan pendaftaran baru (dengan pembuatan tagihan bulan pertama otomatis saat di-ACC), serta konfirmasi pelunasan tagihan (`PAID`) |

---

## Tampilan Aplikasi

| Halaman Beranda & Pendaftaran | Portal Cek & Bayar Tagihan | Pilih Paket | Dashboard Admin SIWIFI |
| :---: | :---: | :---: | :---: |
| ![Landing](beranda.png) | ![Cek Tagihan](cektagihan.png) | ![Pilihan Paket WiFi](paket.png) | ![Pendaftaran](pendaftaran.png) |

---

## Arsitektur & Alur Sistem

```mermaid
flowchart TD
    A["🌐 Client Browser<br/>(Pelanggan Publik / Administrator)"] -->|HTTP / Fetch API Request| B["⚙️ Web Server<br/>(Apache XAMPP / PHP Built-in Server)"]
    B --> C["🚀 Laravel 12 MVC<br/>(Controllers, Blade Views, Tailwind CSS)"]
    C <-->|Eloquent ORM| D[("🗄️ MySQL Database<br/>(wifi_pay)")]
    C <-->|Upload Bukti Bayar| E[("📁 Public Storage<br/>(storage/app/public/proofs)")]
```

---

## Role & Akses

| Fitur / Hak Akses | Pelanggan (Publik) | Administrator |
| :--- | :---: | :---: |
| Melihat informasi paket & mengajukan pendaftaran Wi-Fi | ✅ | ❌ |
| Mengecek status & mengonfirmasi pembayaran tagihan via No. WA | ✅ | ❌ |
| Login ke portal manajemen `/admin` | ❌ | ✅ |
| Menyetujui (`ACC`) atau menolak pendaftaran pemasangan baru | ❌ | ✅ |
| Memverifikasi status pelunasan tagihan pelanggan | ❌ | ✅ |

---

## Keamanan

- **Proteksi CSRF (`X-CSRF-TOKEN`):** Seluruh pengiriman formulir maupun permintaan `fetch()` berbasis JSON dilindungi token CSRF Laravel.
- **Pembatasan Akun Admin Tunggal & Middleware `auth`:** Rute `/admin` dilindungi middleware autentikasi dan dibatasi secara eksplisit pada kredensial administrator yang terdaftar.
- **Validasi Input Server-Side:** Seluruh masukan pendaftaran (panjang karakter, tipe file gambar, dan batas ukuran maksimal `2048 KB`) divalidasi di sisi server sebelum disimpan.
- **Pencegahan SQL Injection & XSS:** Seluruh interaksi basis data menggunakan **Eloquent ORM**, dan tampilan dirender melalui template **Blade**.

---

## Tech Stack

| Layer | Teknologi |
| :--- | :--- |
| **Frontend** | HTML5, Blade Template, Tailwind CSS (CDN), Lucide Icons, Vanilla JavaScript (`Fetch API`) |
| **Backend** | PHP 8.2+, Laravel 12 Framework |
| **Database** | MySQL (`wifi_pay`) |
| **File Storage** | Laravel Public Storage (`storage/app/public/proofs`) |

---

## Struktur Proyek

```text
wifi-pay/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── LandingController.php   # Logika beranda, pendaftaran Wi-Fi, cek & bayar tagihan
│   │       └── AdminController.php     # Logika autentikasi admin, dashboard, ACC pendaftaran & tagihan
│   └── Models/
│       ├── User.php                    # Model akun administrator
│       ├── Registration.php            # Model data pendaftaran & pelanggan Wi-Fi
│       └── Bill.php                    # Model tagihan bulanan pelanggan
├── database/
│   ├── migrations/                     # Skema tabel users, registrations, dan bills
│   └── seeders/
│       └── AdminUserSeeder.php         # Seeder akun login admin tunggal
├── public/                             # Entry point aplikasi (index.php) & symlink storage
├── resources/
│   └── views/
│       ├── landing.blade.php           # Halaman utama & formulir pendaftaran pelanggan
│       ├── cek-tagihan.blade.php       # Halaman pencarian & pembayaran tagihan
│       ├── admin-login.blade.php       # Halaman login administrator
│       └── dashboard.blade.php         # Halaman dashboard manajemen admin
├── routes/
│   └── web.php                         # Definisi seluruh rute publik & admin
└── Pengujian_RPL_BlackBox_WhiteBox_SIWIFI.docx  # Laporan pengujian Black-Box & White-Box
```

---

## Instalasi Lokal

Pastikan perangkat telah terinstal **PHP (>= 8.2)**, **Composer**, dan **MySQL** (XAMPP / Laragon).

```bash
# 1. Clone atau masuk ke direktori proyek
cd wifi-pay

# 2. Install dependensi PHP
composer install

# 3. Salin file konfigurasi environment & buat application key
cp .env.example .env
php artisan key:generate
```

Sesuaikan koneksi database MySQL pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=wifi_pay
DB_USERNAME=root
DB_PASSWORD=
```

Jalankan migrasi database, seeder akun admin, serta server lokal:

```bash
# 4. Jalankan migrasi tabel & seeder akun admin
php artisan migrate --seed --class=AdminUserSeeder

# 5. Buat symbolic link storage untuk bukti pembayaran
php artisan storage:link

# 6. Jalankan server lokal Laravel
php artisan serve
```

Aplikasi dapat diakses melalui browser pada alamat **`http://127.0.0.1:8000`**, sedangkan halaman login admin dapat diakses di **`http://127.0.0.1:8000/admin/login`**.

---

## Pengujian Perangkat Lunak

Pengujian aplikasi SIWIFI telah didokumentasikan secara lengkap pada file **`Pengujian_RPL_BlackBox_WhiteBox_SIWIFI.docx`** dengan cakupan:
- **Black-Box Testing (10 Test Case):** Menguji fungsionalitas pendaftaran Wi-Fi, validasi batas ukuran/format bukti bayar, pencarian tagihan via No. WhatsApp, konfirmasi pembayaran, proteksi akses rute admin, serta proses ACC pendaftaran.
- **White-Box Testing (10 Test Case):** Menganalisis percabangan logika (*Branch & Basis Path Coverage*) pada `AdminController::login()`, `AdminController::approveRegistration()`, `LandingController::store()`, dan `LandingController::checkBill()` dengan tingkat cakupan cabang **100%**.

---

## Pengembang

| NPM | Nama |  |
| :---: | :--- | :--- |
| `202343501597` | `Ade Noviar Ramadhan` |
| `202343501607` | `Novita Dian Fitriani` |
| `202343501637` | `Muhammad Burhanudin Akmal` |

`Rekayasa Perangkat Lunak` • `Universitas Indraprasta PGRI`

---

<div align="center">
  <sub>SIWIFI — Sistem Informasi Layanan Internet & Tagihan Wi-Fi</sub>
</div>