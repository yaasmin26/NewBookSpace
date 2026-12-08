# BookSpace — Library Management System (Laravel REST API)

## Struktur Database & Relasi

Skema database dibuat menggunakan Laravel Migration di `database/migrations/`:

- **`users`**: akun pengguna (`id`, `name`, `username`, `email`, `password`, `role` `['admin', 'user']`, `avatar`, `timestamps`)
- **`categories`**: kategori buku (`id`, `category_name`, `description`, `timestamps`)
- **`books`**: data koleksi buku (`id`, `category_id` FK, `title`, `author`, `publisher`, `publication_year`, `isbn`, `description`, `cover_image`, `total_stock`, `available_stock`, `timestamps`)
- **`members`**: data anggota perpustakaan (`id`, `user_id` FK nullable, `member_code`, `name`, `email`, `phone`, `address`, `status` `['active', 'inactive']`, `timestamps`)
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

## Penerapan Topik Utama (Anggota 2 — Elvira Sangadji)

Dokumentasi API lengkap untuk modul **CRUD Buku, Kategori, Anggota & Laravel Storage** tersedia di [`docs/API_BUKU_KATEGORI_ANGGOTA_STORAGE.md`](docs/API_BUKU_KATEGORI_ANGGOTA_STORAGE.md) dan koleksi Postman di [`postman/BookSpace-CRUD-Storage.postman_collection.json`](postman/BookSpace-CRUD-Storage.postman_collection.json).

### 1. CRUD Kategori (`CategoryController`)
- **Public Catalog**: `GET /api/categories`, `GET /api/categories/{category}` (mendukung `?include_books=true`), dan `GET /api/categories/{category}/books` dengan pencarian dan pagination.
- **Admin Management**: `POST`, `PUT/PATCH`, dan `DELETE` kategori dilindungi `auth:api` + `role:admin` + `Gate::authorize('manage-categories')`, validasi nama kategori unik *case-insensitive*, serta penolakan hapus (`409 Conflict`) jika masih memiliki buku.

### 2. CRUD Buku & Laravel Storage (`BookController` & `BookCoverStorageService`)
- **Public Catalog**: pencarian multi-kolom (`title`, `author`, `publisher`, `isbn`, `description`), filter `category_id`, `available_only`, sorting, dan pagination.
- **Upload & Storage Sampul Buku**: mendukung upload `cover_image` (`jpg`, `jpeg`, `png`, `webp`, maks. `2048` KB) ke disk `public` (`storage/app/public/covers/`) dengan nama file UUID aman, menghasilkan `cover_url` publik, serta menghapus file lama otomatis saat sampul diganti atau buku dihapus.
- **Proteksi Penghapusan**: menolak hapus buku (`409 Conflict`) apabila masih memiliki riwayat peminjaman (`loans`).

### 3. CRUD Anggota (`MemberController`) & Antarmuka Web (Blade)
- **Manajemen Anggota Khusus Admin**: seluruh endpoint `/api/members` dilindungi `auth:api` + `role:admin`, mendukung auto-generate `member_code` (`MBR-YYxxxx`), filter status `active`/`inactive`, dan toggle status (`PATCH /api/members/{member}/status`).
- **Halaman Web Blade**: antarmuka interaktif untuk katalog & manajemen data di `/books`, `/categories`, dan `/members`.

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

## Daftar Endpoint API & Web (Buku, Kategori, Anggota & Storage)

