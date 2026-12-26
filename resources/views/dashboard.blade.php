@extends('layout')


<?php $first_name = \App\Support\InventoryView::get(explode(' ', \App\Support\InventoryView::get($current_user, 'name')), 0); ?>
<?php $total = \App\Support\InventoryView::get($kpi, 'total'); ?>
<?php $health_pct = ((($total > 0)) ? ((\App\Support\InventoryView::get($kpi, 'active') / $total) * 100) : 0); ?>
<?php $backup_pct = ((($total > 0)) ? ((\App\Support\InventoryView::get($kpi, 'backup') / $total) * 100) : 0); ?>
<?php $action_pct = ((($total > 0)) ? ((\App\Support\InventoryView::add(\App\Support\InventoryView::get($kpi, 'service'), \App\Support\InventoryView::get($kpi, 'broken')) / $total) * 100) : 0); ?>
<?php $status_colors = ['Aktif Digunakan' => '#5D8E3E', 'Sedang Diservis' => '#C97832', 'Cadangan' => '#E0B84B', 'Rusak' => '#A94438', 'Afkir' => '#8B8B83']; ?>
<?php $dom = ((($total > 0)) ? \App\Support\InventoryView::first(\App\Support\InventoryView::sort(\App\Support\InventoryView::items($status_counts), 1, true)) : ['Total Unit', 0]); ?>
<?php $dom_pct = ((($total > 0)) ? round(((\App\Support\InventoryView::get($dom, 1) / $total) * 100), 1) : 0); ?>

@section('title')Dashboard
@endsection

@section('body_class')dashboard-page
@endsection


@section('extra_head')
<link rel="stylesheet" href="<?= e(asset('static/' . 'css/dashboard.css') . '?v=' . 7) ?>">

@endsection


