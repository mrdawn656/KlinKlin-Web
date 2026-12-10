<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Bundle - KlinKlin Admin</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('asset/css/style.css') }}">

    <style>
        /*
         * Variabel dasar (--kk-bg, --kk-brand, dst) & style sidebar sudah
         * didefinisikan di partial admin.partials.sidebar (di-include di
         * bawah), jadi TIDAK perlu didefinisikan ulang di sini.
         * Di file ini cukup style khusus konten halaman Manajemen Bundle.
         */

        #kk-admin .kk-topbar { margin-bottom: 18px; }
        #kk-admin .kk-topbar h1 { margin: 0 0 4px; font-size: 22px; font-weight: 800; }
        #kk-admin .kk-topbar p { margin: 0; color: var(--kk-ink-soft); font-size: 13.5px; }

        #kk-admin .kk-alert { padding: 12px 16px; border-radius: 10px; margin-bottom: 18px; font-size: 13.5px; font-weight: 600; }
        #kk-admin .kk-alert-success { background: var(--kk-good-soft); border: 1px solid #B9EBD7; color: #0E6B4E; }
        #kk-admin .kk-alert-error { background: #FDECEA; border: 1px solid #F4C2BE; color: #B71C1C; }

        /* ---------- CARD ---------- */
        #kk-admin .kk-card {
            background: var(--kk-surface); border: 1px solid var(--kk-line); border-radius: var(--kk-radius);
            overflow: hidden; margin-bottom: 24px;
        }
        #kk-admin .kk-card-header {
            padding: 14px 18px; border-bottom: 1px solid var(--kk-line); font-weight: 700; font-size: 14.5px;
            display: flex; justify-content: space-between; align-items: center;
        }

        /* ---------- FORM GRID ---------- */
        #kk-admin .kk-form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px; padding: 18px; }
        #kk-admin .kk-form-grid .kk-full { grid-column: 1 / -1; }
        #kk-admin .kk-form-grid label {
            display: block; font-size: 12px; font-weight: 700; margin-bottom: 6px;
            text-transform: uppercase; letter-spacing: .03em; color: var(--kk-ink-soft);
        }
        #kk-admin .kk-form-grid input[type=text],
        #kk-admin .kk-form-grid input[type=number],
        #kk-admin .kk-form-grid textarea {
            width: 100%; font-family: inherit; padding: 10px 12px; border-radius: 10px;
            border: 1px solid var(--kk-line); font-size: 14px; background: var(--kk-bg); color: var(--kk-ink);
        }
        #kk-admin .kk-form-grid input:focus,
        #kk-admin .kk-form-grid textarea:focus {
            outline: none; border-color: var(--kk-brand); background: #fff; box-shadow: 0 0 0 3px var(--kk-brand-soft);
        }
        #kk-admin .kk-form-grid textarea { resize: vertical; min-height: 60px; }
        #kk-admin .kk-checkbox-row { display: flex; align-items: center; gap: 8px; }
        #kk-admin .kk-checkbox-row input { width: auto; }
        #kk-admin .kk-checkbox-row label { margin-bottom: 0 !important; text-transform: none; letter-spacing: normal; font-size: 13.5px; color: var(--kk-ink); }

        /* ---------- SEARCH BAR ---------- */
        #kk-admin .kk-search-bar { display: flex; gap: 10px; padding: 18px; }
        #kk-admin .kk-search-bar input {
            flex: 1; font-family: inherit; padding: 10px 12px; border-radius: 10px;
            border: 1px solid var(--kk-line); font-size: 14px; background: var(--kk-bg); color: var(--kk-ink);
        }
        #kk-admin .kk-search-bar input:focus {
            outline: none; border-color: var(--kk-brand); background: #fff; box-shadow: 0 0 0 3px var(--kk-brand-soft);
        }

        /* ---------- BUTTONS ---------- */
        #kk-admin .kk-btn-small {
            border: none; padding: 7px 12px; border-radius: 8px; font-size: 12.5px; font-weight: 700;
            cursor: pointer; font-family: inherit; margin-right: 4px;
        }
        #kk-admin .kk-btn-edit { background: var(--kk-brand-soft); color: var(--kk-brand-ink); }
        #kk-admin .kk-btn-toggle { background: var(--kk-warn-soft); color: var(--kk-warn); }
        #kk-admin .kk-btn-delete { background: var(--kk-danger-soft); color: var(--kk-danger); }
        #kk-admin .kk-btn-approve { background: var(--kk-good-soft); color: #0E6B4E; }
        #kk-admin .kk-btn-reject { background: var(--kk-danger-soft); color: var(--kk-danger); }
        #kk-admin .kk-btn-search { background: var(--kk-brand); color: #fff; padding: 10px 18px; font-size: 13.5px; }
        #kk-admin .kk-btn-search:hover { background: #234BDB; }
        #kk-admin .kk-btn-submit { background: var(--kk-brand); color: #fff; padding: 10px 20px; font-size: 13.5px; }
        #kk-admin .kk-btn-submit:hover { background: #234BDB; }
        #kk-admin form.kk-inline { display: inline-block; }

        /* ---------- TABLE ---------- */
        #kk-admin table.kk-bundle-table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
        #kk-admin table.kk-bundle-table th {
            text-align: left; padding: 13px 14px; font-size: 11.5px; text-transform: uppercase;
            font-weight: 700; letter-spacing: .04em; color: var(--kk-ink-soft); background: var(--kk-bg);
            border-bottom: 1px solid var(--kk-line);
        }
        #kk-admin table.kk-bundle-table td { padding: 13px 14px; border-bottom: 1px solid var(--kk-line); vertical-align: middle; }
        #kk-admin table.kk-bundle-table tr:last-child td { border-bottom: none; }
        #kk-admin table.kk-bundle-table tr:hover td { background: #FAFBFF; }

        #kk-admin .kk-badge { display: inline-block; padding: 4px 11px; border-radius: 999px; font-size: 11.5px; font-weight: 700; }
        #kk-admin .kk-badge-active { background: var(--kk-good-soft); color: #0E6B4E; }
        #kk-admin .kk-badge-inactive { background: var(--kk-bg); color: var(--kk-ink-soft); }
        #kk-admin .kk-badge-pending { background: var(--kk-warn-soft); color: var(--kk-warn); }
        #kk-admin .kk-badge-rejected { background: var(--kk-danger-soft); color: var(--kk-danger); }

        #kk-admin .kk-empty-state { padding: 30px 14px; text-align: center; color: var(--kk-ink-soft); font-size: 13.5px; }

        /* ---------- MODAL ---------- */
        #kk-admin .kk-modal-overlay {
            display: none; position: fixed; inset: 0; background: rgba(15,18,28,0.5); z-index: 999;
            align-items: center; justify-content: center;
        }
        #kk-admin .kk-modal-overlay.kk-active { display: flex; }
        #kk-admin .kk-modal-box {
            background: var(--kk-surface); border-radius: 16px; width: 480px; max-width: 92vw;
            box-shadow: 0 20px 60px rgba(15,18,28,0.25); animation: kkModalIn .2s ease;
            max-height: 88vh; overflow-y: auto;
        }
        #kk-admin .kk-modal-box.kk-wide { width: 420px; }
        @keyframes kkModalIn { from { transform: scale(.94); opacity: 0; } to { transform: scale(1); opacity: 1; } }
        #kk-admin .kk-modal-box .kk-card-header { border-radius: 16px 16px 0 0; }
        #kk-admin .kk-modal-close { cursor: pointer; background: none; border: none; font-size: 18px; color: var(--kk-ink-soft); }
        #kk-admin .kk-modal-close:hover { color: var(--kk-danger); }
    </style>
