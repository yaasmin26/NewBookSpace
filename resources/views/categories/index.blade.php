<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kategori Buku — {{ config('app.name', 'BookSpace') }}</title>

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

        .container { max-width: 1180px; margin: 0 auto; padding: 1.5rem; }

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

        .brand { display: flex; align-items: center; gap: 0.75rem; }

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

        .topbar-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 0.625rem; }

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
        .btn-primary { background: var(--btn-dark); color: var(--btn-dark-text); border-color: var(--btn-dark); }
        .btn-primary:hover:not(:disabled) { opacity: 0.88; }
        .btn-accent { background: var(--accent); color: #ffffff; border-color: var(--accent); }
        .btn-accent:hover:not(:disabled) { background: var(--accent-hover); border-color: var(--accent-hover); }
        .btn-danger { background: transparent; color: var(--accent); border-color: var(--border); }
        .btn-danger:hover:not(:disabled) { background: var(--surface-soft); border-color: var(--accent); }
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

        .pill-neutral { background: var(--surface); color: var(--muted); }

        .toolbar {
            background: var(--surface);
            box-shadow: var(--shadow-card);
            border-radius: 0.5rem;
            padding: 1rem;
            margin-bottom: 1.25rem;
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            align-items: center;
        }

        .input, .textarea {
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

        .input:focus, .textarea:focus { border-color: var(--text); }
        .textarea { resize: vertical; min-height: 92px; }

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

        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1rem;
        }

        .category-card {
            background: var(--surface);
            box-shadow: var(--shadow-card);
            border-radius: 0.5rem;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .category-body {
            padding: 1.1rem;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            flex: 1;
        }

        .category-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 0.75rem;
        }

        .category-title { font-size: 1.05rem; font-weight: 600; }
        .category-desc { font-size: 0.85rem; color: var(--muted); }

        .category-actions {
            display: flex;
            gap: 0.5rem;
            padding: 0.75rem 1.1rem;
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
            max-width: 680px;
            max-height: 92vh;
            overflow-y: auto;
            background: var(--surface);
            border-radius: 0.5rem;
            box-shadow: var(--shadow-modal);
            border: 1px solid var(--border);
        }

        .modal-sm { max-width: 460px; }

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

        .field-label { display: block; font-size: 0.8125rem; font-weight: 500; margin-bottom: 0.35rem; }
        .field-error { font-size: 0.75rem; color: var(--accent); margin-top: 0.25rem; }
        .field-hint { font-size: 0.75rem; color: var(--muted); margin-top: 0.25rem; }

        .book-list {
            display: grid;
            gap: 0.65rem;
            margin-top: 1rem;
        }

        .book-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.85rem;
            padding: 0.75rem;
            border-radius: 0.375rem;
            border: 1px solid var(--border);
            background: var(--bg);
        }

        .book-item-thumb {
            width: 44px;
            height: 60px;
            border-radius: 0.25rem;
            background: var(--surface-soft);
            border: 1px solid var(--border);
            overflow: hidden;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            font-size: 0.65rem;
            color: var(--accent);
        }

        .book-item-thumb img { width: 100%; height: 100%; object-fit: cover; }
    </style>
