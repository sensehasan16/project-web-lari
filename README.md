&#x20;\<div align="center">

\<img src="[https://laravel.com/img/logomark.min.svg](https://laravel.com/img/logomark.min.svg)" width="85" alt="Laravel Logo">

# 🏃 RUN EVENT

### Running Event Registration Platform

**Platform Pendaftaran dan Pengelolaan Event Lari Berbasis Web**

\<img src="[https://readme-typing-svg.demolab.com?font=Fira+Code&weight=500&size=18&pause=1000&color=F05340&center=true&vCenter=true&width=500&lines=Discover+Running+Events;Register+Your+Favorite+Race;Run+Together%2C+Achieve+Together](https://readme-typing-svg.demolab.com?font=Fira+Code\&weight=500\&size=18\&pause=1000\&color=F05340\&center=true\&vCenter=true\&width=500\&lines=Discover+Running+Events;Register+Your+Favorite+Race;Run+Together%2C+Achieve+Together)!" alt="Typing SVG">




\


\<br>

[**Repository**](https://github.com/sensehasan16/project-web-lari)

\</div>

---

## 📌 Tentang Project

**Run Event** merupakan aplikasi berbasis web yang dikembangkan menggunakan framework Laravel untuk mempermudah proses pendaftaran dan pengelolaan event lari secara online.

Aplikasi ini memungkinkan peserta untuk mencari event lari, melakukan pendaftaran, menggunakan kupon diskon, serta melakukan pembayaran secara digital melalui integrasi Midtrans.

Selain itu, tersedia halaman administrator untuk mengelola event, kategori, kota, kupon, dan data peserta.

## ✨ Fitur Aplikasi

\<table>
\<tr>
\<td width="50%">

### 🏃 Peserta

- Registrasi dan login peserta.
- Melihat daftar event lari.
- Melihat detail event.
- Mendaftar event lari.
- Melihat event yang diikuti.
- Menggunakan kode kupon.
- Melakukan pembayaran Midtrans.
- Memeriksa status pembayaran.

\</td>
\<td width="50%">

### ⚙️ Administrator

- Dashboard admin.
- Mengelola event.
- Mengelola kategori event.
- Mengelola kota.
- Mengelola kupon diskon.
- Mengelola data peserta.
- Melihat peserta berdasarkan event.
- Ekspor data peserta ke CSV.

\</td>
\</tr>
\</table>

### 🔄 Sistem Otomatis

- Pengelolaan kuota peserta.
- Validasi kuota sebelum pendaftaran.
- Database transaction untuk menjaga konsistensi pendaftaran.
- Integrasi pembayaran Midtrans.
- Pembaruan status pembayaran melalui webhook.

## 🛠️ Teknologi

| Teknologi      | Keterangan         |
| -------------- | ------------------ |
| PHP 8.3+       | Bahasa pemrograman |
| Laravel 13     | Backend framework  |
| MySQL / SQLite | Database           |
| Blade          | Template engine    |
| Tailwind CSS   | Styling            |
| Alpine.js      | Interaksi frontend |
| Vite           | Asset bundler      |
| Midtrans       | Payment gateway    |
| Composer       | Dependency manager |
| NPM            | Package manager    |

## 📋 Persyaratan

Sebelum menjalankan aplikasi, pastikan sudah menginstal:

- PHP 8.3 atau lebih baru.
- Composer.
- Node.js dan NPM.
- Database SQLite atau MySQL.
- Git.

## 🚀 Instalasi Project

### 1. Clone Repository

```bash
git clone https://github.com/sensehasan16/project-web-lari.git
```

Masuk ke direktori project:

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

Jika menggunakan Windows, file `.env.example` juga bisa disalin secara manual kemudian diubah namanya menjadi `.env`.

Generate application key:

```bash
php artisan key:generate
```

### 4. Konfigurasi Database

Aplikasi menyediakan konfigurasi SQLite sebagai database bawaan.

**Pilihan A – Menggunakan SQLite**

Atur bagian database pada `.env`:

```env
DB_CONNECTION=sqlite
```

Pastikan file database tersedia di:

```text
database/database.sqlite
```

Jika belum tersedia, buat file tersebut terlebih dahulu.

**Pilihan B – Menggunakan MySQL**

Jika ingin menggunakan MySQL, buat database melalui phpMyAdmin atau MySQL dengan nama `project_web_lari`.

Kemudian ubah konfigurasi `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=project_web_lari
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password berdasarkan konfigurasi MySQL masing-masing.

### 5. Jalankan Migration

Untuk membuat tabel database:

```bash
php artisan migrate
```

### 6. Konfigurasi Midtrans

Untuk mengaktifkan pembayaran, siapkan akun Midtrans.

1. Buat akun melalui [Midtrans](https://midtrans.com/).
2. Masuk ke dashboard Midtrans.
3. Gunakan kredensial Sandbox untuk pengujian.
4. Masukkan Server Key dan Client Key sesuai konfigurasi yang digunakan pada source code aplikasi.
5. Konfigurasikan Payment Notification URL menuju endpoint webhook:

```text
/peserta/payment/notification
```

Pastikan endpoint dapat diakses oleh layanan Midtrans.

> Jangan memasukkan Server Key atau kredensial rahasia ke repository publik.

### 7. Jalankan Aplikasi

Jalankan Vite:

```bash
npm run dev
```

Buka terminal baru dan jalankan Laravel:

```bash
php artisan serve
```

Buka browser:

```text
http://127.0.0.1:8000
```

\<details> \<summary>\<b>📦 Build frontend untuk production\</b>\</summary>

Jika ingin membuat asset frontend untuk production:

```bash
npm run build
```

\</details>

---

## 📖 Cara Menggunakan Aplikasi

### 🏃 A. Panduan Peserta

1. Buka halaman utama Run Event.
2. Pilih menu event untuk melihat event yang tersedia.
3. Pilih salah satu event untuk melihat detailnya.
4. Lakukan registrasi akun peserta jika belum memiliki akun.
5. Login menggunakan akun peserta.
6. Pilih event yang ingin diikuti.
7. Isi formulir pendaftaran sesuai informasi yang diminta.
8. Masukkan kode kupon jika tersedia.
9. Periksa total biaya pendaftaran.
10. Lanjutkan pembayaran melalui Midtrans.
11. Setelah pembayaran, periksa status pendaftaran melalui menu Event Saya.

### ⚙️ B. Panduan Administrator

1. Login menggunakan akun yang memiliki hak akses administrator.
2. Masuk ke dashboard admin.
3. Pilih menu Events untuk mengelola event lari.
4. Kelola Categories untuk mengatur kategori event.
5. Kelola Cities untuk mengatur kota penyelenggaraan.
6. Gunakan menu Coupons untuk mengelola kode diskon.
7. Buka menu Participants untuk melihat data peserta.
8. Pilih event untuk melihat peserta yang terdaftar.
9. Gunakan fitur ekspor CSV jika ingin mengunduh data peserta.

---

## 📂 Struktur Project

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
│
├── .env.example
├── artisan
├── composer.json
├── package.json
├── vite.config.js
└── README.md
```

## 🔐 Hak Akses

| Role    | Akses                                               |
| ------- | --------------------------------------------------- |
| Guest   | Melihat halaman utama dan daftar event              |
| Peserta | Registrasi, login, pendaftaran event, pembayaran    |
| Admin   | Mengelola event, kategori, kota, kupon, dan peserta |

## 🔒 Keamanan

- Menggunakan autentikasi untuk membatasi akses pengguna.
- Memisahkan hak akses peserta dan administrator.
- Menggunakan middleware untuk melindungi halaman admin.
- Menggunakan database transaction dalam proses pendaftaran.
- Menyimpan konfigurasi rahasia pada file `.env`.

## 👨‍💻 Developer

\<div align="center">

**RUN EVENT PROJECT**

Developed by **Sense Hasan**



\<br>

*Run Together, Achieve Together! 🏃*

\</div>

---

\<div align="center">

**⭐ Jika project ini bermanfaat, jangan lupa berikan Star pada repository ini!**

\</div>
