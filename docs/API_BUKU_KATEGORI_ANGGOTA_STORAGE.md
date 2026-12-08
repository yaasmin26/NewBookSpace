# Dokumentasi API Anggota 2 — Buku, Kategori, Anggota & Laravel Storage (BookSpace)

Dokumen ini menjelaskan seluruh endpoint REST API yang menjadi tanggung jawab **Anggota 2** pada project **BookSpace Laravel**, lengkap dengan method HTTP, URL, parameter, kebutuhan autentikasi JWT/role, contoh response JSON, serta panduan testing menggunakan Postman.

> **Base URL Lokal:** `http://127.0.0.1:8000`
> **Header Umum:**
> - `Accept: application/json`
> - `Authorization: Bearer <access_token>` *(untuk endpoint terproteksi `auth:api` & `role:admin`)*

---

## Ringkasan Autentikasi & Hak Akses

Aplikasi menggunakan sistem **JWT Auth** (`php-open-source-saver/jwt-auth`) dan middleware role `EnsureRole` (`role:admin`, `role:user`) serta `Gate` dari Anggota 1:

- **Endpoint Katalog Publik** (`GET /api/books*`, `GET /api/categories*`): dapat diakses tanpa login agar pengunjung dan member dapat melihat katalog.
- **Endpoint Pengelolaan Data** (`POST`, `PUT/PATCH`, `DELETE` Buku & Kategori, serta seluruh endpoint `/api/members*`): wajib menyertakan token JWT milik user dengan role **`admin`**.
  - Tanpa token / token invalid → `401 Unauthorized`
  - Token valid milik role `user` → `403 Forbidden`

---

## Daftar Endpoint API (Anggota 2)

| No | Modul | Method | URL | Auth / Role | Keterangan |
|---|---|---|---|---|---|
| 1 | Buku | `GET` | `/api/books` | Public | Daftar buku (search, filter, sort, pagination) |
| 2 | Buku | `GET` | `/api/books/{book}` | Public | Detail buku beserta kategori & `cover_url` |
| 3 | Buku | `POST` | `/api/books` | `auth:api`, `role:admin` | Tambah buku baru + upload cover (`multipart/form-data`) |
| 4 | Buku | `POST` / `PUT` / `PATCH` | `/api/books/{book}` | `auth:api`, `role:admin` | Edit data buku + ganti/pertahankan cover |
| 5 | Buku | `DELETE` | `/api/books/{book}` | `auth:api`, `role:admin` | Hapus buku + cover (ditolak `409` jika ada `loans`) |
| 6 | Storage | `POST` | `/api/books/{book}/cover` | `auth:api`, `role:admin` | Upload / ganti cover buku saja |
| 7 | Storage | `DELETE` | `/api/books/{book}/cover` | `auth:api`, `role:admin` | Hapus file cover buku dari storage |
| 8 | Kategori | `GET` | `/api/categories` | Public | Daftar kategori beserta `books_count` |
| 9 | Kategori | `GET` | `/api/categories/{category}` | Public | Detail kategori (`?include_books=true` opsional) |
| 10 | Kategori | `GET` | `/api/categories/{category}/books` | Public | Daftar buku berdasarkan kategori |
| 11 | Kategori | `POST` | `/api/categories` | `auth:api`, `role:admin` | Tambah kategori baru (unik *case-insensitive*) |
| 12 | Kategori | `PUT` / `PATCH` | `/api/categories/{category}` | `auth:api`, `role:admin` | Edit kategori |
| 13 | Kategori | `DELETE` | `/api/categories/{category}` | `auth:api`, `role:admin` | Hapus kategori (ditolak `409` jika masih punya buku) |
| 14 | Anggota | `GET` | `/api/members` | `auth:api`, `role:admin` | Daftar anggota (search nama/email/kode, filter status) |
| 15 | Anggota | `GET` | `/api/members/{member}` | `auth:api`, `role:admin` | Detail anggota + akun user terhubung & `loans_count` |
| 16 | Anggota | `POST` | `/api/members` | `auth:api`, `role:admin` | Tambah anggota (auto-kode `MBR-YYxxxx` jika kosong) |
| 17 | Anggota | `PUT` / `PATCH` | `/api/members/{member}` | `auth:api`, `role:admin` | Edit data anggota |
| 18 | Anggota | `PATCH` | `/api/members/{member}/status` | `auth:api`, `role:admin` | Aktif / nonaktifkan status anggota (`active`/`inactive`) |
| 19 | Anggota | `DELETE` | `/api/members/{member}` | `auth:api`, `role:admin` | Hapus anggota (ditolak `409` jika punya `loans`) |