</head>
<body>
    <div class="container">
        <header class="topbar">
            <div class="brand">
                <div class="brand-mark">BS</div>
                <div>
                    <div class="brand-title">BookSpace — Kategori Buku</div>
                    <div class="brand-sub">Kelola kategori koleksi &amp; telusuri buku per kategori</div>
                </div>
            </div>

            <div class="topbar-actions">
                <a href="{{ url('/') }}" class="btn btn-sm">Beranda</a>
                <a href="{{ route('books.index') }}" class="btn btn-sm">Koleksi Buku</a>
                <a href="{{ route('members.index') }}" class="btn btn-sm">Anggota</a>
                <span id="auth-status-pill" class="pill pill-neutral">Mode Tamu (Read-Only)</span>
                <button id="btn-open-login" type="button" class="btn btn-sm">Login Admin (JWT)</button>
                <button id="btn-add-category" type="button" class="btn btn-primary btn-sm hidden">+ Tambah Kategori</button>
                <button id="btn-logout" type="button" class="btn btn-danger btn-sm hidden">Logout</button>
            </div>
        </header>

        <div id="global-alert" class="alert hidden" role="alert">
            <span id="global-alert-text"></span>
            <button id="global-alert-close" type="button" class="btn btn-sm">Tutup</button>
        </div>

        <section class="toolbar" aria-label="Pencarian Kategori">
            <input
                id="filter-search"
                type="search"
                class="input"
                style="flex: 1; min-width: 240px;"
                placeholder="Cari nama atau deskripsi kategori..."
            >
            <button id="btn-reset-filter" type="button" class="btn btn-sm">Reset</button>
        </section>

        <div class="meta-bar">
            <span id="categories-summary">Memuat daftar kategori...</span>
            <span id="categories-page-info"></span>
        </div>

        <main id="categories-container" class="category-grid"></main>

        <div id="categories-empty" class="empty-state hidden">
            Tidak ada kategori yang ditemukan.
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
                    <button type="submit" class="btn btn-primary">Masuk</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Detail Kategori & Daftar Buku -->
    <div id="detail-modal" class="modal-backdrop hidden" role="dialog" aria-modal="true" aria-labelledby="detail-modal-title">
        <div class="modal">
            <div class="modal-header">
                <h2 id="detail-modal-title" class="modal-title">Detail Kategori &amp; Daftar Buku</h2>
                <button type="button" class="btn btn-sm" data-close-modal="detail-modal">Tutup</button>
            </div>
            <div class="modal-body">
                <div id="detail-category-info"></div>
                <div style="margin-top: 1rem; display: flex; gap: 0.5rem;">
                    <input id="detail-book-search" type="search" class="input" placeholder="Cari buku dalam kategori ini...">
                </div>
                <div id="detail-books-list" class="book-list"></div>
                <div id="detail-books-empty" class="field-hint hidden" style="margin-top: 1rem;">
                    Belum ada buku pada kategori ini.
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah / Edit Kategori -->
    <div id="category-modal" class="modal-backdrop hidden" role="dialog" aria-modal="true" aria-labelledby="category-modal-title">
        <div class="modal modal-sm">
            <div class="modal-header">
                <h2 id="category-modal-title" class="modal-title">Tambah Kategori</h2>
                <button type="button" class="btn btn-sm" data-close-modal="category-modal">Tutup</button>
            </div>
            <form id="category-form">
                <div class="modal-body">
                    <div id="category-form-error" class="alert alert-error hidden"></div>
                    <input id="category-id" type="hidden">

                    <div style="margin-bottom: 0.875rem;">
                        <label class="field-label" for="category-name">Nama Kategori *</label>
                        <input id="category-name" name="category_name" type="text" class="input" maxlength="100" required>
                        <div class="field-error" data-error-for="category_name"></div>
                    </div>

                    <div>
                        <label class="field-label" for="category-description">Deskripsi</label>
                        <textarea id="category-description" name="description" class="textarea" placeholder="Penjelasan singkat kategori..."></textarea>
                        <div class="field-error" data-error-for="description"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn" data-close-modal="category-modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Kategori</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus Kategori -->
    <div id="delete-modal" class="modal-backdrop hidden" role="dialog" aria-modal="true" aria-labelledby="delete-modal-title">
        <div class="modal modal-sm">
            <div class="modal-header">
                <h2 id="delete-modal-title" class="modal-title">Konfirmasi Hapus Kategori</h2>
                <button type="button" class="btn btn-sm" data-close-modal="delete-modal">Tutup</button>
            </div>
            <div class="modal-body">
                <p style="font-size: 0.875rem;">
                    Yakin ingin menghapus kategori <strong id="delete-category-name"></strong>?
                </p>
                <p class="field-hint" style="margin-top: 0.5rem;">
                    Kategori yang masih digunakan oleh data buku akan ditolak sistem (409 Conflict).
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
                categories: [],
                activeCategoryId: null,
                deleteCategoryId: null,
            };

            const els = {
                authPill: document.getElementById('auth-status-pill'),
                btnOpenLogin: document.getElementById('btn-open-login'),
                btnAddCategory: document.getElementById('btn-add-category'),
                btnLogout: document.getElementById('btn-logout'),
                alert: document.getElementById('global-alert'),
                alertText: document.getElementById('global-alert-text'),
                alertClose: document.getElementById('global-alert-close'),
                search: document.getElementById('filter-search'),
                resetFilter: document.getElementById('btn-reset-filter'),
                summary: document.getElementById('categories-summary'),
                pageInfo: document.getElementById('categories-page-info'),
                grid: document.getElementById('categories-container'),
                empty: document.getElementById('categories-empty'),
                prevPage: document.getElementById('btn-prev-page'),
                nextPage: document.getElementById('btn-next-page'),
                paginationLabel: document.getElementById('pagination-label'),
                loginForm: document.getElementById('login-form'),
                loginError: document.getElementById('login-error'),
                categoryForm: document.getElementById('category-form'),
                categoryFormError: document.getElementById('category-form-error'),
                categoryModalTitle: document.getElementById('category-modal-title'),
                categoryId: document.getElementById('category-id'),
                categoryName: document.getElementById('category-name'),
                categoryDescription: document.getElementById('category-description'),
                detailInfo: document.getElementById('detail-category-info'),
                detailBookSearch: document.getElementById('detail-book-search'),
                detailBooksList: document.getElementById('detail-books-list'),
                detailBooksEmpty: document.getElementById('detail-books-empty'),
                deleteName: document.getElementById('delete-category-name'),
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

            function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
            function closeModal(id) { document.getElementById(id).classList.add('hidden'); }
            function isAdmin() { return state.user && state.user.role === 'admin'; }

            function renderAuthState() {
                if (state.user) {
                    const roleLabel = state.user.role === 'admin' ? 'Admin' : 'User';
                    els.authPill.textContent = `${state.user.name} (${roleLabel})`;
                    els.authPill.className = isAdmin() ? 'pill' : 'pill pill-neutral';
                    els.btnOpenLogin.classList.add('hidden');
                    els.btnLogout.classList.remove('hidden');
                    els.btnAddCategory.classList.toggle('hidden', !isAdmin());
                } else {
                    els.authPill.textContent = 'Mode Tamu (Read-Only)';
                    els.authPill.className = 'pill pill-neutral';
                    els.btnOpenLogin.classList.remove('hidden');
                    els.btnLogout.classList.add('hidden');
                    els.btnAddCategory.classList.add('hidden');
                }
                renderCategories();
            }

            async function verifySession() {
                if (!state.token) {
                    state.user = null;
                    renderAuthState();
                    return;
                }
                try {
                    const res = await fetch('/api/auth/profile', {
                        headers: { 'Accept': 'application/json', 'Authorization': `Bearer ${state.token}` },
                    });
                    if (!res.ok) throw new Error('Unauthorized');
                    const payload = await res.json();
                    state.user = payload.data || null;
                } catch {
                    state.token = '';
                    state.user = null;
                    localStorage.removeItem(TOKEN_KEY);
                }
                renderAuthState();
            }

            async function loadCategories(page = 1) {
                state.page = page;
                const params = new URLSearchParams({ page: String(page), per_page: '12' });
                if (els.search.value.trim()) params.set('search', els.search.value.trim());

                try {
                    const res = await fetch(`/api/categories?${params.toString()}`, {
                        headers: { 'Accept': 'application/json' },
                    });
                    const payload = await res.json();
                    if (!res.ok || !payload.success) {
                        throw new Error(payload.message || 'Gagal memuat kategori.');
                    }

                    state.categories = payload.data || [];
                    const meta = payload.meta || { current_page: 1, last_page: 1, total: state.categories.length };
                    state.page = meta.current_page;
                    state.lastPage = meta.last_page;

                    els.summary.textContent = `Menampilkan ${state.categories.length} dari ${meta.total} kategori`;
                    els.pageInfo.textContent = `Halaman ${meta.current_page} dari ${meta.last_page}`;
                    els.paginationLabel.textContent = `Halaman ${meta.current_page} / ${meta.last_page}`;
                    els.prevPage.disabled = meta.current_page <= 1;
                    els.nextPage.disabled = meta.current_page >= meta.last_page;

                    renderCategories();
                } catch (err) {
                    showAlert(err.message, 'error');
                }
            }

            function renderCategories() {
                if (!state.categories.length) {
                    els.grid.innerHTML = '';
                    els.empty.classList.remove('hidden');
                    return;
                }
                els.empty.classList.add('hidden');
                const adminMode = isAdmin();

                els.grid.innerHTML = state.categories.map((cat) => {
                    const adminButtons = adminMode
                        ? `<button type="button" class="btn btn-sm" data-action="edit" data-id="${cat.id}">Edit</button>
                           <button type="button" class="btn btn-danger btn-sm" data-action="delete" data-id="${cat.id}">Hapus</button>`
                        : '';

                    return `
                        <article class="category-card">
                            <div class="category-body">
                                <div class="category-top">
                                    <h3 class="category-title">${escapeHtml(cat.category_name)}</h3>
                                    <span class="pill">${escapeHtml(cat.books_count ?? 0)} Buku</span>
                                </div>
                                <p class="category-desc">${escapeHtml(cat.description || 'Belum ada deskripsi kategori.')}</p>
                            </div>
                            <div class="category-actions">
                                <button type="button" class="btn btn-sm" style="flex: 1;" data-action="detail" data-id="${cat.id}">Lihat Buku</button>
                                ${adminButtons}
                            </div>
                        </article>
                    `;
                }).join('');
            }

            async function loadCategoryDetailAndBooks(categoryId, search = '') {
                state.activeCategoryId = categoryId;
                try {
                    const detailRes = await fetch(`/api/categories/${categoryId}`, {
                        headers: { 'Accept': 'application/json' },
                    });
                    const detailPayload = await detailRes.json();
                    if (!detailRes.ok || !detailPayload.success) {
                        throw new Error(detailPayload.message || 'Gagal memuat detail kategori.');
                    }

                    const cat = detailPayload.data;
                    els.detailInfo.innerHTML = `
                        <div style="display: flex; justify-content: space-between; align-items: center; gap: 0.75rem;">
                            <h3 style="font-size: 1.15rem; font-weight: 600;">${escapeHtml(cat.category_name)}</h3>
                            <span class="pill">${escapeHtml(cat.books_count ?? 0)} Buku</span>
                        </div>
                        <p class="category-desc" style="margin-top: 0.35rem;">${escapeHtml(cat.description || 'Belum ada deskripsi kategori.')}</p>
                    `;

                    const params = new URLSearchParams({ per_page: '50' });
                    if (search.trim()) params.set('search', search.trim());

                    const booksRes = await fetch(`/api/categories/${categoryId}/books?${params.toString()}`, {
                        headers: { 'Accept': 'application/json' },
                    });
                    const booksPayload = await booksRes.json();
                    const books = booksPayload.data || [];

                    if (!books.length) {
                        els.detailBooksList.innerHTML = '';
                        els.detailBooksEmpty.classList.remove('hidden');
                    } else {
                        els.detailBooksEmpty.classList.add('hidden');
                        els.detailBooksList.innerHTML = books.map((book) => `
                            <div class="book-item">
                                <div style="display: flex; align-items: center; gap: 0.75rem;">
                                    <div class="book-item-thumb">
                                        ${book.cover_url ? `<img src="${escapeHtml(book.cover_url)}" alt="${escapeHtml(book.title)}">` : 'Buku'}
                                    </div>
                                    <div>
                                        <div style="font-weight: 600; font-size: 0.9rem;">${escapeHtml(book.title)}</div>
                                        <div style="font-size: 0.8rem; color: var(--muted);">
                                            ${escapeHtml(book.author)}${book.publication_year ? ' • ' + escapeHtml(book.publication_year) : ''}
                                        </div>
                                    </div>
                                </div>
                                <span class="pill pill-neutral">Stok ${escapeHtml(book.available_stock)}/${escapeHtml(book.total_stock)}</span>
                            </div>
                        `).join('');
                    }
                    openModal('detail-modal');
                } catch (err) {
                    showAlert(err.message, 'error');
                }
            }

            function clearCategoryFormErrors() {
                els.categoryFormError.classList.add('hidden');
                els.categoryFormError.textContent = '';
                document.querySelectorAll('[data-error-for]').forEach((node) => { node.textContent = ''; });
            }

            function openCategoryModal(category = null) {
                clearCategoryFormErrors();
                els.categoryForm.reset();

                if (category) {
                    els.categoryModalTitle.textContent = 'Edit Kategori';
                    els.categoryId.value = category.id;
                    els.categoryName.value = category.category_name || '';
                    els.categoryDescription.value = category.description || '';
                } else {
                    els.categoryModalTitle.textContent = 'Tambah Kategori Baru';
                    els.categoryId.value = '';
                }

                openModal('category-modal');
            }

            els.categoryForm.addEventListener('submit', async (event) => {
                event.preventDefault();
                clearCategoryFormErrors();

                const id = els.categoryId.value;
                const endpoint = id ? `/api/categories/${id}` : '/api/categories';
                const method = id ? 'PUT' : 'POST';

                try {
                    const res = await fetch(endpoint, {
                        method,
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'Authorization': `Bearer ${state.token}`,
                        },
                        body: JSON.stringify({
                            category_name: els.categoryName.value,
                            description: els.categoryDescription.value,
                        }),
                    });
                    const payload = await res.json();

                    if (res.status === 422 && payload.errors) {
                        Object.entries(payload.errors).forEach(([field, messages]) => {
                            const node = document.querySelector(`[data-error-for="${field}"]`);
                            if (node) node.textContent = messages[0];
                        });
                        els.categoryFormError.textContent = payload.message || 'Periksa kembali input Anda.';
                        els.categoryFormError.classList.remove('hidden');
                        return;
                    }

                    if (!res.ok || !payload.success) {
                        throw new Error(payload.message || 'Gagal menyimpan kategori.');
                    }

                    closeModal('category-modal');
                    showAlert(payload.message || 'Kategori berhasil disimpan.');
                    await loadCategories(id ? state.page : 1);
                } catch (err) {
                    els.categoryFormError.textContent = err.message;
                    els.categoryFormError.classList.remove('hidden');
                }
            });

            els.confirmDelete.addEventListener('click', async () => {
                if (!state.deleteCategoryId) return;

                try {
                    const res = await fetch(`/api/categories/${state.deleteCategoryId}`, {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'Authorization': `Bearer ${state.token}`,
                        },
                    });
                    const payload = await res.json();
                    closeModal('delete-modal');

                    if (!res.ok || !payload.success) {
                        showAlert(payload.message || 'Kategori gagal dihapus.', 'error');
                        return;
                    }

                    showAlert(payload.message || 'Kategori berhasil dihapus.');
                    await loadCategories(state.page);
                } catch (err) {
                    closeModal('delete-modal');
                    showAlert(err.message, 'error');
                } finally {
                    state.deleteCategoryId = null;
                }
            });

            els.loginForm.addEventListener('submit', async (event) => {
                event.preventDefault();
                els.loginError.classList.add('hidden');

                try {
                    const res = await fetch('/api/auth/login', {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            email: document.getElementById('login-email').value,
                            password: document.getElementById('login-password').value,
                        }),
                    });
                    const payload = await res.json();
                    if (!res.ok || !payload.success) throw new Error(payload.message || 'Login gagal.');

                    state.token = payload.data.access_token;
                    state.user = payload.data.user;
                    localStorage.setItem(TOKEN_KEY, state.token);
                    closeModal('login-modal');
                    els.loginForm.reset();
                    renderAuthState();
                    showAlert(isAdmin()
                        ? 'Login admin berhasil. Fitur Create, Update, dan Delete kategori aktif.'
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
                        headers: { 'Accept': 'application/json', 'Authorization': `Bearer ${state.token}` },
                    });
                } catch {
                    // Ignore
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
                const category = state.categories.find((item) => item.id === id);

                if (action === 'detail') {
                    els.detailBookSearch.value = '';
                    loadCategoryDetailAndBooks(id);
                } else if (action === 'edit' && category) {
                    openCategoryModal(category);
                } else if (action === 'delete' && category) {
                    state.deleteCategoryId = id;
                    els.deleteName.textContent = category.category_name;
                    openModal('delete-modal');
                }
            });

            document.querySelectorAll('[data-close-modal]').forEach((btn) => {
                btn.addEventListener('click', () => closeModal(btn.dataset.closeModal));
            });

            els.btnOpenLogin.addEventListener('click', () => openModal('login-modal'));
            els.btnAddCategory.addEventListener('click', () => openCategoryModal());
            els.alertClose.addEventListener('click', () => els.alert.classList.add('hidden'));

            let searchTimer = null;
            els.search.addEventListener('input', () => {
                clearTimeout(searchTimer);
                searchTimer = setTimeout(() => loadCategories(1), 300);
            });

            let detailSearchTimer = null;
            els.detailBookSearch.addEventListener('input', () => {
                if (!state.activeCategoryId) return;
                clearTimeout(detailSearchTimer);
                detailSearchTimer = setTimeout(() => {
                    loadCategoryDetailAndBooks(state.activeCategoryId, els.detailBookSearch.value);
                }, 250);
            });

            els.resetFilter.addEventListener('click', () => {
                els.search.value = '';
                loadCategories(1);
            });

            els.prevPage.addEventListener('click', () => { if (state.page > 1) loadCategories(state.page - 1); });
            els.nextPage.addEventListener('click', () => { if (state.page < state.lastPage) loadCategories(state.page + 1); });

            verifySession();
            loadCategories(1);
        })();
    </script>
</body>
</html>