@section('content')
<div class="dash">

    <!-- ===== PAGE HEADER ===== -->
    <div class="dash-head">
        <div>
            <h1 class="dash-title">Dashboard Inventaris</h1>
            <p class="dash-sub">Selamat <em id="greetWord">pagi</em>, <?= e($first_name) ?> — berikut ringkasan aset hari ini.</p>
        </div>
        <div class="dash-actions">
            <?php if ((\App\Support\InventoryView::contains($user_perms, 'assets'))): ?>
            <a href="<?= e(route('asset_create', [])) ?>" class="dbtn dbtn-solid"><i class="fa-solid fa-plus"></i> Tambah Aset</a>
            <?php endif; ?>
            <?php if ((\App\Support\InventoryView::contains($user_perms, 'maintenances'))): ?>
            <a href="<?= e(route('maintenance_create', [])) ?>" class="dbtn"><i class="fa-solid fa-wrench"></i> Catat Servis</a>
            <?php endif; ?>
            <?php if ((\App\Support\InventoryView::contains($user_perms, 'reports'))): ?>
            <a href="<?= e(route('export_excel', [])) ?>" class="dbtn"><i class="fa-solid fa-file-excel"></i> Unduh Excel</a>
            <?php endif; ?>
            <?php if ((\App\Support\InventoryView::contains($user_perms, 'settings'))): ?>
            <a href="<?= e(route('settings', [])) ?>" class="dbtn"><i class="fa-solid fa-sliders"></i> Pengaturan</a>
            <?php endif; ?>
        </div>
    </div>

    <?php $loc_done = ((\App\Support\InventoryView::get($role_stats, 'total_locations') > 0)); ?>
    <?php $pic_done = ((\App\Support\InventoryView::get($role_stats, 'total_pics') > 0)); ?>
    <?php $asset_done = ((\App\Support\InventoryView::get($kpi, 'total') > 0)); ?>
    <?php if (((\App\Support\InventoryView::contains($user_perms, 'assets')) && (!(($loc_done && $pic_done) && $asset_done)))): ?>
    <section class="setup-guide" id="setupGuide" data-user="<?= e(\App\Support\InventoryView::get($current_user, 'id')) ?>">
        <div class="sg-head">
            <div>
                <span class="sg-kicker">PERSIAPAN AWAL</span>
                <h2 class="sg-title">Tiga langkah sebelum mulai mencatat</h2>
                <p class="sg-sub">Ikuti urutan ini agar setiap perangkat punya tempat dan penanggung jawab yang jelas.</p>
            </div>
            <button type="button" class="sg-close" id="setupDismiss" aria-label="Tutup panduan">&times;</button>
        </div>
        <div class="sg-steps">
            <a class="sg-step <?php if ($loc_done): ?>done<?php endif; ?>" href="<?= e(route('locations_manage', [])) ?>">
                <span class="sg-num"><?php if ($loc_done): ?><i class="fa-solid fa-check"></i><?php else: ?>1<?php endif; ?></span>
                <span class="sg-body">
                    <span class="sg-name">Daftarkan lokasi</span>
                    <span class="sg-desc">Contoh: Ruang Server, Gudang, atau site klien.</span>
                </span>
                <span class="sg-state"><?= e(($loc_done ? 'Selesai' : 'Buka')) ?></span>
            </a>
            <a class="sg-step <?php if ($pic_done): ?>done<?php endif; ?>" href="<?= e(route('locations_manage', [])) ?>">
                <span class="sg-num"><?php if ($pic_done): ?><i class="fa-solid fa-check"></i><?php else: ?>2<?php endif; ?></span>
                <span class="sg-body">
                    <span class="sg-name">Daftarkan PIC</span>
                    <span class="sg-desc">Orang yang bertanggung jawab memegang perangkat.</span>
                </span>
                <span class="sg-state"><?= e(($pic_done ? 'Selesai' : 'Buka')) ?></span>
            </a>
            <a class="sg-step <?php if ($asset_done): ?>done<?php endif; ?>" href="<?= e(route('asset_create', [])) ?>">
                <span class="sg-num"><?php if ($asset_done): ?><i class="fa-solid fa-check"></i><?php else: ?>3<?php endif; ?></span>
                <span class="sg-body">
                    <span class="sg-name">Tambah aset pertama</span>
                    <span class="sg-desc">Kategori, merek/model, dan nomor seri perangkat.</span>
                </span>
                <span class="sg-state"><?= e(($asset_done ? 'Selesai' : 'Buka')) ?></span>
            </a>
        </div>
        <div class="sg-foot">
            <i class="fa-solid fa-circle-info"></i>
            <span>Setelah ada aset, gunakan <a href="<?= e(route('maintenances_list', [])) ?>">Riwayat Servis</a> saat perangkat diperbaiki dan <a href="<?= e(route('mutations_list', [])) ?>">Mutasi</a> saat dipindahkan ke lokasi atau PIC lain.</span>
        </div>
    </section>
    <?php endif; ?>

    <div class="rp-grid">

        <!-- ROW 1 : tren + tile warna -->
        <section class="rp rp-trend">
            <div class="rp-head">
                <span class="rp-title">Perkembangan Aset &amp; Biaya Servis</span>
                <div class="seg-toggle" id="trendRange">
                    <button type="button" data-range="3">3 Bln</button>
                    <button type="button" data-range="6" class="active">6 Bln</button>
                </div>
            </div>
            <div class="rp-legend">
                <span class="lgd"><span class="dot" style="background:#5D8E3E"></span> Aset Baru</span>
                <span class="lgd"><span class="dot" style="background:#C97832"></span> Biaya Servis (Rp)</span>
            </div>
            <div class="rp-chart-box"><canvas id="waveChart"></canvas></div>
        </section>

        <div class="rp-tiles">
            <div class="tile tile-yellow">
                <div class="tile-main">
                    <b id="liveClock">--:--</b>
                    <span id="liveDate">memuat…</span>
                </div>
                <i class="fa-regular fa-clock tile-ico"></i>
            </div>
            <div class="tile tile-green">
                <div class="tile-main">
                    <b class="countup" data-target="<?= e(\App\Support\InventoryView::get($kpi, 'active')) ?>">0</b>
                    <span>Aktif Digunakan · <?= e(intval(round($health_pct, 0))) ?>%</span>
                </div>
                <i class="fa-solid fa-clipboard-check tile-ico"></i>
            </div>
            <div class="tile tile-orange">
                <div class="tile-main">
                    <b><span class="countup" data-target="<?= e(round((\App\Support\InventoryView::get($kpi, 'total_value') / 1000000), 0)) ?>">0</span> jt</b>
                    <span>Total Nilai Aset (Rp) · <?= e($total) ?> unit</span>
                </div>
                <i class="fa-solid fa-sack-dollar tile-ico"></i>
            </div>
        </div>

        <!-- ROW 2 : biaya, gauge, bar kategori -->
        <section class="rp">
            <div class="rp-kicker">Biaya Servis 6 Bulan</div>
            <div class="rp-big"><span class="rp-cur">Rp</span> <span class="countup" data-target="<?= e(round((\App\Support\InventoryView::get($kpi, 'total_cost') / 1000000), 1)) ?>">0</span> <em>jt</em></div>
            <div class="rp-spark-box"><canvas id="sparkChart"></canvas></div>
        </section>

        <section class="rp rp-gauge">
            <div class="rp-kicker">Kesehatan Armada</div>
            <div class="gauge-box">
                <svg viewBox="0 0 120 68">
                    <path class="gauge-bg" d="M12 62 A48 48 0 0 1 108 62"></path>
                    <path class="gauge-val" id="healthGauge" d="M12 62 A48 48 0 0 1 108 62" data-pct="<?= e(round($health_pct, 1)) ?>"></path>
                </svg>
                <div class="gauge-center"><b><span class="countup" data-target="<?= e(round($health_pct, 1)) ?>" data-decimals="1" data-suffix="%">0</span></b></div>
            </div>
            <div class="gauge-foot">
                <span><i style="background:#5D8E3E"></i> Aktif <?= e(intval(round($health_pct, 0))) ?>%</span>
                <span><i class="lgd-remain"></i> Perlu perhatian <?= e(intval(round((100 - $health_pct), 0))) ?>%</span>
            </div>
        </section>

        <?php $cat_max = ($categories_chart ? \App\Support\InventoryView::maximum(\App\Support\InventoryView::asArray(\App\Support\InventoryView::map($categories_chart, 'count'))) : 1); ?>
        <?php $bar_colors = ['#5D8E3E', '#E0B84B', '#C97832', '#A94438', '#8B8B83', '#6F9E42']; ?>
        <section class="rp">
            <div class="rp-head"><span class="rp-title">Sebaran Kategori</span><span class="rp-chip"><?= e(\App\Support\InventoryView::length($categories_chart)) ?> kategori</span></div>
            <div class="bar-list">
                <?php $sequence7 = \App\Support\InventoryView::asArray(array_slice($categories_chart, 0, 5)); $index7 = 0; ?><?php if ($sequence7): ?><?php foreach ($sequence7 as $c): $loop = ["index0" => $index7, "index" => ++$index7]; ?>
                <?php $width = ((($cat_max > 0)) ? round(((\App\Support\InventoryView::get($c, 'count') / $cat_max) * 100), 0) : 0); ?>
                <div class="bar-row">
                    <div class="bar-top"><span><?= e(\App\Support\InventoryView::get($c, 'name')) ?></span><b class="countup" data-target="<?= e(\App\Support\InventoryView::get($c, 'count')) ?>">0</b></div>
                    <div class="bar-track"><div class="bar-fill" data-w="<?= e(\App\Support\InventoryView::maximum([$width, 4])) ?>" style="background:<?= e(\App\Support\InventoryView::get($bar_colors, (\App\Support\InventoryView::get($loop, 'index0') % \App\Support\InventoryView::length($bar_colors)))) ?>;"></div></div>
                </div>
                <?php endforeach; ?><?php else: ?>
                <div class="rp-empty">Belum ada kategori terdaftar.</div>
                <?php endif; ?>
            </div>
        </section>

        <!-- ROW 3 : donut status, aktivitas, mini donut -->
        <section class="rp">
            <div class="rp-head"><span class="rp-title">Analisis Status</span><span class="rp-chip"><?= e($total) ?> unit</span></div>
            <div class="donut-box">
                <canvas id="statusChart"></canvas>
                <div class="donut-center">
                    <b><?= e(intval($dom_pct)) ?>%</b>
                    <span><?= e(\App\Support\InventoryView::get($dom, 0)) ?></span>
                </div>
            </div>
            <div class="pct-list">
                <?php $sequence8 = \App\Support\InventoryView::asArray(\App\Support\InventoryView::items($status_counts)); $index8 = 0; ?><?php foreach ($sequence8 as [$label, $count]): $loop = ["index0" => $index8, "index" => ++$index8]; ?>
                <?php $pct = ((($total > 0)) ? round((($count / $total) * 100), 0) : 0); ?>
                <div class="pct-row">
                    <span class="sw" style="background:<?= e(\App\Support\InventoryView::get($status_colors, $label)) ?>"></span>
                    <span class="pct-name"><?= e($label) ?></span>
                    <div class="pct-track"><div class="pct-fill" data-w="<?= e(\App\Support\InventoryView::maximum([$pct, 2])) ?>" style="background:<?= e(\App\Support\InventoryView::get($status_colors, $label)) ?>"></div></div>
                    <b><?= e($pct) ?>%</b>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="rp rp-feed">
            <div class="feed-tabs">
                <button type="button" class="feed-tab active" data-tab="servis">Servis</button>
                <button type="button" class="feed-tab" data-tab="mutasi">Mutasi</button>
            </div>
            <div class="feed-list" id="feed-servis">
                <?php $sequence9 = \App\Support\InventoryView::asArray($recent_services); $index9 = 0; ?><?php if ($sequence9): ?><?php foreach ($sequence9 as $s): $loop = ["index0" => $index9, "index" => ++$index9]; ?>
                <div class="feed-item">
                    <span class="fdot" style="background:<?= e((((\App\Support\InventoryView::get($s, 'status') == 'Sedang Diservis')) ? '#C97832' : '#8B8B83')) ?>"></span>
                    <div class="feed-main">
                        <div class="feed-code"><?= e(\App\Support\InventoryView::get($s, 'asset_number')) ?></div>
                        <div class="feed-sub"><?= e(\App\Support\InventoryView::get($s, 'technician_name')) ?> · <?= e(\App\Support\InventoryView::get($s, 'brand')) ?> <?= e(\App\Support\InventoryView::get($s, 'model')) ?></div>
                    </div>
                    <div class="feed-side">
                        <span class="feed-badge"><?= e((((\App\Support\InventoryView::get($s, 'status') == 'Sedang Diservis')) ? 'Diservis' : 'Selesai')) ?></span>
                        <span class="feed-date"><?= e(\App\Support\InventoryView::truncate(strval(\App\Support\InventoryView::get($s, 'started_at')), 10, true, '')) ?></span>
                    </div>
                </div>
                <?php endforeach; ?><?php else: ?>
                <div class="rp-empty">Belum ada riwayat servis tercatat.</div>
                <?php endif; ?>
            </div>
            <div class="feed-list hidden" id="feed-mutasi">
                <?php $sequence10 = \App\Support\InventoryView::asArray($recent_mutations); $index10 = 0; ?><?php if ($sequence10): ?><?php foreach ($sequence10 as $m): $loop = ["index0" => $index10, "index" => ++$index10]; ?>
                <div class="feed-item">
                    <span class="fdot" style="background:#5D8E3E"></span>
                    <div class="feed-main">
                        <div class="feed-code"><?= e(\App\Support\InventoryView::get($m, 'bast_number')) ?></div>
                        <div class="feed-sub"><?= e(\App\Support\InventoryView::get($m, 'asset_number')) ?> → <?= e(\App\Support\InventoryView::get($m, 'to_pic_name')) ?> · <?= e(\App\Support\InventoryView::get($m, 'to_loc_name')) ?></div>
                    </div>
                    <div class="feed-side">
                        <span class="feed-badge">BAST</span>
                        <span class="feed-date"><?= e(\App\Support\InventoryView::get($m, 'effective_date')) ?></span>
                    </div>
                </div>
                <?php endforeach; ?><?php else: ?>
                <div class="rp-empty">Belum ada mutasi aset tercatat.</div>
                <?php endif; ?>
            </div>
        </section>

        <section class="rp">
            <div class="rp-head"><span class="rp-title">Cakupan per Status</span></div>
            <div class="mini-donuts">
                <div class="md-item">
                    <div class="md-box"><canvas id="mdAktif"></canvas><b><?= e(intval(round($health_pct, 0))) ?>%</b></div>
                    <span><i style="background:#5D8E3E"></i> Aktif</span>
                </div>
                <div class="md-item">
                    <div class="md-box"><canvas id="mdCadangan"></canvas><b><?= e(intval(round($backup_pct, 0))) ?>%</b></div>
                    <span><i style="background:#E0B84B"></i> Cadangan</span>
                </div>
                <div class="md-item">
                    <div class="md-box"><canvas id="mdTindakan"></canvas><b><?= e(intval(round($action_pct, 0))) ?>%</b></div>
                    <span><i style="background:#A94438"></i> Servis / Rusak</span>
                </div>
            </div>
            <div class="rp-note">
                <i class="fa-solid fa-circle-info"></i>
                <span><?= e(\App\Support\InventoryView::get($kpi, 'service')) ?> unit diservis · <?= e(\App\Support\InventoryView::get($kpi, 'broken')) ?> rusak/afkir · <?= e(\App\Support\InventoryView::get($kpi, 'backup')) ?> cadangan siap distribusi.</span>
            </div>
        </section>

        <!-- ROW 4 : insight per role -->
        <?php if (((\App\Support\InventoryView::get($current_user, 'role') == 'Super Admin'))): ?>
        <?php $total_users = \App\Support\InventoryView::get($role_stats, 'total_users'); ?>
        <section class="rp rp-role">
            <div class="rp-head"><span class="rp-title">Kontrol Akses</span><span class="rp-chip"><?= e($total_users) ?> akun terdaftar</span></div>
            <div class="bar-list bar-list-4">
                <?php $sequence11 = \App\Support\InventoryView::asArray([['Super Admin', '#C97832'], ['Admin', '#5D8E3E'], ['Teknisi', '#E0B84B'], ['Auditor', '#8B8B83']]); $index11 = 0; ?><?php foreach ($sequence11 as [$rname, $rcolor]): $loop = ["index0" => $index11, "index" => ++$index11]; ?>
                <?php $rinfo = \App\Support\InventoryView::get(\App\Support\InventoryView::get($role_stats, 'users_per_role'), $rname, ['total' => 0, 'active' => 0]); ?>
                <?php $rshare = ((($total_users > 0)) ? round(((\App\Support\InventoryView::get($rinfo, 'total') / $total_users) * 100), 0) : 0); ?>
                <div class="bar-row">
                    <div class="bar-top"><span><?= e($rname) ?></span><b><?= e(\App\Support\InventoryView::get($rinfo, 'total')) ?> akun</b></div>
                    <div class="bar-track"><div class="bar-fill" data-w="<?= e(\App\Support\InventoryView::maximum([$rshare, 3])) ?>" style="background:<?= e($rcolor) ?>;"></div></div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="rp-note">
                <i class="fa-solid fa-user-shield"></i>
                <?php if (((\App\Support\InventoryView::get($role_stats, 'inactive_users') > 0))): ?>
                <span><b><?= e(\App\Support\InventoryView::get($role_stats, 'inactive_users')) ?> akun nonaktif</b> memerlukan tinjauan.</span>
                <?php else: ?>
                <span>Seluruh akun aktif — tidak ada tindakan pending.</span>
                <?php endif; ?>
            </div>
        </section>

        <?php elseif (((\App\Support\InventoryView::get($current_user, 'role') == 'Admin'))): ?>
        <section class="rp rp-role">
            <div class="rp-head"><span class="rp-title">Operasional Lapangan</span><span class="rp-chip"><?= e(\App\Support\InventoryView::get($role_stats, 'mutations_this_month')) ?> mutasi bulan ini</span></div>
            <div class="mini-row">
                <div class="stat-mini"><b class="countup" data-target="<?= e(\App\Support\InventoryView::get($role_stats, 'total_mutations')) ?>">0</b><span>Mutasi</span></div>
                <div class="stat-mini"><b class="countup" data-target="<?= e(\App\Support\InventoryView::get($role_stats, 'total_locations')) ?>">0</b><span>Lokasi</span></div>
                <div class="stat-mini"><b class="countup" data-target="<?= e(\App\Support\InventoryView::get($role_stats, 'total_pics')) ?>">0</b><span>PIC</span></div>
            </div>
            <div class="rp-note">
                <i class="fa-solid fa-shield-halved"></i>
                <?php if (((\App\Support\InventoryView::get($role_stats, 'warranty_expiring') > 0))): ?>
                <span><b><?= e(\App\Support\InventoryView::get($role_stats, 'warranty_expiring')) ?> garansi habis ≤ 90 hari</b> — siapkan rencana penggantian.</span>
                <?php else: ?>
                <span>Tidak ada garansi yang mendekati batas 90 hari.</span>
                <?php endif; ?>
            </div>
        </section>

        <?php elseif (((\App\Support\InventoryView::get($current_user, 'role') == 'Teknisi'))): ?>
        <section class="rp rp-role">
            <div class="rp-head"><span class="rp-title">Beban Kerja Servis</span><span class="rp-chip">total biaya Rp <?= e(round((\App\Support\InventoryView::get($kpi, 'total_cost') / 1000000), 1)) ?> jt</span></div>
            <div class="mini-row">
                <div class="stat-mini"><b class="countup" data-target="<?= e(\App\Support\InventoryView::get($role_stats, 'ongoing_services')) ?>">0</b><span>Berjalan</span></div>
                <div class="stat-mini"><b class="countup" data-target="<?= e(\App\Support\InventoryView::get($role_stats, 'finished_this_month')) ?>">0</b><span>Selesai Bln Ini</span></div>
                <div class="stat-mini"><b class="countup" data-target="<?= e(\App\Support\InventoryView::get($role_stats, 'my_services')) ?>">0</b><span>Tugas Saya</span></div>
            </div>
            <div class="rp-note">
                <i class="fa-solid fa-stopwatch"></i>
                <?php if (((\App\Support\InventoryView::get($role_stats, 'warranty_expiring') > 0))): ?>
                <span><b><?= e(\App\Support\InventoryView::get($role_stats, 'warranty_expiring')) ?> perangkat garansinya hampir habis</b> — prioritaskan pengecekan.</span>
                <?php else: ?>
                <span>Tidak ada perangkat kritis terkait masa garansi.</span>
                <?php endif; ?>
            </div>
        </section>

        <?php else: ?>
        <section class="rp rp-role">
            <div class="rp-head"><span class="rp-title">Kesiapan Audit</span><span class="rp-chip"><?= e(\App\Support\InventoryView::get($role_stats, 'mutations_this_month')) ?> mutasi bulan ini</span></div>
            <div class="mini-row">
                <div class="stat-mini"><b><span class="countup" data-target="<?= e(round((\App\Support\InventoryView::get($kpi, 'total_value') / 1000000), 0)) ?>">0</span> jt</b><span>Nilai Aset</span></div>
                <div class="stat-mini"><b><span class="countup" data-target="<?= e(round((\App\Support\InventoryView::get($kpi, 'total_cost') / 1000000), 0)) ?>">0</span> jt</b><span>Biaya Servis</span></div>
                <div class="stat-mini"><b class="countup" data-target="<?= e(\App\Support\InventoryView::get($role_stats, 'warranty_covered')) ?>">0</b><span>Garansi Terdokumentasi</span></div>
            </div>
            <div class="rp-note">
                <i class="fa-solid fa-clipboard-check"></i>
                <span>Buka <b>Laporan &amp; Audit</b> untuk ekspor data verifikasi.</span>
            </div>
        </section>
        <?php endif; ?>
    </div>
