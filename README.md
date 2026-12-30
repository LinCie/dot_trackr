# Trackr

Aplikasi web manajemen inventaris produk & kategori dibangun dengan **Laravel 13**, **MySQL**, dan **Blade**.

> **Akun Login Demo** (otomatis tersedia setelah instalasi Docker atau seeding lokal):
> - **Email:** `test@example.com`
> - **Password:** `password`

## Fitur

- Autentikasi session (Register, Login, Logout, Remember Me) dengan middleware `guest` & `auth`
- CRUD Produk (nama, kategori, harga, stok, deskripsi) dengan pencarian, filter kategori, dan paginasi
- CRUD Kategori (nama, slug) dengan halaman detail & daftar produk terkait
- Isolasi data per pengguna dan proteksi foreign key (`restrictOnDelete`) saat menghapus kategori yang masih memiliki produk

## Instalasi (Docker Compose — Disarankan)

Prasyarat: Docker dan Docker Compose v2 terbaru. PHP, Composer, MySQL, Node.js, dan npm tidak perlu diinstal di host.

```sh
git clone https://github.com/LinCie/dot_trackr.git
cd dot_trackr
cp .env.example .env
docker compose up -d --build --wait
```

Docker menyiapkan dependensi, membangun aset dengan Vite, membuat application key, serta menjalankan migrasi dan seeder secara otomatis. Setelah perintah selesai, buka [halaman login](http://localhost:8080/login).

Jika port `8080` atau `3306` sudah digunakan, atur port yang bentrok di `.env` lalu jalankan kembali perintah Docker Compose. Contoh:

```env
APP_PORT=8081
DB_PORT=3307
```

Dengan contoh di atas, akses `http://localhost:8081/login`. Biarkan `DB_HOST` tetap seperti di `.env.example`; aplikasi di dalam container tetap terhubung ke `mysql:3306`.

## Instalasi (Lokal)

Prasyarat: PHP `>= 8.4.1` (disarankan PHP 8.5) dengan ekstensi `pdo_mysql`, Composer, MySQL `>= 8.0` (atau Docker untuk MySQL), Node.js `>= 22.13` dan npm.

1. Clone repository dan instal dependensi:
   ```sh
   git clone https://github.com/LinCie/dot_trackr.git
   cd dot_trackr
   composer install
   ```

2. Siapkan `.env` dan application key:
   ```sh
   cp .env.example .env
   php artisan key:generate
   ```

3. Konfigurasi database MySQL:

   Buat database `trackr` di MySQL lokal dan sesuaikan `DB_*` di `.env`, **atau** jalankan MySQL via Docker Compose (kredensial sudah cocok dengan `.env.example`):
   ```sh
   docker compose up -d --wait mysql
   ```

4. Jalankan migrasi dan seeder:
   ```sh
   php artisan migrate --seed
   ```

5. Build aset dan jalankan server:
   ```sh
   npm ci && npm run build
   php artisan serve
   ```
   Akses di `http://localhost:8000/login`.

## Konfigurasi `.env` & Kredensial Pihak Ketiga

Trackr **tidak memerlukan** API key atau kredensial layanan pihak ketiga. Default database di `.env.example` (selaras dengan `compose.yaml`):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=trackr
DB_USERNAME=trackr
DB_PASSWORD=secret
```

## Dummy Data

`php artisan migrate --seed` mengisi data contoh secara idempoten:

- **Akun Demo:** `test@example.com` / `password`
- **Kategori (3):** Electronics, Books, Clothing
- **Produk (10):** 4 Electronics, 3 Books, 3 Clothing

Reset & isi ulang database:
```sh
php artisan migrate:fresh --seed
```

## Pengujian (Lokal)

Jalankan `composer install` tanpa `--no-dev` dan pastikan ekstensi PHP `pdo_sqlite` aktif. Pengujian menggunakan SQLite di memori, bukan database MySQL aplikasi. Image Docker tidak menyertakan dependensi pengembangan atau berkas pengujian.

```sh
php artisan test
```
