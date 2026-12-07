# Dokumentasi Pekerjaan Anggota 1 — Database & JWT Authentication (BookSpace Laravel)

Dokumen ini menjelaskan arsitektur database, migration, autentikasi JWT, sistem role (`admin` & `user`), serta panduan pengujian menggunakan Postman pada project **BookSpace Laravel** (`Laravel 12.75.0`, `PHP 8.2.12`).

---

## 1. Konfigurasi Database

Konfigurasi koneksi database menggunakan **MySQL** melalui file `.env` (berdasarkan template [.env.example](../.env.example)) dan [config/database.php](../config/database.php).

Pengaturan variabel environment yang digunakan pada `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bookspace_laravel
DB_USERNAME=<username_mysql_anda>
DB_PASSWORD=<password_mysql_anda>
```

> **Catatan Keamanan:** File `.env` sudah masuk dalam `.gitignore` sehingga kredensial database, `APP_KEY`, dan `JWT_SECRET` tidak pernah disimpan di repository Git.

---

## 2. Struktur Tabel dan Relasi

Aplikasi BookSpace memiliki 5 tabel inti yang saling berelasi:

### a. Tabel `users`
Menyimpan akun login untuk administrator dan anggota perpustakaan.
- `id` (`bigint unsigned`, PK)
- `name` (`varchar(100)`)
- `username` (`varchar(50)`, nullable, unique)
- `email` (`varchar(100)`, unique)
- `email_verified_at` (`timestamp`, nullable)
- `password` (`varchar(255)`, di-hash menggunakan Bcrypt)
- `role` (`enum('admin', 'user')`, default `'user'`)
- `avatar` (`varchar(255)`, nullable — disiapkan untuk fitur upload foto profil)
- `remember_token` (`varchar(100)`, nullable)
- `created_at`, `updated_at` (`timestamp`)

### b. Tabel `categories`
Menyimpan kategori buku perpustakaan.
- `id` (`bigint unsigned`, PK)
- `category_name` (`varchar(100)`, unique)
- `description` (`text`, nullable)
- `created_at`, `updated_at` (`timestamp`)

### c. Tabel `books`
Menyimpan koleksi buku perpustakaan.
- `id` (`bigint unsigned`, PK)
- `category_id` (`bigint unsigned`, FK → `categories.id`, `ON UPDATE CASCADE`, `ON DELETE RESTRICT`)
- `title` (`varchar(200)`)
- `author` (`varchar(100)`)
- `publisher` (`varchar(100)`, nullable)
- `publication_year` (`year`, nullable)
- `isbn` (`varchar(20)`, nullable, unique)
- `cover_image` (`varchar(255)`, nullable — disiapkan untuk fitur upload & storage sampul buku)
- `total_stock` (`int unsigned`, default `0`)
- `available_stock` (`int unsigned`, default `0`)
- `created_at`, `updated_at` (`timestamp`)

### d. Tabel `members`
Menyimpan data profil anggota perpustakaan.
- `id` (`bigint unsigned`, PK)
- `user_id` (`bigint unsigned`, nullable, FK → `users.id`, `ON UPDATE CASCADE`, `ON DELETE SET NULL`)
- `member_code` (`varchar(20)`, unique)
- `name` (`varchar(100)`)
- `email` (`varchar(100)`, nullable, unique)
- `phone` (`varchar(20)`, nullable)
- `address` (`text`, nullable)
- `created_at`, `updated_at` (`timestamp`)

### e. Tabel `loans`
Menyimpan transaksi peminjaman dan pengembalian buku.
- `id` (`bigint unsigned`, PK)
- `member_id` (`bigint unsigned`, FK → `members.id`, `ON UPDATE CASCADE`, `ON DELETE RESTRICT`)
- `book_id` (`bigint unsigned`, FK → `books.id`, `ON UPDATE CASCADE`, `ON DELETE RESTRICT`)
- `user_id` (`bigint unsigned`, FK → `users.id`, `ON UPDATE CASCADE`, `ON DELETE RESTRICT`)
- `loan_date` (`date`)
- `due_date` (`date`)
- `return_date` (`date`, nullable)
- `status` (`enum('borrowed', 'returned')`, default `'borrowed'`)
- `created_at`, `updated_at` (`timestamp`)

### Ringkasan Relasi Antartabel
- `users` **1 — 1** `members` (`members.user_id` → `users.id`)
- `categories` **1 — N** `books` (`books.category_id` → `categories.id`)
- `members` **1 — N** `loans` (`loans.member_id` → `members.id`)
- `books` **1 — N** `loans` (`loans.book_id` → `books.id`)
- `users` **1 — N** `loans` (`loans.user_id` → `users.id`)

