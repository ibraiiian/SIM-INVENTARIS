# SIM Inventaris (Sistem Informasi Manajemen Inventaris)

Aplikasi Sistem Informasi Manajemen Inventaris berbasis web yang dibangun menggunakan framework Laravel.

## Fitur Utama

- Manajemen Kategori Barang
- Manajemen Data Barang
- Manajemen Stok Barang (Barang Masuk / Keluar)
- Notifikasi Stok Menipis (Low Stock Alert), muncul di dashboard saat stok di bawah 5
- Laporan Stok dengan filter kategori dan total nilai aset (khusus admin)
- Hak Akses Berbasis Peran (Role-Based Access Control)

## Teknologi

- Laravel 12 dan PHP 8.2+
- Blade, Alpine.js, dan Tailwind CSS 3, dibangun dengan Vite 7
- Laravel Breeze untuk login
- SQLite sebagai database bawaan di `.env.example`, bisa diganti MySQL

## Kredensial Login (Default)

Setelah Anda menjalankan seeder database (`php artisan db:seed`), sistem akan otomatis membuat akun default untuk keperluan pengujian dan penggunaan awal. Anda dapat login menggunakan kredensial berikut:

### 1. Administrator (Admin)
Memiliki akses penuh ke seluruh fitur aplikasi.
- **Email:** `admin@example.com`
- **Password:** `password`

### 2. Staff Inventory (User)
Bisa melihat dashboard serta mencatat barang masuk dan keluar. Kategori, data barang, dan laporan stok hanya untuk admin.
- **Email:** `staff@example.com`
- **Password:** `password`

> **Catatan:** Sangat disarankan untuk segera mengubah password atau email default ini setelah aplikasi di-deploy ke production.

## Panduan Instalasi

Berikut adalah langkah-langkah untuk menjalankan aplikasi ini di environment lokal Anda:

1. Clone repository ini.
2. Salin file `.env.example` menjadi `.env` dan sesuaikan konfigurasi database Anda:
   ```bash
   cp .env.example .env
   ```
3. Install dependensi PHP menggunakan Composer:
   ```bash
   composer install
   ```
4. Install dependensi Node.js (untuk compile asset menggunakan Vite):
   ```bash
   npm install
   npm run build
   ```
5. Generate application key:
   ```bash
   php artisan key:generate
   ```
6. Jalankan migrasi dan seeder database (Ini penting untuk membuat tabel dan akun login default):
   ```bash
   php artisan migrate --seed
   ```
7. Jalankan local development server:
   ```bash
   php artisan serve
   ```
8. Buka browser dan akses `http://localhost:8000`.