---

## 1. API Buku & Laravel Storage

### 1.1 Daftar Buku (`GET /api/books`)
- **Auth:** Public
- **Query Parameter (opsional):**
  - `search` (`string`): mencari di `title`, `author`, `publisher`, `isbn`, `description`.
  - `category_id` (`integer`): filter berdasarkan ID kategori.
  - `available_only` (`boolean`): `true` untuk menampilkan buku dengan `available_stock > 0`.
  - `sort_by` (`string`): `id`, `title`, `author`, `publication_year`, `available_stock`, `created_at` (default `created_at`).
  - `sort_dir` (`string`): `asc` atau `desc` (default `desc`).
  - `per_page` (`integer`): `1`–`100` (default `15`), `page` (`integer`).

**Contoh Response (`200 OK`):**
```json
{
    "success": true,
    "message": "Daftar buku berhasil diambil.",
    "data": [
        {
            "id": 1,
            "category_id": 6,
            "category": {
                "id": 6,
                "category_name": "Teknologi"
            },
            "title": "Clean Code",
            "author": "Robert C. Martin",
            "publisher": "Prentice Hall",
            "publication_year": 2008,
            "isbn": "9780132350884",
            "description": "Panduan menulis kode yang bersih dan terstruktur.",
            "cover_image": "covers/3f7d8b9e-2d41-4a7b-9e6c-8f41c09e2a11.png",
            "cover_url": "http://127.0.0.1:8000/storage/covers/3f7d8b9e-2d41-4a7b-9e6c-8f41c09e2a11.png",
            "total_stock": 6,
            "available_stock": 6,
            "created_at": "2026-12-07T14:00:00.000000Z",
            "updated_at": "2026-12-07T14:00:00.000000Z"
        }
    ],
    "meta": {
        "current_page": 1,
        "last_page": 1,
        "per_page": 15,
        "total": 1
    }
}
```

### 1.2 Detail Buku (`GET /api/books/{book}`)
- **Auth:** Public
- **Path Parameter:** `book` (ID buku)

**Contoh Response (`200 OK`):**
```json
{
    "success": true,
    "message": "Detail buku berhasil diambil.",
    "data": {
        "id": 1,
        "category_id": 6,
        "category": {
            "id": 6,
            "category_name": "Teknologi"
        },
        "title": "Clean Code",
        "author": "Robert C. Martin",
        "publisher": "Prentice Hall",
        "publication_year": 2008,
        "isbn": "9780132350884",
        "description": "Panduan menulis kode yang bersih dan terstruktur.",
        "cover_image": "covers/3f7d8b9e-2d41-4a7b-9e6c-8f41c09e2a11.png",
        "cover_url": "http://127.0.0.1:8000/storage/covers/3f7d8b9e-2d41-4a7b-9e6c-8f41c09e2a11.png",
        "total_stock": 6,
        "available_stock": 6,
        "created_at": "2026-12-07T14:00:00.000000Z",
        "updated_at": "2026-12-07T14:00:00.000000Z"
    }
}
```