</div>

@endsection


@section('extra_scripts')
<script>
/* ---------- Panduan persiapan (bisa ditutup) ---------- */
(function () {
    const guide = document.getElementById('setupGuide');
    if (!guide) return;
    const key = 'ai-setup-dismissed-' + (guide.dataset.user || 'guest');
    try { if (localStorage.getItem(key) === '1') guide.classList.add('hidden'); } catch (e) {}
    const dismiss = document.getElementById('setupDismiss');
    if (dismiss) dismiss.addEventListener('click', () => {
        guide.classList.add('hidden');
        try { localStorage.setItem(key, '1'); } catch (e) {}
    });
})();

/* ---------- Live clock & greeting ---------- */
(function () {
    const clockEl = document.getElementById('liveClock');
    const dateEl = document.getElementById('liveDate');
    const greetEl = document.getElementById('greetWord');
    const pad = n => String(n).padStart(2, '0');

    function tick() {
        const now = new Date();
        clockEl.textContent = pad(now.getHours()) + ':' + pad(now.getMinutes());
        dateEl.textContent = now.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
        const h = now.getHours();
        greetEl.textContent = h >= 5 && h < 11 ? 'pagi' : h < 15 ? 'siang' : h < 19 ? 'sore' : 'malam';
    }
    tick();
    setInterval(tick, 1000);
})();

