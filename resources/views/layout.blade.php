<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | </title>
    <!-- Google Fonts: Inter + Space Grotesk -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&family=Pixelify+Sans:wght@400..700&family=Press+Start+2P&family=Orbitron:wght@500;700;800&family=Rajdhani:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- CSRF Meta Token -->
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <!-- Tema: terapkan sebelum CSS agar tidak kedip -->
    @include('mode_sync')
    <script>(function(){try{if(localStorage.getItem('ai-theme')==='dark')document.documentElement.setAttribute('data-theme','dark');}catch(e){}})();</script>
    <!-- Main Style -->
    <link rel="stylesheet" href="<?= e(asset('static/' . 'css/main.css') . '?v=' . 20) ?>">
    <link rel="stylesheet" href="<?= e(asset('static/' . 'css/cyber-theme.css') . '?v=' . 9) ?>">
    <link rel="stylesheet" href="<?= e(asset('static/' . 'css/professional-theme.css') . '?v=' . 10) ?>">
    <link rel="stylesheet" href="<?= e(asset('static/' . 'css/interactive.css') . '?v=' . 4) ?>">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="<?= e(asset('static/' . 'js/greeting.js') . '?v=' . 2) ?>" defer></script>
    <script src="/static/js/vendor/inventory-qr.js" defer></script>
