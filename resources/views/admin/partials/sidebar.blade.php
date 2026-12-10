{{--
    Partial: Sidebar Admin KlinKlin
    ---------------------------------
    Cara pakai di halaman lain:

        <div id="kk-admin">
            @include('admin.partials.sidebar')
            <main class="kk-main">
                ... isi halaman ...
            </main>
        </div>

    Menu aktif dideteksi OTOMATIS berdasarkan route/URL yang sedang dibuka
    (lihat helper $kkNavActive di bawah). Kalau nama route di project kamu
    berbeda dari yang dipakai di sini, tinggal sesuaikan di bagian
    $kkNavActive(...) pada masing-masing <li> atau lewat variabel
    'admin.dashboard' pastikan route itu memang ada.

    Kalau butuh override manual (misal karena satu controller melayani
    beberapa "menu"), bisa passing variabel $active saat include, mis:
        @include('admin.partials.sidebar', ['active' => 'orders'])
--}}

<style>
    /*
     * Variabel & layout dasar (#kk-admin) sengaja diletakkan di sini supaya
     * partial ini "self-contained": halaman manapun yang meng-include
     * partial ini otomatis dapat variabel warna + kerangka layout sidebar +
     * main tanpa perlu mendefinisikan ulang di setiap halaman.
     */
    #kk-admin, #kk-admin * { box-sizing: border-box; }

    #kk-admin {
        --kk-bg: #F5F6FA;
        --kk-surface: #FFFFFF;
        --kk-ink: #14171F;
        --kk-ink-soft: #6B7080;
        --kk-line: #E7E9F0;
        --kk-brand: #2F5DFF;
        --kk-brand-ink: #1B2A6B;
        --kk-brand-soft: #EAF0FF;
        --kk-good: #17A673;
        --kk-good-soft: #E7F9F1;
        --kk-warn: #E5A400;
        --kk-radius: 14px;

        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        background: var(--kk-bg);
        color: var(--kk-ink);
        min-height: 100vh;
        display: flex;
        align-items: stretch;
    }

    #kk-admin .kk-mono { font-family: 'JetBrains Mono', monospace; }

    /* ---------- SIDEBAR ---------- */
    #kk-admin .kk-sidebar {
        width: 250px;
        flex-shrink: 0;
        background: var(--kk-surface);
        border-right: 1px solid var(--kk-line);
        padding: 24px 16px;
        position: sticky;
        top: 0;
        height: 100vh;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        transition: width .15s ease, padding .15s ease;
    }

    #kk-admin .kk-brand {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 4px 10px 24px;
    }

    #kk-admin .kk-brand-mark {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        background: linear-gradient(135deg, var(--kk-brand), #6E8CFF);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 15px;
        flex-shrink: 0;
    }

    #kk-admin .kk-brand-text { line-height: 1.2; white-space: nowrap; overflow: hidden; }
    #kk-admin .kk-brand-text strong { display: block; font-size: 15px; font-weight: 800; }
    #kk-admin .kk-brand-text span { font-size: 11.5px; color: var(--kk-ink-soft); }

    #kk-admin .kk-nav-label {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
        color: var(--kk-ink-soft);
        padding: 10px 10px 6px;
        white-space: nowrap;
    }

    #kk-admin .kk-nav { list-style: none; margin: 0 0 8px; padding: 0; display: flex; flex-direction: column; gap: 2px; }

    #kk-admin .kk-nav a {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        border-radius: 10px;
        text-decoration: none;
        color: var(--kk-ink);
        font-size: 14px;
        font-weight: 600;
        white-space: nowrap;
        transition: background .15s ease, color .15s ease;
    }

    #kk-admin .kk-nav a:hover { background: var(--kk-brand-soft); color: var(--kk-brand-ink); }
    #kk-admin .kk-nav a.is-active { background: var(--kk-brand); color: #fff; }
    #kk-admin .kk-nav a .kk-ico { width: 18px; text-align: center; font-size: 15px; flex-shrink: 0; }
    #kk-admin .kk-nav a .kk-label { overflow: hidden; text-overflow: ellipsis; }

    #kk-admin .kk-sidebar-foot { margin-top: auto; padding-top: 16px; border-top: 1px solid var(--kk-line); }

    #kk-admin .kk-logout-btn {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: #FCEEEE;
        color: #C4342B;
        border: none;
        padding: 10px 12px;
        border-radius: 10px;
        cursor: pointer;
        font-weight: 700;
        font-size: 13.5px;
        font-family: inherit;
        white-space: nowrap;
        overflow: hidden;
        transition: background-color .15s ease;
    }
    #kk-admin .kk-logout-btn:hover { background: #F8DCDA; }

    /* ---------- MAIN (kerangka dasar; style konten halaman diatur di masing-masing view) ---------- */
    #kk-admin .kk-main { flex: 1; min-width: 0; padding: 28px 32px 48px; }

    /* ---------- RESPONSIVE ----------
       Sidebar TETAP di kiri di mobile — bukan pindah ke atas. Yang berubah
       hanya lebarnya: menyempit jadi ikon saja supaya konten utama tetap
       lega di layar kecil. */
    @media (max-width: 980px) {
        #kk-admin .kk-sidebar { width: 76px; padding: 18px 10px; }
        #kk-admin .kk-brand { justify-content: center; padding: 4px 0 20px; }
        #kk-admin .kk-brand-text,
        #kk-admin .kk-nav-label,
        #kk-admin .kk-nav a .kk-label,
        #kk-admin .kk-logout-btn .kk-label { display: none; }
        #kk-admin .kk-nav a { justify-content: center; padding: 12px 0; }
        #kk-admin .kk-logout-btn { padding: 12px 0; }
        #kk-admin .kk-main { padding: 20px 16px 40px; }
    }

    @media (max-width: 560px) {
        #kk-admin .kk-sidebar { width: 60px; padding: 16px 6px; }
        #kk-admin .kk-nav a .kk-ico { font-size: 16px; }
    }