/* ---------- Count-up numbers ---------- */
document.querySelectorAll('.countup').forEach(el => {
    const target = parseFloat(el.dataset.target || 0);
    const dec = parseInt(el.dataset.decimals || 0);
    const suffix = el.dataset.suffix || '';
    const dur = 1300, t0 = performance.now();
    const fmt = n => n.toLocaleString('id-ID', { minimumFractionDigits: dec, maximumFractionDigits: dec }) + suffix;
    const step = t => {
        const p = Math.min((t - t0) / dur, 1);
        const e = 1 - Math.pow(1 - p, 3);
        el.textContent = fmt(target * e);
        if (p < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
});

/* ---------- Gauge semikirkel ---------- */
(function () {
    const g = document.getElementById('healthGauge');
    if (!g) return;
    const len = g.getTotalLength();
    const pct = Math.min(parseFloat(g.dataset.pct || 0), 100);
    g.style.strokeDasharray = len;
    g.style.strokeDashoffset = len;
    requestAnimationFrame(() => requestAnimationFrame(() => {
        g.style.transition = 'stroke-dashoffset 1.3s cubic-bezier(.25,.8,.3,1)';
        g.style.strokeDashoffset = len * (1 - pct / 100);
    }));
})();

/* ---------- Animated bars ---------- */
setTimeout(() => {
    document.querySelectorAll('.bar-fill, .pct-fill').forEach(f => {
        f.style.width = (f.dataset.w || 0) + '%';
    });
}, 350);

/* ---------- Activity tabs ---------- */
document.querySelectorAll('.feed-tab').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.feed-tab').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        const showServis = btn.dataset.tab === 'servis';
        document.getElementById('feed-servis').classList.toggle('hidden', !showServis);
        document.getElementById('feed-mutasi').classList.toggle('hidden', showServis);
    });
});

