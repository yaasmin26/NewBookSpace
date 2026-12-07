# BookSpace — Library Management System (Laravel REST API)

**BookSpace** adalah aplikasi backend REST API untuk pengelolaan perpustakaan berbasis **Laravel 12**, **MySQL**, dan **JSON Web Token (JWT) Authentication**.

Dokumentasi teknis lengkap untuk modul Database & JWT Authentication tersedia di:
- [`docs/DATABASE_DAN_JWT_AUTH.md`](docs/DATABASE_DAN_JWT_AUTH.md)
- Koleksi Postman: [`postman/BookSpace-JWT-Auth.postman_collection.json`](postman/BookSpace-JWT-Auth.postman_collection.json)

---

## Teknologi yang Digunakan

- **Framework:** Laravel 12 (`^12.0`)
- **Bahasa:** PHP `8.2.12`
- **Database:** MySQL (`bookspace_laravel`)
- **Authentication:** JWT (`php-open-source-saver/jwt-auth` `^2.8`)
- **Testing:** PHPUnit + Postman Collection v2.1

---

## Pembagian Fitur & Penerapan Topik

| Anggota | Fokus Modul | Penerapan Topik |
|---|---|---|
| **Anggota 1 (Yaasmin Ramadhani)** | Database & Authentication JWT | Migration & Relasi Database, Seeder, JWT Auth (`register`, `login`, `profile`, `logout`, `refresh`), Middleware `auth:api`, Role Authorization (`admin` & `user` via `EnsureRole` & Laravel `Gate`), CLI pembuatan admin aman (`bookspace:create-admin`) |
| **Anggota 2** | Manajemen Buku, Kategori, Anggota | CRUD REST API & File Upload / File Storage (`cover_image` buku) *(dalam pengembangan)* |
| **Anggota 3** | Sirkulasi Peminjaman & Pengembalian | Transaksi peminjaman, pengembalian buku, dan update stok otomatis *(dalam pengembangan)* |

---

## Struktur Database & Relasi

Skema database dibuat menggunakan Laravel Migration di `database/migrations/`:

- **`users`**: akun pengguna (`id`, `name`, `username`, `email`, `password`, `role` `['admin', 'user']`, `avatar`, `timestamps`)
- **`categories`**: kategori buku (`id`, `category_name`, `description`, `timestamps`)
- **`books`**: data koleksi buku (`id`, `category_id` FK, `title`, `author`, `publisher`, `publication_year`, `isbn`, `cover_image`, `total_stock`, `available_stock`, `timestamps`)
- **`members`**: data anggota perpustakaan (`id`, `user_id` FK nullable, `member_code`, `name`, `email`, `phone`, `address`, `timestamps`)
- **`loans`**: transaksi peminjaman & pengembalian (`id`, `member_id` FK, `book_id` FK, `user_id` FK, `loan_date`, `due_date`, `return_date`, `status` `['borrowed', 'returned']`, `timestamps`)

**Relasi:**
- `users` 1 — 1 `members`
- `categories` 1 — N `books`
- `members` 1 — N `loans`
- `books` 1 — N `loans`
- `users` 1 — N `loans`

---

## Penerapan Topik Utama (Anggota 1 — Yaasmin Ramadhani)

### 1. Authentication JWT (`php-open-source-saver/jwt-auth`)
- **Register (`POST /api/auth/register`)**: validasi `name`, `email` unik, `password` minimal 6 karakter & konfirmasi, otomatis membuat profil `members`, dan memaksa `role = user` (menolak input `role = admin` dengan `422`).
- **Login (`POST /api/auth/login`)**: memverifikasi email & password ter-hash, lalu menerbitkan JWT `access_token` (`HS256`).
- **Profile (`GET /api/auth/profile` / `GET /api/auth/me`)**: endpoint terproteksi middleware `auth:api` untuk mengambil data user login.
- **Logout (`POST /api/auth/logout`) & Refresh (`POST /api/auth/refresh`)**: mem-blacklist token lama agar tidak dapat dipakai kembali (`401 Unauthorized`).