---

## 3. Migration yang Dibuat

Seluruh skema tabel dikelola menggunakan Laravel Migration di folder `database/migrations/`:

1. `0001_01_01_000000_create_users_table.php` — membuat tabel `users`, `password_reset_tokens`, dan `sessions`.
2. `0001_01_01_000001_create_cache_table.php` — tabel cache bawaan Laravel (`cache`, `cache_locks`).
3. `0001_01_01_000002_create_jobs_table.php` — tabel queue/jobs bawaan Laravel (`jobs`, `job_batches`, `failed_jobs`).
4. `2026_01_01_000001_create_categories_table.php` — membuat tabel `categories`.
5. `2026_01_01_000002_create_books_table.php` — membuat tabel `books` beserta foreign key ke `categories`.
6. `2026_01_01_000003_create_members_table.php` — membuat tabel `members` beserta foreign key ke `users`.
7. `2026_01_01_000004_create_loans_table.php` — membuat tabel `loans` beserta foreign key ke `members`, `books`, dan `users`.

Model Eloquent yang terhubung tersedia di `app/Models/`:
- `User.php`, `Category.php`, `Book.php`, `Member.php`, dan `Loan.php`.

---

## 4. Package JWT yang Digunakan dan Alasannya

- **Package:** `php-open-source-saver/jwt-auth` versi `^2.8` (terpasang v2.8.0), disertai `paragonie/sodium_compat_ext_sodium` (`^1.0`).
- **Alasan pemilihan:**
  1. Mendukung **PHP 8.2+** dan **Laravel 10, 11, hingga Laravel 12** (`illuminate/auth ^10|^11|^12`), sedangkan `tymon/jwt-auth` versi lama tidak lagi aktif memelihara dukungan Laravel modern.
  2. Terintegrasi langsung dengan sistem Auth Guard Laravel (`config/auth.php`) melalui driver `jwt` dan interface `JWTSubject` pada model `User`.
  3. Mendukung penandatanganan token (`HS256`), custom claims (`role`, `username`), token refresh, serta mekanisme blacklist token saat logout.
  4. Penambahan `paragonie/sodium_compat_ext_sodium` memastikan dependensi `lcobucci/jwt` berjalan lancar di lingkungan Laragon/XAMPP Windows tanpa harus mengubah konfigurasi `php.ini` sistem.

---

## 5. Proses Register

- **Controller & Validasi:** `App\Http\Controllers\Api\AuthController@register` menggunakan `App\Http\Requests\Auth\RegisterRequest`.
- **Alur kerja:**
  1. Memvalidasi `name` (wajib), `email` (wajib, format email valid, unik di tabel `users`), `password` (wajib, minimal 6 karakter, harus cocok dengan `password_confirmation`), serta `username` (opsional, unik jika diisi).
  2. Menolak input `role: "admin"` (`422 Unprocessable Entity`).
  3. Menyimpan user baru dengan password ter-hash (`Hash::make`) dan menetapkan `role = 'user'` secara eksplisit di server (dalam transaksi database).
  4. Membuat catatan anggota otomatis di tabel `members` (`MBR-YYxxxx`) yang terhubung ke `user_id`.
  5. Menerbitkan token JWT dan mengembalikannya dalam response JSON (`201 Created`).

---

## 6. Proses Login

- **Controller & Validasi:** `App\Http\Controllers\Api\AuthController@login` menggunakan `App\Http\Requests\Auth\LoginRequest`.
- **Alur kerja:**
  1. Memvalidasi `email` (atau opsional `username`/`identifier`) dan `password`.
  2. Mengautentikasi kredensial melalui `auth('api')->attempt($credentials)` yang memverifikasi password terhadap hash di database.
  3. Jika tidak cocok, mengembalikan `401 Unauthorized` (`success: false`).
  4. Jika cocok, menghasilkan token JWT (`HS256`) dengan masa berlaku sesuai TTL di `config/jwt.php` dan mengembalikan `access_token`, `token_type`, `expires_in`, serta data `user` (`200 OK`).

---

## 7. Proses Logout

- **Controller:** `App\Http\Controllers\Api\AuthController@logout`.
- **Alur kerja:**
  1. Endpoint dilindungi middleware `auth:api` (wajib mengirim header `Authorization: Bearer <token>`).
  2. Memanggil `auth('api')->logout()` untuk memasukkan token JWT aktif ke daftar **blacklist**.
  3. Token yang sudah di-logout tidak dapat digunakan kembali pada endpoint terproteksi (akan ditolak dengan status `401 Unauthorized`).

