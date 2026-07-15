<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'NutriMenu')</title>
    <style>
        :root {
            --hijau: #1e7a4f;
            --hijau-dark: #155c3b;
            --hijau-light: #e8f4ee;
            --merah: #c0392b;
            --merah-light: #fdecea;
            --abu: #6b7a75;
            --abu-light: #f4f6f5;
            --border: #dfe7e3;
            --text: #223a30;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--abu-light);
            color: var(--text);
        }
        a { color: inherit; text-decoration: none; }
        .app-shell { display: flex; min-height: 100vh; }

        /* Sidebar */
        .sidebar {
            width: 250px;
            flex-shrink: 0;
            background: var(--hijau-dark);
            color: #fff;
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }
        .sidebar-brand {
            padding: 20px 18px;
            font-size: 20px;
            font-weight: 700;
            border-bottom: 1px solid rgba(255,255,255,.12);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .sidebar-brand small { display: block; font-weight: 400; font-size: 11px; opacity: .7; }
        .nav-group { padding: 10px 0; }
        .nav-label {
            padding: 10px 18px 4px;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .06em;
            opacity: .55;
        }
        .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 18px;
            font-size: 14.5px;
            color: rgba(255,255,255,.85);
            border-left: 3px solid transparent;
        }
        .nav-link:hover { background: rgba(255,255,255,.06); }
        .nav-link.active {
            background: rgba(255,255,255,.12);
            border-left-color: #7ee6ae;
            color: #fff;
            font-weight: 600;
        }
        .nav-sub { padding-left: 30px; }
        .nav-sub .nav-link { font-size: 13.5px; padding-top: 8px; padding-bottom: 8px; }

        /* Main */
        .main { flex: 1; min-width: 0; display: flex; flex-direction: column; }
        .topbar {
            background: #fff;
            border-bottom: 1px solid var(--border);
            padding: 14px 26px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .topbar h1 { font-size: 19px; margin: 0; color: var(--hijau-dark); }
        .topbar .user-box { display: flex; align-items: center; gap: 14px; font-size: 13.5px; color: var(--abu); }
        .btn-logout {
            border: 1px solid var(--border);
            background: #fff;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            color: var(--text);
        }
        .btn-logout:hover { background: var(--abu-light); }
        .content { padding: 24px 28px; flex: 1; }

        /* Common components */
        .card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .card-title { font-size: 16px; font-weight: 600; margin: 0 0 14px; color: var(--hijau-dark); }
        .grid-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 20px; }
        .stat-card {
            background: linear-gradient(135deg, var(--hijau), var(--hijau-dark));
            color: #fff;
            border-radius: 10px;
            padding: 18px 20px;
        }
        .stat-card .num { font-size: 28px; font-weight: 700; }
        .stat-card .label { font-size: 13px; opacity: .9; }

        table.tbl { width: 100%; border-collapse: collapse; font-size: 14px; }
        table.tbl th, table.tbl td { padding: 10px 12px; border-bottom: 1px solid var(--border); text-align: left; }
        table.tbl th { background: var(--hijau-light); color: var(--hijau-dark); font-weight: 600; font-size: 12.5px; text-transform: uppercase; letter-spacing: .03em; }
        table.tbl tbody tr:hover { background: #fafcfb; }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 6px;
            border: 1px solid transparent;
            background: var(--hijau);
            color: #fff;
            cursor: pointer;
            font-size: 14px;
            font-family: inherit;
        }
        .btn:hover { background: var(--hijau-dark); }
        .btn.btn-outline { background: #fff; border-color: var(--hijau); color: var(--hijau); }
        .btn.btn-outline:hover { background: var(--hijau-light); }
        .btn.btn-secondary { background: var(--abu); }
        .btn.btn-secondary:hover { background: #56655f; }
        .btn.btn-danger { background: var(--merah); }
        .btn.btn-danger:hover { background: #992d22; }
        .btn.btn-sm { padding: 5px 10px; font-size: 12.5px; }
        .btn:disabled { opacity: .5; cursor: not-allowed; }

        .badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .badge-green { background: var(--hijau-light); color: var(--hijau-dark); }
        .badge-red { background: var(--merah-light); color: var(--merah); }
        .badge-gray { background: #eee; color: #666; }

        .form-group { margin-bottom: 14px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px; color: var(--text); }
        .form-control {
            width: 100%;
            padding: 9px 11px;
            border: 1px solid var(--border);
            border-radius: 6px;
            font-size: 14px;
            font-family: inherit;
            background: #fff;
        }
        .form-control:focus { outline: none; border-color: var(--hijau); box-shadow: 0 0 0 3px var(--hijau-light); }
        .form-row { display: flex; gap: 14px; }
        .form-row > .form-group { flex: 1; }
        .form-hint { font-size: 12px; color: var(--abu); margin-top: 4px; }
        .form-error { font-size: 12.5px; color: var(--merah); margin-top: 4px; }

        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 18px; font-size: 14px; }
        .alert-success { background: var(--hijau-light); color: var(--hijau-dark); border: 1px solid #b9dfcc; }
        .alert-danger { background: var(--merah-light); color: var(--merah); border: 1px solid #f3c6c1; }

        .modal-overlay {
            display: none;
            position: fixed; inset: 0;
            background: rgba(10, 30, 20, .45);
            align-items: center; justify-content: center;
            z-index: 100;
        }
        .modal-overlay.show { display: flex; }
        .modal-box {
            background: #fff;
            border-radius: 12px;
            width: 100%;
            max-width: 560px;
            max-height: 88vh;
            overflow-y: auto;
            padding: 24px;
        }
        .modal-box h2 { margin: 0 0 16px; font-size: 18px; color: var(--hijau-dark); }
        .modal-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 18px; }

        .checkbox-row { display: flex; align-items: center; gap: 8px; }
        .empty-state { text-align: center; padding: 40px 20px; color: var(--abu); }

        .toolbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; gap: 12px; flex-wrap: wrap; }
    </style>
    @stack('styles')
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar">
            <div class="sidebar-brand">
                🥗 NutriMenu
            </div>
            <nav class="nav-group">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">📊 Dashboard</a>
                @if (auth()->user()->hasAccess('pasien'))
                    <a href="{{ route('pasien.index') }}" class="nav-link {{ request()->routeIs('pasien.*') ? 'active' : '' }}">🧑‍🤝‍🧑 Pasien</a>
                @endif
                @if (auth()->user()->hasAccess('perencanaan'))
                    <a href="{{ route('perencanaan.create') }}" class="nav-link {{ request()->routeIs('perencanaan.create') || request()->routeIs('perencanaan.store') ? 'active' : '' }}">📝 Perencanaan Menu</a>
                    <a href="{{ route('riwayat.index') }}" class="nav-link {{ request()->routeIs('riwayat.*') || request()->routeIs('perencanaan.show') ? 'active' : '' }}">🕘 Riwayat</a>
                @endif
                @if (auth()->user()->hasAccess('food-recall'))
                    <a href="{{ route('food-recall.index') }}" class="nav-link {{ request()->routeIs('food-recall.*') ? 'active' : '' }}">🍽️ Food Recall 24 Jam</a>
                @endif
            </nav>
            @if (auth()->user()->hasAccess('master-data'))
                <div class="nav-group">
                    <div class="nav-label">Master Data</div>
                    <div class="nav-sub">
                        <a href="{{ route('master.index', 'golongan') }}" class="nav-link {{ request()->routeIs('master.*') && request()->route('slug') == 'golongan' ? 'active' : '' }}">Golongan Penukar</a>
                        <a href="{{ route('master.index', 'bahan') }}" class="nav-link {{ request()->routeIs('master.*') && request()->route('slug') == 'bahan' ? 'active' : '' }}">Bahan Makanan</a>
                        <a href="{{ route('master.index', 'waktu-makan') }}" class="nav-link {{ request()->routeIs('master.*') && request()->route('slug') == 'waktu-makan' ? 'active' : '' }}">Waktu Makan</a>
                        <a href="{{ route('master.index', 'standar-kalori') }}" class="nav-link {{ request()->routeIs('master.*') && request()->route('slug') == 'standar-kalori' ? 'active' : '' }}">Standar Kalori</a>
                        <a href="{{ route('master.index', 'edukasi') }}" class="nav-link {{ request()->routeIs('master.*') && request()->route('slug') == 'edukasi' ? 'active' : '' }}">Edukasi</a>
                        <a href="{{ route('master.index', 'ide-masakan') }}" class="nav-link {{ request()->routeIs('master.*') && request()->route('slug') == 'ide-masakan' ? 'active' : '' }}">Ide Masakan</a>
                        <a href="{{ route('template-porsi.index') }}" class="nav-link {{ request()->routeIs('template-porsi.*') ? 'active' : '' }}">Template Porsi</a>
                    </div>
                </div>
            @endif
            @if (auth()->user()->hasAccess('pengaturan') || auth()->user()->isAdmin())
                <div class="nav-group">
                    @if (auth()->user()->hasAccess('pengaturan'))
                        <a href="{{ route('pengaturan.index') }}" class="nav-link {{ request()->routeIs('pengaturan.*') ? 'active' : '' }}">⚙️ Pengaturan</a>
                    @endif
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('pengguna.index') }}" class="nav-link {{ request()->routeIs('pengguna.*') ? 'active' : '' }}">👤 Kelola User</a>
                        <a href="{{ route('role.index') }}" class="nav-link {{ request()->routeIs('role.*') ? 'active' : '' }}">🔑 Kelola Role</a>
                    @endif
                </div>
            @endif
        </aside>

        <div class="main">
            <div class="topbar">
                <h1>@yield('title', 'NutriMenu')</h1>
                <div class="user-box">
                    <span>{{ auth()->user()->name ?? auth()->user()->email }}</span>
                    <a href="{{ route('akun.edit') }}" style="font-size:13.5px;color:var(--hijau-dark);">Akun Saya</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn-logout" type="submit">Keluar</button>
                    </form>
                </div>
            </div>
            <div class="content">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <div>Terdapat kesalahan input:</div>
                        <ul style="margin: 6px 0 0 18px; padding: 0;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <div class="modal-overlay" id="sessionSwitchModal">
        <div class="modal-box">
            <h2>Permintaan Login dari Perangkat Lain</h2>
            <p style="font-size:14px;color:var(--text);">Seseorang mencoba login ke akun ini dari perangkat/browser lain. Izinkan mereka masuk? Sesi Anda di sini akan otomatis keluar kalau diizinkan.</p>
            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" onclick="respondSessionSwitch(false)">Tidak, Tetap di Sini</button>
                <button type="button" class="btn" onclick="respondSessionSwitch(true)">Ya, Izinkan Pindah</button>
            </div>
        </div>
    </div>

    <script>
        window.CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    </script>
    @stack('scripts')

    <script>
        (function () {
            // Dibuat lewat route()/url() di server (bukan di-hardcode "/...") supaya tetap
            // benar walau aplikasi diakses dari subfolder (mis. /nutrimenu/public) atau tunnel.
            const CHECK_URL = @json(route('session-switch.check'));
            const RESPOND_BASE_URL = @json(url('/session-switch'));
            const LOGIN_URL = @json(route('login'));

            let shownRequestId = null;
            let currentRequestId = null;
            let pollHandle = null;

            function showModal(requestId) {
                if (shownRequestId === requestId) return;
                shownRequestId = requestId;
                currentRequestId = requestId;
                document.getElementById('sessionSwitchModal').classList.add('show');
            }

            function hideModal() {
                document.getElementById('sessionSwitchModal').classList.remove('show');
            }

            window.respondSessionSwitch = function (approve) {
                hideModal();
                fetch(`${RESPOND_BASE_URL}/${currentRequestId}/respond`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': window.CSRF_TOKEN,
                    },
                    body: JSON.stringify({ approve }),
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'approved') {
                        alert('Sesi Anda dipindahkan ke perangkat lain.');
                        window.location = LOGIN_URL;
                    }
                })
                .catch(() => {});
            };

            function poll() {
                fetch(CHECK_URL, { headers: { 'Accept': 'application/json' } })
                    .then(res => {
                        if (!res.ok) {
                            // 401 (sesi habis/driver sesi baru diganti) atau 404 (url salah,
                            // mis. base path berubah) — hentikan polling, jangan diam saja.
                            clearInterval(pollHandle);
                            return null;
                        }
                        return res.json();
                    })
                    .then(data => {
                        if (!data) return;
                        if (data.action === 'confirm') {
                            showModal(data.request_id);
                        } else if (data.action === 'logged_out') {
                            alert('Sesi Anda dipindahkan ke perangkat lain.');
                            window.location = LOGIN_URL;
                        }
                    })
                    .catch(() => {});
            }

            pollHandle = setInterval(poll, 5000);
        })();
    </script>
</body>
</html>
