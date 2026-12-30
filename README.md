<!-- Improved compatibility of back to top link: See: https://github.com/othneildrew/Best-README-Template/pull/73 -->
<a id="readme-top"></a>

<!-- PROJECT SHIELDS -->
[![Laravel][Laravel.com]][Laravel-url]
[![PHP][PHP.net]][PHP-url]
[![CSS3][CSS3.org]][CSS3-url]
[![Docker][Docker.com]][Docker-url]
[![License: MIT][license-shield]][license-url]



<!-- PROJECT HEADER -->
<br />
<div align="center">
  <h1 align="center">Trackr</h1>

  <p align="center">
    Aplikasi web manajemen inventaris produk &amp; kategori yang ringan dan bersih, dibangun dengan Laravel dan Plain CSS.
    <br />
    <a href="#memulai"><strong>Lihat dokumentasi »</strong></a>
    <br />
    <br />
    <a href="#penggunaan">Panduan Penggunaan</a>
    &middot;
    <a href="#dummy-data--akun-demo">Akun &amp; Data Dummy</a>
    &middot;
    <a href="#deployment">Panduan Deployment</a>
  </p>
</div>



<!-- TABLE OF CONTENTS -->
<details>
  <summary>Daftar Isi</summary>
  <ol>
    <li>
      <a href="#tentang-proyek">Tentang Proyek</a>
      <ul>
        <li><a href="#fitur-utama">Fitur Utama</a></li>
        <li><a href="#dibangun-dengan">Dibangun Dengan</a></li>
      </ul>
    </li>
    <li>
      <a href="#memulai">Memulai</a>
      <ul>
        <li><a href="#prasyarat">Prasyarat</a></li>
        <li><a href="#instalasi-lokal">Instalasi (Lokal)</a></li>
        <li><a href="#instalasi-docker-compose">Instalasi (Docker Compose)</a></li>
      </ul>
    </li>
    <li><a href="#konfigurasi-env--kredensial-pihak-ketiga">Konfigurasi .env &amp; Kredensial Pihak Ketiga</a></li>
    <li><a href="#dummy-data--akun-demo">Dummy Data &amp; Akun Demo</a></li>
    <li>
      <a href="#penggunaan">Penggunaan</a>
      <ul>
        <li><a href="#daftar-rute-aplikasi">Daftar Rute Aplikasi</a></li>
        <li><a href="#menjalankan-pengujian">Menjalankan Pengujian</a></li>
      </ul>
    </li>
    <li><a href="#deployment">Deployment</a></li>
    <li><a href="#roadmap">Roadmap</a></li>
    <li><a href="#kontribusi">Kontribusi</a></li>
    <li><a href="#lisensi">Lisensi</a></li>
    <li><a href="#kontak">Kontak</a></li>
    <li><a href="#ucapan-terima-kasih">Ucapan Terima Kasih</a></li>
  </ol>
</details>



<!-- ABOUT THE PROJECT -->
## Tentang Proyek

**Trackr** adalah aplikasi web *full-stack* manajemen inventaris yang dibuat sebagai proyek *take-home test*. Aplikasi ini menyediakan dashboard terautentikasi untuk mengelola data produk dan kategori produk dengan fitur pencarian, filter, paginasi, serta relasi database yang terjaga.

### Fitur Utama

