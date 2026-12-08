<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengelolaan Anggota — {{ config('app.name', 'BookSpace') }}</title>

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
            padding: 0.22rem 0.65rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 500;
            background: var(--surface-soft);
            color: var(--accent);
            border: 1px solid var(--border);
        }

        .pill-active { background: var(--success-bg); border-color: var(--success-border); color: var(--success-text); }
        .pill-neutral { background: var(--surface); color: var(--muted); }

        .toolbar {
            background: var(--surface);
            box-shadow: var(--shadow-card);
            border-radius: 0.5rem;
            padding: 1rem;
            margin-bottom: 1.25rem;
            display: grid;
            grid-template-columns: 1.8fr 1fr auto;
            gap: 0.75rem;
            align-items: center;
        }

        @media (max-width: 720px) {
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
        .textarea { resize: vertical; min-height: 82px; }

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

        .guard-card {
            background: var(--surface);
            box-shadow: var(--shadow-card);
            border-radius: 0.5rem;
            padding: 2.5rem 1.5rem;
            text-align: center;
            max-width: 540px;
            margin: 2rem auto;
        }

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

        .table-wrap {
            background: var(--surface);
            box-shadow: var(--shadow-card);
            border-radius: 0.5rem;
            overflow-x: auto;
        }

        table { width: 100%; border-collapse: collapse; font-size: 0.875rem; text-align: left; }
        th, td { padding: 0.85rem 1rem; border-bottom: 1px solid var(--border); vertical-align: middle; }
        th { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.04em; color: var(--muted); font-weight: 600; }
        tr:last-child td { border-bottom: none; }

        .actions-cell { display: flex; flex-wrap: wrap; gap: 0.4rem; }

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
            max-width: 600px;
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

        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0.875rem; }
        @media (max-width: 560px) { .form-grid { grid-template-columns: 1fr; } }
        .form-full { grid-column: 1 / -1; }

        .field-label { display: block; font-size: 0.8125rem; font-weight: 500; margin-bottom: 0.35rem; }
        .field-error { font-size: 0.75rem; color: var(--accent); margin-top: 0.25rem; }
        .field-hint { font-size: 0.75rem; color: var(--muted); margin-top: 0.25rem; }

        .detail-meta {
            display: grid;
            grid-template-columns: 140px 1fr;
            gap: 0.55rem 0.75rem;
            font-size: 0.875rem;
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
                    <div class="brand-title">BookSpace — Pengelolaan Anggota</div>
                    <div class="brand-sub">Khusus Administrator • Data pribadi dilindungi JWT &amp; role:admin</div>
                </div>
            </div>

            <div class="topbar-actions">
                <a href="{{ url('/') }}" class="btn btn-sm">Beranda</a>
                <a href="{{ route('books.index') }}" class="btn btn-sm">Koleksi Buku</a>
                <a href="{{ route('categories.index') }}" class="btn btn-sm">Kategori</a>
                <span id="auth-status-pill" class="pill pill-neutral">Belum Login</span>
                <button id="btn-open-login" type="button" class="btn btn-primary btn-sm">Login Admin (JWT)</button>
                <button id="btn-add-member" type="button" class="btn btn-primary btn-sm hidden">+ Tambah Anggota</button>
                <button id="btn-logout" type="button" class="btn btn-danger btn-sm hidden">Logout</button>
            </div>
        </header>

        <div id="global-alert" class="alert hidden" role="alert">
            <span id="global-alert-text"></span>
            <button id="global-alert-close" type="button" class="btn btn-sm">Tutup</button>
        </div>

        <!-- Panel Proteksi Akses Admin -->
        <section id="admin-guard-panel" class="guard-card">
            <span class="pill">Akses Terbatas (Admin Only)</span>
            <h2 style="font-size: 1.2rem; font-weight: 600; margin-top: 0.75rem;">
                Data Anggota Dilindungi
            </h2>
            <p id="guard-message" style="font-size: 0.875rem; color: var(--muted); margin-top: 0.5rem;">
                Untuk menjaga privasi data pribadi anggota, halaman ini hanya dapat diakses setelah login menggunakan akun Administrator via JWT Auth.
            </p>
            <div style="margin-top: 1.25rem;">
                <button id="btn-guard-login" type="button" class="btn btn-primary">Login sebagai Admin</button>
            </div>
        </section>

        <!-- Konten Manajemen Anggota (Hanya tampil jika Admin terverifikasi) -->
        <section id="members-workspace" class="hidden">
            <div class="toolbar" aria-label="Pencarian Anggota">
                <input
                    id="filter-search"
                    type="search"
                    class="input"
                    placeholder="Cari anggota berdasarkan nama, email, kode anggota, atau telepon..."
                >

                <select id="filter-status" class="select" aria-label="Filter Status Anggota">
                    <option value="">Semua Status</option>
                    <option value="active">Aktif</option>
                    <option value="inactive">Nonaktif</option>
                </select>

                <button id="btn-reset-filter" type="button" class="btn btn-sm">Reset</button>
            </div>

            <div class="meta-bar">
                <span id="members-summary">Memuat data anggota...</span>
                <span id="members-page-info"></span>
            </div>

            <div id="members-table-wrap" class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Status</th>
                            <th>Pinjaman</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="members-tbody"></tbody>
                </table>
            </div>

            <div id="members-empty" class="empty-state hidden">
                Tidak ada data anggota yang cocok dengan pencarian.
            </div>

            <nav class="pagination" aria-label="Navigasi Halaman">
                <button id="btn-prev-page" type="button" class="btn btn-sm" disabled>Sebelumnya</button>
                <span id="pagination-label" style="font-size: 0.875rem; color: var(--muted);">Halaman 1</span>
                <button id="btn-next-page" type="button" class="btn btn-sm" disabled>Berikutnya</button>
            </nav>
        </section>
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

    <!-- Modal Detail Anggota -->
    <div id="detail-modal" class="modal-backdrop hidden" role="dialog" aria-modal="true" aria-labelledby="detail-modal-title">
        <div class="modal modal-sm">
            <div class="modal-header">
                <h2 id="detail-modal-title" class="modal-title">Detail Anggota</h2>
                <button type="button" class="btn btn-sm" data-close-modal="detail-modal">Tutup</button>
            </div>
            <div id="detail-modal-body" class="modal-body"></div>
        </div>
    </div>

    <!-- Modal Tambah / Edit Anggota -->
    <div id="member-modal" class="modal-backdrop hidden" role="dialog" aria-modal="true" aria-labelledby="member-modal-title">
        <div class="modal">
            <div class="modal-header">
                <h2 id="member-modal-title" class="modal-title">Tambah Anggota</h2>
                <button type="button" class="btn btn-sm" data-close-modal="member-modal">Tutup</button>
            </div>
            <form id="member-form">
                <div class="modal-body">
                    <div id="member-form-error" class="alert alert-error hidden"></div>
                    <input id="member-id" type="hidden">

                    <div class="form-grid">
                        <div class="form-full">
                            <label class="field-label" for="member-name">Nama Lengkap *</label>
                            <input id="member-name" name="name" type="text" class="input" maxlength="100" required>
                            <div class="field-error" data-error-for="name"></div>
                        </div>

                        <div>
                            <label class="field-label" for="member-code">Kode Anggota</label>
                            <input id="member-code" name="member_code" type="text" class="input" maxlength="20" placeholder="Kosongkan untuk auto-generate">
                            <div class="field-error" data-error-for="member_code"></div>
                        </div>

                        <div>
                            <label class="field-label" for="member-status">Status Keanggotaan</label>
                            <select id="member-status" name="status" class="select">
                                <option value="active">Aktif</option>
                                <option value="inactive">Nonaktif</option>
                            </select>
                            <div class="field-error" data-error-for="status"></div>
                        </div>

                        <div>
                            <label class="field-label" for="member-email">Email</label>
                            <input id="member-email" name="email" type="email" class="input" maxlength="100">
                            <div class="field-error" data-error-for="email"></div>
                        </div>

                        <div>
                            <label class="field-label" for="member-phone">Nomor Telepon</label>
                            <input id="member-phone" name="phone" type="text" class="input" maxlength="20">
                            <div class="field-error" data-error-for="phone"></div>
                        </div>

                        <div class="form-full">
                            <label class="field-label" for="member-address">Alamat</label>
                            <textarea id="member-address" name="address" class="textarea" placeholder="Alamat domisili anggota..."></textarea>
                            <div class="field-error" data-error-for="address"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn" data-close-modal="member-modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Anggota</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus Anggota -->
    <div id="delete-modal" class="modal-backdrop hidden" role="dialog" aria-modal="true" aria-labelledby="delete-modal-title">
        <div class="modal modal-sm">
            <div class="modal-header">
                <h2 id="delete-modal-title" class="modal-title">Konfirmasi Hapus Anggota</h2>
                <button type="button" class="btn btn-sm" data-close-modal="delete-modal">Tutup</button>
            </div>
            <div class="modal-body">
                <p style="font-size: 0.875rem;">
                    Yakin ingin menghapus data anggota <strong id="delete-member-name"></strong>?
                </p>
                <p class="field-hint" style="margin-top: 0.5rem;">
                    Anggota yang memiliki riwayat peminjaman akan ditolak penghapusannya (409 Conflict). Anda dapat menonaktifkan statusnya sebagai alternatif aman.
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
                members: [],
                deleteMemberId: null,
            };

            const els = {
                authPill: document.getElementById('auth-status-pill'),
                btnOpenLogin: document.getElementById('btn-open-login'),
                btnGuardLogin: document.getElementById('btn-guard-login'),
                btnAddMember: document.getElementById('btn-add-member'),
                btnLogout: document.getElementById('btn-logout'),
                guardPanel: document.getElementById('admin-guard-panel'),
                guardMessage: document.getElementById('guard-message'),
                workspace: document.getElementById('members-workspace'),
                alert: document.getElementById('global-alert'),
                alertText: document.getElementById('global-alert-text'),
                alertClose: document.getElementById('global-alert-close'),
                search: document.getElementById('filter-search'),
                statusFilter: document.getElementById('filter-status'),
                resetFilter: document.getElementById('btn-reset-filter'),
                summary: document.getElementById('members-summary'),
                pageInfo: document.getElementById('members-page-info'),
                tableWrap: document.getElementById('members-table-wrap'),
                tbody: document.getElementById('members-tbody'),
                empty: document.getElementById('members-empty'),
                prevPage: document.getElementById('btn-prev-page'),
                nextPage: document.getElementById('btn-next-page'),
                paginationLabel: document.getElementById('pagination-label'),
                loginForm: document.getElementById('login-form'),
                loginError: document.getElementById('login-error'),
                memberForm: document.getElementById('member-form'),
                memberFormError: document.getElementById('member-form-error'),
                memberModalTitle: document.getElementById('member-modal-title'),
                memberId: document.getElementById('member-id'),
                memberName: document.getElementById('member-name'),
                memberCode: document.getElementById('member-code'),
                memberStatus: document.getElementById('member-status'),
                memberEmail: document.getElementById('member-email'),
                memberPhone: document.getElementById('member-phone'),
                memberAddress: document.getElementById('member-address'),
                detailBody: document.getElementById('detail-modal-body'),
                deleteName: document.getElementById('delete-member-name'),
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

            function renderAuthState() {
                if (state.user) {
                    const roleLabel = isAdmin() ? 'Admin' : 'User';
                    els.authPill.textContent = `${state.user.name} (${roleLabel})`;
                    els.authPill.className = isAdmin() ? 'pill' : 'pill pill-neutral';
                    els.btnOpenLogin.classList.add('hidden');
                    els.btnLogout.classList.remove('hidden');
                    els.btnAddMember.classList.toggle('hidden', !isAdmin());

                    if (isAdmin()) {
                        els.guardPanel.classList.add('hidden');
                        els.workspace.classList.remove('hidden');
                        loadMembers(1);
                    } else {
                        els.workspace.classList.add('hidden');
                        els.guardPanel.classList.remove('hidden');
                        els.guardMessage.textContent = 'Akun Anda memiliki role user. Pengelolaan anggota hanya diperbolehkan untuk Administrator.';
                    }
                } else {
                    els.authPill.textContent = 'Belum Login';
                    els.authPill.className = 'pill pill-neutral';
                    els.btnOpenLogin.classList.remove('hidden');
                    els.btnLogout.classList.add('hidden');
                    els.btnAddMember.classList.add('hidden');
                    els.workspace.classList.add('hidden');
                    els.guardPanel.classList.remove('hidden');
                    els.guardMessage.textContent = 'Untuk menjaga privasi data pribadi anggota, halaman ini hanya dapat diakses setelah login menggunakan akun Administrator via JWT Auth.';
                }
            }

            async function loadMembers(page = 1) {
                if (!isAdmin()) return;
                state.page = page;
                const params = new URLSearchParams({ page: String(page), per_page: '15' });
                if (els.search.value.trim()) params.set('search', els.search.value.trim());
                if (els.statusFilter.value) params.set('status', els.statusFilter.value);

                try {
                    const res = await fetch(`/api/members?${params.toString()}`, {
                        headers: {
                            'Accept': 'application/json',
                            'Authorization': `Bearer ${state.token}`,
                        },
                    });
                    const payload = await res.json();
                    if (!res.ok || !payload.success) {
                        throw new Error(payload.message || 'Gagal memuat data anggota.');
                    }

                    state.members = payload.data || [];
                    const meta = payload.meta || { current_page: 1, last_page: 1, total: state.members.length };
                    state.page = meta.current_page;
                    state.lastPage = meta.last_page;

                    els.summary.textContent = `Menampilkan ${state.members.length} dari ${meta.total} anggota`;
                    els.pageInfo.textContent = `Halaman ${meta.current_page} dari ${meta.last_page}`;
                    els.paginationLabel.textContent = `Halaman ${meta.current_page} / ${meta.last_page}`;
                    els.prevPage.disabled = meta.current_page <= 1;
                    els.nextPage.disabled = meta.current_page >= meta.last_page;

                    renderMembers();
                } catch (err) {
                    showAlert(err.message, 'error');
                }
            }

            function renderMembers() {
                if (!state.members.length) {
                    els.tableWrap.classList.add('hidden');
                    els.empty.classList.remove('hidden');
                    return;
                }

                els.tableWrap.classList.remove('hidden');
                els.empty.classList.add('hidden');

                els.tbody.innerHTML = state.members.map((member) => {
                    const isActive = member.status !== 'inactive';
                    const statusPill = isActive
                        ? '<span class="pill pill-active">Aktif</span>'
                        : '<span class="pill">Nonaktif</span>';
                    const toggleLabel = isActive ? 'Nonaktifkan' : 'Aktifkan';
                    const nextStatus = isActive ? 'inactive' : 'active';

                    return `
                        <tr>
                            <td><strong>${escapeHtml(member.member_code)}</strong></td>
                            <td>${escapeHtml(member.name)}</td>
                            <td>${escapeHtml(member.email || '-')}</td>
                            <td>${escapeHtml(member.phone || '-')}</td>
                            <td>${statusPill}</td>
                            <td>${escapeHtml(member.loans_count ?? 0)}</td>
                            <td>
                                <div class="actions-cell">
                                    <button type="button" class="btn btn-sm" data-action="detail" data-id="${member.id}">Detail</button>
                                    <button type="button" class="btn btn-sm" data-action="edit" data-id="${member.id}">Edit</button>
                                    <button type="button" class="btn btn-sm" data-action="toggle" data-id="${member.id}" data-status="${nextStatus}">${toggleLabel}</button>
                                    <button type="button" class="btn btn-danger btn-sm" data-action="delete" data-id="${member.id}">Hapus</button>
                                </div>
                            </td>
                        </tr>
                    `;
                }).join('');
            }

            async function openDetailModal(memberId) {
                try {
                    const res = await fetch(`/api/members/${memberId}`, {
                        headers: {
                            'Accept': 'application/json',
                            'Authorization': `Bearer ${state.token}`,
                        },
                    });
                    const payload = await res.json();
                    if (!res.ok || !payload.success) throw new Error(payload.message || 'Gagal memuat detail anggota.');

                    const m = payload.data;
                    const linkedUser = m.user ? `${m.user.email} (${m.user.role})` : 'Tidak terhubung ke akun login';

                    els.detailBody.innerHTML = `
                        <dl class="detail-meta">
                            <dt>Kode Anggota</dt><dd><strong>${escapeHtml(m.member_code)}</strong></dd>
                            <dt>Nama</dt><dd>${escapeHtml(m.name)}</dd>
                            <dt>Status</dt><dd>${m.status === 'inactive' ? 'Nonaktif' : 'Aktif'}</dd>
                            <dt>Email</dt><dd>${escapeHtml(m.email || '-')}</dd>
                            <dt>Telepon</dt><dd>${escapeHtml(m.phone || '-')}</dd>
                            <dt>Alamat</dt><dd>${escapeHtml(m.address || '-')}</dd>
                            <dt>Jumlah Pinjaman</dt><dd>${escapeHtml(m.loans_count ?? 0)}</dd>
                            <dt>Akun User</dt><dd>${escapeHtml(linkedUser)}</dd>
                        </dl>
                    `;
                    openModal('detail-modal');
                } catch (err) {
                    showAlert(err.message, 'error');
                }
            }

            function clearMemberFormErrors() {
                els.memberFormError.classList.add('hidden');
                els.memberFormError.textContent = '';
                document.querySelectorAll('[data-error-for]').forEach((node) => { node.textContent = ''; });
            }

            function openMemberModal(member = null) {
                clearMemberFormErrors();
                els.memberForm.reset();

                if (member) {
                    els.memberModalTitle.textContent = 'Edit Data Anggota';
                    els.memberId.value = member.id;
                    els.memberName.value = member.name || '';
                    els.memberCode.value = member.member_code || '';
                    els.memberStatus.value = member.status || 'active';
                    els.memberEmail.value = member.email || '';
                    els.memberPhone.value = member.phone || '';
                    els.memberAddress.value = member.address || '';
                } else {
                    els.memberModalTitle.textContent = 'Tambah Anggota Baru';
                    els.memberId.value = '';
                    els.memberStatus.value = 'active';
                }

                openModal('member-modal');
            }

            async function toggleMemberStatus(memberId, nextStatus) {
                try {
                    const res = await fetch(`/api/members/${memberId}/status`, {
                        method: 'PATCH',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'Authorization': `Bearer ${state.token}`,
                        },
                        body: JSON.stringify({ status: nextStatus }),
                    });
                    const payload = await res.json();
                    if (!res.ok || !payload.success) {
                        throw new Error(payload.message || 'Gagal memperbarui status anggota.');
                    }
                    showAlert(payload.message);
                    await loadMembers(state.page);
                } catch (err) {
                    showAlert(err.message, 'error');
                }
            }

            els.memberForm.addEventListener('submit', async (event) => {
                event.preventDefault();
                clearMemberFormErrors();

                const id = els.memberId.value;
                const endpoint = id ? `/api/members/${id}` : '/api/members';
                const method = id ? 'PUT' : 'POST';

                const body = {
                    name: els.memberName.value,
                    status: els.memberStatus.value,
                    email: els.memberEmail.value,
                    phone: els.memberPhone.value,
                    address: els.memberAddress.value,
                };
                if (els.memberCode.value.trim() !== '') {
                    body.member_code = els.memberCode.value.trim();
                }

                try {
                    const res = await fetch(endpoint, {
                        method,
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'Authorization': `Bearer ${state.token}`,
                        },
                        body: JSON.stringify(body),
                    });
                    const payload = await res.json();

                    if (res.status === 422 && payload.errors) {
                        Object.entries(payload.errors).forEach(([field, messages]) => {
                            const node = document.querySelector(`[data-error-for="${field}"]`);
                            if (node) node.textContent = messages[0];
                        });
                        els.memberFormError.textContent = payload.message || 'Periksa kembali input Anda.';
                        els.memberFormError.classList.remove('hidden');
                        return;
                    }

                    if (!res.ok || !payload.success) {
                        throw new Error(payload.message || 'Gagal menyimpan data anggota.');
                    }

                    closeModal('member-modal');
                    showAlert(payload.message || 'Data anggota berhasil disimpan.');
                    await loadMembers(id ? state.page : 1);
                } catch (err) {
                    els.memberFormError.textContent = err.message;
                    els.memberFormError.classList.remove('hidden');
                }
            });

            els.confirmDelete.addEventListener('click', async () => {
                if (!state.deleteMemberId) return;

                try {
                    const res = await fetch(`/api/members/${state.deleteMemberId}`, {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'Authorization': `Bearer ${state.token}`,
                        },
                    });
                    const payload = await res.json();
                    closeModal('delete-modal');

                    if (!res.ok || !payload.success) {
                        showAlert(payload.message || 'Anggota gagal dihapus.', 'error');
                        return;
                    }

                    showAlert(payload.message || 'Anggota berhasil dihapus.');
                    await loadMembers(state.page);
                } catch (err) {
                    closeModal('delete-modal');
                    showAlert(err.message, 'error');
                } finally {
                    state.deleteMemberId = null;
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
                    if (isAdmin()) {
                        showAlert('Login admin berhasil. Data anggota dimuat.');
                    }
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
                state.members = [];
                localStorage.removeItem(TOKEN_KEY);
                renderAuthState();
                showAlert('Logout berhasil.');
            });

            els.tbody.addEventListener('click', (event) => {
                const button = event.target.closest('button[data-action]');
                if (!button) return;

                const action = button.dataset.action;
                const id = Number(button.dataset.id);
                const member = state.members.find((item) => item.id === id);

                if (action === 'detail') {
                    openDetailModal(id);
                } else if (action === 'edit' && member) {
                    openMemberModal(member);
                } else if (action === 'toggle') {
                    toggleMemberStatus(id, button.dataset.status);
                } else if (action === 'delete' && member) {
                    state.deleteMemberId = id;
                    els.deleteName.textContent = member.name;
                    openModal('delete-modal');
                }
            });

            document.querySelectorAll('[data-close-modal]').forEach((btn) => {
                btn.addEventListener('click', () => closeModal(btn.dataset.closeModal));
            });

            els.btnOpenLogin.addEventListener('click', () => openModal('login-modal'));
            els.btnGuardLogin.addEventListener('click', () => openModal('login-modal'));
            els.btnAddMember.addEventListener('click', () => openMemberModal());
            els.alertClose.addEventListener('click', () => els.alert.classList.add('hidden'));

            let searchTimer = null;
            els.search.addEventListener('input', () => {
                clearTimeout(searchTimer);
                searchTimer = setTimeout(() => loadMembers(1), 300);
            });
            els.statusFilter.addEventListener('change', () => loadMembers(1));
            els.resetFilter.addEventListener('click', () => {
                els.search.value = '';
                els.statusFilter.value = '';
                loadMembers(1);
            });

            els.prevPage.addEventListener('click', () => { if (state.page > 1) loadMembers(state.page - 1); });
            els.nextPage.addEventListener('click', () => { if (state.page < state.lastPage) loadMembers(state.page + 1); });

            verifySession();
        })();
    </script>
</body>
</html>