### 1.3 Tambah Buku (`POST /api/books`)
- **Auth:** `auth:api`, `role:admin`
- **Content-Type:** `multipart/form-data` (jika upload cover) atau `application/json`
- **Body Parameter:**
  - `category_id` (`integer`, wajib, `exists:categories,id`)
  - `title` (`string`, wajib, max 200)
  - `author` (`string`, wajib, max 100)
  - `publisher` (`string`, opsional, max 100)
  - `publication_year` (`integer`, opsional, `1901`–tahun depan)
  - `isbn` (`string`, opsional, max 20, unik)
  - `description` (`string`, opsional)
  - `total_stock` (`integer`, wajib, min `0`)
  - `available_stock` (`integer`, opsional, min `0`, `<= total_stock`; default = `total_stock`)
  - `cover_image` (`file`, opsional, `jpg/jpeg/png/webp`, max `2048` KB)

**Contoh Response (`201 Created`):**
```json
{
    "success": true,
    "message": "Buku berhasil ditambahkan.",
    "data": {
        "id": 21,
        "category_id": 1,
        "category": {
            "id": 1,
            "category_name": "Novel"
        },
        "title": "Clean Architecture",
        "author": "Robert C. Martin",
        "publisher": "Prentice Hall",
        "publication_year": 2017,
        "isbn": "9780134494166",
        "description": "Panduan membangun arsitektur perangkat lunak yang bersih dan teruji.",
        "cover_image": "covers/9e2a11ff-4a7b-41c0-9e6c-8f41c09e2a11.png",
        "cover_url": "http://127.0.0.1:8000/storage/covers/9e2a11ff-4a7b-41c0-9e6c-8f41c09e2a11.png",
        "total_stock": 5,
        "available_stock": 5,
        "created_at": "2026-12-07T14:15:00.000000Z",
        "updated_at": "2026-12-07T14:15:00.000000Z"
    }
}
```

### 1.4 Edit Buku (`POST /api/books/{book}` atau `PUT/PATCH /api/books/{book}`)
- **Auth:** `auth:api`, `role:admin`
- **Content-Type:** `multipart/form-data` (disarankan menggunakan `POST` untuk upload file) atau `application/json`
- **Body Parameter:** semua field di atas bersifat opsional (`sometimes`), ditambah `remove_cover` (`boolean`, opsional). Jika `cover_image` tidak dikirim, cover lama tetap dipertahankan.

**Contoh Response (`200 OK`):**
```json
{
    "success": true,
    "message": "Data buku berhasil diperbarui.",
    "data": {
        "id": 21,
        "category_id": 1,
        "category": {
            "id": 1,
            "category_name": "Novel"
        },
        "title": "Clean Architecture (Edisi Revisi)",
        "author": "Robert C. Martin",
        "publisher": "Prentice Hall",
        "publication_year": 2017,
        "isbn": "9780134494166",
        "description": "Edisi revisi dengan studi kasus tambahan.",
        "cover_image": "covers/7a11b02c-8b9e-4d41-a7b9-3f7d8b9e2a11.png",
        "cover_url": "http://127.0.0.1:8000/storage/covers/7a11b02c-8b9e-4d41-a7b9-3f7d8b9e2a11.png",
        "total_stock": 6,
        "available_stock": 6,
        "created_at": "2026-12-07T14:15:00.000000Z",
        "updated_at": "2026-12-07T14:20:00.000000Z"
    }
}
```

### 1.5 Upload / Hapus Cover Khusus (`POST /api/books/{book}/cover` & `DELETE /api/books/{book}/cover`)
- **Auth:** `auth:api`, `role:admin`
- **`POST` Body:** `cover_image` (`file`, wajib, `jpg/jpeg/png/webp`, max `2048` KB).

### 1.6 Hapus Buku (`DELETE /api/books/{book}`)
- **Auth:** `auth:api`, `role:admin`

**Response Sukses (`200 OK`):**
```json
{
    "success": true,
    "message": "Buku berhasil dihapus."
}
```
**Response Ditolak karena Masih Ada Riwayat Peminjaman (`409 Conflict`):**
```json
{
    "success": false,
    "message": "Buku tidak dapat dihapus karena masih memiliki riwayat peminjaman."
}
```