/* ---------- Chart.js global styling (tema-sadar) ---------- */
const PRO = document.body.classList.contains('mc-pro');
const CYBER = document.body.classList.contains('mc-cyber');
const PIX = document.body.classList.contains('mc-pixel');
const PRO_DARK = PRO && document.documentElement.getAttribute('data-theme') === 'dark';
const CYBER_L = CYBER && document.body.classList.contains('cyber-light');
const DARK = !PRO && (document.documentElement.getAttribute('data-theme') === 'dark' || (CYBER && !CYBER_L));
// Palet neon Transhumanisme, versi gelap untuk mode terang agar kontras di kartu putih
const CY = CYBER_L ? {
    cyan: '#007C8A', orange: '#B4560A', magenta: '#C4164A', purple: '#6A4FD8', gray: '#7B8CA6',
    green: '#0E8F5F', yellow: '#8A6100', border: '#FFFFFF', track: '#DDE9F2',
    ink: '#33607A', grid: 'rgba(0,124,138,0.14)'
} : {
    cyan: '#00F0FF', orange: '#FF9E00', magenta: '#FF3E8A', purple: '#7A5CFF', gray: '#41506B',
    green: '#05FFA1', yellow: '#FCEE0A', border: '#0F1626', track: '#1C2740',
    ink: '#93A6C4', grid: 'rgba(0,240,255,0.10)'
};
Chart.defaults.font.family = PRO ? "'Inter', sans-serif" : (CYBER ? "'Rajdhani', sans-serif" : "'Pixelify Sans', sans-serif");
Chart.defaults.font.size = PRO ? 14 : 13;
Chart.defaults.color = PRO ? (PRO_DARK ? '#A5B7C8' : '#47566A') : (CYBER ? CY.ink : (DARK ? '#C6B28E' : '#5B4A34'));