### 2. Middleware & Role Authorization (`admin` & `user`)
- **Middleware `EnsureRole` (`role:admin`, `role:user`)**: memastikan role diperiksa di backend pada setiap route, bukan hanya di frontend.
- **Laravel `Gate` (`AppServiceProvider`)**: mendefinisikan `access-admin`, `manage-books`, `manage-categories`, `manage-members`, `manage-loans`, dan `access-user`.
- **Pembuatan Admin Pertama yang Aman**: tidak ada password admin yang ditulis permanen di source code; admin dibuat melalui `php artisan bookspace:create-admin` atau `AdminSeeder` berbasis environment variable sementara.

---

## Daftar Endpoint API (Authentication & Role)

| Method | Endpoint | Auth / Role | Keterangan |
|---|---|---|---|
| `POST` | `/api/auth/register` | Public | Registrasi user baru (default role `user`) |
| `POST` | `/api/auth/login` | Public | Login dengan email & password, mengembalikan token JWT |
| `GET` | `/api/auth/profile` | `auth:api` | Menampilkan profil user yang sedang login |
| `GET` | `/api/auth/me` | `auth:api` | Alias endpoint profil user |
| `POST` | `/api/auth/logout` | `auth:api` | Logout dan mem-blacklist token JWT |
| `POST` | `/api/auth/refresh` | `auth:api` | Memperbarui token JWT aktif |
| `GET` | `/api/admin/access` | `auth:api`, `role:admin` | Verifikasi hak akses & Gate khusus Admin |
| `GET` | `/api/user/access` | `auth:api`, `role:user` | Verifikasi hak akses khusus User |

---

## Cara Instalasi & Menjalankan Project

1. **Install dependencies:**
   ```powershell
   composer install
   ```
2. **Konfigurasi environment:**
   Salin `.env.example` menjadi `.env`, sesuaikan konfigurasi MySQL (`DB_DATABASE=bookspace_laravel`), lalu generate key:
   ```powershell
   copy .env.example .env
   php artisan key:generate
   php artisan jwt:secret
   ```
3. **Jalankan migration & seeder katalog:**
   ```powershell
   php artisan migrate
   php artisan db:seed --class=CategorySeeder
   php artisan db:seed --class=BookSeeder
   ```
4. **Buat akun admin pertama secara aman:**
   ```powershell
   php artisan bookspace:create-admin
   ```
5. **Jalankan server lokal:**
   ```powershell
   php artisan serve
   ```
6. **Jalankan automated test:**
   ```powershell
   php artisan test
   ```

---

## Tampilan & Bukti Pengujian (Screenshot)

### 1. Database & Migration
![Migration Status](docs/screenshots/01-migrate-status.png)
![Struktur Tabel MySQL](docs/screenshots/02-database-tables.jpg)

### 2. Pengujian Register & Validasi
![Register Valid](docs/screenshots/03-register-valid.jpg)
![Register Email Duplikat](docs/screenshots/04-register-duplicate-email.png)
![Register Password Tidak Valid](docs/screenshots/04b-register-invalid-password.png)

### 3. Pengujian Login, Profile, Logout & Token Invalid
![Login User Valid](docs/screenshots/05-login-valid.jpg)
![Login Admin Valid](docs/screenshots/05b-login-admin.jpg)
![Profile dengan Token](docs/screenshots/06-profile-valid.jpg)
![Profile Tanpa Token 401](docs/screenshots/07-profile-unauthorized.png)
![Logout Berhasil](docs/screenshots/08-logout-valid.png)
![Akses Profile Setelah Logout 401](docs/screenshots/08b-profile-after-logout-401.png)

### 4. Automated Test (PHPUnit: Register, Login, Logout, & Role Access Control)
![PHPUnit Test Pass](docs/screenshots/10-artisan-test.jpg)
