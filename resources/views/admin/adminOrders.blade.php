<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Orders List</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('asset/css/buat_pesanan.css') }}">
    <link rel="stylesheet" href="{{ asset('asset/css/style.css') }}">

    <style>
        /*
         * Variabel warna dasar (--kk-bg, --kk-brand, dst) dan kerangka
         * layout #kk-admin / .kk-sidebar / .kk-main sudah didefinisikan
         * di partial admin.partials.sidebar. Di sini cuma variabel TAMBAHAN
         * khusus halaman ini (--kk-danger) + style konten halaman.
         */
        #kk-admin {
            --kk-danger: #C4342B;
            --kk-danger-soft: #FCEEEE;
        }

        #kk-admin .kk-topbar { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px; gap: 16px; flex-wrap: wrap; }
        #kk-admin .kk-topbar h1 { font-size: 22px; font-weight: 800; margin: 0 0 4px; }
        #kk-admin .kk-topbar p { margin: 0; color: var(--kk-ink-soft); font-size: 13.5px; }

        #kk-admin .kk-topbar-actions { display: flex; gap: 10px; flex-wrap: wrap; }
        #kk-admin .kk-btn {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 9px 16px; border-radius: 10px; font-size: 13.5px; font-weight: 700;
            text-decoration: none; border: 1px solid var(--kk-line); background: var(--kk-surface);
            color: var(--kk-ink); cursor: pointer; font-family: inherit; transition: all .15s ease;
        }
        #kk-admin .kk-btn:hover { border-color: var(--kk-brand); color: var(--kk-brand-ink); }
        #kk-admin .kk-btn-primary { background: var(--kk-brand); border-color: var(--kk-brand); color: #fff; }
        #kk-admin .kk-btn-primary:hover { background: #234BDB; color: #fff; }
        #kk-admin .kk-btn-danger { background: var(--kk-danger-soft); border-color: #F4C2BE; color: var(--kk-danger); }
        #kk-admin .kk-btn-danger:hover { background: #F8DCDA; border-color: var(--kk-danger); }
        #kk-admin .kk-btn-sm { padding: 7px 12px; font-size: 12.5px; }

        #kk-admin .kk-alert { padding: 12px 16px; border-radius: 10px; margin-bottom: 18px; font-size: 13.5px; }
        #kk-admin .kk-alert-success { background: #E7F9F1; border: 1px solid #B9EBD7; color: #0E6B4E; }
        #kk-admin .kk-alert-error { background: #FDECEA; border: 1px solid #F4C2BE; color: #B71C1C; }

        /* ---------- FILTER BAR ---------- */
        #kk-admin .kk-filter-card {
            background: var(--kk-surface); border: 1px solid var(--kk-line); border-radius: var(--kk-radius);
            padding: 14px 16px; margin-bottom: 20px;
        }
        #kk-admin .kk-filter-form { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
        #kk-admin .kk-filter-form input[type="text"],
        #kk-admin .kk-filter-form select {
            font-family: inherit; font-size: 13.5px; padding: 9px 11px; border-radius: 9px;
            border: 1px solid var(--kk-line); background: var(--kk-bg); color: var(--kk-ink);
        }
        #kk-admin .kk-filter-form input[type="text"] { flex: 1; min-width: 180px; }
        #kk-admin .kk-filter-form input:focus, #kk-admin .kk-filter-form select:focus {
            outline: none; border-color: var(--kk-brand); background: #fff; box-shadow: 0 0 0 3px var(--kk-brand-soft);
        }

        /* ---------- TABLE ---------- */
        #kk-admin .kk-table-wrap {
            background: var(--kk-surface); border: 1px solid var(--kk-line); border-radius: var(--kk-radius);
            overflow: hidden;
        }
        #kk-admin .kk-table-scroll { overflow-x: auto; }
        #kk-admin table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
        #kk-admin thead { background: var(--kk-bg); }
        #kk-admin thead th {
            padding: 13px 14px; text-align: left; font-size: 11.5px; font-weight: 700;
            letter-spacing: .04em; text-transform: uppercase; color: var(--kk-ink-soft);
            border-bottom: 1px solid var(--kk-line);
        }
        #kk-admin tbody td { padding: 13px 14px; border-bottom: 1px solid var(--kk-line); vertical-align: middle; }
        #kk-admin tbody tr:last-child td { border-bottom: none; }
        #kk-admin tbody tr:hover { background: #FAFBFF; }
        #kk-admin .kk-cell-id { color: var(--kk-ink-soft); }
        #kk-admin .kk-cell-token { font-weight: 700; }
        #kk-admin .kk-cell-fee { font-weight: 700; }
        #kk-admin .kk-cell-empty { text-align: center; padding: 40px 14px; color: var(--kk-ink-soft); }
        #kk-admin .kk-cell-actions { display: flex; gap: 6px; }

        /* ---------- STATUS TAG ---------- */
        #kk-admin .kk-status-tag {
            display: inline-block; padding: 5px 12px; border-radius: 999px;
            font-size: 11.5px; font-weight: 700; letter-spacing: .02em; text-transform: uppercase; color: #fff;
        }
        #kk-admin .kk-status-unconfirmed { background-color: #6B7280; }
        #kk-admin .kk-status-diproses    { background-color: #374151; }
        #kk-admin .kk-status-dijemput    { background-color: #3B82F6; }
        #kk-admin .kk-status-dicuci      { background-color: #8B5CF6; }
        #kk-admin .kk-status-diantar     { background-color: #FACC15; color: #053659; }
        #kk-admin .kk-status-selesai     { background-color: #16A34A; }

        #kk-admin .kk-repeat-card {
            background: var(--kk-surface); border: 1px solid var(--kk-line); border-radius: var(--kk-radius);
            margin-bottom: 20px; overflow: hidden;
        }
        #kk-admin .kk-repeat-toggle {
            width: 100%; display: flex; align-items: center; justify-content: space-between;
            padding: 14px 16px; background: none; border: none; cursor: pointer;
            font-family: inherit; text-align: left;
        }
        #kk-admin .kk-repeat-toggle:hover { background: #FAFBFF; }
        #kk-admin .kk-repeat-info { display: flex; align-items: center; gap: 12px; }
        #kk-admin .kk-repeat-icon { font-size: 20px; }
        #kk-admin .kk-repeat-count { font-size: 14.5px; font-weight: 800; color: var(--kk-ink); }
        #kk-admin .kk-repeat-sub { font-size: 12.5px; color: var(--kk-ink-soft); margin-top: 2px; }
        #kk-admin .kk-repeat-chevron { font-size: 14px; color: var(--kk-ink-soft); transition: transform .15s ease; }
        #kk-admin .kk-repeat-detail { border-top: 1px solid var(--kk-line); }
        #kk-admin .kk-repeat-detail table { font-size: 13px; }

        #kk-admin .kk-pagination { display: flex; justify-content: center; margin-top: 20px; }
        #kk-admin .kk-pagination nav { display: flex; justify-content: center; }
        #kk-admin .kk-pagination ul { display: flex; list-style: none; margin: 0; padding: 0; gap: 4px; align-items: center; }
        #kk-admin .kk-pagination li { display: flex; }
        #kk-admin .kk-pagination li > a,
        #kk-admin .kk-pagination li > span {
            display: inline-flex; align-items: center; justify-content: center;
            min-width: 34px; height: 34px; padding: 0 10px; border-radius: 8px;
            font-size: 13px; font-weight: 600; text-decoration: none; color: var(--kk-ink);
            border: 1px solid var(--kk-line); background: var(--kk-surface); transition: all .15s ease;
        }
        #kk-admin .kk-pagination li > a:hover { border-color: var(--kk-brand); color: var(--kk-brand-ink); background: var(--kk-brand-soft); }
        #kk-admin .kk-pagination li.active > span,
        #kk-admin .kk-pagination li > span[aria-current="page"] { background: var(--kk-brand); border-color: var(--kk-brand); color: #fff; }
        #kk-admin .kk-pagination li.disabled > span { color: var(--kk-ink-soft); background: var(--kk-bg); cursor: not-allowed; border-color: var(--kk-line); }

        @media (max-width: 980px) {
            #kk-admin .kk-topbar-actions { width: 100%; }
        }
    </style>