* **Autentikasi Berbasis Session**: Login dan logout dengan dukungan *remember me*, regenerasi session, serta proteksi rute menggunakan middleware `guest` dan `auth`.
* **Manajemen Produk (CRUD)**: Tambah, lihat detail, ubah, dan hapus produk (nama, kategori, harga, stok, dan deskripsi).
* **Pencarian & Filter Kategori**: Cari produk berdasarkan nama dan/atau filter berdasarkan kategori dengan paginasi 10 item per halaman yang mempertahankan *query string*.
* **Manajemen Kategori (CRUD)**: Tambah, lihat detail (termasuk jumlah produk dan daftar produk terkait dengan paginasi), ubah, dan hapus kategori dengan nama dan *slug*.
* **Integritas Relasi Database**: Foreign key dengan aturan `restrictOnDelete` mencegah penghapusan kategori yang masih digunakan oleh produk.
* **Validasi Form Request**: Kelas Form Request terpisah (`LoginRequest`, `StoreProductRequest`, `UpdateProductRequest`, `StoreCategoryRequest`, `UpdateCategoryRequest`).
* **Styling Ringan dengan Plain CSS**: Tampilan antarmuka responsif menggunakan CSS murni (`public/css/app.css`) tanpa framework CSS tambahan.
* **Siap Produksi dengan Docker**: Dilengkapi *multi-stage* `Dockerfile` (Node 26 + Composer 2 + PHP 8.5-FPM + Nginx + Supervisor) dan `compose.yaml` dengan MySQL 8.4.

<p align="right">(<a href="#readme-top">kembali ke atas</a>)</p>



### Dibangun Dengan

* [![Laravel][Laravel.com]][Laravel-url] (v13)
* [![PHP][PHP.net]][PHP-url] (^8.3 / 8.5)
* [![CSS3][CSS3.org]][CSS3-url] (Plain CSS)
* [![Vite][Vite.dev]][Vite-url] (v8)
* [![SQLite][SQLite.org]][SQLite-url] / [![MySQL][MySQL.com]][MySQL-url] (8.4)
* [![Docker][Docker.com]][Docker-url] &amp; [![Nginx][Nginx.org]][Nginx-url]

<p align="right">(<a href="#readme-top">kembali ke atas</a>)</p>



<!-- GETTING STARTED -->
## Memulai

Anda dapat menjalankan Trackr secara lokal (menggunakan SQLite secara default) atau menggunakan kontainer Docker Compose (menggunakan MySQL 8.4).

### Prasyarat

#### Untuk Pengembangan Lokal
* **PHP** `>= 8.3` (disarankan 8.5; terkonfigurasi di `mise.toml`) dengan ekstensi: `pdo_sqlite` atau `pdo_mysql`, `mbstring`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`
* **Composer** `>= 2.x`
* **Node.js** `>= 20.x` (versi 26 terkonfigurasi di `mise.toml`) dan **npm**
* *(Opsional)* [mise](https://mise.jdx.dev/) untuk menginstal versi PHP dan Node yang sesuai secara otomatis (`mise install`)

#### Untuk Docker Compose
* **Docker** dan **Docker Compose** (v2)

---

### Instalasi (Lokal)

1. **Clone repository**
   ```sh
   git clone https://github.com/LinCie/trackr.git
   cd trackr
   ```

2. **Instal dependensi PHP**
   ```sh
   composer install
   ```

3. **Salin file environment dan buat application key**
   ```sh
   cp .env.example .env
   php artisan key:generate
   ```

4. **Siapkan database**

   Secara default, `.env.example` menggunakan **SQLite**. Buat file database SQLite jika belum tersedia:
   ```sh
   touch database/database.sqlite
   ```
   *(Jika ingin menggunakan MySQL, sesuaikan variabel `DB_*` di file `.env` terlebih dahulu.)*

5. **Jalankan migrasi database dan isi data dummy (seeder)**
   ```sh
   php artisan migrate --seed
   ```

6. **Instal dependensi frontend dan build aset**
   ```sh
   npm install
   npm run build
   ```

7. **Jalankan server pengembangan**
   ```sh
   php artisan serve
   ```
   Atau jalankan seluruh layanan pengembangan Laravel sekaligus melalui Composer:
   ```sh
   composer run dev
   ```

   Buka [http://localhost:8000/login](http://localhost:8000/login) di browser Anda.

---

### Instalasi (Docker Compose)

1. **Clone repository dan siapkan `.env`**
   ```sh
   git clone https://github.com/LinCie/trackr.git
   cd trackr
   cp .env.example .env
   ```

2. **Generate `APP_KEY` di file `.env`** (jika belum terisi):
   ```sh
   php artisan key:generate
   # Atau generate menggunakan Docker jika PHP tidak terpasang di lokal:
   # docker run --rm php:8.5-cli php -r "echo 'base64:'.base64_encode(random_bytes(32)).PHP_EOL;"
   ```

3. **Build dan jalankan kontainer** (`app` + `mysql:8.4`)
   ```sh
   docker compose up -d --build
   ```
   Migrasi database akan berjalan otomatis saat kontainer mulai (`RUN_MIGRATIONS=true`).

4. **Jalankan seeder untuk mengisi data dummy** (akun demo, kategori, dan produk)
   ```sh
   docker compose exec app php artisan db:seed --force
   ```

5. **Akses aplikasi**

   Buka [http://localhost:8080/login](http://localhost:8080/login) di browser Anda (port dapat diubah melalui variabel `APP_PORT` di `.env`).

<p align="right">(<a href="#readme-top">kembali ke atas</a>)</p>



<!-- ENVIRONMENT VARIABLES -->
## Konfigurasi `.env` & Kredensial Pihak Ketiga

Salin file `.env.example` menjadi `.env` untuk mengatur konfigurasi aplikasi.

> **Layanan Pihak Ketiga / API Key:** Aplikasi Trackr **tidak memerlukan** API key atau kredensial layanan pihak ketiga (*third-party*) untuk dijalankan. Seluruh fitur berjalan langsung menggunakan database lokal (SQLite atau MySQL).

### Contoh Konfigurasi `.env` Utama

```env
APP_NAME=Trackr
APP_ENV=local
APP_KEY=base64:... # Dihasilkan melalui `php artisan key:generate`
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database — SQLite (default untuk pengembangan lokal)
DB_CONNECTION=sqlite