---

## 2. API Kategori

### 2.1 Daftar Kategori (`GET /api/categories`)
- **Auth:** Public
- **Query Parameter:** `search` (nama/deskripsi), `per_page`, `page`.

**Contoh Response (`200 OK`):**
```json
{
    "success": true,
    "message": "Daftar kategori berhasil diambil.",
    "data": [
        {
            "id": 1,
            "category_name": "Novel",
            "description": "Karya sastra fiksi, roman, dan cerita naratif.",
            "books_count": 3,
            "created_at": "2026-12-07T14:00:00.000000Z",
            "updated_at": "2026-12-07T14:00:00.000000Z"
        }
    ],
    "meta": {
        "current_page": 1,
        "last_page": 1,
        "per_page": 15,
        "total": 6
    }
}
```

### 2.2 Detail Kategori (`GET /api/categories/{category}`) & Daftar Buku per Kategori (`GET /api/categories/{category}/books`)
- **Auth:** Public
- **Query Parameter `show`:** `include_books=true` (opsional, menyertakan array `books`).
- **Query Parameter `/books`:** `search`, `available_only`, `per_page`, `page`.

**Contoh Response `GET /api/categories/{category}/books` (`200 OK`):**
```json
{
    "success": true,
    "message": "Daftar buku pada kategori Novel berhasil diambil.",
    "category": {
        "id": 1,
        "category_name": "Novel",
        "description": "Karya sastra fiksi, roman, dan cerita naratif."
    },
    "data": [
        {
            "id": 1,
            "category_id": 1,
            "category": {
                "id": 1,
                "category_name": "Novel"
            },
            "title": "Bumi Manusia",
            "author": "Pramoedya Ananta Toer",
            "publisher": "Lentera Dipantara",
            "publication_year": 2005,
            "isbn": "9789799731234",
            "description": null,
            "cover_image": null,
            "cover_url": null,
            "total_stock": 5,
            "available_stock": 5,
            "created_at": "2026-12-07T14:00:00.000000Z",
            "updated_at": "2026-12-07T14:00:00.000000Z"
        }
    ],
    "meta": {
        "current_page": 1,
        "last_page": 1,
        "per_page": 15,
        "total": 3
    }
}
```

### 2.3 Tambah Kategori (`POST /api/categories`) & Edit Kategori (`PUT/PATCH /api/categories/{category}`)
- **Auth:** `auth:api`, `role:admin`
- **Body (`application/json`):**
  - `category_name` (`string`, wajib saat create / `sometimes` saat update, max 100, unik *case-insensitive*)
  - `description` (`string`, opsional)

**Contoh Response (`201 Created`):**
```json
{
    "success": true,
    "message": "Kategori berhasil ditambahkan.",
    "data": {
        "id": 7,
        "category_name": "Filsafat",
        "description": "Buku pemikiran dan filsafat umum.",
        "books_count": 0,
        "created_at": "2026-12-07T14:25:00.000000Z",
        "updated_at": "2026-12-07T14:25:00.000000Z"
    }
}
```

### 2.4 Hapus Kategori (`DELETE /api/categories/{category}`)
- **Auth:** `auth:api`, `role:admin`
- Jika kategori masih memiliki buku → **`409 Conflict`**:
```json
{
    "success": false,
    "message": "Kategori tidak dapat dihapus karena masih digunakan oleh data buku."
}
```

---

## 3. API Anggota (`members`)

> Seluruh endpoint anggota dilindungi `auth:api` + `role:admin` untuk melindungi data pribadi anggota.

### 3.1 Daftar Anggota (`GET /api/members`)
- **Auth:** `auth:api`, `role:admin`
- **Query Parameter:**
  - `search` (`string`): mencari di `member_code`, `name`, `email`, `phone`.
  - `status` (`string`): `active` atau `inactive`.
  - `per_page`, `page`.