@yield('extra_head')
<style>
body.mc-pro.mc-emerald{--blue-accent:#0f6b4f;--blue-hover:#0a5039;--bg-deep:#f2f5f4}
body.mc-pro.mc-navy{--blue-accent:#14386b;--blue-hover:#0e2a52;--neon-orange:#e07a1f;--bg-deep:#f1f4f8}
html[data-theme="dark"] body.mc-pro.mc-emerald{--blue-accent:#2e9e78;--blue-hover:#268663;--bg-deep:#0f1715}
html[data-theme="dark"] body.mc-pro.mc-navy{--blue-accent:#4f83cc;--blue-hover:#3d6cae;--bg-deep:#0c1422}
body.mc-pro.mc-emerald .sidebar{background:#0d3d30!important}
body.mc-pro.mc-navy .sidebar{background:#102a4c!important}
body.mc-pro.mc-emerald .sidebar .nav-link.active{background:rgba(255,255,255,.14)!important;border-left-color:#8fe0bf!important}
body.mc-pro.mc-navy .sidebar .nav-link.active{background:rgba(255,255,255,.12)!important;border-left-color:#f28a21!important}
</style>
<link rel="stylesheet" href="{{ asset('static/css/sync.css') }}?v=3">
<link rel="stylesheet" href="{{ asset('static/css/hp.css') }}?v=1">
</head>
<body class="bg-slate-50 text-slate-800 antialiased font-sans mc-cyber @yield('body_class')" <?php if ((($voice_greet && $current_user) && \App\Support\InventoryView::get($current_user, 'id'))): ?>data-greet="<?= e(\App\Support\InventoryView::get($current_user, 'role')) ?>" data-greet-name="<?= e(\App\Support\InventoryView::get($current_user, 'name')) ?>"<?php endif; ?>>
    <script>
    (function () {
        // Tema ditentukan Super Admin di Pengaturan Sistem (default cyber).
        // Mode gelap/terang tetap pilihan per pengguna via localStorage ai-theme.
        var t = '<?= e(($default_web_theme ?: 'cyber')) ?>';
        var b = document.body;
        b.classList.toggle('mc-cyber', t === 'cyber');
        if (t === 'emerald' || t === 'navy') { b.classList.add('mc-' + t); t = 'pro'; }
        if (t === 'pixel') { t = 'pro'; }
        b.classList.toggle('mc-pro', t === 'pro');
        // Cyberpunk memakai varian terangnya sendiri (class cyber-light), bukan
        // data-theme, agar aturan gelap dashboard.css/main.css tidak menimpa tema.
        if (t === 'cyber') {
            document.documentElement.removeAttribute('data-theme');
            var cl = false;
            try { cl = localStorage.getItem('ai-theme') === 'light'; } catch (e) {}
            b.classList.toggle('cyber-light', cl);
        }
    })();
    </script>
    <div class="app-layout">
        <!-- SIDEBAR (UI-02) -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo-box">
                    <?php if (\App\Support\InventoryView::get($institution, 'logo_path')): ?>
                    <img class="brand-logo" src="<?= e(asset('static/' . \App\Support\InventoryView::add('uploads/', \App\Support\InventoryView::get($institution, 'logo_path')))) ?>" alt="Logo <?= e(\App\Support\InventoryView::get($institution, 'name')) ?>">
                    <?php else: ?>
                    <i class="fa-solid fa-boxes-stacked logo-icon"></i>
                    <?php endif; ?>
                    <div class="logo-text">
                        <span class="brand-title">Asset Inventory</span>
                        <span class="brand-sub">Info Tech Support Jabodetabek</span>
                    </div>
                </div>
            </div>

            <div class="sidebar-user">
                <div class="user-avatar">
                    <?php if (\App\Support\InventoryView::get($current_user, 'avatar_path')): ?>
                    <img src="<?= e(asset('static/' . \App\Support\InventoryView::add('uploads/', \App\Support\InventoryView::get($current_user, 'avatar_path')))) ?>" alt="Foto <?= e(\App\Support\InventoryView::get($current_user, 'name')) ?>">
                    <?php else: ?>
                    <i class="fa-solid fa-user-shield"></i>
                    <?php endif; ?>
                </div>
                <div class="user-info">
                    <span class="user-name"><?= e(\App\Support\InventoryView::get($current_user, 'name')) ?></span>
                    <span class="role-badge role-<?= e(str_replace(' ', '-', strtolower(\App\Support\InventoryView::get($current_user, 'role')))) ?>">
                        <?= e(\App\Support\InventoryView::get($current_user, 'role')) ?>
                    </span>
                </div>
            </div>

            <nav class="sidebar-nav">
                <div class="nav-section-label">MENU UTAMA</div>
                <ul class="nav-list">
                    <?php if ((\App\Support\InventoryView::contains($user_perms, 'dashboard'))): ?>
                    <li class="nav-item">
                        <a href="<?= e(route('dashboard', [])) ?>" class="nav-link <?php if (((\App\Support\InventoryView::get($request, 'endpoint') == 'dashboard'))): ?>active<?php endif; ?>">
                            <i class="fa-solid fa-chart-pie nav-icon"></i>
                            <span class="nav-text"><span>Dashboard</span><small class="nav-sub">Ringkasan kondisi aset</small></span>
                        </a>
                    </li>
                    <?php endif; ?>

                    <?php if ((\App\Support\InventoryView::contains($user_perms, 'assets'))): ?>
                    <li class="nav-item">
                        <a href="<?= e(route('assets_list', [])) ?>" class="nav-link <?php if ((\App\Support\InventoryView::contains(\App\Support\InventoryView::get($request, 'endpoint'), 'asset'))): ?>active<?php endif; ?>">
                            <i class="fa-solid fa-cubes-stacked nav-icon"></i>
                            <span class="nav-text"><span>Data Aset</span><small class="nav-sub">Daftar semua perangkat</small></span>
                        </a>
                    </li>
                    <?php endif; ?>

                    <?php if ((\App\Support\InventoryView::contains($user_perms, 'mutations'))): ?>
                    <li class="nav-item">
                        <a href="<?= e(route('mutations_list', [])) ?>" class="nav-link <?php if ((\App\Support\InventoryView::contains(\App\Support\InventoryView::get($request, 'endpoint'), 'mutation'))): ?>active<?php endif; ?>">
                            <i class="fa-solid fa-arrows-split-up-and-left nav-icon"></i>
                            <span class="nav-text"><span>Mutasi Aset (BAST)</span><small class="nav-sub">Pindah lokasi / PIC</small></span>
                        </a>
                    </li>
                    <?php endif; ?>

                    <?php if ((\App\Support\InventoryView::contains($user_perms, 'locations'))): ?>
                    <li class="nav-item">
                        <a href="<?= e(route('locations_manage', [])) ?>" class="nav-link <?php if (((\App\Support\InventoryView::contains(\App\Support\InventoryView::get($request, 'endpoint'), 'location')) ?: (\App\Support\InventoryView::contains(\App\Support\InventoryView::get($request, 'endpoint'), 'pic')))): ?>active<?php endif; ?>">
                            <i class="fa-solid fa-location-dot nav-icon"></i>
                            <span class="nav-text"><span>Lokasi & PIC</span><small class="nav-sub">Tempat & penanggung jawab</small></span>
                        </a>
                    </li>
                    <?php endif; ?>

                    <?php if ((\App\Support\InventoryView::contains($user_perms, 'maintenances'))): ?>
                    <li class="nav-item">
                        <a href="<?= e(route('maintenances_list', [])) ?>" class="nav-link <?php if ((\App\Support\InventoryView::contains(\App\Support\InventoryView::get($request, 'endpoint'), 'maintenance'))): ?>active<?php endif; ?>">
                            <i class="fa-solid fa-wrench nav-icon"></i>
                            <span class="nav-text"><span>Riwayat Servis</span><small class="nav-sub">Catatan kerusakan & perbaikan</small></span>
                        </a>
                    </li>
                    <?php endif; ?>

                    <?php if ((\App\Support\InventoryView::contains($user_perms, 'inventory'))): ?>
                    <li class="nav-item">
                        <a href="<?= e(route('inventory_mode', [])) ?>" class="nav-link <?php if ((\App\Support\InventoryView::contains(\App\Support\InventoryView::get($request, 'endpoint'), 'inventory'))): ?>active<?php endif; ?>">
                            <i class="fa-solid fa-barcode nav-icon"></i>
                            <span class="nav-text"><span>Cek Inventori</span><small class="nav-sub">Stok opname via scan</small></span>
                        </a>
                    </li>
                    <?php endif; ?>

                    <?php if ((\App\Support\InventoryView::contains($user_perms, 'reports'))): ?>
                    <li class="nav-item">
                        <a href="<?= e(route('reports', [])) ?>" class="nav-link <?php if ((\App\Support\InventoryView::contains(\App\Support\InventoryView::get($request, 'endpoint'), 'report'))): ?>active<?php endif; ?>">
                            <i class="fa-solid fa-file-waveform nav-icon"></i>
                            <span class="nav-text"><span>Laporan & Audit</span><small class="nav-sub">Rekap otomatis & ekspor</small></span>
                        </a>
                    </li>
                    <?php endif; ?>

                    <?php if ((\App\Support\InventoryView::contains($user_perms, 'settings'))): ?>
                    <div class="nav-section-label">ADMINISTRASI</div>
                    <li class="nav-item">
                        <a href="<?= e(route('settings', [])) ?>" class="nav-link <?php if ((\App\Support\InventoryView::contains(\App\Support\InventoryView::get($request, 'endpoint'), 'settings'))): ?>active<?php endif; ?>">
                            <i class="fa-solid fa-sliders nav-icon"></i>
                            <span class="nav-text"><span>Pengaturan Sistem</span><small class="nav-sub">Akun, peran & identitas</small></span>
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </nav>

            <div class="sidebar-footer">
                <button type="button" class="footer-link theme-toggle-link" id="themeToggle">
                    <i class="fa-regular fa-moon"></i> Mode Gelap / Terang
                </button>
                <a href="<?= e(route('profile', [])) ?>" class="footer-link">
                    <i class="fa-solid fa-gear"></i> Profil Saya
                </a>
                <a href="<?= e(route('logout', [])) ?>" class="footer-link text-danger" onclick="event.preventDefault();document.getElementById('logoutForm').submit()">
                    <i class="fa-solid fa-right-from-bracket"></i> Keluar
                </a>
            </div>
        </aside>
        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

        <!-- MAIN CONTAINER -->
        <div class="main-wrapper">
            <!-- TOP NAVBAR (UI-01) -->
            <header class="top-navbar">
                <div class="navbar-left">
                    <button class="btn-toggle-sidebar" id="sidebarToggle">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <!-- Global Search Bar -->
                    <div class="global-search-container">
                        <i class="fa-solid fa-magnifying-glass search-icon"></i>
                        <input type="text" id="globalSearchInput" class="global-search-input" 
                               placeholder="Cari aset, nomor seri, PIC, atau brand... (Tekan /)" autocomplete="off">
                        <div id="searchResultsDropdown" class="search-results-dropdown hidden"></div>
                    </div>
                </div>

                <div class="navbar-right">
                    <!-- Panduan Penggunaan -->
                    <button class="btn-icon" id="helpButton" title="Panduan penggunaan" aria-label="Buka panduan penggunaan" onclick="openModal('helpModal')">
                        <i class="fa-regular fa-circle-question"></i>
                    </button>
                    <!-- Notifications Dropdown -->
                    <div class="dropdown-wrapper">
                        <button class="btn-icon" id="notifButton" title="Pemberitahuan Servis">
                            <i class="fa-regular fa-bell"></i>
                            <?php if ($notifications): ?>
                            <span class="badge-dot"></span>
                            <?php endif; ?>
                        </button>
                        <div class="dropdown-menu notif-dropdown hidden" id="notifDropdown">
                            <div class="dropdown-header">
                                <h6>Pemberitahuan Servis Lapangan</h6>
                                <span class="badge-count"><?= e(\App\Support\InventoryView::length($notifications)) ?></span>
                            </div>
                            <div class="notif-list">
                                <?php $sequence1 = \App\Support\InventoryView::asArray($notifications); $index1 = 0; ?><?php if ($sequence1): ?><?php foreach ($sequence1 as $n): $loop = ["index0" => $index1, "index" => ++$index1]; ?>
                                <div class="notif-item">
                                    <i class="fa-solid fa-screwdriver-wrench text-warning"></i>
                                    <div class="notif-content">
                                        <strong><?= e(\App\Support\InventoryView::get($n, 'title')) ?></strong>
                                        <p><?= e(\App\Support\InventoryView::get($n, 'desc')) ?></p>
                                        <small><?= e(\App\Support\InventoryView::get($n, 'time')) ?></small>
                                    </div>
                                </div>
                                <?php endforeach; ?><?php else: ?>
                                <div class="p-3 text-center text-muted small">Tidak ada servis aktif saat ini.</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- User Account Dropdown -->
                    <div class="dropdown-wrapper">
                        <button class="user-menu-pill" id="userMenuButton" type="button">
                            <span class="user-avatar-sm">
                                <?php if (\App\Support\InventoryView::get($current_user, 'avatar_path')): ?>
                                <img src="<?= e(asset('static/' . \App\Support\InventoryView::add('uploads/', \App\Support\InventoryView::get($current_user, 'avatar_path')))) ?>" alt="Foto <?= e(\App\Support\InventoryView::get($current_user, 'name')) ?>">
                                <?php else: ?>
                                <i class="fa-solid fa-user"></i>
                                <?php endif; ?>
                            </span>
                            <span class="user-greeting">Halo, <strong><?= e(\App\Support\InventoryView::get($current_user, 'name')) ?></strong></span>
                            <i class="fa-solid fa-chevron-down um-caret"></i>
                        </button>
                        <div class="dropdown-menu user-menu hidden" id="userMenuDropdown">
                            <a class="um-item" href="<?= e(route('profile', [])) ?>">
                                <i class="fa-solid fa-gear"></i> Profil Saya
                            </a>
                            <div class="um-sep"></div>
                            <a class="um-item um-danger" href="<?= e(route('logout', [])) ?>" onclick="event.preventDefault();document.getElementById('logoutForm').submit()">
                                <i class="fa-solid fa-right-from-bracket"></i> Keluar
                            </a>
                        </div>
                    </div>
                </div>
            </header>

            <!-- FLASH ALERTS -->
            <div class="content-body">
                <?php $messages = \App\Support\InventoryView::messages(); ?>
                  <?php if ($messages): ?>
                    <div class="alerts-container">
                      <?php $sequence2 = \App\Support\InventoryView::asArray($messages); $index2 = 0; ?><?php foreach ($sequence2 as [$category, $message]): $loop = ["index0" => $index2, "index" => ++$index2]; ?>
                        <div class="alert alert-<?= e($category) ?> alert-dismissible">
                          <div class="alert-icon">
                            <?php if ((($category == 'success'))): ?><i class="fa-solid fa-circle-check"></i>
                            <?php elseif ((($category == 'danger'))): ?><i class="fa-solid fa-triangle-exclamation"></i>
                            <?php elseif ((($category == 'warning'))): ?><i class="fa-solid fa-circle-exclamation"></i>
                            <?php else: ?><i class="fa-solid fa-circle-info"></i><?php endif; ?>
                          </div>
                          <div class="alert-text"><?= e($message) ?></div>
                          <button type="button" class="btn-close" onclick="this.parentElement.remove()">&times;</button>
                        </div>
                      <?php endforeach; ?>
                    </div>
                  <?php endif; ?>
                

                <!-- PAGE CONTENT -->
                @yield('content')
            </div>

            <!-- FOOTER -->
            <footer class="app-footer">
                <div>Asset Inventory System &copy; <?= e($now_year) ?> - to infinity and beyond</div>
                <div class="footer-links">
                    <span>Versi 1.0.0 (Production)</span>
                </div>
            </footer>
        </div>
    </div>

    <!-- PANDUAN PENGGUNAAN -->
    <div id="helpModal" class="modal-overlay hidden">
        <div class="modal-dialog help-dialog" role="dialog" aria-modal="true" aria-labelledby="helpTitle">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title" id="helpTitle">Panduan Singkat</h5>
                    <p class="help-kicker">Aplikasi ini mencatat perangkat IT: siapa pemegangnya, di mana disimpan, dan kapan terakhir diservis.</p>
                </div>
                <button type="button" class="btn-close" onclick="closeModal('helpModal')">&times;</button>
            </div>
            <div class="modal-body help-body">
                <div class="help-start">
                    <span class="help-start-label">MULAI DARI SINI</span>
                    <ol class="help-steps">
                        <li>
                            <b>Atur Lokasi &amp; PIC</b>
                            <span>Daftarkan dulu tempat penyimpanan dan orang yang memegang perangkat.</span>
                        </li>
                        <li>
                            <b>Tambah Aset</b>
                            <span>Catat perangkat dengan kategori, merek/model, dan nomor seri pabrikan.</span>
                        </li>
                        <li>
                            <b>Catat Servis / Mutasi</b>
                            <span>Gunakan saat perangkat diperbaiki, dipindahkan, atau berganti penanggung jawab.</span>
                        </li>
                    </ol>
                </div>

                <div class="help-cols">
                    <section>
                        <h6>Arti menu di sebelah kiri</h6>
                        <dl class="help-list">
                            <div><dt>Data Aset</dt><dd>Daftar semua perangkat yang sudah tercatat.</dd></div>
                            <div><dt>Lokasi &amp; PIC</dt><dd>Tempat penyimpanan dan orang penanggung jawab.</dd></div>
                            <div><dt>Riwayat Servis</dt><dd>Tiket kerusakan dan catatan perbaikan perangkat.</dd></div>
                            <div><dt>Mutasi (BAST)</dt><dd>Perpindahan aset antarruangan atau pergantian PIC.</dd></div>
                            <div><dt>Laporan &amp; Audit</dt><dd>Rekap otomatis dan ekspor Excel/PDF. Tidak perlu diisi manual.</dd></div>
                        </dl>
                    </section>
                    <section>
                        <h6>Arti ikon di kolom Aksi</h6>
                        <dl class="help-list">
                            <div><dt><i class="fa-solid fa-eye"></i> Mata</dt><dd>Lihat detail lengkap aset.</dd></div>
                            <div><dt><i class="fa-solid fa-qrcode"></i> QR</dt><dd>Cetak label QR untuk ditempel di perangkat.</dd></div>
                            <div><dt><i class="fa-solid fa-pen-to-square"></i> Pensil</dt><dd>Ubah data aset yang sudah tercatat.</dd></div>
                            <div><dt><i class="fa-solid fa-wrench"></i> Kunci</dt><dd>Buat tiket servis untuk perangkat tersebut.</dd></div>
                            <div><dt><i class="fa-solid fa-trash"></i> Tong sampah</dt><dd>Hapus data (hanya jika belum dipakai transaksi).</dd></div>
                        </dl>
                    </section>
                </div>

                <div class="help-note">
                    <i class="fa-solid fa-circle-info"></i>
                    <span><b>Belum yakin mulai dari mana?</b> Buka menu <b>Lokasi &amp; PIC</b> terlebih dahulu, lalu tambahkan aset pertama lewat menu <b>Data Aset</b>. Kartu "Panduan Memulai" di dashboard juga menampilkan langkah yang belum selesai.</span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="closeModal('helpModal')">Mengerti</button>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="<?= e(asset('static/' . 'js/main.js') . '?v=' . 6) ?>"></script>
    <script src="<?= e(asset('static/' . 'js/searchable-select.js') . '?v=' . 1) ?>"></script>
    <script>
    (function () {
        const btn = document.getElementById('themeToggle');
        if (!btn) return;
        const icon = btn.querySelector('i');
        const isCyber = document.body.classList.contains('mc-cyber');
        const isDark = () => isCyber
            ? !document.body.classList.contains('cyber-light')
            : document.documentElement.getAttribute('data-theme') === 'dark';
        icon.className = isDark() ? 'fa-regular fa-sun' : 'fa-regular fa-moon';
        btn.addEventListener('click', () => {
            if (isCyber) {
                try { localStorage.setItem('ai-theme', isDark() ? 'light' : 'dark'); } catch (e) {}
                location.reload();
                return;
            }
            if (isDark()) {
                document.documentElement.removeAttribute('data-theme');
                try { localStorage.setItem('ai-theme', 'light'); } catch (e) {}
            } else {
                document.documentElement.setAttribute('data-theme', 'dark');
                try { localStorage.setItem('ai-theme', 'dark'); } catch (e) {}
            }
            location.reload(); // bangun ulang grafik Chart.js dengan palet tema baru
        });
    })();
    </script>
    @yield('extra_scripts')
<script src="<?= e(asset('static/' . 'js/tunnel3d.js') . '?v=' . 19) ?>"></script>
<form id="logoutForm" method="post" action="<?= e(route('logout')) ?>" hidden><input type="hidden" name="_token" value="<?= e(csrf_token()) ?>"></form>
@includeIf('splash')
<script src="{{ asset('static/js/kontras.js') }}?v=2"></script>
<script src="{{ asset('static/js/hp.js') }}?v=1"></script>
@if(in_array(auth()->user()->role, ['Super Admin', 'Admin']))
<form id="modeSemua" method="post" action="{{ route('mode.semua') }}">@csrf<input type="hidden" name="mode_web"></form>
<script>
(function () {
    var lama = document.getElementById('themeToggle'); if (!lama) return;
    var btn = lama.cloneNode(true); lama.replaceWith(btn);   /* lepas aksi lama yang hanya per perangkat */
    btn.title = 'Berlaku untuk semua akun';
    btn.addEventListener('click', function () {
        var gelap = document.documentElement.getAttribute('data-latar') === 'gelap';
        if (!confirm('Ubah ke mode ' + (gelap ? 'terang' : 'gelap') + ' untuk SEMUA akun?')) return;
        var f = document.getElementById('modeSemua');
        f.elements.mode_web.value = gelap ? 'terang' : 'gelap';
        f.submit();
    });
})();
</script>
@endif
</body>
</html>