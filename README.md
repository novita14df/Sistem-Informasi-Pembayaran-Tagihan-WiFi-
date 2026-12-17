<div align="center">

# 🌐 SIWIFI
**Sistem Informasi Layanan Internet, Pendaftaran Pemasangan & Pembayaran Tagihan Wi-Fi**

<p align="center">
  <img src="docs/thumbnail.png" alt="SIWIFI Banner" width="800">
</p>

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
> Repository ini memuat **source code aplikasi web Laravel (`SIWIFI`)** beserta dokumentasi pengujian perangkat lunak (**Black-Box & White-Box Testing**) yang dibangun untuk memenuhi tugas mata kuliah **Rekayasa Perangkat Lunak**.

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

| Halaman Beranda | Portal Cek & Bayar Tagihan | Pilih Paket | Formulir Pendaftaran |
| :---: | :---: | :---: | :---: |
| ![Landing](docs/beranda.png) | ![Cek Tagihan](docs/cektagihan.png) | ![Pilihan Paket WiFi](docs/paket.png) | ![Pendaftaran](docs/pendaftaran.png) |

---

## Arsitektur & Alur Sistem

```mermaid
flowchart TD
    A["🌐 Client Browser<br/>(Pelanggan Publik / Administrator)"] -->|HTTP / Fetch API Request| B["⚙️ Web Server<br/>(Apache XAMPP / PHP Built-in Server)"]
    B --> C["🚀 Laravel 12 MVC<br/>(Controllers, Blade Views, Tailwind CSS)"]
    C <-->|Eloquent ORM| D[("🗄️ MySQL Database<br/>(wifi_pay)")]
    C <-->|Upload Bukti Bayar| E[("📁 Public Storage<br/>(storage/app/public/proofs)")]