</style>

@php
    /**
     * Helper deteksi menu aktif.
     * - $routeNames: nama route (dicek dengan request()->routeIs()), dipakai
     *   kalau menu itu link-nya pakai route().
     * - $paths: pola path (dicek dengan request()->is()), dipakai untuk
     *   menu yang link-nya masih pakai URL statis, mis. 'admin/orders*'.
     */
    $kkNavActive = function (array $routeNames = [], array $paths = []) {
        foreach ($routeNames as $name) {
            if (\Illuminate\Support\Facades\Route::has($name) && request()->routeIs($name)) {
                return 'is-active';
            }
        }
        foreach ($paths as $path) {
            if (request()->is($path)) {
                return 'is-active';
            }
        }
        return '';
    };

    // Override manual opsional: @include('admin.partials.sidebar', ['active' => 'orders'])
    $kkForceActive = $active ?? null;
    $kkClass = fn (string $key, array $routeNames = [], array $paths = []) =>
        $kkForceActive ? ($kkForceActive === $key ? 'is-active' : '') : $kkNavActive($routeNames, $paths);
@endphp

<aside class="kk-sidebar">
    <div class="kk-brand">
        <div class="kk-brand-mark">KK</div>
        <div class="kk-brand-text">
            <strong>KlinKlin</strong>
            <span>Admin Panel</span>
        </div>
    </div>

    <div class="kk-nav-label">Menu</div>
    <ul class="kk-nav">
        <li>
            <a href="{{ \Illuminate\Support\Facades\Route::has('admin.dashboard') ? route('admin.dashboard') : url('/admin/dashboard') }}"
               class="{{ $kkClass('dashboard', ['admin.dashboard'], ['admin', 'admin/dashboard']) }}">
                <span class="kk-ico">&#9632;</span><span class="kk-label">Dashboard</span>
            </a>
        </li>
        <li>
            <a href="{{ url('/admin/orders') }}" class="{{ $kkClass('orders', [], ['admin/orders*']) }}">
                <span class="kk-ico">&#9776;</span><span class="kk-label">Semua Pesanan</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.promosi.index') }}" class="{{ $kkClass('promosi', ['admin.promosi.index'], ['admin/promosi*']) }}">
                <span class="kk-ico">&#9733;</span><span class="kk-label">Manajemen Promo</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.drivers.index') }}" class="{{ $kkClass('drivers', ['admin.drivers.index'], ['admin/drivers*']) }}">
                <span class="kk-ico">&#128663;</span><span class="kk-label">Manajemen Driver</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.mitra.index') }}" class="{{ $kkClass('mitra', ['admin.mitra.index'], ['admin/mitra*']) }}">
                <span class="kk-ico">&#127974;</span><span class="kk-label">Manajemen Mitra Laundry</span>
            </a>
        </li>
        <li>
            <a href="{{ url('/admin/bundle-purchases') }}" class="{{ $kkClass('bundle', [], ['admin/bundle-purchases*']) }}">
                <span class="kk-ico">&#128230;</span><span class="kk-label">Manajemen Bundle</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.verifikasi-profile') }}" class="{{ $kkClass('verifikasi', ['admin.verifikasi-profile'], ['admin/verifikasi-profile*']) }}">
                <span class="kk-ico">&#10003;</span><span class="kk-label">Verifikasi Profile</span>
            </a>
        </li>
    </ul>

    <div class="kk-sidebar-foot">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="kk-logout-btn">
                <span class="kk-ico">&#8630;</span><span class="kk-label">Logout</span>
            </button>
        </form>
    </div>
</aside>