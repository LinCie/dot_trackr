# Trackr

Aplikasi web manajemen inventaris produk & kategori dibangun dengan **Laravel 13**, **MySQL**, dan **Blade**.

> **Akun Login Demo** (tersedia setelah `php artisan migrate --seed`):
> - **Email:** `test@example.com`
> - **Password:** `password`

## Fitur

- Autentikasi session (Register, Login, Logout, Remember Me) dengan middleware `guest` & `auth`
- CRUD Produk (nama, kategori, harga, stok, deskripsi) dengan pencarian, filter kategori, dan paginasi
- CRUD Kategori (nama, slug) dengan halaman detail & daftar produk terkait
- Isolasi data per pengguna dan proteksi foreign key (`restrictOnDelete`) saat menghapus kategori yang masih memiliki produk

## Prasyarat

- **Lokal:** PHP `>= 8.3`, Composer, MySQL `>= 8.0` (atau Docker untuk MySQL), Node.js `>= 20` & npm
- **Docker Compose:** Docker & Docker Compose v2

## Instalasi (Lokal)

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
   docker compose up mysql -d --wait
   ```

4. Jalankan migrasi dan seeder:
   ```sh
   php artisan migrate --seed
   ```

5. Build aset dan jalankan server:
   ```sh
   npm install && npm run build
   php artisan serve
   ```
   Akses di `http://localhost:8000/login`.

## Instalasi (Docker Compose)

```sh
git clone https://github.com/LinCie/dot_trackr.git
cd dot_trackr
cp .env.example .env
php artisan key:generate
docker compose up -d --build
```
Container `app` akan otomatis menunggu MySQL siap, lalu menjalankan migrasi dan seeder data demo (`RUN_MIGRATIONS=true`, `RUN_SEED=true`). Pantau proses startup dengan:
```sh
docker compose logs -f app
```
Setelah siap, akses di `http://localhost:8080/login`.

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

## Pengujian

```sh
php artisan test
```