| Method | Endpoint | Auth / Role | Keterangan |
|---|---|---|---|
| `GET` | `/api/categories` | Public | Daftar kategori beserta `books_count` |
| `GET` | `/api/categories/{category}` | Public | Detail kategori (`?include_books=true` opsional) |
| `GET` | `/api/categories/{category}/books` | Public | Daftar buku berdasarkan kategori |
| `POST` | `/api/categories` | `auth:api`, `role:admin` | Tambah kategori baru |
| `PUT` / `PATCH` | `/api/categories/{category}` | `auth:api`, `role:admin` | Edit data kategori |
| `DELETE` | `/api/categories/{category}` | `auth:api`, `role:admin` | Hapus kategori (ditolak `409` jika punya buku) |
| `GET` | `/api/books` | Public | Daftar buku (search, filter, sort, pagination) |
| `GET` | `/api/books/{book}` | Public | Detail buku beserta kategori & `cover_url` |
| `POST` | `/api/books` | `auth:api`, `role:admin` | Tambah buku baru + upload cover (`multipart/form-data`) |
| `POST` / `PUT` / `PATCH` | `/api/books/{book}` | `auth:api`, `role:admin` | Edit data buku + ganti/hapus cover |
| `POST` | `/api/books/{book}/cover` | `auth:api`, `role:admin` | Upload / ganti file cover buku saja |
| `DELETE` | `/api/books/{book}/cover` | `auth:api`, `role:admin` | Hapus file cover buku dari storage |
| `DELETE` | `/api/books/{book}` | `auth:api`, `role:admin` | Hapus buku & cover (ditolak `409` jika ada `loans`) |
| `GET` | `/api/members` | `auth:api`, `role:admin` | Daftar anggota (search & filter status) |
| `GET` | `/api/members/{member}` | `auth:api`, `role:admin` | Detail anggota + akun user & `loans_count` |
| `POST` | `/api/members` | `auth:api`, `role:admin` | Tambah anggota (auto-kode `MBR-YYxxxx`) |
| `PUT` / `PATCH` | `/api/members/{member}` | `auth:api`, `role:admin` | Edit data anggota |
| `PATCH` | `/api/members/{member}/status` | `auth:api`, `role:admin` | Aktif / nonaktifkan status anggota (`active`/`inactive`) |
| `DELETE` | `/api/members/{member}` | `auth:api`, `role:admin` | Hapus anggota (ditolak `409` jika ada `loans`) |
| `GET` | `/books`, `/categories`, `/members` | Web (Blade) | Antarmuka web katalog & pengelolaan data BookSpace |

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
4. **Buat symlink public storage (untuk mengakses cover buku):**
   ```powershell
   php artisan storage:link
   ```
5. **Buat akun admin pertama secara aman:**
   ```powershell
   php artisan bookspace:create-admin
   ```
6. **Jalankan server lokal:**
   ```powershell
   php artisan serve
   ```
7. **Jalankan automated test:**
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

### 5. Migration Lanjutan (Deskripsi Buku & Status Anggota)
![Migration Status Lanjutan](docs/screenshots/11-migrate-status-crud.jpg)

### 6. Pengujian API Kategori (Postman)
![List Kategori Public](docs/screenshots/12-categories-list.jpg)
![Tambah Kategori Admin](docs/screenshots/13-categories-create.png)
![Detail Kategori Public](docs/screenshots/14-categories-detail.png)

### 7. Pengujian API Buku & Laravel Storage (Postman)
![List Buku Public](docs/screenshots/15-books-list.jpg)
![Tambah Buku dan Upload Cover](docs/screenshots/16-books-create-with-cover.jpg)
![Validasi Upload Cover Wajib Diisi 422](docs/screenshots/17-books-cover-validation-422.jpg)
![Upload Cover Buku Berhasil 200](docs/screenshots/18a-books-upload-cover-200.jpg)
![Response Cover Image dan Cover URL](docs/screenshots/18b-books-upload-cover-url.jpg)
![Preview Gambar Cover via Public Storage](docs/screenshots/19-storage-cover-preview.jpg)
![Hapus Buku dan Cover](docs/screenshots/20-books-delete.png)

### 8. Pengujian API Anggota / Members (Postman)
![Tambah Anggota Auto-Code](docs/screenshots/21-members-create.png)
![Nonaktifkan Status Anggota](docs/screenshots/22-members-toggle-status.png)

### 9. Tampilan Antarmuka Web (Blade)
![Halaman Web Koleksi Buku](docs/screenshots/23-web-books-catalog.jpg)
![Halaman Web Kategori Buku](docs/screenshots/24-web-categories.png)
![Halaman Web Pengelolaan Anggota Admin](docs/screenshots/25-web-members-admin.png)

### 10. Automated Test Lengkap (PHPUnit: Auth, Role, CRUD & Storage)
![PHPUnit Test Pass 21 Tests](docs/screenshots/26-artisan-test-all.jpg)


---

## Penerapan Topik Utama (Anggota 3 — Dashboard, Peminjaman, Pengembalian & Dokumentasi)