# Database — MySQL (digunakan oleh compose.yaml atau produksi)
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=trackr
# DB_USERNAME=trackr
# DB_PASSWORD=secret

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database

# Konfigurasi opsional untuk Docker / Produksi
# APP_PORT=8080
# RUN_MIGRATIONS=true
```

<p align="right">(<a href="#readme-top">kembali ke atas</a>)</p>



<!-- DUMMY DATA & CREDENTIALS -->
## Dummy Data & Akun Demo

Menjalankan perintah `php artisan migrate --seed` (atau `php artisan db:seed`) akan mengeksekusi `DatabaseSeeder` secara idempoten untuk membuat data contoh berikut:

### Akun Login Dummy

| Kolom        | Nilai              |
| ------------ | ------------------ |
| **Nama**     | `Test User`        |
| **Email**    | `test@example.com` |
| **Password** | `password`         |

### Data Kategori Dummy (`CategorySeeder`)

| Nama        | Slug          |
| ----------- | ------------- |
| Electronics | `electronics` |
| Books       | `books`       |
| Clothing    | `clothing`    |

### Data Produk Dummy (`ProductSeeder`)

Sebanyak 10 produk contoh yang tersebar di 3 kategori:

* **Electronics (4):** Wireless Mouse, Mechanical Keyboard, USB-C Hub, Noise-Canceling Headphones
* **Books (3):** Clean Code, The Pragmatic Programmer, Laravel Up & Running
* **Clothing (3):** Cotton T-Shirt, Denim Jacket, Running Sneakers

### Reset & Isi Ulang Data Dummy

Untuk menghapus seluruh isi database lalu menjalankan ulang migrasi dan seeder dari awal:

```sh
php artisan migrate:fresh --seed
```

*(Tersedia juga `UserFactory` berbasis Faker di `database/factories/UserFactory.php` untuk membuat data pengguna dummy tambahan saat pengujian atau melalui `php artisan tinker`.)*

<p align="right">(<a href="#readme-top">kembali ke atas</a>)</p>



<!-- USAGE EXAMPLES -->
## Penggunaan

1. Buka halaman `/login` dan masuk menggunakan akun demo (`test@example.com` / `password`).
2. Setelah login, Anda akan diarahkan ke halaman daftar **Products** (`/products`).
3. Gunakan kolom pencarian dan dropdown kategori untuk memfilter produk, atau klik **+ New Product** untuk menambahkan produk baru.
4. Klik nama produk atau tombol **View** untuk melihat detail produk, serta gunakan **Edit** atau **Delete** untuk memperbarui/menghapus produk.
5. Pilih menu **Categories** di sidebar untuk melihat, mencari, menambah, mengubah, atau menghapus kategori beserta daftar produk di dalamnya.

### Daftar Rute Aplikasi

| Method | URI | Nama Rute | Akses | Deskripsi |
| --- | --- | --- | --- | --- |
| `GET` | `/login` | `login` | Guest | Menampilkan halaman login |
| `POST` | `/login` | — | Guest | Memproses autentikasi pengguna |
| `POST` | `/logout` | `logout` | Auth | Keluar dari sesi pengguna |
| `GET` | `/` | — | Auth | Redirect ke `/products` |
| `GET` | `/products` | `products.index` | Auth | Daftar, pencarian, dan filter produk |
| `GET` | `/products/create` | `products.create` | Auth | Form tambah produk baru |
| `POST` | `/products` | `products.store` | Auth | Menyimpan produk baru |
| `GET` | `/products/{product}` | `products.show` | Auth | Menampilkan detail produk |
| `GET` | `/products/{product}/edit` | `products.edit` | Auth | Form ubah produk |
| `PUT/PATCH` | `/products/{product}` | `products.update` | Auth | Memperbarui data produk |
| `DELETE` | `/products/{product}` | `products.destroy` | Auth | Menghapus produk |
| `GET` | `/categories` | `categories.index` | Auth | Daftar dan pencarian kategori |
| `GET` | `/categories/create` | `categories.create` | Auth | Form tambah kategori baru |
| `POST` | `/categories` | `categories.store` | Auth | Menyimpan kategori baru |
| `GET` | `/categories/{category}` | `categories.show` | Auth | Menampilkan detail kategori &amp; produknya |
| `GET` | `/categories/{category}/edit` | `categories.edit` | Auth | Form ubah kategori |
| `PUT/PATCH` | `/categories/{category}` | `categories.update` | Auth | Memperbarui data kategori |
| `DELETE` | `/categories/{category}` | `categories.destroy` | Auth | Menghapus kategori |

### Menjalankan Pengujian

```sh
composer test
# atau
php artisan test
```

<p align="right">(<a href="#readme-top">kembali ke atas</a>)</p>



<!-- DEPLOYMENT -->
## Deployment

Karena Trackr merupakan aplikasi PHP/Laravel *server-rendered* yang sudah dilengkapi `Dockerfile` siap produksi (PHP 8.5-FPM + Nginx + Supervisor pada port `80`), aplikasi ini dapat di-deploy dengan mudah ke platform hosting berbasis kontainer seperti **Railway**, **Render**, **Fly.io**, **Heroku (Container Stack)**, maupun **VPS dengan Docker Compose**.

> **Catatan:** Platform hosting statis seperti Netlify tidak cocok untuk menjalankan backend PHP-FPM secara langsung. Gunakan platform yang mendukung Docker atau PHP seperti daftar di atas.

### Langkah Deploy dengan Docker (Railway / Render / Fly.io)

1. Hubungkan repository GitHub ini ke penyedia hosting pilihan Anda dan pilih metode deploy **Dockerfile**.
2. Tambahkan layanan database **MySQL** (atau volume SQLite).
3. Atur *environment variables* berikut pada dashboard platform hosting:
   ```env
   APP_NAME=Trackr
   APP_ENV=production
   APP_DEBUG=false
   APP_KEY=base64:<key-32-byte-hasil-generate>
   APP_URL=https://domain-aplikasi-anda.com

   DB_CONNECTION=mysql
   DB_HOST=<db-host>
   DB_PORT=3306
   DB_DATABASE=<db-name>
   DB_USERNAME=<db-user>
   DB_PASSWORD=<db-password>

   SESSION_DRIVER=database
   CACHE_STORE=database
   QUEUE_CONNECTION=database
   RUN_MIGRATIONS=true
   ```
4. Ekspos port kontainer **`80`** (ditangani oleh Nginx di dalam kontainer; `docker/entrypoint.sh` otomatis menjalankan cache config/route/view saat `APP_ENV=production` serta menjalankan migrasi jika `RUN_MIGRATIONS=true`).
5. *(Opsional)* Isi data dummy pada instance yang sudah di-deploy:
   ```sh
   php artisan db:seed --force
   ```

<!-- Perbarui dengan URL aplikasi Anda setelah di-deploy:
**Live Demo:** https://domain-aplikasi-anda.com
-->

<p align="right">(<a href="#readme-top">kembali ke atas</a>)</p>



<!-- ROADMAP -->
## Roadmap

- [x] Autentikasi pengguna (Login &amp; Logout berbasis session)
- [x] CRUD Produk dengan pencarian, filter kategori, dan paginasi
- [x] CRUD Kategori dengan pencarian, halaman detail, dan daftar produk terkait
- [x] Seeder database untuk akun demo, kategori, dan produk dummy
- [x] Multi-stage `Dockerfile` dan konfigurasi Docker Compose
- [ ] Registrasi pengguna &amp; kontrol akses berbasis peran (RBAC)
- [ ] Unggah gambar produk
- [ ] Pengujian fitur otomatis (*Feature Tests*) untuk Auth, Produk, dan Kategori
- [ ] Ekspor data inventaris ke CSV / Excel

<p align="right">(<a href="#readme-top">kembali ke atas</a>)</p>



<!-- CONTRIBUTING -->
## Kontribusi

Kontribusi sangat diapresiasi! Jika Anda memiliki saran untuk meningkatkan proyek ini:

1. Fork proyek ini
2. Buat branch fitur baru (`git checkout -b feature/FiturKeren`)
3. Commit perubahan Anda (`git commit -m 'Menambahkan FiturKeren'`)
4. Push ke branch tersebut (`git push origin feature/FiturKeren`)
5. Buat Pull Request

<p align="right">(<a href="#readme-top">kembali ke atas</a>)</p>



<!-- LICENSE -->
## Lisensi

Didistribusikan di bawah Lisensi MIT.

<p align="right">(<a href="#readme-top">kembali ke atas</a>)</p>



<!-- CONTACT -->
## Kontak

LinCie - aldiofernanda@protonmail.com

Link Proyek: [https://github.com/LinCie/trackr](https://github.com/LinCie/trackr)

<p align="right">(<a href="#readme-top">kembali ke atas</a>)</p>



<!-- ACKNOWLEDGMENTS -->
## Ucapan Terima Kasih

* [Best-README-Template](https://github.com/othneildrew/Best-README-Template)
* [Dokumentasi Laravel](https://laravel.com/docs)
* [Img Shields](https://shields.io)

<p align="right">(<a href="#readme-top">kembali ke atas</a>)</p>



<!-- MARKDOWN LINKS & IMAGES -->
[license-shield]: https://img.shields.io/badge/License-MIT-blue.svg?style=for-the-badge
[license-url]: https://opensource.org/licenses/MIT
[Laravel.com]: https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white
[Laravel-url]: https://laravel.com
[PHP.net]: https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white
[PHP-url]: https://www.php.net/
[CSS3.org]: https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white
[CSS3-url]: https://developer.mozilla.org/en-US/docs/Web/CSS
[Vite.dev]: https://img.shields.io/badge/Vite-646CFF?style=for-the-badge&logo=vite&logoColor=white
[Vite-url]: https://vite.dev/
[SQLite.org]: https://img.shields.io/badge/SQLite-003B57?style=for-the-badge&logo=sqlite&logoColor=white
[SQLite-url]: https://www.sqlite.org/
[MySQL.com]: https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white
[MySQL-url]: https://www.mysql.com/
[Docker.com]: https://img.shields.io/badge/Docker-2496ED?style=for-the-badge&logo=docker&logoColor=white
[Docker-url]: https://www.docker.com/
[Nginx.org]: https://img.shields.io/badge/Nginx-009639?style=for-the-badge&logo=nginx&logoColor=white
[Nginx-url]: https://nginx.org/