const tooltipBase = PRO ? {
    backgroundColor: '#111C28',
    borderColor: '#111C28',
    borderWidth: 0,
    titleColor: '#FFFFFF',
    bodyColor: '#E2E8F0',
    padding: 12,
    cornerRadius: 8,
    titleFont: { weight: '700' },
    displayColors: true,
    boxPadding: 4
} : (CYBER ? {
    backgroundColor: CYBER_L ? '#FFFFFF' : '#0F1626',
    borderColor: CYBER_L ? 'rgba(0, 124, 138, 0.5)' : 'rgba(0, 240, 255, 0.5)',
    borderWidth: 1,
    titleColor: CY.cyan,
    bodyColor: CYBER_L ? '#33505F' : '#C8D6E8',
    padding: 12,
    cornerRadius: 4,
    titleFont: { weight: '700' },
    displayColors: true,
    boxPadding: 4
} : {
    backgroundColor: DARK ? '#302A22' : '#FFF4D6',
    borderColor: DARK ? '#17120D' : '#4A3828',
    borderWidth: 3,
    titleColor: DARK ? '#F0DFC0' : '#2A2118',
    bodyColor: DARK ? '#C6B28E' : '#5B4A34',
    padding: 12,
    cornerRadius: 0,
    titleFont: { weight: '700' },
    displayColors: true,
    boxPadding: 4
});