### 1. Dashboard (`DashboardController`)
- **`GET /api/dashboard`** (dilindungi `auth:api` + `role:user,admin`):
  - **Admin**: menampilkan statistik global (`total_books`, `total_categories`, `total_members`, `total_loans`, `active_loans`, `returned_loans`, `overdue_loans`) dan 5 data peminjaman terbaru (`recent_loans`).
  - **User**: menampilkan statistik katalog (`total_books`, `total_categories`), statistik peminjaman milik user (`my_total_loans`, `my_active_loans`, `my_returned_loans`, `my_overdue_loans`), dan 5 riwayat peminjaman terbaru milik user tersebut.

### 2. Peminjaman & Pengembalian Buku (`LoanController` & `LoanService`)
- **`GET /api/loans`**: Admin melihat seluruh peminjaman; User hanya melihat riwayat peminjamannya sendiri.
- **`POST /api/loans`**: Mengajukan peminjaman buku (`book_id`). Validasi keanggotaan aktif, batas maksimal 3 peminjaman aktif, larangan meminjam buku yang sama secara bersamaan, serta pengecekan dan pengurangan `available_stock` buku secara atomik (`DB::transaction`).
- **`GET /api/loans/{loan}`**: Melihat detail peminjaman (User hanya dapat mengakses miliknya sendiri; akses milik user lain ditolak `403 Forbidden`).
- **`POST /api/loans/{loan}/return`** (atau `PATCH /api/loans/{loan}/return`): Mengembalikan buku yang sedang dipinjam, menyimpan `return_date`, memperbarui `status` menjadi `returned`, mengembalikan `available_stock`, mencegah pengembalian ganda (`422`), dan menghitung keterlambatan (`meta.is_overdue` dan `meta.overdue_days`).

### 3. Testing API (`tests/Feature/LoanAndDashboardTest.php`)
Menjalankan seluruh pengujian (Auth, CRUD & Storage, Dashboard, Peminjaman & Pengembalian):
```bash
php artisan test
```
Untuk menjalankan khusus pengujian Dashboard, Peminjaman, dan Pengembalian:
```bash
php artisan test tests/Feature/LoanAndDashboardTest.php
```

### 4. Daftar Screenshot yang Perlu Diambil untuk Laporan
1. **Authentication JWT**: Request & response `POST /api/auth/register`, `POST /api/auth/login` (token JWT), `GET /api/auth/profile`, dan `POST /api/auth/logout`.
2. **Dashboard**: Response `GET /api/dashboard` sebagai **Admin** dan sebagai **User**.
3. **CRUD Buku & Upload Cover**: Request `POST /api/books` dengan file `cover_image` dan tampilan cover melalui `storage:link`.
4. **Peminjaman Buku**: Request `POST /api/loans` dan bukti `available_stock` buku berkurang.
5. **Pengembalian Buku**: Request `POST /api/loans/{id}/return` (normal & terlambat/overdue) dan bukti `available_stock` buku bertambah kembali.
6. **Otorisasi & Proteksi**: Response `401 Unauthorized` tanpa token dan `403 Forbidden` saat user mengakses data peminjaman user lain.
7. **Hasil Testing**: Output terminal `php artisan test` yang menunjukkan seluruh test case `PASS`.

### 5. Bukti Pengujian Postman (Dashboard, Peminjaman & Pengembalian)

1. **Register User (`POST /api/auth/register` — 201 Created)**
   ![Register User](docs/screenshots/27-register-201.jpg)

2. **Login & Mendapatkan JWT Token (`POST /api/auth/login` — 200 OK)**
   ![Login User](docs/screenshots/28-login-200.jpg)

3. **Dashboard User (`GET /api/dashboard` — 200 OK)**
   ![Dashboard User](docs/screenshots/29-dashboard-user-200.jpg)

4. **Daftar Peminjaman (`GET /api/loans` — 200 OK)**
   ![Daftar Peminjaman](docs/screenshots/30-loans-list-200.jpg)

5. **Ajukan Peminjaman Buku (`POST /api/loans` — 201 Created)**
   ![Ajukan Peminjaman](docs/screenshots/31-loans-create-201.jpg)

6. **Detail Peminjaman (`GET /api/loans/1` — 200 OK)**
   ![Detail Peminjaman](docs/screenshots/32-loans-detail-200.jpg)

7. **Pengembalian Buku (`PATCH /api/loans/1/return` — 200 OK)**
   ![Pengembalian Buku](docs/screenshots/33-loans-return-200.jpg)