</head>
<body>
<div id="kk-admin">

    @include('admin.partials.sidebar', ['active' => 'bundle'])

    <main class="kk-main">

        <div class="kk-topbar">
            <h1>📦 Manajemen Bundle</h1>
            <p>Kelola paket bundle dan proses pengajuan pembelian bundle dari customer.</p>
        </div>

        @if (session('success'))
            <div class="kk-alert kk-alert-success">✅ {{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="kk-alert kk-alert-error">❌ {{ session('error') }}</div>
        @endif

        {{-- ======================================================= --}}
        {{-- BAGIAN 1: MANAJEMEN PAKET                                 --}}
        {{-- ======================================================= --}}

        {{-- ============ FORM TAMBAH PAKET ============ --}}
        <div class="kk-card">
            <div class="kk-card-header">➕ Tambah Paket Baru</div>
            <form method="POST" action="{{ route('admin.bundlePurchases.packages.store') }}">
                @csrf
                <div class="kk-form-grid">
                    <div>
                        <label>Nama Paket</label>
                        <input type="text" name="nama_paket" required placeholder="Reguler / Medium / Super">
                    </div>
                    <div>
                        <label>Harga (Rp)</label>
                        <input type="number" name="harga" required min="0" placeholder="50000">
                    </div>
                    <div>
                        <label>Jumlah Trip</label>
                        <input type="number" name="jumlah_trip" required min="1" placeholder="4">
                    </div>
                    <div>
                        <label>Masa Berlaku (hari, kosongkan jika unlimited)</label>
                        <input type="number" name="masa_berlaku_hari" min="1" placeholder="30">
                    </div>
                    <div>
                        <label>Urutan Tampil</label>
                        <input type="number" name="urutan" placeholder="0">
                    </div>
                    <div class="kk-checkbox-row" style="margin-top: 22px;">
                        <input type="checkbox" name="is_active" value="1" checked id="new-active">
                        <label for="new-active">Aktif (tampil ke customer)</label>
                    </div>
                    <div class="kk-full">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" placeholder="Deskripsi singkat paket ini"></textarea>
                    </div>
                    <div class="kk-full">
                        <button type="submit" class="kk-btn-submit">Simpan Paket</button>
                    </div>
                </div>
            </form>
        </div>

        {{-- ============ LIST PAKET ============ --}}
        <div class="kk-card">
            <div class="kk-card-header">📋 Daftar Paket ({{ $packages->count() }})</div>

            @if ($packages->isEmpty())
                <div class="kk-empty-state">Belum ada paket bundle. Tambahkan lewat form di atas.</div>
            @else
                <table class="kk-bundle-table">
                    <thead>
                        <tr>
                            <th>Urutan</th>
                            <th>Nama Paket</th>
                            <th>Harga</th>
                            <th>Trip</th>
                            <th>± Rp/Trip</th>
                            <th>Masa Berlaku</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($packages as $pkg)
                            <tr>
                                <td>{{ $pkg->urutan }}</td>
                                <td>{{ $pkg->nama_paket }}</td>
                                <td>Rp {{ number_format($pkg->harga, 0, ',', '.') }}</td>
                                <td>{{ $pkg->jumlah_trip }}x</td>
                                <td>Rp {{ number_format($pkg->harga_per_trip, 0, ',', '.') }}</td>
                                <td>{{ $pkg->masa_berlaku_hari ? $pkg->masa_berlaku_hari . ' hari' : 'Unlimited' }}</td>
                                <td>
                                    <span class="kk-badge {{ $pkg->is_active ? 'kk-badge-active' : 'kk-badge-inactive' }}">
                                        {{ $pkg->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td>
                                    <button type="button" class="kk-btn-small kk-btn-edit" onclick="openEditModal({{ $pkg->id }})">Edit</button>

                                    <form class="kk-inline" method="POST" action="{{ route('admin.bundlePurchases.packages.toggleActive', $pkg->id) }}">
                                        @csrf
                                        <button type="submit" class="kk-btn-small kk-btn-toggle">
                                            {{ $pkg->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>

                                    <form class="kk-inline" method="POST" action="{{ route('admin.bundlePurchases.packages.destroy', $pkg->id) }}"
                                          onsubmit="return confirm('Hapus paket ini secara permanen? Hanya bisa jika belum pernah dibeli customer.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="kk-btn-small kk-btn-delete">Hapus</button>
                                    </form>
                                </td>
                            </tr>

                            {{-- Modal edit per baris --}}
                            <div class="kk-modal-overlay" id="modal-{{ $pkg->id }}">
                                <div class="kk-modal-box">
                                    <div class="kk-card-header">
                                        Edit Paket: {{ $pkg->nama_paket }}
                                        <button type="button" class="kk-modal-close" onclick="closeEditModal({{ $pkg->id }})">✕</button>
                                    </div>
                                    <form method="POST" action="{{ route('admin.bundlePurchases.packages.update', $pkg->id) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="kk-form-grid">
                                            <div class="kk-full">
                                                <label>Nama Paket</label>
                                                <input type="text" name="nama_paket" required value="{{ $pkg->nama_paket }}">
                                            </div>
                                            <div>
                                                <label>Harga (Rp)</label>
                                                <input type="number" name="harga" required min="0" value="{{ $pkg->harga }}">
                                            </div>
                                            <div>
                                                <label>Jumlah Trip</label>
                                                <input type="number" name="jumlah_trip" required min="1" value="{{ $pkg->jumlah_trip }}">
                                            </div>
                                            <div>
                                                <label>Masa Berlaku (hari)</label>
                                                <input type="number" name="masa_berlaku_hari" min="1" value="{{ $pkg->masa_berlaku_hari }}">
                                            </div>
                                            <div>
                                                <label>Urutan Tampil</label>
                                                <input type="number" name="urutan" value="{{ $pkg->urutan }}">
                                            </div>
                                            <div class="kk-checkbox-row kk-full" style="margin-top: 4px;">
                                                <input type="checkbox" name="is_active" value="1" id="edit-active-{{ $pkg->id }}" {{ $pkg->is_active ? 'checked' : '' }}>
                                                <label for="edit-active-{{ $pkg->id }}">Aktif (tampil ke customer)</label>
                                            </div>
                                            <div class="kk-full">
                                                <label>Deskripsi</label>
                                                <textarea name="deskripsi">{{ $pkg->deskripsi }}</textarea>
                                            </div>
                                            <div class="kk-full">
                                                <button type="submit" class="kk-btn-submit">Simpan Perubahan</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        {{-- ======================================================= --}}
        {{-- BAGIAN 2: APPROVAL BUNDLE PURCHASE                        --}}
        {{-- ======================================================= --}}

        {{-- ============ PENDING APPROVAL ============ --}}
        <div class="kk-card">
            <div class="kk-card-header">⏳ Menunggu Approval ({{ $pending->count() }})</div>

            @if ($pending->isEmpty())
                <div class="kk-empty-state">Tidak ada pengajuan bundle yang menunggu approval.</div>
            @else
                <table class="kk-bundle-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Customer</th>
                            <th>No. HP</th>
                            <th>Paket</th>
                            <th>Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pending as $p)
                            <tr>
                                <td>{{ $p->created_at->format('d M Y H:i') }}</td>
                                <td>{{ $p->customer->nama ?? '-' }}</td>
                                <td>{{ $p->customer->phone ?? '-' }}</td>
                                <td>{{ $p->nama_paket_snapshot }} ({{ $p->jumlah_trip_snapshot }}x)</td>
                                <td>Rp {{ number_format($p->harga_snapshot, 0, ',', '.') }}</td>
                                <td>
                                    <button type="button" class="kk-btn-small kk-btn-approve" onclick="openApproveModal({{ $p->id }})">Setujui</button>
                                    <button type="button" class="kk-btn-small kk-btn-reject" onclick="openRejectModal({{ $p->id }})">Tolak</button>
                                </td>
                            </tr>

                            {{-- Modal approve --}}
                            <div class="kk-modal-overlay" id="approve-modal-{{ $p->id }}">
                                <div class="kk-modal-box kk-wide">
                                    <div class="kk-card-header">
                                        Setujui Bundle: {{ $p->nama_paket_snapshot }}
                                        <button type="button" class="kk-modal-close" onclick="closeApproveModal({{ $p->id }})">✕</button>
                                    </div>
                                    <form method="POST" action="{{ route('admin.bundlePurchases.approve', $p->id) }}">
                                        @csrf
                                        <div class="kk-form-grid">
                                            <div class="kk-full">
                                                <label>URL Bukti Pembayaran (opsional)</label>
                                                <input type="text" name="bukti_pembayaran_url" placeholder="https://...">
                                            </div>
                                            <div class="kk-full">
                                                <button type="submit" class="kk-btn-submit">Konfirmasi Setujui</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            {{-- Modal reject --}}
                            <div class="kk-modal-overlay" id="reject-modal-{{ $p->id }}">
                                <div class="kk-modal-box kk-wide">
                                    <div class="kk-card-header">
                                        Tolak Bundle: {{ $p->nama_paket_snapshot }}
                                        <button type="button" class="kk-modal-close" onclick="closeRejectModal({{ $p->id }})">✕</button>
                                    </div>
                                    <form method="POST" action="{{ route('admin.bundlePurchases.reject', $p->id) }}">
                                        @csrf
                                        <div class="kk-form-grid">
                                            <div class="kk-full">
                                                <label>Alasan Penolakan (opsional)</label>
                                                <textarea name="alasan" placeholder="Contoh: bukti pembayaran tidak valid"></textarea>
                                            </div>
                                            <div class="kk-full">
                                                <button type="submit" class="kk-btn-delete">Konfirmasi Tolak</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        {{-- ============ BUNDLE AKTIF ============ --}}
        <div class="kk-card">
            <div class="kk-card-header">✅ Bundle Aktif ({{ $active->count() }})</div>

            @if ($active->isEmpty())
                <div class="kk-empty-state">Belum ada bundle yang sedang aktif.</div>
            @else
                <table class="kk-bundle-table">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>No. HP</th>
                            <th>Paket</th>
                            <th>Sisa Trip</th>
                            <th>Mulai</th>
                            <th>Berakhir</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($active as $a)
                            <tr>
                                <td>{{ $a->customer->nama ?? '-' }}</td>
                                <td>{{ $a->customer->phone ?? '-' }}</td>
                                <td>{{ $a->nama_paket_snapshot }}</td>
                                <td>{{ $a->kuota_tersisa }} / {{ $a->jumlah_trip_snapshot }}</td>
                                <td>{{ $a->tanggal_mulai ? $a->tanggal_mulai->format('d M Y') : '-' }}</td>
                                <td>{{ $a->tanggal_berakhir ? $a->tanggal_berakhir->format('d M Y') : 'Unlimited' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        {{-- ============ CEK RIWAYAT CUSTOMER ============ --}}
        <div class="kk-card">
            <div class="kk-card-header">🔍 Cek Riwayat Bundle Customer</div>

            <form method="GET" action="{{ route('admin.bundlePurchases.index') }}" class="kk-search-bar">
                <input type="text" name="phone" placeholder="Masukkan no. HP customer" value="{{ $searchPhone }}">
                <button type="submit" class="kk-btn-search">Cari</button>
            </form>

            @if ($searchPhone)
                @if (!$searchedCustomer)
                    <div class="kk-empty-state">Customer dengan no. HP "{{ $searchPhone }}" tidak ditemukan.</div>
                @elseif ($riwayat->isEmpty())
                    <div class="kk-empty-state">{{ $searchedCustomer->nama }} belum pernah mengajukan bundle.</div>
                @else
                    <table class="kk-bundle-table">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Paket</th>
                                <th>Harga</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($riwayat as $r)
                                <tr>
                                    <td>{{ $r->created_at->format('d M Y H:i') }}</td>
                                    <td>{{ $r->nama_paket_snapshot }} ({{ $r->jumlah_trip_snapshot }}x)</td>
                                    <td>Rp {{ number_format($r->harga_snapshot, 0, ',', '.') }}</td>
                                    <td>
                                        @if ($r->status === 'pending')
                                            <span class="kk-badge kk-badge-pending">Pending</span>
                                        @elseif ($r->status === 'disetujui')
                                            <span class="kk-badge kk-badge-active">Disetujui</span>
                                        @else
                                            <span class="kk-badge kk-badge-rejected">Ditolak</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            @endif
        </div>

    </main>
</div>

<script>
    function openEditModal(id) {
        document.getElementById('modal-' + id).classList.add('kk-active');
    }
    function closeEditModal(id) {
        document.getElementById('modal-' + id).classList.remove('kk-active');
    }
    function openApproveModal(id) {
        document.getElementById('approve-modal-' + id).classList.add('kk-active');
    }
    function closeApproveModal(id) {
        document.getElementById('approve-modal-' + id).classList.remove('kk-active');
    }
    function openRejectModal(id) {
        document.getElementById('reject-modal-' + id).classList.add('kk-active');
    }
    function closeRejectModal(id) {
        document.getElementById('reject-modal-' + id).classList.remove('kk-active');
    }
    // klik di luar modal box juga menutup
    document.querySelectorAll('.kk-modal-overlay').forEach(function (overlay) {
        overlay.addEventListener('click', function (e) {
            if (e.target === overlay) overlay.classList.remove('kk-active');
        });
    });
</script>
</body>
</html>