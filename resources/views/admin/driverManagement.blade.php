<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Driver</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('asset/css/style.css') }}">

    <style>
        /*
         * Variabel dasar (--kk-bg, --kk-brand, dst) & style sidebar sudah
         * didefinisikan di partial admin.partials.sidebar (di-include di
         * bawah), jadi TIDAK perlu didefinisikan ulang di sini.
         * Di file ini cukup style khusus konten halaman Manajemen Driver.
         */

        #kk-admin .kk-topbar { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 18px; gap: 16px; flex-wrap: wrap; }
        #kk-admin .kk-topbar h1 { font-size: 22px; font-weight: 800; margin: 0 0 4px; }
        #kk-admin .kk-topbar p { margin: 0; color: var(--kk-ink-soft); font-size: 13.5px; }

        #kk-admin .kk-btn {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 9px 16px; border-radius: 10px; font-size: 13.5px; font-weight: 700;
            text-decoration: none; border: 1px solid var(--kk-line); background: var(--kk-surface);
            color: var(--kk-ink); cursor: pointer; font-family: inherit; transition: all .15s ease;
        }
        #kk-admin .kk-btn:hover { border-color: var(--kk-brand); color: var(--kk-brand-ink); }
        #kk-admin .kk-btn-primary { background: var(--kk-brand); border-color: var(--kk-brand); color: #fff; }
        #kk-admin .kk-btn-primary:hover { background: #234BDB; color: #fff; }

        #kk-admin .kk-alert { padding: 12px 16px; border-radius: 10px; margin-bottom: 18px; font-size: 13.5px; font-weight: 600; }
        #kk-admin .kk-alert-success { background: var(--kk-good-soft); border: 1px solid #B9EBD7; color: #0E6B4E; }
        #kk-admin .kk-alert-error { background: #FDECEA; border: 1px solid #F4C2BE; color: #B71C1C; }
        #kk-admin .kk-alert-error ul { margin: 6px 0 0; padding-left: 18px; font-weight: 500; }

        /* ---------- TOP ACTIONS ---------- */
        #kk-admin .kk-top-actions {
            display: flex; justify-content: space-between; align-items: center; gap: 12px;
            margin-bottom: 20px; flex-wrap: wrap;
        }
        #kk-admin .kk-search-input {
            font-family: inherit; padding: 10px 14px; border-radius: 10px; border: 1px solid var(--kk-line);
            font-size: 13.5px; min-width: 220px; background: var(--kk-surface); color: var(--kk-ink);
        }
        #kk-admin .kk-search-input:focus {
            outline: none; border-color: var(--kk-brand); box-shadow: 0 0 0 3px var(--kk-brand-soft);
        }

        /* ---------- TABLE ---------- */
        #kk-admin .kk-table-wrap {
            background: var(--kk-surface); border: 1px solid var(--kk-line); border-radius: var(--kk-radius);
            padding: 8px; overflow-x: auto;
        }
        #kk-admin table.kk-driver-table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
        #kk-admin table.kk-driver-table th {
            text-align: left; padding: 13px 14px; font-size: 11.5px; text-transform: uppercase;
            font-weight: 700; letter-spacing: .04em; color: var(--kk-ink-soft); border-bottom: 1px solid var(--kk-line);
        }
        #kk-admin table.kk-driver-table td { padding: 13px 14px; border-bottom: 1px solid var(--kk-line); vertical-align: middle; }
        #kk-admin table.kk-driver-table tr:last-child td { border-bottom: none; }
        #kk-admin table.kk-driver-table tr:hover td { background: #FAFBFF; }

        #kk-admin .kk-driver-name-cell { font-weight: 700; color: var(--kk-brand-ink); }
        #kk-admin .kk-contact-sub { color: var(--kk-ink-soft); }

        #kk-admin .kk-badge {
            display: inline-block; padding: 4px 11px; border-radius: 999px; font-size: 11.5px; font-weight: 700;
        }
        #kk-admin .kk-badge-active { background: var(--kk-good-soft); color: #0E6B4E; }
        #kk-admin .kk-badge-inactive { background: var(--kk-bg); color: var(--kk-ink-soft); }

        #kk-admin .kk-pencapaian-cell { display: flex; flex-direction: column; gap: 2px; }
        #kk-admin .kk-pencapaian-total { font-weight: 800; color: var(--kk-brand-ink); }
        #kk-admin .kk-pencapaian-fee { font-size: 12px; color: var(--kk-good); font-weight: 700; }

        #kk-admin .kk-action-cell { display: flex; gap: 8px; flex-wrap: wrap; }
        #kk-admin .kk-btn-small {
            border: none; padding: 7px 12px; border-radius: 8px; font-size: 12.5px; font-weight: 700;
            cursor: pointer; font-family: inherit; text-decoration: none; display: inline-block;
        }
        #kk-admin .kk-btn-toggle-on { background: var(--kk-warn-soft); color: var(--kk-warn); }
        #kk-admin .kk-btn-toggle-off { background: var(--kk-good-soft); color: #0E6B4E; }
        #kk-admin .kk-btn-reset { background: var(--kk-brand-soft); color: var(--kk-brand-ink); }

        #kk-admin .kk-empty-row { text-align: center; color: var(--kk-ink-soft); padding: 36px; }

        /* ---------- MODAL ---------- */
        #kk-admin .kk-modal-overlay {
            display: none; position: fixed; inset: 0; background: rgba(15,18,28,0.5); z-index: 999;
            justify-content: center; align-items: center;
        }
        #kk-admin .kk-modal-overlay.kk-active { display: flex; }
        #kk-admin .kk-modal-box {
            background: var(--kk-surface); border-radius: 16px; padding: 26px; max-width: 420px; width: 90%;
            box-shadow: 0 20px 60px rgba(15,18,28,0.25); animation: kkModalIn .2s ease;
            max-height: 88vh; overflow-y: auto;
        }
        @keyframes kkModalIn { from { transform: scale(.94); opacity: 0; } to { transform: scale(1); opacity: 1; } }
        #kk-admin .kk-modal-title { font-size: 17px; font-weight: 800; color: var(--kk-ink); margin-bottom: 18px; }

        #kk-admin .kk-field { display: flex; flex-direction: column; margin-bottom: 14px; }
        #kk-admin .kk-field label {
            font-size: 12px; font-weight: 700; margin-bottom: 6px;
            text-transform: uppercase; letter-spacing: .03em; color: var(--kk-ink-soft);
        }
        #kk-admin .kk-field input {
            font-family: inherit; padding: 10px 12px; border-radius: 10px; border: 1px solid var(--kk-line);
            font-size: 14px; background: var(--kk-bg); color: var(--kk-ink);
        }
        #kk-admin .kk-field input:focus {
            outline: none; border-color: var(--kk-brand); background: #fff; box-shadow: 0 0 0 3px var(--kk-brand-soft);
        }
        #kk-admin .kk-field small { color: var(--kk-ink-soft); font-size: 12px; margin-top: 5px; }

        #kk-admin .kk-modal-actions { display: flex; gap: 10px; margin-top: 18px; }
        #kk-admin .kk-modal-actions button {
            flex: 1; padding: 11px; border: none; border-radius: 10px; font-size: 13.5px; font-weight: 700;
            cursor: pointer; font-family: inherit; transition: .15s;
        }
        #kk-admin .kk-modal-cancel { background: var(--kk-bg); color: var(--kk-ink-soft); }
        #kk-admin .kk-modal-cancel:hover { background: var(--kk-line); }
        #kk-admin .kk-modal-confirm { background: var(--kk-brand); color: #fff; }
        #kk-admin .kk-modal-confirm:hover { background: #234BDB; }
    </style>