</head>

<body>
<div id="kk-admin">

    @include('admin.partials.sidebar', ['active' => 'orders'])

    <!-- MAIN CONTENT -->
    <main class="kk-main">

        <div class="kk-topbar">
            <div>
                <h1>Daftar Pesanan</h1>
                <p>Cari, filter, dan kelola semua pesanan yang masuk.</p>
            </div>
            <div class="kk-topbar-actions">
                <a href="{{ route('admin.orders.export', request()->query()) }}" class="kk-btn">⬇ Export CSV</a>
                <a href="{{ route('admin.dashboard') }}" class="kk-btn kk-btn-primary">← Dashboard</a>
            </div>
        </div>

        @if(session('success'))
            <div class="kk-alert kk-alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="kk-alert kk-alert-error">{{ session('error') }}</div>
        @endif

        <!-- SEARCH + SORT + FILTER -->
        <div class="kk-filter-card">
            <form method="GET" action="{{ route('admin.orders') }}" class="kk-filter-form">

                <input
                    type="text"
                    name="search"
                    placeholder="Cari token..."
                    value="{{ request('search') }}"
                >

                <select name="per_page">
                    <option value="10" {{ $perPage == '10' ? 'selected' : '' }}>10</option>
                    <option value="20" {{ $perPage == '20' ? 'selected' : '' }}>20</option>
                    <option value="50" {{ $perPage == '50' ? 'selected' : '' }}>50</option>
                    <option value="100" {{ $perPage == '100' ? 'selected' : '' }}>100</option>
                    <option value="all" {{ $perPage == 'all' ? 'selected' : '' }}>Semua</option>
                </select>

                <select name="sort">
                    <option value="created_at" {{ request('sort') == 'created_at' ? 'selected' : '' }}>Waktu</option>
                    <option value="fee" {{ request('sort') == 'fee' ? 'selected' : '' }}>Fee</option>
                </select>

                <select name="direction">
                    <option value="desc" {{ request('direction') == 'desc' ? 'selected' : '' }}>Terbesar / Terbaru</option>
                    <option value="asc" {{ request('direction') == 'asc' ? 'selected' : '' }}>Terkecil / Terlama</option>
                </select>

                <select name="status">
                    <option value="">Semua Status</option>
                    <option value="Unconfirmed" {{ request('status') == 'Unconfirmed' ? 'selected' : '' }}>Unconfirmed</option>
                    <option value="Diproses" {{ request('status') == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="Dijemput" {{ request('status') == 'Dijemput' ? 'selected' : '' }}>Dijemput</option>
                    <option value="Dicuci" {{ request('status') == 'Dicuci' ? 'selected' : '' }}>Dicuci</option>
                    <option value="Diantar" {{ request('status') == 'Diantar' ? 'selected' : '' }}>Diantar</option>
                    <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                </select>

                <button type="submit" class="kk-btn kk-btn-primary">Terapkan</button>
            </form>
        </div>

        @php
            $totalRepeatCustomers = $repeatCustomers->count();
            $totalRepeatOrders = $repeatCustomers->sum('total_order');
        @endphp

        <div class="kk-repeat-card">
            <button type="button" class="kk-repeat-toggle" onclick="kkToggleRepeat()">
                <div class="kk-repeat-info">
                    <span class="kk-repeat-icon">🔁</span>
                    <div>
                        <div class="kk-repeat-count">{{ $totalRepeatCustomers }} Pelanggan Repeat Order</div>
                        <div class="kk-repeat-sub">Total {{ $totalRepeatOrders }} pesanan dari pelanggan yang order lebih dari 1x</div>
                    </div>
                </div>
                <span class="kk-repeat-chevron" id="kkRepeatChevron">▾</span>
            </button>

            @if($totalRepeatCustomers > 0)
            <div class="kk-repeat-detail" id="kkRepeatDetail" style="display: none;">
                <div class="kk-table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Jumlah Order</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($repeatCustomers as $rc)
                            <tr>
                                <td>{{ $rc->nama }}</td>
                                <td class="kk-mono">{{ $rc->total_order }}x</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        </div>

        <script>
            function kkToggleRepeat() {
                const detail = document.getElementById('kkRepeatDetail');
                const chevron = document.getElementById('kkRepeatChevron');
                if (!detail) return;
                const isHidden = detail.style.display === 'none';
                detail.style.display = isHidden ? 'block' : 'none';
                chevron.style.transform = isHidden ? 'rotate(180deg)' : 'rotate(0deg)';
            }
        </script>

        <!-- TABLE -->
        <div class="kk-table-wrap">
            <div class="kk-table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Token</th>
                            <th>Nama</th>
                            <th>Status</th>
                            <th>Fee</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($orders as $order)

                        @php
                            $statusClass = match($order->status) {
                                'Unconfirmed' => 'kk-status-unconfirmed',
                                'Diproses' => 'kk-status-diproses',
                                'Dijemput' => 'kk-status-dijemput',
                                'Dicuci'   => 'kk-status-dicuci',
                                'Diantar'  => 'kk-status-diantar',
                                'Selesai'  => 'kk-status-selesai',
                                default => ''
                            };
                        @endphp

                        <tr>
                            <td class="kk-cell-id">{{ $order->id }}</td>
                            <td class="kk-cell-token kk-mono">{{ $order->token }}</td>
                            <td>{{ $order->nama }}</td>

                            <td>
                                <span class="kk-status-tag {{ $statusClass }}">
                                    {{ $order->status }}
                                </span>
                            </td>

                            <td class="kk-cell-fee kk-mono">Rp {{ number_format($order->fee) }}</td>

                            <td>
                                <div class="kk-cell-actions">
                                    <a href="{{ route('admin.orders.detail', $order->id) }}" class="kk-btn kk-btn-sm">
                                        Detail
                                    </a>

                                    <form action="{{ route('admin.orders.destroy', $order->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin hapus pesanan {{ $order->token }}? Data tidak bisa dikembalikan.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="kk-btn kk-btn-sm kk-btn-danger">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        @empty
                        <tr>
                            <td colspan="6" class="kk-cell-empty">
                                Tidak ada pesanan
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>
        @if($perPage !== 'all' && $orders->hasPages())
        <div class="kk-pagination">
            <ul>
                {{-- Previous --}}
                @if ($orders->onFirstPage())
                    <li class="disabled"><span>&laquo;</span></li>
                @else
                    <li><a href="{{ $orders->appends(request()->query())->previousPageUrl() }}">&laquo;</a></li>
                @endif

                @php
                    $currentPage = $orders->currentPage();
                    $lastPage = $orders->lastPage();
                    $windowSize = 5;

                    $start = max(1, $currentPage - floor($windowSize / 2));
                    $end = min($lastPage, $start + $windowSize - 1);

                    if ($end - $start + 1 < $windowSize) {
                        $start = max(1, $end - $windowSize + 1);
                    }
                @endphp

                @if ($start > 1)
                    <li><a href="{{ $orders->appends(request()->query())->url(1) }}">1</a></li>
                    @if ($start > 2)
                        <li class="disabled"><span>&hellip;</span></li>
                    @endif
                @endif

                @for ($page = $start; $page <= $end; $page++)
                    @if ($page == $currentPage)
                        <li class="active"><span aria-current="page">{{ $page }}</span></li>
                    @else
                        <li><a href="{{ $orders->appends(request()->query())->url($page) }}">{{ $page }}</a></li>
                    @endif
                @endfor

                @if ($end < $lastPage)
                    @if ($end < $lastPage - 1)
                        <li class="disabled"><span>&hellip;</span></li>
                    @endif
                    <li><a href="{{ $orders->appends(request()->query())->url($lastPage) }}">{{ $lastPage }}</a></li>
                @endif

                @if ($orders->hasMorePages())
                    <li><a href="{{ $orders->appends(request()->query())->nextPageUrl() }}">&raquo;</a></li>
                @else
                    <li class="disabled"><span>&raquo;</span></li>
                @endif
            </ul>
        </div>
        @endif
    </main>
</div>

</body>
</html>