---

## 8. Middleware JWT

- **Konfigurasi Guard:** Di `config/auth.php`, guard `api` menggunakan driver `jwt` dengan provider `users` (`App\Models\User`).
- **Penerapan pada Route (`routes/api.php`):**
  - Endpoint terproteksi dibungkus dengan `Route::middleware('auth:api')`.
  - Setiap request harus menyertakan header:
    - `Accept: application/json`
    - `Authorization: Bearer <access_token>`
- **Konsistensi Error JSON:** Di `bootstrap/app.php`, `AuthenticationException` pada route `api/*` otomatis menghasilkan response `401 Unauthorized` berbentuk JSON (`success: false`), bukan redirect ke halaman login HTML.

---

## 9. Sistem Role Admin dan User

Aplikasi memiliki dua role: **`admin`** dan **`user`**.

### Aturan Pembatasan Akses
1. **Proteksi Registrasi:** User yang mendaftar melalui `/api/auth/register` selalu mendapat role `user` dan ditolak jika mencoba mengirim `role: "admin"`. Kolom `role` juga tidak dimasukkan ke `$fillable` pada model `User` untuk mencegah *mass-assignment*.
2. **Middleware Role (`EnsureRole`):** Didaftarkan dengan alias `role` di `bootstrap/app.php` (`app/Http/Middleware/EnsureRole.php`). Contoh penggunaan pada route:
   - Khusus Admin (pengelolaan buku, kategori, anggota, peminjaman): `middleware(['auth:api', 'role:admin'])`
   - Khusus User: `middleware(['auth:api', 'role:user'])`
   - Jika role tidak sesuai, server mengembalikan `403 Forbidden` dalam format JSON.
3. **Laravel Authorization (`Gate`):** Didefinisikan pada `app/Providers/AppServiceProvider.php`:
   - `access-admin`, `manage-books`, `manage-categories`, `manage-members`, `manage-loans` (khusus `admin`)
   - `access-user` (khusus `user`)

### Cara Aman Membuat Akun Admin Pertama
**Tidak ada password admin yang ditulis permanen di source code.** Tersedia dua cara aman:

1. **Via Perintah CLI Interaktif (Direkomendasikan):**
   ```powershell
   php artisan bookspace:create-admin
   ```
   Perintah ini akan meminta nama, email, dan password secara tersembunyi di terminal.

2. **Via `AdminSeeder` dengan Environment Variable Sementara:**
   Isi `ADMIN_EMAIL` dan `ADMIN_PASSWORD` sementara di environment / `.env`, lalu jalankan:
   ```powershell
   php artisan db:seed --class=AdminSeeder
   ```
   Setelah akun admin dibuat, hapus nilai `ADMIN_PASSWORD` dari `.env`.

---

## 10. Daftar Endpoint Authentication & Role

Base URL lokal: `http://127.0.0.1:8000`

| Method | Endpoint | Middleware | Deskripsi |
|---|---|---|---|
| `POST` | `/api/auth/register` | Public | Daftar akun baru (role otomatis `user`) |
| `POST` | `/api/auth/login` | Public | Login dan mendapatkan JWT token |
| `GET` | `/api/auth/profile` | `auth:api` | Melihat profil user yang sedang login |
| `GET` | `/api/auth/me` | `auth:api` | Alias untuk melihat profil user |
| `POST` | `/api/auth/logout` | `auth:api` | Logout dan mem-blacklist token JWT |
| `POST` | `/api/auth/refresh` | `auth:api` | Memperbarui token JWT aktif |
| `GET` | `/api/admin/access` | `auth:api`, `role:admin` | Verifikasi hak akses & Gate khusus Admin |
| `GET` | `/api/user/access` | `auth:api`, `role:user` | Verifikasi hak akses khusus User |

### Contoh Request & Response API

#### 1) Register (`POST /api/auth/register`)
**Request Body:**
```json
{
    "name": "Budi Santoso",
    "email": "budi@bookspace.test",
    "password": "password123",
    "password_confirmation": "password123"
}
```
**Response (`201 Created`):**
```json
{
    "success": true,
    "message": "Registrasi berhasil.",
    "data": {
        "access_token": "<jwt_token>",
        "token_type": "bearer",
        "expires_in": 3600,
        "user": {
            "id": 3,
            "name": "Budi Santoso",
            "username": null,
            "email": "budi@bookspace.test",
            "role": "user",
            "member": {
                "id": 2,
                "user_id": 3,
                "member_code": "MBR-260003",
                "name": "Budi Santoso",
                "email": "budi@bookspace.test"
            }
        }
    }
}
```

