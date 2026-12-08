<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Katalog &amp; CRUD Buku — {{ config('app.name', 'BookSpace') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    <style>
        :root {
            --bg: #FDFDFC;
            --surface: #FFFFFF;
            --surface-soft: #fff2f2;
            --text: #1b1b18;
            --muted: #706f6c;
            --border: #e3e3e0;
            --border-strong: rgba(26, 26, 0, 0.16);
            --accent: #f53003;
            --accent-hover: #d62800;
            --btn-dark: #1b1b18;
            --btn-dark-text: #ffffff;
            --success-bg: #f0fdf4;
            --success-border: #bbf7d0;
            --success-text: #166534;
            --error-bg: #fff2f2;
            --error-border: #fecaca;
            --error-text: #b91c1c;
            --shadow-card: 0 1px 2px rgba(0, 0, 0, 0.04), 0 0 0 1px var(--border-strong);
            --shadow-modal: 0 24px 48px -12px rgba(0, 0, 0, 0.22);
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --bg: #0a0a0a;
                --surface: #161615;
                --surface-soft: #1D0002;
                --text: #EDEDEC;
                --muted: #A1A09A;
                --border: #3E3E3A;
                --border-strong: rgba(255, 250, 237, 0.18);
                --accent: #FF4433;
                --accent-hover: #ff5d4e;
                --btn-dark: #eeeeec;
                --btn-dark-text: #1C1C1A;
                --success-bg: #052e16;
                --success-border: #166534;
                --success-text: #86efac;
                --error-bg: #2a0a0a;
                --error-border: #7f1d1d;
                --error-text: #fca5a5;
                --shadow-card: 0 1px 2px rgba(0, 0, 0, 0.4), 0 0 0 1px var(--border-strong);
            }
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Instrument Sans', ui-sans-serif, system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
            min-height: 100vh;
        }

        .container {
            max-width: 1180px;
            margin: 0 auto;
            padding: 1.5rem;
        }

        .topbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding-bottom: 1.25rem;
            border-bottom: 1px solid var(--border);
            margin-bottom: 1.5rem;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .brand-mark {
            width: 38px;
            height: 38px;
            border-radius: 0.5rem;
            background: var(--surface-soft);
            color: var(--accent);
            border: 1px solid var(--border);
            display: grid;
            place-items: center;
            font-weight: 700;
            font-size: 1rem;
        }

        .brand-title { font-size: 1.125rem; font-weight: 600; letter-spacing: -0.01em; }
        .brand-sub { font-size: 0.8125rem; color: var(--muted); }

        .topbar-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.625rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            padding: 0.5rem 0.95rem;
            border-radius: 0.375rem;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            border: 1px solid var(--border);
            background: var(--surface);
            color: var(--text);
            text-decoration: none;
            transition: border-color 0.15s, background-color 0.15s, opacity 0.15s;
        }

        .btn:hover:not(:disabled) { border-color: var(--text); }
        .btn:disabled { opacity: 0.5; cursor: not-allowed; }

        .btn-primary {
            background: var(--btn-dark);
            color: var(--btn-dark-text);
            border-color: var(--btn-dark);
        }

        .btn-primary:hover:not(:disabled) { opacity: 0.88; }

        .btn-accent {
            background: var(--accent);
            color: #ffffff;
            border-color: var(--accent);
        }

        .btn-accent:hover:not(:disabled) { background: var(--accent-hover); border-color: var(--accent-hover); }

        .btn-danger {
            background: transparent;
            color: var(--accent);
            border-color: var(--border);
        }

        .btn-danger:hover:not(:disabled) {
            background: var(--surface-soft);
            border-color: var(--accent);
        }

        .btn-sm { padding: 0.35rem 0.7rem; font-size: 0.8125rem; }

        .pill {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.25rem 0.65rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 500;
            background: var(--surface-soft);
            color: var(--accent);
            border: 1px solid var(--border);
        }

        .pill-neutral {
            background: var(--surface);
            color: var(--muted);
        }

        .toolbar {
            background: var(--surface);
            box-shadow: var(--shadow-card);
            border-radius: 0.5rem;
            padding: 1rem;
            margin-bottom: 1.25rem;
            display: grid;
            grid-template-columns: 1.6fr 1fr 1fr auto auto;
            gap: 0.75rem;
            align-items: center;
        }

        @media (max-width: 900px) {
            .toolbar { grid-template-columns: 1fr 1fr; }
        }

        @media (max-width: 560px) {
            .toolbar { grid-template-columns: 1fr; }
        }

        .input, .select, .textarea {
            width: 100%;
            padding: 0.5rem 0.75rem;
            border-radius: 0.375rem;
            border: 1px solid var(--border);
            background: var(--bg);
            color: var(--text);
            font-family: inherit;
            font-size: 0.875rem;
            outline: none;
        }

        .input:focus, .select:focus, .textarea:focus { border-color: var(--text); }
        .textarea { resize: vertical; min-height: 92px; }

        .checkbox-label {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            font-size: 0.8125rem;
            color: var(--muted);
            cursor: pointer;
            white-space: nowrap;
        }

        .alert {
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            border: 1px solid transparent;
        }

        .alert-success { background: var(--success-bg); border-color: var(--success-border); color: var(--success-text); }
        .alert-error { background: var(--error-bg); border-color: var(--error-border); color: var(--error-text); }
        .hidden { display: none !important; }

        .meta-bar {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
            font-size: 0.8125rem;
            color: var(--muted);
        }

        .book-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(265px, 1fr));
            gap: 1rem;
        }

        .book-card {
            background: var(--surface);
            box-shadow: var(--shadow-card);
            border-radius: 0.5rem;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .book-cover {
            height: 185px;
            background: var(--surface-soft);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border-bottom: 1px solid var(--border);
            position: relative;
        }

        .book-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .book-cover-placeholder {
            text-align: center;
            padding: 1rem;
            color: var(--accent);
            font-size: 0.75rem;
            font-weight: 500;
        }

        .book-body {
            padding: 1rem;
            display: flex;
            flex-direction: column;
            gap: 0.45rem;
            flex: 1;
        }

        .book-title {
            font-size: 1rem;
            font-weight: 600;
            line-height: 1.35;
        }

        .book-author { font-size: 0.8125rem; color: var(--muted); }

        .book-desc {
            font-size: 0.8125rem;
            color: var(--muted);
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin-top: 0.15rem;
        }

        .book-stats {
            margin-top: auto;
            padding-top: 0.65rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.75rem;
            color: var(--muted);
            border-top: 1px solid var(--border);
        }

        .book-actions {
            display: flex;
            gap: 0.5rem;
            padding: 0.75rem 1rem;
            border-top: 1px solid var(--border);
            background: var(--bg);
        }

        .pagination {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            margin-top: 1.5rem;
        }

        .empty-state {
            background: var(--surface);
            box-shadow: var(--shadow-card);
            border-radius: 0.5rem;
            padding: 2.5rem 1rem;
            text-align: center;
            color: var(--muted);
        }

        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.55);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            z-index: 50;
        }

        .modal {
            width: 100%;
            max-width: 640px;
            max-height: 92vh;
            overflow-y: auto;
            background: var(--surface);
            border-radius: 0.5rem;
            box-shadow: var(--shadow-modal);
            border: 1px solid var(--border);
        }

        .modal-sm { max-width: 440px; }

        .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--border);
        }

        .modal-title { font-size: 1rem; font-weight: 600; }

        .modal-body { padding: 1.25rem; }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 0.625rem;
            padding: 1rem 1.25rem;
            border-top: 1px solid var(--border);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.875rem;
        }

        @media (max-width: 560px) {
            .form-grid { grid-template-columns: 1fr; }
        }

        .form-full { grid-column: 1 / -1; }

        .field-label {
            display: block;
            font-size: 0.8125rem;
            font-weight: 500;
            margin-bottom: 0.35rem;
        }

        .field-error {
            font-size: 0.75rem;
            color: var(--accent);
            margin-top: 0.25rem;
        }

        .field-hint {
            font-size: 0.75rem;
            color: var(--muted);
            margin-top: 0.25rem;
        }

        .cover-preview-box {
            display: flex;
            align-items: center;
            gap: 0.875rem;
            margin-top: 0.5rem;
        }

        .cover-preview-box img {
            width: 64px;
            height: 86px;
            object-fit: cover;
            border-radius: 0.375rem;
            border: 1px solid var(--border);
        }

        .detail-layout {
            display: grid;
            grid-template-columns: 180px 1fr;
            gap: 1.25rem;
        }

        @media (max-width: 560px) {
            .detail-layout { grid-template-columns: 1fr; }
        }

        .detail-cover {
            width: 100%;
            height: 240px;
            border-radius: 0.375rem;
            border: 1px solid var(--border);
            background: var(--surface-soft);
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .detail-cover img { width: 100%; height: 100%; object-fit: cover; }

        .detail-meta {
            display: grid;
            grid-template-columns: 120px 1fr;
            gap: 0.4rem 0.75rem;
            font-size: 0.875rem;
            margin-top: 0.75rem;
        }

        .detail-meta dt { color: var(--muted); }
    </style>
</head>
<body>
    <div class="container">
        <header class="topbar">
            <div class="brand">
                <div class="brand-mark">BS</div>
                <div>
                    <div class="brand-title">BookSpace — Koleksi Buku</div>
                    <div class="brand-sub">Katalog publik &amp; manajemen CRUD buku (JWT + Laravel Storage)</div>
                </div>
            </div>

            <div class="topbar-actions">
                <a href="{{ url('/') }}" class="btn btn-sm">Beranda</a>
                <a href="{{ route('categories.index') }}" class="btn btn-sm">Kategori</a>
                <a href="{{ route('members.index') }}" class="btn btn-sm">Anggota</a>
                <span id="auth-status-pill" class="pill pill-neutral">Mode Tamu (Read-Only)</span>
                <button id="btn-open-login" type="button" class="btn btn-sm">Login Admin (JWT)</button>
                <button id="btn-add-book" type="button" class="btn btn-primary btn-sm hidden">+ Tambah Buku</button>
                <button id="btn-logout" type="button" class="btn btn-danger btn-sm hidden">Logout</button>
            </div>
        </header>

        <div id="global-alert" class="alert hidden" role="alert">
            <span id="global-alert-text"></span>
            <button id="global-alert-close" type="button" class="btn btn-sm">Tutup</button>
        </div>

        <section class="toolbar" aria-label="Filter dan Pencarian Buku">
            <input
                id="filter-search"
                type="search"
                class="input"
                placeholder="Cari judul, penulis, penerbit, ISBN, atau deskripsi..."
            >

            <select id="filter-category" class="select" aria-label="Filter Kategori">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                @endforeach
            </select>

            <select id="filter-sort" class="select" aria-label="Urutkan Buku">
                <option value="created_at:desc">Terbaru</option>
                <option value="title:asc">Judul (A - Z)</option>
                <option value="publication_year:desc">Tahun Terbit Terbaru</option>
                <option value="available_stock:desc">Stok Terbanyak</option>
            </select>

            <label class="checkbox-label">
                <input id="filter-available" type="checkbox">
                <span>Stok tersedia</span>
            </label>

            <button id="btn-reset-filter" type="button" class="btn btn-sm">Reset</button>
        </section>

        <div class="meta-bar">
            <span id="books-summary">Memuat daftar buku...</span>
            <span id="books-page-info"></span>
        </div>

        <main id="books-container" class="book-grid"></main>

        <div id="books-empty" class="empty-state hidden">
            Tidak ada buku yang cocok dengan kriteria pencarian.
        </div>

        <nav class="pagination" aria-label="Navigasi Halaman">
            <button id="btn-prev-page" type="button" class="btn btn-sm" disabled>Sebelumnya</button>
            <span id="pagination-label" style="font-size: 0.875rem; color: var(--muted);">Halaman 1</span>
            <button id="btn-next-page" type="button" class="btn btn-sm" disabled>Berikutnya</button>
        </nav>
    </div>

    <!-- Modal Login Admin JWT -->
    <div id="login-modal" class="modal-backdrop hidden" role="dialog" aria-modal="true" aria-labelledby="login-modal-title">
        <div class="modal modal-sm">
            <div class="modal-header">
                <h2 id="login-modal-title" class="modal-title">Login Admin (JWT Auth)</h2>
                <button type="button" class="btn btn-sm" data-close-modal="login-modal">Tutup</button>
            </div>
            <form id="login-form">
                <div class="modal-body">
                    <div id="login-error" class="alert alert-error hidden"></div>
                    <div style="margin-bottom: 0.875rem;">
                        <label class="field-label" for="login-email">Email / Username</label>
                        <input id="login-email" name="email" type="email" class="input" required placeholder="admin@bookspace.test">
                    </div>
                    <div>
                        <label class="field-label" for="login-password">Password</label>
                        <input id="login-password" name="password" type="password" class="input" required placeholder="Masukkan password">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn" data-close-modal="login-modal">Batal</button>
                    <button id="btn-submit-login" type="submit" class="btn btn-primary">Masuk</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Detail Buku -->
    <div id="detail-modal" class="modal-backdrop hidden" role="dialog" aria-modal="true" aria-labelledby="detail-modal-title">
        <div class="modal">
            <div class="modal-header">
                <h2 id="detail-modal-title" class="modal-title">Detail Buku</h2>
                <button type="button" class="btn btn-sm" data-close-modal="detail-modal">Tutup</button>
            </div>
            <div id="detail-modal-body" class="modal-body"></div>
        </div>
    </div>

    <!-- Modal Tambah / Edit Buku -->
    <div id="book-modal" class="modal-backdrop hidden" role="dialog" aria-modal="true" aria-labelledby="book-modal-title">
        <div class="modal">
            <div class="modal-header">
                <h2 id="book-modal-title" class="modal-title">Tambah Buku</h2>
                <button type="button" class="btn btn-sm" data-close-modal="book-modal">Tutup</button>
            </div>
            <form id="book-form" enctype="multipart/form-data">
                <div class="modal-body">
                    <div id="book-form-error" class="alert alert-error hidden"></div>
                    <input id="book-id" type="hidden">

                    <div class="form-grid">
                        <div class="form-full">
                            <label class="field-label" for="book-title">Judul Buku *</label>
                            <input id="book-title" name="title" type="text" class="input" maxlength="200" required>
                            <div class="field-error" data-error-for="title"></div>
                        </div>

                        <div>
                            <label class="field-label" for="book-author">Penulis *</label>
                            <input id="book-author" name="author" type="text" class="input" maxlength="100" required>
                            <div class="field-error" data-error-for="author"></div>
                        </div>

                        <div>
                            <label class="field-label" for="book-category">Kategori *</label>
                            <select id="book-category" name="category_id" class="select" required>
                                <option value="">Pilih Kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                                @endforeach
                            </select>
                            <div class="field-error" data-error-for="category_id"></div>
                        </div>

                        <div>
                            <label class="field-label" for="book-publisher">Penerbit</label>
                            <input id="book-publisher" name="publisher" type="text" class="input" maxlength="100">
                            <div class="field-error" data-error-for="publisher"></div>
                        </div>

                        <div>
                            <label class="field-label" for="book-year">Tahun Terbit</label>
                            <input id="book-year" name="publication_year" type="number" class="input" min="1901" max="{{ (int) date('Y') + 1 }}">
                            <div class="field-error" data-error-for="publication_year"></div>
                        </div>

                        <div>
                            <label class="field-label" for="book-isbn">ISBN</label>
                            <input id="book-isbn" name="isbn" type="text" class="input" maxlength="20">
                            <div class="field-error" data-error-for="isbn"></div>
                        </div>

                        <div>
                            <label class="field-label" for="book-total-stock">Total Stok *</label>
                            <input id="book-total-stock" name="total_stock" type="number" class="input" min="0" value="1" required>
                            <div class="field-error" data-error-for="total_stock"></div>
                        </div>

                        <div>
                            <label class="field-label" for="book-available-stock">Stok Tersedia</label>
                            <input id="book-available-stock" name="available_stock" type="number" class="input" min="0" placeholder="Otomatis ikuti total stok">
                            <div class="field-error" data-error-for="available_stock"></div>
                        </div>

                        <div class="form-full">
                            <label class="field-label" for="book-description">Deskripsi Buku</label>
                            <textarea id="book-description" name="description" class="textarea" placeholder="Ringkasan atau catatan mengenai buku..."></textarea>
                            <div class="field-error" data-error-for="description"></div>
                        </div>

                        <div class="form-full">
                            <label class="field-label" for="book-cover">Sampul Buku (JPG, PNG, WEBP maks. 2 MB)</label>
                            <input id="book-cover" name="cover_image" type="file" class="input" accept="image/jpeg,image/png,image/webp">
                            <div id="book-cover-hint" class="field-hint hidden">
                                Biarkan kosong jika ingin mempertahankan cover lama.
                            </div>
                            <label id="remove-cover-wrapper" class="checkbox-label hidden" style="margin-top: 0.45rem;">
                                <input id="book-remove-cover" name="remove_cover" type="checkbox" value="1">
                                <span>Hapus cover saat ini</span>
                            </label>
                            <div id="cover-preview-box" class="cover-preview-box hidden">
                                <img id="cover-preview-img" src="" alt="Preview sampul buku">
                                <span id="cover-preview-text" class="field-hint"></span>
                            </div>
                            <div class="field-error" data-error-for="cover_image"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn" data-close-modal="book-modal">Batal</button>
                    <button id="btn-save-book" type="submit" class="btn btn-primary">Simpan Buku</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus Buku -->
    <div id="delete-modal" class="modal-backdrop hidden" role="dialog" aria-modal="true" aria-labelledby="delete-modal-title">
        <div class="modal modal-sm">
            <div class="modal-header">
                <h2 id="delete-modal-title" class="modal-title">Konfirmasi Hapus Buku</h2>
                <button type="button" class="btn btn-sm" data-close-modal="delete-modal">Tutup</button>
            </div>
            <div class="modal-body">
                <p style="font-size: 0.875rem;">
                    Yakin ingin menghapus buku <strong id="delete-book-title"></strong>?
                </p>
                <p class="field-hint" style="margin-top: 0.5rem;">
                    Buku yang masih memiliki riwayat peminjaman akan otomatis ditolak oleh sistem demi menjaga integritas data.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn" data-close-modal="delete-modal">Batal</button>
                <button id="btn-confirm-delete" type="button" class="btn btn-accent">Ya, Hapus</button>
            </div>
        </div>
    </div>

    <script>
        (() => {
            const TOKEN_KEY = 'bookspace_jwt_token';
            const state = {
                token: localStorage.getItem(TOKEN_KEY) || '',
                user: null,
                page: 1,
                lastPage: 1,
                books: [],
                deleteBookId: null,
            };

            const els = {
                authPill: document.getElementById('auth-status-pill'),
                btnOpenLogin: document.getElementById('btn-open-login'),
                btnAddBook: document.getElementById('btn-add-book'),
                btnLogout: document.getElementById('btn-logout'),
                alert: document.getElementById('global-alert'),
                alertText: document.getElementById('global-alert-text'),
                alertClose: document.getElementById('global-alert-close'),
                search: document.getElementById('filter-search'),
                category: document.getElementById('filter-category'),
                sort: document.getElementById('filter-sort'),
                available: document.getElementById('filter-available'),
                resetFilter: document.getElementById('btn-reset-filter'),
                summary: document.getElementById('books-summary'),
                pageInfo: document.getElementById('books-page-info'),
                grid: document.getElementById('books-container'),
                empty: document.getElementById('books-empty'),
                prevPage: document.getElementById('btn-prev-page'),
                nextPage: document.getElementById('btn-next-page'),
                paginationLabel: document.getElementById('pagination-label'),
                loginForm: document.getElementById('login-form'),
                loginError: document.getElementById('login-error'),
                bookForm: document.getElementById('book-form'),
                bookFormError: document.getElementById('book-form-error'),
                bookModalTitle: document.getElementById('book-modal-title'),
                bookId: document.getElementById('book-id'),
                bookTitle: document.getElementById('book-title'),
                bookAuthor: document.getElementById('book-author'),
                bookCategory: document.getElementById('book-category'),
                bookPublisher: document.getElementById('book-publisher'),
                bookYear: document.getElementById('book-year'),
                bookIsbn: document.getElementById('book-isbn'),
                bookTotalStock: document.getElementById('book-total-stock'),
                bookAvailableStock: document.getElementById('book-available-stock'),
                bookDescription: document.getElementById('book-description'),
                bookCover: document.getElementById('book-cover'),
                bookCoverHint: document.getElementById('book-cover-hint'),
                removeCoverWrapper: document.getElementById('remove-cover-wrapper'),
                bookRemoveCover: document.getElementById('book-remove-cover'),
                coverPreviewBox: document.getElementById('cover-preview-box'),
                coverPreviewImg: document.getElementById('cover-preview-img'),
                coverPreviewText: document.getElementById('cover-preview-text'),
                detailBody: document.getElementById('detail-modal-body'),
                deleteTitle: document.getElementById('delete-book-title'),
                confirmDelete: document.getElementById('btn-confirm-delete'),
            };

            function escapeHtml(value) {
                return String(value ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function showAlert(message, type = 'success') {
                els.alertText.textContent = message;
                els.alert.className = `alert ${type === 'error' ? 'alert-error' : 'alert-success'}`;
            }

            function hideAlert() {
                els.alert.classList.add('hidden');
            }

            function openModal(id) {
                document.getElementById(id).classList.remove('hidden');
            }

            function closeModal(id) {
                document.getElementById(id).classList.add('hidden');
            }

            function isAdmin() {
                return state.user && state.user.role === 'admin';
            }

            function renderAuthState() {
                if (state.user) {
                    const roleLabel = state.user.role === 'admin' ? 'Admin' : 'User';
                    els.authPill.textContent = `${state.user.name} (${roleLabel})`;
                    els.authPill.className = state.user.role === 'admin' ? 'pill' : 'pill pill-neutral';
                    els.btnOpenLogin.classList.add('hidden');
                    els.btnLogout.classList.remove('hidden');
                    els.btnAddBook.classList.toggle('hidden', !isAdmin());
                } else {
                    els.authPill.textContent = 'Mode Tamu (Read-Only)';
                    els.authPill.className = 'pill pill-neutral';
                    els.btnOpenLogin.classList.remove('hidden');
                    els.btnLogout.classList.add('hidden');
                    els.btnAddBook.classList.add('hidden');
                }
                renderBooks();
            }

            async function verifySession() {
                if (!state.token) {
                    state.user = null;
                    renderAuthState();
                    return;
                }

                try {
                    const res = await fetch('/api/auth/profile', {
                        headers: {
                            'Accept': 'application/json',
                            'Authorization': `Bearer ${state.token}`,
                        },
                    });
                    if (!res.ok) {
                        throw new Error('Unauthorized');
                    }
                    const payload = await res.json();
                    state.user = payload.data || null;
                } catch {
                    state.token = '';
                    state.user = null;
                    localStorage.removeItem(TOKEN_KEY);
                }

                renderAuthState();
            }

            async function loadBooks(page = 1) {
                state.page = page;
                const [sortBy, sortDir] = els.sort.value.split(':');
                const params = new URLSearchParams({
                    page: String(page),
                    per_page: '12',
                    sort_by: sortBy,
                    sort_dir: sortDir,
                });

                if (els.search.value.trim()) {
                    params.set('search', els.search.value.trim());
                }
                if (els.category.value) {
                    params.set('category_id', els.category.value);
                }
                if (els.available.checked) {
                    params.set('available_only', 'true');
                }

                try {
                    const res = await fetch(`/api/books?${params.toString()}`, {
                        headers: { 'Accept': 'application/json' },
                    });
                    const payload = await res.json();
                    if (!res.ok || !payload.success) {
                        throw new Error(payload.message || 'Gagal memuat daftar buku.');
                    }

                    state.books = payload.data || [];
                    const meta = payload.meta || { current_page: 1, last_page: 1, total: state.books.length };
                    state.page = meta.current_page;
                    state.lastPage = meta.last_page;

                    els.summary.textContent = `Menampilkan ${state.books.length} dari ${meta.total} buku`;
                    els.pageInfo.textContent = `Halaman ${meta.current_page} dari ${meta.last_page}`;
                    els.paginationLabel.textContent = `Halaman ${meta.current_page} / ${meta.last_page}`;
                    els.prevPage.disabled = meta.current_page <= 1;
                    els.nextPage.disabled = meta.current_page >= meta.last_page;

                    renderBooks();
                } catch (err) {
                    showAlert(err.message || 'Terjadi kesalahan saat mengambil data buku.', 'error');
                }
            }

            function renderBooks() {
                if (!state.books.length) {
                    els.grid.innerHTML = '';
                    els.empty.classList.remove('hidden');
                    return;
                }

                els.empty.classList.add('hidden');
                const adminMode = isAdmin();

                els.grid.innerHTML = state.books.map((book) => {
                    const coverMarkup = book.cover_url
                        ? `<img src="${escapeHtml(book.cover_url)}" alt="Cover ${escapeHtml(book.title)}">`
                        : `<div class="book-cover-placeholder">Belum Ada Cover</div>`;
                    const categoryName = book.category ? book.category.category_name : '-';
                    const stockText = book.available_stock > 0
                        ? `Tersedia ${book.available_stock} / ${book.total_stock}`
                        : `Stok habis (0 / ${book.total_stock})`;
                    const adminButtons = adminMode
                        ? `<button type="button" class="btn btn-sm" data-action="edit" data-id="${book.id}">Edit</button>
                           <button type="button" class="btn btn-danger btn-sm" data-action="delete" data-id="${book.id}">Hapus</button>`
                        : '';

                    return `
                        <article class="book-card">
                            <div class="book-cover">${coverMarkup}</div>
                            <div class="book-body">
                                <div><span class="pill">${escapeHtml(categoryName)}</span></div>
                                <h3 class="book-title">${escapeHtml(book.title)}</h3>
                                <div class="book-author">${escapeHtml(book.author)}${book.publication_year ? ' • ' + escapeHtml(book.publication_year) : ''}</div>
                                ${book.description ? `<p class="book-desc">${escapeHtml(book.description)}</p>` : ''}
                                <div class="book-stats">
                                    <span>${escapeHtml(book.isbn || 'Tanpa ISBN')}</span>
                                    <strong>${escapeHtml(stockText)}</strong>
                                </div>
                            </div>
                            <div class="book-actions">
                                <button type="button" class="btn btn-sm" style="flex: 1;" data-action="detail" data-id="${book.id}">Detail</button>
                                ${adminButtons}
                            </div>
                        </article>
                    `;
                }).join('');
            }

            async function openDetailModal(bookId) {
                try {
                    const res = await fetch(`/api/books/${bookId}`, {
                        headers: { 'Accept': 'application/json' },
                    });
                    const payload = await res.json();
                    if (!res.ok || !payload.success) {
                        throw new Error(payload.message || 'Gagal mengambil detail buku.');
                    }
                    const book = payload.data;
                    const coverMarkup = book.cover_url
                        ? `<img src="${escapeHtml(book.cover_url)}" alt="Cover ${escapeHtml(book.title)}">`
                        : `<div class="book-cover-placeholder">Belum Ada Cover</div>`;

                    els.detailBody.innerHTML = `
                        <div class="detail-layout">
                            <div class="detail-cover">${coverMarkup}</div>
                            <div>
                                <span class="pill">${escapeHtml(book.category?.category_name || '-')}</span>
                                <h3 style="font-size: 1.25rem; font-weight: 600; margin-top: 0.5rem;">${escapeHtml(book.title)}</h3>
                                <dl class="detail-meta">
                                    <dt>Penulis</dt><dd>${escapeHtml(book.author)}</dd>
                                    <dt>Penerbit</dt><dd>${escapeHtml(book.publisher || '-')}</dd>
                                    <dt>Tahun Terbit</dt><dd>${escapeHtml(book.publication_year || '-')}</dd>
                                    <dt>ISBN</dt><dd>${escapeHtml(book.isbn || '-')}</dd>
                                    <dt>Stok</dt><dd>${escapeHtml(book.available_stock)} tersedia dari ${escapeHtml(book.total_stock)}</dd>
                                </dl>
                                <div style="margin-top: 0.9rem;">
                                    <div style="font-size: 0.8125rem; color: var(--muted); margin-bottom: 0.25rem;">Deskripsi</div>
                                    <p style="font-size: 0.875rem; white-space: pre-line;">${escapeHtml(book.description || 'Belum ada deskripsi.')}</p>
                                </div>
                            </div>
                        </div>
                    `;
                    openModal('detail-modal');
                } catch (err) {
                    showAlert(err.message, 'error');
                }
            }

            function clearBookFormErrors() {
                els.bookFormError.classList.add('hidden');
                els.bookFormError.textContent = '';
                document.querySelectorAll('[data-error-for]').forEach((node) => {
                    node.textContent = '';
                });
            }

            function openBookModal(book = null) {
                clearBookFormErrors();
                els.bookForm.reset();

                if (book) {
                    els.bookModalTitle.textContent = 'Edit Buku';
                    els.bookId.value = book.id;
                    els.bookTitle.value = book.title || '';
                    els.bookAuthor.value = book.author || '';
                    els.bookCategory.value = book.category_id || '';
                    els.bookPublisher.value = book.publisher || '';
                    els.bookYear.value = book.publication_year || '';
                    els.bookIsbn.value = book.isbn || '';
                    els.bookTotalStock.value = book.total_stock ?? 0;
                    els.bookAvailableStock.value = book.available_stock ?? 0;
                    els.bookDescription.value = book.description || '';
                    els.bookCoverHint.classList.remove('hidden');

                    if (book.cover_url) {
                        els.removeCoverWrapper.classList.remove('hidden');
                        els.coverPreviewBox.classList.remove('hidden');
                        els.coverPreviewImg.src = book.cover_url;
                        els.coverPreviewText.textContent = 'Cover saat ini (tetap dipertahankan jika tidak upload baru).';
                    } else {
                        els.removeCoverWrapper.classList.add('hidden');
                        els.coverPreviewBox.classList.add('hidden');
                    }
                } else {
                    els.bookModalTitle.textContent = 'Tambah Buku Baru';
                    els.bookId.value = '';
                    els.bookTotalStock.value = 1;
                    els.bookAvailableStock.value = '';
                    els.bookCoverHint.classList.add('hidden');
                    els.removeCoverWrapper.classList.add('hidden');
                    els.coverPreviewBox.classList.add('hidden');
                }

                openModal('book-modal');
            }

            els.bookCover.addEventListener('change', () => {
                const file = els.bookCover.files[0];
                if (!file) {
                    return;
                }
                els.coverPreviewBox.classList.remove('hidden');
                els.coverPreviewImg.src = URL.createObjectURL(file);
                els.coverPreviewText.textContent = `File baru dipilih: ${file.name}`;
                els.bookRemoveCover.checked = false;
            });

            els.bookForm.addEventListener('submit', async (event) => {
                event.preventDefault();
                clearBookFormErrors();

                const id = els.bookId.value;
                const endpoint = id ? `/api/books/${id}` : '/api/books';
                const formData = new FormData();

                formData.append('title', els.bookTitle.value);
                formData.append('author', els.bookAuthor.value);
                formData.append('category_id', els.bookCategory.value);
                formData.append('publisher', els.bookPublisher.value);
                formData.append('publication_year', els.bookYear.value);
                formData.append('isbn', els.bookIsbn.value);
                formData.append('description', els.bookDescription.value);
                formData.append('total_stock', els.bookTotalStock.value);

                if (els.bookAvailableStock.value !== '') {
                    formData.append('available_stock', els.bookAvailableStock.value);
                }
                if (els.bookCover.files[0]) {
                    formData.append('cover_image', els.bookCover.files[0]);
                }
                if (id && els.bookRemoveCover.checked) {
                    formData.append('remove_cover', '1');
                }

                try {
                    const res = await fetch(endpoint, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Authorization': `Bearer ${state.token}`,
                        },
                        body: formData,
                    });
                    const payload = await res.json();

                    if (res.status === 422 && payload.errors) {
                        Object.entries(payload.errors).forEach(([field, messages]) => {
                            const node = document.querySelector(`[data-error-for="${field}"]`);
                            if (node) {
                                node.textContent = messages[0];
                            }
                        });
                        els.bookFormError.textContent = payload.message || 'Periksa kembali input Anda.';
                        els.bookFormError.classList.remove('hidden');
                        return;
                    }

                    if (!res.ok || !payload.success) {
                        throw new Error(payload.message || 'Gagal menyimpan data buku.');
                    }

                    closeModal('book-modal');
                    showAlert(payload.message || 'Buku berhasil disimpan.');
                    await loadBooks(id ? state.page : 1);
                } catch (err) {
                    els.bookFormError.textContent = err.message;
                    els.bookFormError.classList.remove('hidden');
                }
            });

            els.confirmDelete.addEventListener('click', async () => {
                if (!state.deleteBookId) return;

                try {
                    const res = await fetch(`/api/books/${state.deleteBookId}`, {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'Authorization': `Bearer ${state.token}`,
                        },
                    });
                    const payload = await res.json();

                    closeModal('delete-modal');
                    if (!res.ok || !payload.success) {
                        showAlert(payload.message || 'Buku gagal dihapus.', 'error');
                        return;
                    }

                    showAlert(payload.message || 'Buku berhasil dihapus.');
                    await loadBooks(state.page);
                } catch (err) {
                    closeModal('delete-modal');
                    showAlert(err.message, 'error');
                } finally {
                    state.deleteBookId = null;
                }
            });

            els.loginForm.addEventListener('submit', async (event) => {
                event.preventDefault();
                els.loginError.classList.add('hidden');

                try {
                    const res = await fetch('/api/auth/login', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            email: document.getElementById('login-email').value,
                            password: document.getElementById('login-password').value,
                        }),
                    });
                    const payload = await res.json();
                    if (!res.ok || !payload.success) {
                        throw new Error(payload.message || 'Login gagal.');
                    }

                    state.token = payload.data.access_token;
                    state.user = payload.data.user;
                    localStorage.setItem(TOKEN_KEY, state.token);
                    closeModal('login-modal');
                    els.loginForm.reset();
                    renderAuthState();
                    showAlert(isAdmin()
                        ? 'Login admin berhasil. Fitur Create, Update, dan Delete buku aktif.'
                        : 'Login berhasil sebagai user biasa (mode read-only).');
                } catch (err) {
                    els.loginError.textContent = err.message;
                    els.loginError.classList.remove('hidden');
                }
            });

            els.btnLogout.addEventListener('click', async () => {
                try {
                    await fetch('/api/auth/logout', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Authorization': `Bearer ${state.token}`,
                        },
                    });
                } catch {
                    // Ignore network errors on logout and clear local session
                }
                state.token = '';
                state.user = null;
                localStorage.removeItem(TOKEN_KEY);
                renderAuthState();
                showAlert('Logout berhasil.');
            });

            els.grid.addEventListener('click', (event) => {
                const button = event.target.closest('button[data-action]');
                if (!button) return;

                const action = button.dataset.action;
                const id = Number(button.dataset.id);
                const book = state.books.find((item) => item.id === id);

                if (action === 'detail') {
                    openDetailModal(id);
                } else if (action === 'edit' && book) {
                    openBookModal(book);
                } else if (action === 'delete' && book) {
                    state.deleteBookId = id;
                    els.deleteTitle.textContent = book.title;
                    openModal('delete-modal');
                }
            });

            document.querySelectorAll('[data-close-modal]').forEach((btn) => {
                btn.addEventListener('click', () => closeModal(btn.dataset.closeModal));
            });

            els.btnOpenLogin.addEventListener('click', () => openModal('login-modal'));
            els.btnAddBook.addEventListener('click', () => openBookModal());
            els.alertClose.addEventListener('click', hideAlert);

            let searchTimer = null;
            els.search.addEventListener('input', () => {
                clearTimeout(searchTimer);
                searchTimer = setTimeout(() => loadBooks(1), 300);
            });

            els.category.addEventListener('change', () => loadBooks(1));
            els.sort.addEventListener('change', () => loadBooks(1));
            els.available.addEventListener('change', () => loadBooks(1));
            els.resetFilter.addEventListener('click', () => {
                els.search.value = '';
                els.category.value = '';
                els.sort.value = 'created_at:desc';
                els.available.checked = false;
                loadBooks(1);
            });

            els.prevPage.addEventListener('click', () => {
                if (state.page > 1) loadBooks(state.page - 1);
            });
            els.nextPage.addEventListener('click', () => {
                if (state.page < state.lastPage) loadBooks(state.page + 1);
            });

            verifySession();
            loadBooks(1);
        })();
    </script>
</body>
</html>
