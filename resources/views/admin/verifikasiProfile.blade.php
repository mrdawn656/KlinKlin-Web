<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Profil Customer</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('asset/css/style.css') }}">

    <style>
        /*
         * Variabel dasar (--kk-bg, --kk-brand, dst) & style sidebar sudah
         * didefinisikan di partial admin.partials.sidebar (di-include di
         * bawah), jadi TIDAK perlu didefinisikan ulang di sini.
         * Di file ini cukup style khusus konten halaman Verifikasi Profil.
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

        #kk-admin .kk-alert { padding: 12px 16px; border-radius: 10px; margin-bottom: 18px; font-size: 13.5px; font-weight: 600; }
        #kk-admin .kk-alert-success { background: var(--kk-good-soft); border: 1px solid #B9EBD7; color: #0E6B4E; }
        #kk-admin .kk-alert-error { background: #FDECEA; border: 1px solid #F4C2BE; color: #B71C1C; }
        #kk-admin .kk-alert-error ul { margin: 6px 0 0; padding-left: 18px; font-weight: 500; }

        /* ---------- TOP ACTIONS / FILTER TABS ---------- */
        #kk-admin .kk-top-actions {
            display: flex; justify-content: space-between; align-items: center; gap: 12px;
            margin-bottom: 20px; flex-wrap: wrap;
        }
        #kk-admin .kk-filter-tabs { display: flex; gap: 8px; flex-wrap: wrap; }
        #kk-admin .kk-filter-tab {
            display: inline-block; padding: 9px 16px; border-radius: 10px; font-size: 13.5px; font-weight: 700;
            text-decoration: none; background: var(--kk-surface); color: var(--kk-ink-soft);
            border: 1px solid var(--kk-line); transition: .15s;
        }
        #kk-admin .kk-filter-tab:hover { background: var(--kk-brand-soft); color: var(--kk-brand-ink); }
        #kk-admin .kk-filter-tab.kk-active-tab { background: var(--kk-brand); color: #fff; border-color: var(--kk-brand); }

        /* ---------- TABLE ---------- */
        #kk-admin .kk-table-wrap {
            background: var(--kk-surface); border: 1px solid var(--kk-line); border-radius: var(--kk-radius);
            padding: 8px; overflow-x: auto;
        }
        #kk-admin table.kk-profile-table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
        #kk-admin table.kk-profile-table th {
            text-align: left; padding: 13px 14px; font-size: 11.5px; text-transform: uppercase;
            font-weight: 700; letter-spacing: .04em; color: var(--kk-ink-soft); border-bottom: 1px solid var(--kk-line);
        }
        #kk-admin table.kk-profile-table td { padding: 13px 14px; border-bottom: 1px solid var(--kk-line); vertical-align: middle; }
        #kk-admin table.kk-profile-table tr:last-child td { border-bottom: none; }
        #kk-admin table.kk-profile-table tr:hover td { background: #FAFBFF; }

        #kk-admin .kk-profile-phone-cell { font-weight: 700; color: var(--kk-brand-ink); }
        #kk-admin .kk-profile-alamat-cell { max-width: 280px; color: var(--kk-ink-soft); font-size: 12.5px; line-height: 1.5; }

        #kk-admin .kk-badge {
            display: inline-block; padding: 4px 11px; border-radius: 999px; font-size: 11.5px; font-weight: 700;
        }
        #kk-admin .kk-badge-unconfirmed { background: var(--kk-warn-soft); color: var(--kk-warn); }
        #kk-admin .kk-badge-mahasiswa { background: var(--kk-brand-soft); color: var(--kk-brand-ink); }
        #kk-admin .kk-badge-biasa { background: var(--kk-good-soft); color: #0E6B4E; }

        #kk-admin .kk-status-select {
            padding: 8px 12px; border-radius: 8px; border: 1px solid var(--kk-line);
            font-size: 13px; font-weight: 600; font-family: inherit; cursor: pointer;
            background: var(--kk-surface); color: var(--kk-ink);
        }
        #kk-admin .kk-status-select:focus {
            outline: none; border-color: var(--kk-brand); box-shadow: 0 0 0 3px var(--kk-brand-soft);
        }

        #kk-admin .kk-empty-row { text-align: center; color: var(--kk-ink-soft); padding: 36px; }
    </style>
</head>

<body>
<div id="kk-admin">

    @include('admin.partials.sidebar', ['active' => 'verifikasi'])

    <!-- MAIN CONTENT -->
    <main class="kk-main">

        <div class="kk-topbar">
            <div>
                <h1>Verifikasi Profil Customer</h1>
                <p>Kelola dan verifikasi status profil seluruh customer.</p>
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
            <div class="kk-filter-tabs">
                <a href="?status=unconfirmed" class="kk-filter-tab {{ request('status', 'unconfirmed') === 'unconfirmed' ? 'kk-active-tab' : '' }}">⏳ Menunggu</a>
                <a href="?status=mahasiswa" class="kk-filter-tab {{ request('status') === 'mahasiswa' ? 'kk-active-tab' : '' }}">🎓 Mahasiswa</a>
                <a href="?status=biasa" class="kk-filter-tab {{ request('status') === 'biasa' ? 'kk-active-tab' : '' }}">👤 Biasa</a>
            </div>
        </div>

        <div class="kk-table-wrap">
            <table class="kk-profile-table">
                <thead>
                    <tr>
                        <th>No HP</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($profiles as $p)
                    <tr>
                        <td class="kk-profile-phone-cell">📱 {{ $p->phone }}</td>
                        <td>{{ $p->nama ?? '-' }}</td>
                        <td class="kk-profile-alamat-cell">{{ $p->alamat_customer ?? '-' }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.verifikasi-profile.update', $p->id) }}">
                                @csrf
                                <select name="status" class="kk-status-select" onchange="this.form.submit()">
                                    <option value="unconfirmed" {{ $p->status == 'unconfirmed' ? 'selected' : '' }}>⏳ Menunggu</option>
                                    <option value="mahasiswa" {{ $p->status == 'mahasiswa' ? 'selected' : '' }}>🎓 Mahasiswa</option>
                                    <option value="biasa" {{ $p->status == 'biasa' ? 'selected' : '' }}>👤 Biasa</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="kk-empty-row">Belum ada profil customer pada kategori ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </main>
</div>

</body>
</html>