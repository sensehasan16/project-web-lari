# 🏃 RUN EVENT
### Running Event Registration Platform

![Laravel](https://laravel.com/img/logomark.min.svg)

**Platform Pendaftaran dan Pengelolaan Event Lari Berbasis Web**

Run Event merupakan aplikasi web yang dibangun menggunakan Laravel untuk mempermudah penyelenggaraan dan pendaftaran event lari secara online. Aplikasi ini menyediakan sistem pendaftaran peserta, pengelolaan event, penggunaan kupon diskon, manajemen kuota, serta pembayaran digital menggunakan Midtrans.

Dengan adanya aplikasi ini, peserta dapat menemukan event lari dan melakukan pendaftaran secara online, sedangkan administrator dapat mengelola seluruh kebutuhan event melalui dashboard admin.

<div align="center">

![Laravel](https://img.shields.io/badge/Laravel-13.8%2B-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/Database-MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Tailwind](https://img.shields.io/badge/Tailwind_CSS-3-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)
![Midtrans](https://img.shields.io/badge/Payment-Midtrans-00A5E5?style=for-the-badge)

![Typing SVG](https://readme-typing-svg.demolab.com?font=Fira+Code&weight=500&size=18&pause=1000&color=F05340&center=true&vCenter=true&width=500&lines=Discover+Running+Events;Register+Your+Favorite+Race;Run+Together%2C+Achieve+Together!)

[Repository](https://github.com/sensehasan16/project-web-lari) · [Laravel Documentation](https://laravel.com/docs)

</div>

---

## 📑 Daftar Isi

- [Tentang Aplikasi](#-tentang-aplikasi)
- [Fitur Aplikasi](#-fitur-aplikasi)
- [Teknologi](#-teknologi-yang-digunakan)
- [Persyaratan Sistem](#-persyaratan-sistem)
- [Instalasi Project](#-instalasi-project)
- [Konfigurasi Database](#-konfigurasi-database)
- [Konfigurasi Midtrans](#-konfigurasi-midtrans)
- [Menjalankan Aplikasi](#-menjalankan-aplikasi)
- [Panduan Penggunaan](#-panduan-penggunaan)
- [Struktur Folder](#-struktur-folder)
- [Keamanan](#-keamanan-aplikasi)
- [Developer](#-developer)

---

## 📌 Tentang Aplikasi

Run Event dikembangkan sebagai platform digital untuk membantu proses pengelolaan kegiatan olahraga, khususnya event lari.

Pada umumnya, proses pendaftaran event membutuhkan pengelolaan data peserta, informasi kegiatan, kuota pendaftaran, dan pembayaran. Melalui aplikasi ini, proses tersebut dapat dilakukan dalam satu sistem yang terintegrasi.

Aplikasi memiliki dua bagian utama:

**1. Participant Area**

Bagian yang digunakan oleh peserta untuk melihat informasi event, membuat akun, mendaftar kegiatan, menggunakan kupon, dan melakukan pembayaran.

**2. Administrator Area**

Bagian yang digunakan oleh admin untuk mengelola informasi event, kategori, kota, kupon, serta memantau data pendaftaran peserta.

## ✨ Fitur Aplikasi

### 🏃 1. Fitur Peserta

| Fitur | Deskripsi |
|---|---|
| Registrasi | Membuat akun peserta baru |
| Login | Masuk ke akun peserta |
| Daftar Event | Melihat event lari yang tersedia |
| Filter Kategori | Memfilter event berdasarkan kategori |
| Pendaftaran Event | Mengisi formulir pendaftaran |
| Event Saya | Melihat event yang telah diikuti |
| Kupon Diskon | Menggunakan kode kupon saat pendaftaran |
| Pembayaran | Melakukan pembayaran melalui Midtrans |
| Status Pembayaran | Memeriksa status pembayaran |

### ⚙️ 2. Fitur Administrator

| Fitur | Deskripsi |
|---|---|
| Dashboard | Melihat ringkasan informasi aplikasi |
| Event Management | Menambah, mengubah, dan menghapus event |
| Category Management | Mengelola kategori event |
| City Management | Mengelola kota penyelenggaraan |
| Coupon Management | Membuat dan mengelola kupon diskon |
| Participant Management | Melihat dan mengelola data peserta |
| Event Participants | Melihat peserta berdasarkan event |
| Export CSV | Mengunduh data peserta dalam format CSV |

### 🔄 3. Fitur Sistem

- Pengelolaan kuota peserta secara otomatis.
- Validasi ketersediaan kuota sebelum pendaftaran.
- Database transaction untuk menjaga konsistensi data.
- Pengurangan kuota secara terkontrol ketika peserta mendaftar.
- Integrasi pembayaran menggunakan Midtrans.
- Pembaruan status pembayaran melalui webhook.
- Pemisahan autentikasi peserta dan administrator.

## 🛠️ Teknologi yang Digunakan

| Teknologi | Fungsi |
|---|---|
| PHP 8.3 | Bahasa pemrograman backend |
| Laravel 13 | Framework aplikasi |
| MySQL / SQLite | Database |
| Blade | Template halaman |
| Tailwind CSS | Desain antarmuka |
| Alpine.js | Interaksi frontend |
| Vite | Pengelolaan asset frontend |
| Midtrans | Payment Gateway |
| Composer | Dependency management |
| NPM | Package management |

## 💻 Persyaratan Sistem

Sebelum melakukan instalasi, pastikan perangkat sudah memiliki:

- PHP versi 8.3 atau lebih baru.
- Composer.
- Node.js dan NPM.
- MySQL atau SQLite.
- Git.
- Web browser seperti Google Chrome.

Jika menggunakan Windows, kamu dapat menggunakan Laragon untuk menjalankan PHP dan MySQL secara lokal.

---

## 🚀 Instalasi Project

Ikuti langkah-langkah berikut untuk menjalankan aplikasi Run Event di komputer lokal.

### 1. Clone Repository

Buka terminal atau Command Prompt, kemudian jalankan:

```bash
git clone https://github.com/sensehasan16/project-web-lari.git
```

Masuk ke direktori project:

```bash
cd project-web-lari
```

### 2. Install Dependency Laravel

Jalankan perintah berikut untuk menginstal seluruh dependency backend:

```bash
composer install
```

Tunggu sampai proses instalasi selesai.

### 3. Install Dependency Frontend

Jalankan:

```bash
npm install
```

Perintah ini digunakan untuk menginstal kebutuhan frontend seperti Tailwind CSS, Alpine.js, dan Vite.

### 4. Membuat File Environment

Salin file `.env.example` menjadi `.env`.

Untuk Windows Command Prompt:

```cmd
copy .env.example .env
```

Untuk Linux atau macOS:

```bash
cp .env.example .env
```

File `.env` digunakan untuk menyimpan konfigurasi aplikasi, database, dan layanan eksternal.

### 5. Generate Application Key

Jalankan:

```bash
php artisan key:generate
```

Perintah ini menghasilkan application key yang digunakan Laravel untuk kebutuhan enkripsi aplikasi.

---

## 🗄️ Konfigurasi Database

Aplikasi menggunakan SQLite sebagai konfigurasi database bawaan. Kamu juga dapat menggunakan MySQL.

### A. Menggunakan SQLite

Buka file `.env` dan pastikan konfigurasi berikut:

```env
DB_CONNECTION=sqlite
```

Pastikan file database tersedia di:

```text
database/database.sqlite
```

Jika belum tersedia, buat file tersebut.

Windows PowerShell:

```powershell
if (!(Test-Path database/database.sqlite)) {
    New-Item -ItemType File database/database.sqlite
}
```

Linux atau macOS:

```bash
touch database/database.sqlite
```

### B. Menggunakan MySQL

Jika ingin menggunakan MySQL, buat database terlebih dahulu melalui phpMyAdmin.

Contoh nama database:

```text
project_web_lari
```

Kemudian ubah konfigurasi pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=project_web_lari
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password dengan konfigurasi MySQL masing-masing.

### C. Menjalankan Migration

Setelah database berhasil dikonfigurasi, jalankan:

```bash
php artisan migrate
```

Perintah tersebut akan membuat tabel-tabel yang dibutuhkan oleh aplikasi.

---

## 💳 Konfigurasi Midtrans

Aplikasi menggunakan Midtrans sebagai layanan pembayaran digital.

Untuk melakukan pengujian pembayaran, gunakan lingkungan Sandbox dari Midtrans.

**Langkah konfigurasi:**

1. Kunjungi [Website Midtrans](https://midtrans.com/).
2. Buat akun Midtrans jika belum memilikinya.
3. Masuk ke dashboard Midtrans.
4. Pilih lingkungan Sandbox.
5. Ambil Server Key dan Client Key.
6. Masukkan kredensial tersebut ke konfigurasi environment aplikasi sesuai nama variabel yang digunakan pada source code.
7. Konfigurasikan URL notifikasi pembayaran.

**Endpoint Payment Notification:**

```text
/peserta/payment/notification
```

Endpoint tersebut digunakan oleh Midtrans untuk mengirimkan notifikasi perubahan status pembayaran.

> **Penting:** Jangan mengunggah Server Key, password, atau file `.env` ke repository publik.

---

## ▶️ Menjalankan Aplikasi

Setelah semua konfigurasi selesai, aplikasi dapat dijalankan.

### 1. Menjalankan Laravel

Buka terminal dan jalankan:

```bash
php artisan serve
```

Server Laravel akan berjalan secara lokal.

### 2. Menjalankan Vite

Buka terminal baru pada direktori project, kemudian jalankan:

```bash
npm run dev
```

Vite digunakan untuk menjalankan proses frontend selama pengembangan.

### 3. Membuka Aplikasi

Buka browser dan akses:

```text
http://127.0.0.1:8000
```

Aplikasi Run Event sekarang dapat diakses melalui browser.

---

## 📖 Panduan Penggunaan Aplikasi

### 🏃 A. Panduan untuk Peserta

**1. Membuka Halaman Utama**

Buka aplikasi melalui browser. Pada halaman utama, pengguna dapat melihat informasi dan event lari yang tersedia.

**2. Melihat Daftar Event**

Buka halaman event melalui alamat:

```text
http://127.0.0.1:8000/peserta/events
```

Peserta dapat melihat daftar event yang tersedia dan menggunakan filter kategori.

**3. Membuat Akun Peserta**

Jika belum mempunyai akun:

- Pilih menu registrasi.
- Buka halaman `/peserta/register`.
- Isi formulir registrasi.
- Kirim formulir untuk membuat akun.

**4. Login Peserta**

Setelah memiliki akun, buka:

```text
http://127.0.0.1:8000/peserta/login
```

Masukkan informasi akun untuk masuk ke sistem peserta.

**5. Melakukan Pendaftaran Event**

- Pilih event yang ingin diikuti.
- Buka detail atau formulir pendaftaran event.
- Isi informasi yang diminta.
- Periksa informasi pendaftaran.
- Gunakan kupon jika tersedia.
- Kirim formulir pendaftaran.

**6. Melakukan Pembayaran**

Setelah pendaftaran berhasil:

- Buka halaman pembayaran.
- Periksa jumlah pembayaran.
- Lanjutkan pembayaran menggunakan Midtrans.
- Ikuti instruksi pembayaran yang muncul.
- Tunggu pembaruan status pembayaran.

**7. Melihat Event yang Diikuti**

Peserta dapat melihat daftar event yang sudah diikuti melalui halaman:

```text
http://127.0.0.1:8000/peserta/my-events
```

### ⚙️ B. Panduan untuk Administrator

Administrator bertugas mengelola data dan aktivitas aplikasi.

Untuk masuk ke dashboard admin, gunakan akun yang telah memiliki hak akses administrator.

**1. Login Admin**

Login menggunakan akun administrator melalui halaman autentikasi aplikasi.

**2. Membuka Dashboard**

Setelah berhasil login, administrator dapat membuka dashboard untuk melihat ringkasan informasi aplikasi.

**3. Mengelola Event**

Pada menu Events, administrator dapat:

- Menambahkan event baru.
- Mengubah informasi event.
- Menghapus event.
- Mengatur informasi event sesuai kebutuhan.

**4. Mengelola Kategori**

Pada menu Categories, administrator dapat mengelola kategori event yang tersedia.

**5. Mengelola Kota**

Pada menu Cities, administrator dapat menambahkan dan mengelola data kota penyelenggaraan event.

**6. Mengelola Kupon**

Pada menu Coupons, administrator dapat membuat dan mengelola kode kupon diskon.

**7. Mengelola Peserta**

Pada menu Participants, administrator dapat:

- Melihat data peserta.
- Melihat peserta berdasarkan event.
- Mengekspor data peserta ke CSV.
- Mengelola pendaftaran yang belum dibayar.

---

## 📂 Struktur Folder Project

```text
project-web-lari/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Admin/
│   │       └── Participant/
│   └── Models/
│
├── bootstrap/
├── config/
│
├── database/
│   ├── migrations/
│   ├── factories/
│   └── seeders/
│
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│
├── routes/
│   ├── web.php
│   └── auth.php
│
├── storage/
├── tests/
│
├── .env.example
├── artisan
├── composer.json
├── package.json
├── vite.config.js
└── README.md
```

## 🔐 Keamanan Aplikasi

Beberapa mekanisme keamanan yang diterapkan dalam aplikasi:

- Autentikasi pengguna untuk membatasi akses.
- Pemisahan hak akses peserta dan administrator.
- Middleware untuk melindungi halaman admin.
- Database transaction pada proses pendaftaran.
- Validasi ketersediaan kuota.
- Penyimpanan konfigurasi rahasia menggunakan file `.env`.

## 📝 Catatan Pengembangan

- Aplikasi dikembangkan menggunakan Laravel.
- Database dapat menggunakan SQLite maupun MySQL.
- Pembayaran Midtrans dapat diuji menggunakan Sandbox.
- Untuk mengakses fitur administrator, diperlukan akun dengan hak akses admin.
- Pastikan konfigurasi environment sudah benar sebelum menjalankan aplikasi.

## 👨‍💻 Developer

**Sense Hasan**

Project: Run Event – Running Event Registration Platform

GitHub: [@sensehasan16](https://github.com/sensehasan16)

Repository: [project-web-lari](https://github.com/sensehasan16/project-web-lari)

---

<div align="center">

### 🏃 RUN TOGETHER, ACHIEVE TOGETHER!

**Thank you for visiting this repository.**

⭐ If you find this project useful, don't forget to give it a star!

</div>
