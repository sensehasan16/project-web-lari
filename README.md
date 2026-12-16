# 🏃 RunEvent – Platform Pendaftaran Event Lari

RunEvent adalah aplikasi berbasis web yang dikembangkan menggunakan Laravel untuk mempermudah proses pengelolaan dan pendaftaran event lari. Aplikasi ini menyediakan sistem pendaftaran peserta secara online, pengelolaan event oleh admin, penggunaan kupon diskon, serta pembayaran digital melalui integrasi Midtrans.

Aplikasi ini memiliki dua jenis pengguna, yaitu peserta dan admin, dengan hak akses dan fitur yang berbeda.

## ✨ Fitur Utama

### 1. Peserta
- Registrasi dan login akun peserta.
- Melihat daftar event lari yang tersedia.
- Melihat informasi dan detail event.
- Melakukan pendaftaran event.
- Melihat daftar event yang telah diikuti.
- Menggunakan kupon diskon saat pendaftaran.
- Melakukan pembayaran melalui Midtrans.
- Melihat status pembayaran dan pendaftaran.

### 2. Admin
- Dashboard untuk memantau data aplikasi.
- Mengelola data event lari.
- Mengelola kategori event.
- Mengelola kota penyelenggaraan.
- Mengelola kupon diskon.
- Melihat dan mengelola data peserta.
- Melihat daftar peserta pada setiap event.
- Mengekspor data peserta ke format CSV.
- Mengelola pendaftaran yang belum dibayar.

### 3. Sistem Otomatis
- Pengelolaan kuota event secara otomatis.
- Validasi ketersediaan kuota ketika pendaftaran.
- Penggunaan database transaction untuk menjaga konsistensi data pendaftaran.
- Integrasi pembayaran Midtrans.
- Pembaruan status pembayaran melalui notifikasi (webhook) Midtrans.

## 🛠️ Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP 8.3+ | Bahasa pemrograman backend |
| Laravel 13 | Framework backend |
| MySQL / SQLite | Database |
| Blade | Template halaman |
| Tailwind CSS | Styling antarmuka |
| Alpine.js | Interaksi frontend |
| Vite | Asset bundler |
| Midtrans | Payment Gateway |
| Composer | Dependency management |
| NPM | Frontend package management |

## 📋 Persyaratan Instalasi

Pastikan perangkat sudah memiliki:
- PHP versi 8.3 atau lebih baru.
- Composer.
- Node.js dan NPM.
- MySQL atau SQLite.
- Git.

## 🚀 Cara Instalasi dan Menjalankan Aplikasi

### 1. Clone Repository

```bash
git clone https://github.com/sensehasan16/project-web-lari.git
```

Masuk ke folder project:

```bash
cd project-web-lari
```

### 2. Install Dependency

Install dependency Laravel:

```bash
composer install
```

Install dependency frontend:

```bash
npm install
```

### 3. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

```bash
cp .env.example .env
```

Untuk pengguna Windows, file juga bisa disalin secara manual melalui File Explorer.

Generate application key:

```bash
php artisan key:generate
```

### 4. Konfigurasi Database

Buka file `.env`, kemudian sesuaikan konfigurasi database.

Contoh menggunakan MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=project_web_lari
DB_USERNAME=root
DB_PASSWORD=
```

Buat database dengan nama `project_web_lari` melalui phpMyAdmin atau MySQL.

### 5. Jalankan Migration

Untuk membuat tabel database:

```bash
php artisan migrate
```

### 6. Konfigurasi Midtrans

Siapkan akun Midtrans dan masukkan kredensial pembayaran ke dalam file `.env` sesuai nama variabel yang digunakan pada konfigurasi aplikasi.

Gunakan Server Key dan Client Key dari lingkungan Sandbox untuk pengujian.

Pastikan URL webhook atau Payment Notification Midtrans diarahkan ke endpoint:

```text
/peserta/payment/notification
```

### 7. Jalankan Aplikasi

Jalankan frontend:

```bash
npm run dev
```

Buka terminal baru, kemudian jalankan server Laravel:

```bash
php artisan serve
```

Akses aplikasi melalui browser:

```text
http://127.0.0.1:8000
```

## 📖 Panduan Penggunaan Aplikasi

### A. Penggunaan sebagai Peserta

1. Buka halaman utama aplikasi.
2. Pilih menu event untuk melihat daftar event lari.
3. Pilih event yang ingin diikuti.
4. Buat akun melalui menu registrasi peserta jika belum memiliki akun.
5. Login menggunakan akun peserta.
6. Pilih event dan isi formulir pendaftaran.
7. Masukkan kode kupon apabila tersedia.
8. Periksa ringkasan pendaftaran dan total pembayaran.
9. Lakukan pembayaran melalui Midtrans.
10. Periksa status pembayaran dan pendaftaran melalui menu event saya.

### B. Penggunaan sebagai Admin

1. Login menggunakan akun yang memiliki hak akses admin.
2. Masuk ke halaman dashboard admin.
3. Kelola data event melalui menu Events.
4. Kelola kategori dan kota melalui menu Categories dan Cities.
5. Tambahkan atau kelola kupon melalui menu Coupons.
6. Pantau data peserta melalui menu Participants.
7. Lihat peserta berdasarkan event yang dipilih.
8. Ekspor data peserta apabila diperlukan.

## 📁 Struktur Folder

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
├── database/
│   ├── migrations/
│   ├── factories/
│   └── seeders/
│
├── public/
├── resources/
│   └── views/
│
├── routes/
│   ├── web.php
│   └── auth.php
│
├── storage/
├── tests/
├── .env.example
├── artisan
├── composer.json
├── package.json
└── README.md
```

## 🔐 Hak Akses Pengguna

| Pengguna | Hak Akses |
|---|---|
| Peserta | Melihat event, mendaftar, dan melakukan pembayaran |
| Admin | Mengelola event, kategori, kota, kupon, dan peserta |

## ⚠️ Catatan

- Pastikan database sudah dikonfigurasi sebelum menjalankan aplikasi.
- Akun admin harus memiliki hak akses admin agar dapat membuka dashboard admin.
- Gunakan kredensial Midtrans Sandbox untuk pengujian pembayaran.
- Jangan membagikan file `.env` karena berisi informasi konfigurasi dan kredensial aplikasi.
- Pastikan webhook Midtrans dapat diakses agar pembaruan status pembayaran berjalan dengan baik.

## 👨‍💻 Developer

**Project:** RunEvent – Platform Pendaftaran Event Lari

**Repository:** https://github.com/sensehasan16/project-web-lari

**Framework:** Laravel

---

Dikembangkan sebagai project aplikasi web untuk pengelolaan dan pendaftaran event lari secara online.