/* ---------- Status donut ---------- */
(function () {
    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: ['Aktif Digunakan', 'Sedang Diservis', 'Cadangan', 'Rusak', 'Afkir'],
            datasets: [{
                data: [
                    <?= e(\App\Support\InventoryView::get($status_counts, 'Aktif Digunakan')) ?>,
                    <?= e(\App\Support\InventoryView::get($status_counts, 'Sedang Diservis')) ?>,
                    <?= e(\App\Support\InventoryView::get($status_counts, 'Cadangan')) ?>,
                    <?= e(\App\Support\InventoryView::get($status_counts, 'Rusak')) ?>,
                    <?= e(\App\Support\InventoryView::get($status_counts, 'Afkir')) ?>
                ],
                backgroundColor: PRO ? (PRO_DARK ? ['#2F9463', '#C96A28', '#C8971F', '#D9605A', '#4E5F71'] : ['#1E7A46', '#C05A18', '#B07A0A', '#B02A1E', '#5F6E82']) : (CYBER ? [CY.cyan, CY.orange, CY.purple, CY.magenta, CY.gray] : ['#5D8E3E', '#C97832', '#E0B84B', '#A94438', '#8B8B83']),
                borderColor: PRO ? (PRO_DARK ? '#1B2530' : '#FFFFFF') : (CYBER ? CY.border : (DARK ? '#1C1813' : '#4A3828')),
                borderWidth: 2,
                borderRadius: PIX ? 0 : 6,
                spacing: 2,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: { display: false },
                tooltip: Object.assign({}, tooltipBase, {
                    callbacks: { label: item => ' ' + item.label + ': ' + item.parsed + ' unit' }
                })
            }
        }
    });
})();

/* ---------- Mini donuts (share vs sisa) ---------- */
function miniDonut(id, pct, color) {
    new Chart(document.getElementById(id), {
        type: 'doughnut',
        data: {
            datasets: [{
                data: [pct, Math.max(100 - pct, 0)],
                backgroundColor: [color, PRO ? (PRO_DARK ? '#26313D' : '#E2E8F0') : (CYBER ? CY.track : (DARK ? '#282721' : '#B49A6B'))],
                borderColor: PRO ? (PRO_DARK ? '#1B2530' : '#FFFFFF') : (CYBER ? CY.border : (DARK ? '#1C1813' : '#4A3828')),
                borderWidth: 2,
                borderRadius: PIX ? 0 : 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '68%',
            plugins: { legend: { display: false }, tooltip: { enabled: false } }
        }
    });
}
miniDonut('mdAktif', <?= e(round($health_pct, 1)) ?>, PRO ? (PRO_DARK ? '#4FB07C' : '#1E7A46') : (CYBER ? CY.cyan : '#5D8E3E'));
miniDonut('mdCadangan', <?= e(round($backup_pct, 1)) ?>, PRO ? (PRO_DARK ? '#E0B84B' : '#B07A0A') : (CYBER ? CY.orange : '#E0B84B'));
miniDonut('mdTindakan', <?= e(round($action_pct, 1)) ?>, PRO ? (PRO_DARK ? '#F08375' : '#B02A1E') : (CYBER ? CY.magenta : '#A94438'));

/* ---------- Sparkline biaya servis ---------- */
(function () {
    const cost = <?= \App\Support\InventoryView::json(\App\Support\InventoryView::get($trend, 'cost')) ?>;
    const labels = <?= \App\Support\InventoryView::json(\App\Support\InventoryView::get($trend, 'labels')) ?>;
    const ctx = document.getElementById('sparkChart');
    const grad = ctx.getContext('2d').createLinearGradient(0, 0, 0, 70);
    if (PRO) {
        grad.addColorStop(0, PRO_DARK ? 'rgba(224, 123, 51, 0.35)' : 'rgba(192, 90, 24, 0.25)');
        grad.addColorStop(1, 'rgba(224, 123, 51, 0.02)');
    } else if (CYBER) {
        grad.addColorStop(0, CYBER_L ? 'rgba(180, 86, 10, 0.28)' : 'rgba(255, 158, 0, 0.30)');
        grad.addColorStop(1, CYBER_L ? 'rgba(180, 86, 10, 0.02)' : 'rgba(255, 158, 0, 0.02)');
    } else {
        grad.addColorStop(0, 'rgba(201, 120, 50, 0.45)');
        grad.addColorStop(1, 'rgba(201, 120, 50, 0.02)');
    }
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels.slice(-6),
            datasets: [{ data: cost.slice(-6), borderColor: PRO ? (PRO_DARK ? '#E07B33' : '#C05A18') : (CYBER ? CY.orange : '#C97832'), backgroundColor: grad, fill: true, tension: PIX ? 0 : 0.35, borderWidth: PIX ? 3 : 2.5, pointRadius: 3, pointStyle: PIX ? 'rect' : 'circle' }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: Object.assign({}, tooltipBase, {
                    callbacks: { label: item => ' Rp ' + item.parsed.y.toLocaleString('id-ID') }
                })
            },
            scales: { x: { display: false }, y: { display: false, beginAtZero: true } }
        }
    });
})();