**Contoh Response (`200 OK`):**
```json
{
    "success": true,
    "message": "Daftar anggota berhasil diambil.",
    "data": [
        {
            "id": 1,
            "user_id": 2,
            "member_code": "MBR-260002",
            "name": "Budi Santoso",
            "email": "budi@bookspace.test",
            "phone": "081234567890",
            "address": "Jl. Merdeka No. 10",
            "status": "active",
            "loans_count": 0,
            "user": {
                "id": 2,
                "name": "Budi Santoso",
                "username": null,
                "email": "budi@bookspace.test",
                "role": "user"
            },
            "created_at": "2026-12-07T14:00:00.000000Z",
            "updated_at": "2026-12-07T14:00:00.000000Z"
        }
    ],
    "meta": {
        "current_page": 1,
        "last_page": 1,
        "per_page": 15,
        "total": 1
    }
}
```

### 3.2 Detail Anggota (`GET /api/members/{member}`)
- **Auth:** `auth:api`, `role:admin`

**Contoh Response (`200 OK`):**
```json
{
    "success": true,
    "message": "Detail anggota berhasil diambil.",
    "data": {
        "id": 1,
        "user_id": 2,
        "member_code": "MBR-260002",
        "name": "Budi Santoso",
        "email": "budi@bookspace.test",
        "phone": "081234567890",
        "address": "Jl. Merdeka No. 10",
        "status": "active",
        "loans_count": 0,
        "user": {
            "id": 2,
            "name": "Budi Santoso",
            "username": null,
            "email": "budi@bookspace.test",
            "role": "user"
        },
        "created_at": "2026-12-07T14:00:00.000000Z",
        "updated_at": "2026-12-07T14:00:00.000000Z"
    }
}
```

### 3.3 Tambah, Edit, Nonaktifkan, & Hapus Anggota
- `POST /api/members` (`auth:api`, `role:admin`): `name` (wajib), `member_code` (opsional — auto-generate `MBR-YYxxxx` jika kosong), `email`, `phone`, `address`, `user_id`, `status`.
- `PUT/PATCH /api/members/{member}` (`auth:api`, `role:admin`): edit data anggota tanpa mengubah password/role tabel `users`.
- `PATCH /api/members/{member}/status` (`auth:api`, `role:admin`): body `{ "status": "active" | "inactive" }`.
- `DELETE /api/members/{member}` (`auth:api`, `role:admin`): menghapus anggota tanpa riwayat peminjaman (`409 Conflict` jika masih ada `loans`).

---

## 4. Contoh Error Umum (Autentikasi, Role & Validasi)

- **Tanpa Token JWT (`401 Unauthorized`):**
```json
{
    "success": false,
    "message": "Unauthenticated. Token tidak valid atau tidak ditemukan."
}
```
- **Role Bukan Admin (`403 Forbidden`):**
```json
{
    "success": false,
    "message": "Forbidden. Anda tidak memiliki hak akses untuk resource ini."
}
```
- **Gagal Validasi Input (`422 Unprocessable Entity`):**
```json
{
    "success": false,
    "message": "Stok tersedia tidak boleh melebihi total stok.",
    "errors": {
        "available_stock": [
            "Stok tersedia tidak boleh melebihi total stok."
        ]
    }
}
```

---

## 5. Panduan Testing Menggunakan Postman

1. Pastikan server lokal berjalan (`php artisan serve`).
2. Buka **Postman** → **Import** → pilih file `postman/BookSpace-CRUD-Storage.postman_collection.json`.
3. Jalankan request **00. Login Admin (Ambil Token)** dengan akun admin yang dibuat lewat `php artisan bookspace:create-admin` — token JWT otomatis tersimpan ke variabel koleksi `{{admin_token}}`.
4. Jalankan request di folder **Kategori**, **Buku & Storage** (pilih file gambar pada field `cover_image` tipe `File`), dan **Anggota (Members)** secara berurutan.
