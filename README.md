::: {align="center"}
# Aplikasi Manajemen Produk

**Aplikasi CRUD Produk Berbasis Laravel**

```{=html}
<p>
```
`<img src="https://img.shields.io/badge/Laravel-PHP-red?logo=laravel" alt="Laravel">`{=html}
`<img src="https://img.shields.io/badge/Database-MySQL%20%2F%20SQLite-blue" alt="Database">`{=html}
`<img src="https://img.shields.io/badge/Status-Development-yellow" alt="Status">`{=html}
```{=html}
</p>
```
Aplikasi web untuk mengelola data produk, mulai dari menampilkan,
menambahkan, mengubah, hingga menghapus data produk.
:::📌 Fitur
- Menampilkan seluruh data produk.
- Menambahkan produk baru.
- Mengubah informasi produk.
- Menghapus produk.
- Mengelola harga dan status ketersediaan produk.
- Menampilkan data produk dari database.
🛠️ Teknologi
  Teknologi        Keterangan
  Laravel          Framework backend
PHP              Bahasa pemrograman
Blade            Template halaman
MySQL / SQLite   Database (sesuaikan konfigurasi project)
Composer         Dependency manager PHP
Node.js & npm    Pengelolaan asset frontend, jika digunakan
📋 Persyaratan
Pastikan perangkat sudah memasang:
- PHP sesuai versi yang didukung project.
- Composer.
- Database MySQL atau SQLite.
- Node.js dan npm (jika project menggunakan Vite atau asset frontend).
- Git (opsional, jika mengambil project dengan git clone).
Periksa instalasi:
php -v
composer -V
node -v
npm -v
git --version
⬇️ Cara Mengunduh Project
Pilihan 1 --- Clone repository GitHub
Buka terminal, kemudian jalankan:
git clone https://github.com/USERNAME/NAMA-REPOSITORY.git
Masuk ke folder project:
cd NAMA-REPOSITORY
Ganti USERNAME dan NAMA-REPOSITORY sesuai repository GitHub.
Pilihan 2 --- Download ZIP
1. Buka repository project di GitHub.
2. Klik tombol Code.
3. Pilih Download ZIP.
4. Ekstrak file ZIP.
5. Buka terminal pada folder hasil ekstrak yang berisi file artisan
   dan composer.json.
⚙️ Instalasi dan Setup
1. Install dependency Laravel
composer install
2. Buat file environment
Salin file .env.example menjadi .env.

Windows PowerShell:
Copy-Item .env.example .env
Linux / macOS:
cp .env.example .env
3. Buat application key
php artisan key:generate
4. Konfigurasi database
Buka file .env, lalu sesuaikan konfigurasi database dengan database
yang digunakan.

Contoh konfigurasi MySQL:
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=root
DB_PASSWORD=
Buat database dengan nama yang sama melalui phpMyAdmin, MySQL client,
atau perangkat pengelola database yang digunakan.

Alternatif SQLite:

Buat file database/database.sqlite, lalu atur .env:
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
Gunakan salah satu konfigurasi database yang sesuai dengan project.
5. Jalankan migration
php artisan migrate
Perintah tersebut membuat tabel berdasarkan file migration yang
tersedia.
6. Buat symbolic link storage (jika fitur upload gambar digunakan)
php artisan storage:link
7. Install dan build asset frontend (jika tersedia package.json)
npm install
npm run build
Untuk menjalankan Vite dalam mode development:
npm run dev
8. Jalankan aplikasi Laravel
php artisan serve
Buka browser dan akses:
http://127.0.0.1:8000
🗂️ Struktur Folder Laravel
nama-project/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   └── Models/
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
│   └── views/
├── routes/
│   └── web.php
├── storage/
├── .env.example
├── artisan
├── composer.json
└── package.json
Struktur di atas merupakan gambaran umum. Nama controller, model, dan
file Blade mengikuti struktur project yang sebenarnya.
🧭 Route Aplikasi
Contoh route yang dapat digunakan pada fitur produk (sesuaikan dengan
routes/web.php di project):

  Method   URL                    Kegunaan
  GET      /produk/semuanya     Menampilkan seluruh produk
GET      /produk/tambah       Menampilkan form tambah produk
POST     /produk/simpan       Menyimpan produk baru
GET      /produk/{id}/ubah    Menampilkan form ubah produk
PUT      /produk/{id}/ubah    Memperbarui data produk
DELETE   /produk/{id}/hapus   Menghapus produk

Untuk melihat route yang benar-benar terdaftar pada project:
php artisan route:list
🧰 Perintah yang Sering Digunakan
# Menjalankan server lokal
php artisan serve

# Melihat daftar route
php artisan route:list

# Menjalankan migration
php artisan migrate

# Melihat status migration
php artisan migrate:status

# Membersihkan cache Laravel
php artisan optimize:clear

# Membuat symbolic link storage
php artisan storage:link
<blockquote>
<strong>{=html}Perhatian:`</strong>`{=html} Jangan menjalankan
<code>{=html}php artisan migrate:fresh`</code>`{=html} pada database
yang berisi data penting. Perintah tersebut menghapus seluruh tabel
sebelum menjalankan migration kembali.
</blockquote>
❗ Troubleshooting
<details>
<summary>
<strong>{=html}Error koneksi database`</strong>`{=html}
</summary>
- Pastikan service database sudah berjalan.
  - Periksa nama database, username, dan password pada file .env.
  - Pastikan database sudah dibuat.
  - Jalankan php artisan optimize:clear setelah mengubah
    konfigurasi.
</details>
<details>
<summary>
<strong>{=html}File gambar tidak tampil`</strong>`{=html}
</summary>
Jika project menggunakan Laravel public storage, jalankan:
  php artisan storage:link
Pastikan file gambar tersimpan pada lokasi storage yang sesuai dan URL
gambar pada Blade sudah benar.
</details>
<details>
<summary>
<strong>{=html}Folder vendor tidak ditemukan`</strong>`{=html}
</summary>
Jalankan:
  composer install
</details>
<details>
<summary>
<strong>{=html}Port 8000 sudah digunakan`</strong>`{=html}
</summary>
Jalankan Laravel dengan port lain:
  php artisan serve --port=8001
Kemudian buka http://127.0.0.1:8001.
</details>
🔐 Catatan Keamanan GitHub
Jangan mengunggah file atau folder berikut ke repository publik:
- .env
- vendor/
- node_modules/
- Database lokal yang berisi data pribadi atau data produksi.
Pastikan .env.example tersedia sebagai contoh konfigurasi dan tidak
berisi password, token, atau informasi rahasia.
👨‍💻 Pengembang
Tuliskan nama pengembang atau anggota kelompok di bagian ini.
::: {align="center"}
`<sub>`{=html}README ini menggunakan HTML yang didukung GitHub Markdown.
Sesuaikan konfigurasi database, route, dan fitur dengan source code
project.`</sub>`{=html}
:::