</head>

<body>
<div id="kk-admin">

    {{-- ========================= --}}
    {{-- MODAL: TAMBAH DRIVER      --}}
    {{-- ========================= --}}
    <div class="kk-modal-overlay" id="modalTambahDriver">
        <div class="kk-modal-box">
            <div class="kk-modal-title">➕ Tambah Driver Baru</div>

            <form action="{{ route('admin.drivers.store') }}" method="POST">
                @csrf

                <div class="kk-field">
                    <label>Nama</label>
                    <input type="text" name="name" value="{{ old('name') }}" required>
                </div>

                <div class="kk-field">
                    <label>Username (untuk login)</label>
                    <input type="text" name="username" value="{{ old('username') }}" required>
                </div>

                <div class="kk-field">
                    <label>Phone</label>
                    <input type="text" name="phone" value="{{ old('phone') }}">
                </div>

                <div class="kk-field">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}">
                </div>

                <div class="kk-field">
                    <label>Password</label>
                    <input type="password" name="password" required minlength="6">
                    <small>Minimal 6 karakter.</small>
                </div>

                <div class="kk-field">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" required minlength="6">
                </div>

                <div class="kk-modal-actions">
                    <button type="button" class="kk-modal-cancel" onclick="tutupModal('modalTambahDriver')">✖ Batal</button>
                    <button type="submit" class="kk-modal-confirm">✔ Simpan Driver</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ========================= --}}
    {{-- MODAL: RESET PASSWORD     --}}
    {{-- ========================= --}}
    <div class="kk-modal-overlay" id="modalResetPassword">
        <div class="kk-modal-box">
            <div class="kk-modal-title">🔑 Reset Password Driver</div>
            <form id="formResetPassword" method="POST">
                @csrf
                <div class="kk-field">
                    <label>Password Baru</label>
                    <input type="password" name="password" required minlength="6">
                </div>
                <div class="kk-field">
                    <label>Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" required minlength="6">
                </div>
                <div class="kk-modal-actions">
                    <button type="button" class="kk-modal-cancel" onclick="tutupModal('modalResetPassword')">✖ Batal</button>
                    <button type="submit" class="kk-modal-confirm">✔ Reset Password</button>
                </div>
            </form>
        </div>
    </div>

    @include('admin.partials.sidebar', ['active' => 'drivers'])

    <!-- MAIN CONTENT -->
    <main class="kk-main">

        <div class="kk-topbar">
            <div>
                <h1>Manajemen Driver</h1>
                <p>Kelola akun, status, dan pencapaian seluruh driver.</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="kk-btn">← Kembali</a>
        </div>

        @if(session('success'))
            <div class="kk-alert kk-alert-success">✅ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="kk-alert kk-alert-error">❌ {{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="kk-alert kk-alert-error">
                ❌ Terjadi kesalahan:
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="kk-top-actions">
            <form method="GET" action="{{ route('admin.drivers.index') }}">
                <input type="text" name="search" class="kk-search-input"
                       placeholder="Cari nama / username..."
                       value="{{ request('search') }}">
            </form>

            <button type="button" class="kk-btn kk-btn-primary" onclick="bukaModalTambah()">
                ➕ Tambah Driver
            </button>
        </div>

        <div class="kk-table-wrap">
            <table class="kk-driver-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Kontak</th>
                        <th>Status</th>
                        <th>Pencapaian</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($drivers as $driver)
                    <tr>
                        <td class="kk-driver-name-cell">🚗 {{ $driver->name }}</td>
                        <td>{{ $driver->username }}</td>
                        <td>
                            {{ $driver->phone ?? '-' }}<br>
                            <small class="kk-contact-sub">{{ $driver->email ?? '-' }}</small>
                        </td>
                        <td>
                            @if($driver->is_active)
                                <span class="kk-badge kk-badge-active">Aktif</span>
                            @else
                                <span class="kk-badge kk-badge-inactive">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="kk-pencapaian-cell">
                                <span class="kk-pencapaian-total">{{ $driver->total_selesai }} pesanan selesai</span>
                                <span class="kk-pencapaian-fee">Rp {{ number_format($driver->total_penghasilan) }}</span>
                            </div>
                        </td>
                        <td>
                            <div class="kk-action-cell">
                                <a href="{{ route('admin.drivers.show', $driver->id) }}" class="kk-btn-small kk-btn-reset">
                                    👁 Detail
                                </a>
                                <form action="{{ route('admin.drivers.toggleActive', $driver->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="kk-btn-small {{ $driver->is_active ? 'kk-btn-toggle-on' : 'kk-btn-toggle-off' }}">
                                        {{ $driver->is_active ? '⏸ Nonaktifkan' : '▶ Aktifkan' }}
                                    </button>
                                </form>
                                <button type="button" class="kk-btn-small kk-btn-reset"
                                        onclick="bukaModalReset({{ $driver->id }})">
                                    🔑 Reset Password
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="kk-empty-row">Belum ada driver terdaftar.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </main>
</div>

<script>
    function bukaModalTambah() {
        document.getElementById('modalTambahDriver').classList.add('kk-active');
    }

    function bukaModalReset(driverId) {
        var form = document.getElementById('formResetPassword');
        form.action = '/admin/drivers/' + driverId + '/reset-password';
        document.getElementById('modalResetPassword').classList.add('kk-active');
    }

    function tutupModal(modalId) {
        document.getElementById(modalId).classList.remove('kk-active');
    }

    document.querySelectorAll('.kk-modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.remove('kk-active');
            }
        });
    });

    @if($errors->any() && old('username') !== null)
        bukaModalTambah();
    @endif
</script>

</body>
</html>