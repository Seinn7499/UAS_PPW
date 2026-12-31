# Arsip Dokumen Program Studi

Aplikasi web untuk mengelola arsip dokumen program studi berdasarkan nomor, judul, dan kategori. Aplikasi ini dibangun menggunakan Laravel dengan konsep MVC dan basis data MySQL.

Proyek ini merupakan implementasi tugas UAS Praktikum Pemrograman Web (Paket C).

## Fitur Aplikasi

### 1. Autentikasi Pengguna
- Login dan logout.
- Pengelolaan sesi pengguna.
- Pembagian hak akses berdasarkan role.

### 2. Admin
- Melihat daftar dokumen.
- Menambahkan dokumen.
- Mengubah dokumen.
- Menghapus dokumen.
- Melakukan pencarian dan filter kategori.

### 3. Pembaca
- Melihat daftar dokumen.
- Mencari dokumen berdasarkan judul.
- Memfilter dokumen berdasarkan kategori.
- Tidak memiliki akses untuk menambah, mengubah, atau menghapus dokumen.

### 4. Pengelolaan Data
- Data kategori dan dokumen memiliki relasi one-to-many.
- Nomor dokumen wajib diisi dan harus unik.
- Judul dokumen wajib diisi.
- Kategori harus tersedia di dalam basis data.

## Teknologi yang Digunakan

| Teknologi | Keterangan |
|---|---|
| PHP | 8.4.12 |
| Laravel | 13.50.0 |
| MySQL | 8.4.3 |
| Composer | Dependency management |
| Blade | Template engine |
| Laragon | Lingkungan pengembangan |
| Visual Studio Code | Code editor |

## Struktur Folder

```text
arsip_dokumen_prodi/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   └── DokumenController.php
│   │   └── Middleware/
│   │       └── RoleMiddleware.php
│   └── Models/
│       ├── Dokumen.php
│       ├── Kategori.php
│       └── User.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   └── views/
│       ├── auth/
│       └── dokumen/
├── routes/
│   └── web.php
├── tests/
│   └── Feature/
└── README.md
```

## Persyaratan

Sebelum menjalankan aplikasi, pastikan perangkat sudah memiliki:

- PHP 8.4 atau lebih baru.
- Composer.
- MySQL.
- Laragon atau lingkungan pengembangan PHP lainnya.

## Instalasi dan Konfigurasi

### 1. Clone Repository

```bash
git clone https://github.com/Seinn7499/UAS_PPW.git
```

Masuk ke direktori proyek:

```bash
cd UAS_PPW
```

### 2. Install Dependency

```bash
composer install
```

### 3. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`:

```bash
cp .env.example .env
```

Pada Windows, file tersebut juga dapat disalin secara manual.

Buat database MySQL dengan nama:

```sql
CREATE DATABASE arsip_dokumen_prodi;
```

Sesuaikan konfigurasi database di file `.env`:

```env
APP_NAME="Arsip Dokumen Prodi"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=arsip_dokumen_prodi
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password dengan konfigurasi MySQL masing-masing.

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Migrasi dan Seeder

Jalankan migrasi tabel dan pengisian data awal:

```bash
php artisan migrate --seed
```

### 6. Jalankan Aplikasi

```bash
php artisan serve --port=8000
```

Buka aplikasi melalui browser:

http://localhost:8000

## Akun Pengujian

Akun berikut tersedia setelah menjalankan seeder:

| Peran | Email | Password |
|---|---|---|
| Admin | admin@arsip.test | password123 |
| Pembaca | pembaca@arsip.test | password123 |

**Catatan:** Akun tersebut hanya untuk pengujian lokal. Jangan gunakan password bawaan untuk lingkungan produksi.

## Data Awal

Seeder menyediakan dua kategori dan dua dokumen awal.

| Nomor | Judul Dokumen | Kategori |
|---|---|---|
| DK001 | Panduan Praktikum | Akademik |
| DK002 | SOP Laboratorium | Operasional |

## Pengujian

Untuk menjalankan pengujian otomatis Laravel:

```bash
php artisan test
```

Hasil pengujian terakhir:

- 8 pengujian berhasil.
- 21 assertions.
- Tidak ada pengujian yang gagal.

## Repository

GitHub: https://github.com/Seinn7499/UAS_PPW

---

**Arsip Dokumen Program Studi**  
Praktikum Pemrograman Web – UAS Paket C  
Universitas Maritim Raja Ali Haji