**Response Gagal Validasi (`422 Unprocessable Entity`):**
```json
{
    "success": false,
    "message": "Email sudah terdaftar.",
    "errors": {
        "email": [
            "Email sudah terdaftar."
        ]
    }
}
```

#### 2) Login (`POST /api/auth/login`)
**Request Body:**
```json
{
    "email": "budi@bookspace.test",
    "password": "password123"
}
```
**Response (`200 OK`):**
```json
{
    "success": true,
    "message": "Login berhasil.",
    "data": {
        "access_token": "<jwt_token>",
        "token_type": "bearer",
        "expires_in": 3600,
        "user": {
            "id": 3,
            "name": "Budi Santoso",
            "email": "budi@bookspace.test",
            "role": "user"
        }
    }
}
```
**Response Kredensial Salah (`401 Unauthorized`):**
```json
{
    "success": false,
    "message": "Email atau password yang Anda masukkan salah."
}
```

#### 3) Profile (`GET /api/auth/profile`)
**Header:**
- `Accept: application/json`
- `Authorization: Bearer <jwt_token>`

**Response (`200 OK`):**
```json
{
    "success": true,
    "data": {
        "id": 3,
        "name": "Budi Santoso",
        "email": "budi@bookspace.test",
        "role": "user",
        "member": {
            "id": 2,
            "member_code": "MBR-260003",
            "name": "Budi Santoso"
        }
    }
}
```

#### 4) Logout (`POST /api/auth/logout`)
**Header:**
- `Accept: application/json`
- `Authorization: Bearer <jwt_token>`

**Response (`200 OK`):**
```json
{
    "success": true,
    "message": "Logout berhasil."
}
```

#### 5) Akses Ditolak karena Role Tidak Sesuai (`403 Forbidden`)
```json
{
    "success": false,
    "message": "Forbidden. Anda tidak memiliki hak akses untuk resource ini."
}
```

#### 6) Token Tidak Ada / Sudah Logout (`401 Unauthorized`)
```json
{
    "success": false,
    "message": "Unauthenticated. Token tidak valid atau tidak ditemukan."
}
```

---

## 11. Cara Menjalankan Migration

1. Pastikan **MySQL** (Laragon/XAMPP) aktif dan buat database `bookspace_laravel`.
2. Salin `.env.example` menjadi `.env` (jika belum ada), sesuaikan koneksi database, lalu generate key aplikasi & secret JWT:
   ```powershell
   php artisan key:generate
   php artisan jwt:secret
   ```
3. Jalankan migration (hindari `migrate:fresh` jika sudah ada data):
   ```powershell
   php artisan migrate
   ```
4. Cek status migration:
   ```powershell
   php artisan migrate:status
   ```
5. (Opsional) Isi data kategori & 20 buku awal serta buat akun admin pertama:
   ```powershell
   php artisan db:seed --class=CategorySeeder
   php artisan db:seed --class=BookSeeder
   php artisan bookspace:create-admin
   ```

---

## 12. Cara Testing Menggunakan Postman

1. Jalankan server Laravel dari folder project `BookSpace-Laravel`:
   ```powershell
   php artisan serve
   ```
2. Buka **Postman** → klik **Import** → pilih file koleksi:
   - `postman/BookSpace-JWT-Auth.postman_collection.json`
3. Jalankan request secara berurutan dari nomor **01** sampai **10**:
   - **01–03 (Register):** Menguji pendaftaran valid (`201`), email duplikat (`422`), dan password tidak valid (`422`). Token otomatis tersimpan ke variabel koleksi `{{token}}`.
   - **04–06 (Login):** Menguji login valid (`200`), password salah (`401`), dan email tidak terdaftar (`401`).
   - **07–08 (Profile):** Menguji akses profil dengan token valid (`200`) dan tanpa token (`401`).
   - **09–10 (Logout & Invalidate):** Menguji logout (`200`) lalu mencoba mengakses `/api/auth/profile` kembali dengan token lama untuk memastikan token ditolak (`401`).
   - *(Untuk menguji **11. Refresh Token**, jalankan **04. Login** terlebih dahulu agar `{{token}}` berisi token aktif).*
4. Anda juga dapat menjalankan seluruh automated test suite melalui terminal dengan perintah:
   ```powershell
   php artisan test
   ```
