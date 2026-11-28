# Aplikasi Manajemen Produk --- Laravel

Aplikasi web sederhana untuk mengelola data produk menggunakan Laravel.
README ini berisi panduan menjalankan project dari repository GitHub
maupun file ZIP.

## Fitur

-   Menampilkan daftar produk.
-   Menambahkan produk.
-   Mengubah data produk.
-   Menyimpan informasi produk:
    -   Nama produk
    -   Harga
    -   Stok
    -   Status ketersediaan
    -   Foto produk
    -   Deskripsi
-   Mengunggah foto produk ke storage Laravel.

## Teknologi

  Komponen           Versi / Teknologi
  ------------------ ----------------------------
  Framework          Laravel 13.44.1
  PHP                8.4.24
  Database           SQLite
  ORM                Eloquent
  Template           Blade
  Penyimpanan foto   Laravel Storage (`public`)

Versi di atas adalah lingkungan yang digunakan saat project
dikembangkan. Versi PHP, Composer, dan Node.js yang kompatibel perlu
tersedia di komputer sebelum instalasi.

## Persyaratan

Pastikan perangkat sudah memiliki:

1.  PHP 8.4.x.
2.  Composer.
3.  SQLite dan ekstensi PHP `pdo_sqlite`.
4.  Node.js dan npm (diperlukan jika project menggunakan Vite atau asset
    frontend).
5.  Git (jika mengambil project dengan `git clone`).

Periksa instalasi melalui terminal:

``` bash
php -v
composer -V
node -v
npm -v
git --version
```

## Cara Mendapatkan Project

### Opsi A --- Clone dari GitHub

Buka terminal, lalu jalankan:

``` bash
git clone https://github.com/USERNAME/NAMA-REPOSITORY.git
cd NAMA-REPOSITORY
```

Ganti `USERNAME` dan `NAMA-REPOSITORY` sesuai alamat repository GitHub
milik project.

### Opsi B --- Download ZIP dari GitHub

1.  Buka halaman repository GitHub.
2.  Klik tombol **Code**.
3.  Pilih **Download ZIP**.
4.  Ekstrak ZIP ke folder kerja.
5.  Buka terminal pada folder hasil ekstrak, yaitu folder yang berisi
    file `artisan`, `composer.json`, dan `package.json`.

> Jangan menjalankan perintah instalasi dari folder di luar project.
> Pastikan terminal sudah berada di folder utama Laravel.

## Instalasi dan Setup

Perintah berikut menggunakan PowerShell pada Windows. Jika menggunakan
terminal lain, sesuaikan perintah penyalinan file dan pembuatan
database.

### 1. Install dependency PHP

``` bash
composer install
```

### 2. Buat file environment

Jika file `.env` belum tersedia, salin `.env.example`:

``` powershell
Copy-Item .env.example .env
```

Jangan mengganti `.env.example` dengan file `.env` milik komputer lain.
File `.env` berisi konfigurasi lokal dan tidak seharusnya diunggah ke
repository publik.

### 3. Atur database SQLite

Pastikan folder `database` tersedia. Buat file database jika belum ada:

``` powershell
if (!(Test-Path "database/database.sqlite")) {
    New-Item -ItemType File -Path "database/database.sqlite" | Out-Null
}
```

Buka file `.env`, lalu pastikan konfigurasi database menggunakan SQLite:

``` dotenv
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

Jika project sudah memiliki konfigurasi SQLite yang menunjuk ke lokasi
database yang benar, pertahankan konfigurasi tersebut.

### 4. Buat application key

``` bash
php artisan key:generate
```

### 5. Jalankan migration

``` bash
php artisan migrate
```

Perintah ini membuat tabel database sesuai file migration project.

Untuk memeriksa status migration:

``` bash
php artisan migrate:status
```

### 6. Buat symbolic link untuk foto produk

``` bash
php artisan storage:link
```

Langkah ini diperlukan agar file yang disimpan pada disk `public` dapat
diakses melalui folder `public/storage`.

### 7. Install dan build asset frontend

Jika repository memiliki `package.json`, jalankan:

``` bash
npm install
npm run build
```

Untuk mode pengembangan frontend, jalankan perintah berikut di terminal
terpisah:

``` bash
npm run dev
```

### 8. Jalankan aplikasi

``` bash
php artisan serve
```

Buka alamat berikut di browser:

``` text
http://127.0.0.1:8000
```

Jika menggunakan Laravel Herd dan domain lokal sudah dikonfigurasi,
aplikasi juga dapat diakses melalui domain lokal yang telah ditentukan.

## Route Utama

  Method   URL                        Fungsi
  -------- -------------------------- --------------------------------
  GET      `/produk/semuanya`         Menampilkan semua produk
  GET      `/produk/tambah`           Menampilkan form tambah produk
  POST     `/produk/simpan`           Menyimpan produk baru
  GET      `/produk/{product}/ubah`   Menampilkan form edit produk
  PUT      `/produk/{product}/ubah`   Memperbarui data produk

Untuk melihat seluruh route yang terdaftar:

``` bash
php artisan route:list
```

## Struktur File Penting

``` text
project-laravel/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── ProductController.php
│   └── Models/
│       └── Product.php
├── database/
│   ├── migrations/
│   └── database.sqlite
├── public/
│   └── storage/
├── resources/
│   └── views/
│       └── product/
│           ├── all.blade.php
│           ├── create.blade.php
│           └── edit.blade.php
├── routes/
│   └── web.php
├── storage/
│   └── app/
│       └── public/
├── .env.example
├── artisan
├── composer.json
└── package.json
```

Struktur di atas menunjukkan file-file utama yang digunakan. Folder atau
file lain dapat tersedia sesuai isi repository.

## Perintah Laravel yang Berguna

``` bash
# Melihat daftar route
php artisan route:list

# Melihat status migration
php artisan migrate:status

# Membersihkan cache konfigurasi dan aplikasi
php artisan optimize:clear

# Membuat ulang symbolic link storage
php artisan storage:link

# Menjalankan server lokal
php artisan serve
```

> **Perhatian:** Hindari `php artisan migrate:fresh` pada database yang
> berisi data penting. Perintah tersebut menghapus seluruh tabel sebelum
> menjalankan migration ulang.

## Troubleshooting

### Database tidak ditemukan

Pastikan file `database/database.sqlite` sudah dibuat dan `.env`
menggunakan:

``` dotenv
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

Setelah mengubah `.env`, jalankan:

``` bash
php artisan optimize:clear
php artisan migrate
```

### Foto produk tidak tampil

Jalankan:

``` bash
php artisan storage:link
```

Pastikan foto tersimpan pada disk `public` dan file dapat ditemukan di
`storage/app/public`.

### Dependency tidak ditemukan

Jalankan kembali:

``` bash
composer install
npm install
```

Jika perubahan `.env` tidak terbaca, jalankan:

``` bash
php artisan optimize:clear
```

### Port 8000 sedang digunakan

Jalankan Laravel pada port lain:

``` bash
php artisan serve --port=8001
```

Kemudian buka `http://127.0.0.1:8001`.

## Catatan GitHub

File dan folder berikut umumnya tidak perlu diunggah ke GitHub:

-   `.env`
-   `vendor/`
-   `node_modules/`
-   File database lokal yang berisi data pribadi atau data pengujian

Pastikan `.env.example` tersedia dan tidak berisi password, token, atau
informasi rahasia. Jika database awal diperlukan untuk demonstrasi,
gunakan data contoh yang aman dan dokumentasikan cara membuatnya.

## Lisensi

Tambahkan informasi lisensi sesuai ketentuan pemilik project.
