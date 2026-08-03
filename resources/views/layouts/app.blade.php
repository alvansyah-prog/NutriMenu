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
            transition: width .15s ease;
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
        .sidebar-toggle {
            margin-left: auto;
            width: 26px;
            height: 26px;
            flex-shrink: 0;
            border: none;
            border-radius: 6px;
            background: rgba(255,255,255,.12);
            color: #fff;
            cursor: pointer;
            font-size: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .sidebar-toggle:hover { background: rgba(255,255,255,.22); }
        .nav-group { padding: 10px 0; }
        .nav-label {
            padding: 10px 18px 4px;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .06em;
            opacity: .55;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            user-select: none;
        }
        .nav-label:hover { opacity: .85; }
        .nav-label .nav-caret { font-size: 9px; transition: transform .15s ease; }
        .sidebar:not(.collapsed) .nav-group.closed .nav-sub { display: none; }
        .sidebar:not(.collapsed) .nav-group.closed .nav-label .nav-caret { transform: rotate(-90deg); }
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

        .sidebar.collapsed { width: 68px; }
        .sidebar.collapsed .brand-text,
        .sidebar.collapsed .nav-text,
        .sidebar.collapsed .nav-label { display: none; }
        .sidebar.collapsed .sidebar-brand { padding: 20px 8px; }
        .sidebar.collapsed .sidebar-toggle { margin-left: 0; }
        .sidebar.collapsed .nav-link { justify-content: center; padding: 10px 4px; gap: 0; }
        .sidebar.collapsed .nav-sub { padding-left: 0; }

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

        .table-search { max-width: 320px; margin-bottom: 14px; }

        .searchable-select-wrap { position: relative; }
        .searchable-select-list { scrollbar-width: thin; }
        .searchable-select-item:hover, .searchable-select-item.active { background: var(--hijau-light); }
    </style>
    @stack('styles')
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar" id="appSidebar">
            <script>
                if (localStorage.getItem('nutrimenu_sidebar_collapsed') === '1') {
                    document.getElementById('appSidebar').classList.add('collapsed');
                }
            </script>
            <div class="sidebar-brand">
                🥗 <span class="brand-text">NutriMenu</span>
                <button type="button" class="sidebar-toggle" onclick="toggleSidebar()" title="Perkecil/perbesar sidebar">☰</button>
            </div>
            <nav class="nav-group">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">📊 <span class="nav-text">Dashboard</span></a>
            </nav>
            @if (auth()->user()->hasAccess('master-data'))
                <div class="nav-group" data-group-key="master-data">
                    <div class="nav-label" onclick="toggleNavGroup(this)"><span>Master Data</span><span class="nav-caret">▾</span></div>
                    <div class="nav-sub">
                        <a href="{{ route('master.index', 'golongan') }}" class="nav-link {{ request()->routeIs('master.*') && request()->route('slug') == 'golongan' ? 'active' : '' }}">🔄 <span class="nav-text">Golongan Penukar</span></a>
                        <a href="{{ route('master.index', 'bahan') }}" class="nav-link {{ request()->routeIs('master.*') && request()->route('slug') == 'bahan' ? 'active' : '' }}">🍚 <span class="nav-text">Bahan Makanan</span></a>
                        <a href="{{ route('master.index', 'bahan-makanan-umum') }}" class="nav-link {{ request()->routeIs('master.*') && request()->route('slug') == 'bahan-makanan-umum' ? 'active' : '' }}">⭐ <span class="nav-text">Bahan Makanan Umum</span></a>
                        <a href="{{ route('master.index', 'tkpi') }}" class="nav-link {{ request()->routeIs('master.*') && request()->route('slug') == 'tkpi' ? 'active' : '' }}">🥫 <span class="nav-text">TKPI (Data Gizi Lengkap)</span></a>
                        <a href="{{ route('master.index', 'waktu-makan') }}" class="nav-link {{ request()->routeIs('master.*') && request()->route('slug') == 'waktu-makan' ? 'active' : '' }}">⏰ <span class="nav-text">Waktu Makan</span></a>
                        <a href="{{ route('master.index', 'standar-kalori') }}" class="nav-link {{ request()->routeIs('master.*') && request()->route('slug') == 'standar-kalori' ? 'active' : '' }}">📐 <span class="nav-text">Standar Kalori</span></a>
                        <a href="{{ route('master.index', 'edukasi') }}" class="nav-link {{ request()->routeIs('master.*') && request()->route('slug') == 'edukasi' ? 'active' : '' }}">📚 <span class="nav-text">Edukasi</span></a>
                        <a href="{{ route('master.index', 'ide-masakan') }}" class="nav-link {{ request()->routeIs('master.*') && request()->route('slug') == 'ide-masakan' ? 'active' : '' }}">🍳 <span class="nav-text">Ide Masakan</span></a>
                        <a href="{{ route('template-porsi.index') }}" class="nav-link {{ request()->routeIs('template-porsi.*') ? 'active' : '' }}">📋 <span class="nav-text">Template Porsi</span></a>
                        <a href="{{ route('master.index', 'kategori-diagnosis-gizi') }}" class="nav-link {{ request()->routeIs('master.*') && request()->route('slug') == 'kategori-diagnosis-gizi' ? 'active' : '' }}">🩺 <span class="nav-text">Kategori Diagnosis Gizi</span></a>
                        <a href="{{ route('master.index', 'faktor-stres') }}" class="nav-link {{ request()->routeIs('master.*') && request()->route('slug') == 'faktor-stres' ? 'active' : '' }}">⚡ <span class="nav-text">Faktor Stres/Aktivitas</span></a>
                        <a href="{{ route('master.index', 'modifikasi-diet') }}" class="nav-link {{ request()->routeIs('master.*') && request()->route('slug') == 'modifikasi-diet' ? 'active' : '' }}">🥗 <span class="nav-text">Modifikasi Diet</span></a>
                    </div>
                </div>
            @endif
            @if (auth()->user()->hasAccess('pasien') || auth()->user()->hasAccess('perencanaan') || auth()->user()->hasAccess('food-recall'))
                <div class="nav-group" data-group-key="pelayanan-pasien">
                    <div class="nav-label" onclick="toggleNavGroup(this)"><span>Pelayanan Pasien</span><span class="nav-caret">▾</span></div>
                    <div class="nav-sub">
                        @if (auth()->user()->hasAccess('pasien'))
                            <a href="{{ route('pasien.index') }}" class="nav-link {{ request()->routeIs('pasien.*') ? 'active' : '' }}">🧑‍🤝‍🧑 <span class="nav-text">Pasien</span></a>
                        @endif
                        @if (auth()->user()->hasAccess('perencanaan'))
                            <a href="{{ route('perencanaan.create') }}" class="nav-link {{ request()->routeIs('perencanaan.create') || request()->routeIs('perencanaan.store') ? 'active' : '' }}">📝 <span class="nav-text">Perencanaan Menu</span></a>
                            <a href="{{ route('riwayat.index') }}" class="nav-link {{ request()->routeIs('riwayat.*') || request()->routeIs('perencanaan.show') ? 'active' : '' }}">🕘 <span class="nav-text">Riwayat</span></a>
                        @endif
                        @if (auth()->user()->hasAccess('food-recall'))
                            <a href="{{ route('food-recall.index') }}" class="nav-link {{ request()->routeIs('food-recall.*') ? 'active' : '' }}">🍽️ <span class="nav-text">Food Recall 24 Jam</span></a>
                        @endif
                    </div>
                </div>
            @endif
            @if (auth()->user()->hasAccess('pengaturan') || auth()->user()->isAdmin())
                <div class="nav-group">
                    @if (auth()->user()->hasAccess('pengaturan'))
                        <a href="{{ route('pengaturan.index') }}" class="nav-link {{ request()->routeIs('pengaturan.*') ? 'active' : '' }}">⚙️ <span class="nav-text">Pengaturan</span></a>
                    @endif
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('pengguna.index') }}" class="nav-link {{ request()->routeIs('pengguna.*') ? 'active' : '' }}">👤 <span class="nav-text">Kelola User</span></a>
                        <a href="{{ route('role.index') }}" class="nav-link {{ request()->routeIs('role.*') ? 'active' : '' }}">🔑 <span class="nav-text">Kelola Role</span></a>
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

    <script>
        window.CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        function toggleSidebar() {
            const collapsed = !document.getElementById('appSidebar').classList.contains('collapsed');
            document.getElementById('appSidebar').classList.toggle('collapsed', collapsed);
            try { localStorage.setItem('nutrimenu_sidebar_collapsed', collapsed ? '1' : '0'); } catch (e) {}
        }

        function toggleNavGroup(labelEl) {
            const group = labelEl.closest('.nav-group');
            const closed = group.classList.toggle('closed');
            try { localStorage.setItem('nutrimenu_navgroup_' + group.dataset.groupKey, closed ? '1' : '0'); } catch (e) {}
        }

        // Pulihkan status tutup/buka tiap grup — kecuali grup yang sedang berisi
        // halaman aktif, itu selalu dipaksa terbuka supaya user tidak kebingungan
        // sedang ada di mana.
        document.querySelectorAll('.nav-group[data-group-key]').forEach(group => {
            if (group.querySelector('.nav-link.active')) return;

            let closed = false;
            try { closed = localStorage.getItem('nutrimenu_navgroup_' + group.dataset.groupKey) === '1'; } catch (e) {}
            if (closed) group.classList.add('closed');
        });

        // Filter baris tabel (Master Data & list lain) berdasar teks bebas —
        // dipakai lewat <input oninput="filterTableRows(this, '#tabelId')">.
        window.filterTableRows = function (inputEl, tableSelector) {
            const table = typeof tableSelector === 'string' ? document.querySelector(tableSelector) : tableSelector;
            if (!table) return;
            const q = inputEl.value.trim().toLowerCase();
            table.querySelectorAll('tbody > tr').forEach(row => {
                row.style.display = (!q || row.textContent.toLowerCase().includes(q)) ? '' : 'none';
            });
        };

        // Searchable select generik — membungkus SEMUA <select> non-multiple di
        // halaman (kecuali yang ditandai data-plain) dengan kotak cari+dropdown,
        // tanpa mengubah <select> aslinya (tetap ada di DOM, cuma disamarkan
        // secara visual) supaya name/value, listener onchange, dan validasi
        // required yang sudah ada tidak perlu disentuh sama sekali. Otomatis ikut
        // menjangkau select yang di-render ulang lewat innerHTML (wizard
        // Perencanaan & Food Recall) lewat MutationObserver di bawah.
        (function () {
            const nativeSelectValueDescriptor = Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, 'value');

            function optionEntries(select) {
                const entries = [];
                Array.from(select.children).forEach(child => {
                    if (child.tagName === 'OPTGROUP') {
                        Array.from(child.children).forEach(opt => entries.push({ opt, group: child.label }));
                    } else if (child.tagName === 'OPTION') {
                        entries.push({ opt: child, group: null });
                    }
                });
                return entries;
            }

            function buildCombobox(select) {
                if (select.dataset.enhanced === '1' || select.hasAttribute('data-plain') || select.multiple) return;
                select.dataset.enhanced = '1';

                const originalStyle = select.getAttribute('style') || '';
                const originalClass = select.className;

                const wrap = document.createElement('div');
                wrap.className = 'searchable-select-wrap';

                const input = document.createElement('input');
                input.type = 'text';
                input.className = originalClass;
                if (originalStyle) input.setAttribute('style', originalStyle);
                input.autocomplete = 'off';
                input.placeholder = 'Cari...';

                const list = document.createElement('div');
                list.className = 'searchable-select-list';
                Object.assign(list.style, {
                    position: 'absolute', zIndex: 80, top: '100%', left: '0', right: '0',
                    maxHeight: '240px', overflowY: 'auto', background: '#fff',
                    border: '1px solid var(--border)', borderRadius: '6px', marginTop: '2px',
                    boxShadow: '0 6px 16px rgba(0,0,0,.15)', display: 'none',
                });

                select.parentNode.insertBefore(wrap, select);
                wrap.appendChild(input);
                wrap.appendChild(list);
                wrap.appendChild(select);

                // Sr-only-style: select TETAP dianggap "dirender" (bukan display:none)
                // supaya browser tidak menolak submit form untuk select yang required
                // ("not focusable" error) — cuma disamarkan visual di belakang input.
                Object.assign(select.style, {
                    position: 'absolute', width: '1px', height: '1px', padding: '0',
                    margin: '-1px', border: '0', opacity: '0', pointerEvents: 'none',
                });

                function syncInputFromSelect() {
                    const selected = select.options[select.selectedIndex];
                    input.value = (selected && selected.value) ? selected.textContent.trim() : '';
                }

                // Kode lain di aplikasi (wizard Perencanaan, Food Recall, dst) kadang
                // set "select.value = ..." langsung lewat JS (bukan lewat combobox
                // ini) — override property "value" ini supaya tampilan input tetap
                // ikut sinkron setiap kali itu terjadi, tanpa perlu ubah kode lain.
                Object.defineProperty(select, 'value', {
                    configurable: true,
                    get() { return nativeSelectValueDescriptor.get.call(select); },
                    set(v) { nativeSelectValueDescriptor.set.call(select, v); syncInputFromSelect(); },
                });

                function renderList(filterText) {
                    const q = (filterText || '').toLowerCase();
                    let html = '';
                    let lastGroup;
                    optionEntries(select).forEach(({ opt, group }) => {
                        if (!opt.value && !q) return;
                        const text = opt.textContent || '';
                        if (q && !text.toLowerCase().includes(q)) return;

                        if (group !== lastGroup) {
                            html += `<div style="padding:6px 10px;font-size:11px;font-weight:700;text-transform:uppercase;opacity:.55;">${group ?? ''}</div>`;
                            lastGroup = group;
                        }
                        html += `<div class="searchable-select-item" data-value="${opt.value.replace(/"/g, '&quot;')}" style="padding:7px 12px;cursor:pointer;font-size:13.5px;">${text}</div>`;
                    });
                    list.innerHTML = html || '<div style="padding:8px 12px;font-size:13px;opacity:.6;">Tidak ada hasil</div>';
                }

                input.addEventListener('focus', function () {
                    renderList('');
                    list.style.display = 'block';
                });

                input.addEventListener('input', function () {
                    renderList(input.value);
                    list.style.display = 'block';
                });

                list.addEventListener('mousedown', function (e) {
                    const item = e.target.closest('.searchable-select-item');
                    if (!item) return;
                    e.preventDefault();
                    select.value = item.dataset.value;
                    select.dispatchEvent(new Event('change', { bubbles: true }));
                    syncInputFromSelect();
                    list.style.display = 'none';
                });

                document.addEventListener('click', function (e) {
                    if (!wrap.contains(e.target)) {
                        list.style.display = 'none';
                        syncInputFromSelect(); // buang teks ketikan yang belum dipilih jadi opsi
                    }
                });

                syncInputFromSelect();
            }

            function enhanceAll(root) {
                root.querySelectorAll('select').forEach(buildCombobox);
            }

            enhanceAll(document);

            const observer = new MutationObserver(function (mutations) {
                mutations.forEach(function (m) {
                    m.addedNodes.forEach(function (node) {
                        if (node.nodeType !== 1) return;
                        if (node.tagName === 'SELECT') buildCombobox(node);
                        else if (node.querySelectorAll) enhanceAll(node);
                    });
                });
            });
            observer.observe(document.body, { childList: true, subtree: true });
        })();
    </script>
    @stack('scripts')
</body>
</html>