/* ---------- Tren utama: area kuning + garis oranye ---------- */
(function () {
    const ctx = document.getElementById('waveChart').getContext('2d');
    const full = {
        labels: <?= \App\Support\InventoryView::json(\App\Support\InventoryView::get($trend, 'labels')) ?>,
        assets: <?= \App\Support\InventoryView::json(\App\Support\InventoryView::get($trend, 'assets')) ?>,
        cost: <?= \App\Support\InventoryView::json(\App\Support\InventoryView::get($trend, 'cost')) ?>
    };

    const gradYellow = ctx.createLinearGradient(0, 0, 0, 260);
    if (PRO) {
        gradYellow.addColorStop(0, PRO_DARK ? 'rgba(79, 176, 124, 0.40)' : 'rgba(30, 122, 70, 0.30)');
        gradYellow.addColorStop(1, PRO_DARK ? 'rgba(79, 176, 124, 0.04)' : 'rgba(30, 122, 70, 0.03)');
    } else if (CYBER) {
        gradYellow.addColorStop(0, CYBER_L ? 'rgba(0, 124, 138, 0.26)' : 'rgba(0, 240, 255, 0.28)');
        gradYellow.addColorStop(1, CYBER_L ? 'rgba(0, 124, 138, 0.02)' : 'rgba(0, 240, 255, 0.02)');
    } else {
        gradYellow.addColorStop(0, 'rgba(93, 142, 62, 0.75)');
        gradYellow.addColorStop(1, 'rgba(93, 142, 62, 0.10)');
    }

    const slice = n => ({
        labels: full.labels.slice(-n),
        assets: full.assets.slice(-n),
        cost: full.cost.slice(-n)
    });

    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: slice(6).labels,
            datasets: [
                {
                    label: 'Aset Baru',
                    data: slice(6).assets,
                    borderColor: PRO ? (PRO_DARK ? '#4FB07C' : '#1E7A46') : (CYBER ? CY.cyan : '#3F672D'),
                    backgroundColor: gradYellow,
                    fill: true,
                    tension: PIX ? 0 : 0.35,
                    borderWidth: PIX ? 3 : 2.5,
                    pointRadius: 4,
                    pointStyle: PIX ? 'rect' : 'circle',
                    pointHoverRadius: 6,
                    pointHoverBackgroundColor: PRO ? (PRO_DARK ? '#4FB07C' : '#1E7A46') : (CYBER ? CY.cyan : '#5D8E3E'),
                    yAxisID: 'y',
                    order: 1
                },
                {
                    label: 'Biaya Servis (Rp)',
                    data: slice(6).cost,
                    borderColor: PRO ? (PRO_DARK ? '#E07B33' : '#C05A18') : (CYBER ? CY.orange : '#C97832'),
                    backgroundColor: 'transparent',
                    fill: false,
                    tension: PIX ? 0 : 0.35,
                    borderWidth: PIX ? 3 : 2.5,
                    borderDash: PIX ? [7, 5] : [],
                    pointRadius: 4,
                    pointStyle: PIX ? 'rect' : 'circle',
                    pointHoverRadius: 6,
                    pointHoverBackgroundColor: PRO ? (PRO_DARK ? '#E07B33' : '#C05A18') : (CYBER ? CY.orange : '#C97832'),
                    yAxisID: 'y1',
                    order: 0
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: false },
                tooltip: Object.assign({}, tooltipBase, {
                    callbacks: {
                        label: item => item.dataset.yAxisID === 'y1'
                            ? ' Biaya Servis: Rp ' + item.parsed.y.toLocaleString('id-ID')
                            : ' Aset Baru: ' + item.parsed.y + ' unit'
                    }
                })
            },
            scales: {
                x: { grid: { display: false }, border: { display: false }, ticks: { font: { size: PRO ? 13 : 11 } } },
                y: {
                    position: 'left',
                    beginAtZero: true,
                    grace: PRO ? '10%' : undefined,
                    grid: { color: PRO ? (PRO_DARK ? 'rgba(165,183,200,0.16)' : 'rgba(29,95,168,0.14)') : (CYBER ? CY.grid : (DARK ? 'rgba(198,178,142,0.12)' : 'rgba(74,56,40,0.14)')), borderDash: PIX ? [4, 4] : [] },
                    border: { display: false },
                    ticks: { precision: 0, font: { size: PRO ? 13 : 11 } }
                },
                y1: {
                    position: 'right',
                    beginAtZero: true,
                    grace: PRO ? '10%' : undefined,
                    grid: { drawOnChartArea: false },
                    border: { display: false },
                    ticks: {
                        precision: 0,
                        font: { size: PRO ? 13 : 11 },
                        callback: v => (v >= 1000000 ? (v / 1000000).toLocaleString('id-ID') + ' jt' : v.toLocaleString('id-ID'))
                    }
                }
            }
        }
    });

    document.querySelectorAll('#trendRange button').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('#trendRange button').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            const d = slice(parseInt(btn.dataset.range, 10));
            chart.data.labels = d.labels;
            chart.data.datasets[0].data = d.assets;
            chart.data.datasets[1].data = d.cost;
            chart.update();
        });
    });
})();
</script>

@endsection
