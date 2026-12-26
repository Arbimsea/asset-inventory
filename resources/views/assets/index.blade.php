@extends('layout')


@section('title')Katalog Data Aset
@endsection


@section('content')
<div class="page-header">
    <div class="page-title-box">
        <h1>Katalog Data Aset IT</h1>
        <p>Semua perangkat yang tercatat ada di sini. Klik <strong>Tambah Aset</strong> untuk mendata perangkat baru.</p>
    </div>
    <div class="page-actions">
        <?php if ((\App\Support\InventoryView::contains($user_perms, 'assets'))): ?>
        <a href="<?= e(route('asset_create', [])) ?>" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Tambah Aset
        </a>
        <?php endif; ?>
        <?php if ((\App\Support\InventoryView::contains($user_perms, 'assets'))): ?>
        <a href="<?= e(route('assets_labels', [])) ?>" class="btn btn-secondary">
            <i class="fa-solid fa-tags"></i> Cetak Label Stiker
        </a>
        <?php endif; ?>
        <?php if ((\App\Support\InventoryView::contains($user_perms, 'reports'))): ?>
        <a href="<?= e(route('export_excel', [])) ?>" class="btn btn-secondary">
            <i class="fa-solid fa-file-excel text-success"></i> Ekspor Excel
        </a>
        <?php endif; ?>
    </div>
</div>

<?php $has_filters = ((($search ?: $selected_cat) ?: $selected_status) ?: $selected_loc); ?>
<div class="card">
    <!-- FILTERS TOOLBAR (UI-04) -->
    <?php if (($assets ?: $has_filters)): ?>
    <form method="GET" action="<?= e(route('assets_list', [])) ?>" class="table-toolbar">
        <div style="flex: 1; min-width: 200px;">
            <input type="text" name="search" class="filter-input" style="width: 100%;" 
                   placeholder="Cari kode aset, serial number, brand, atau PIC..." value="<?= e($search) ?>">
        </div>

        <div>
            <select name="category" class="filter-select" onchange="this.form.submit()">
                <option value="">-- Semua Kategori --</option>
                <?php $sequence12 = \App\Support\InventoryView::asArray($categories); $index12 = 0; ?><?php foreach ($sequence12 as $c): $loop = ["index0" => $index12, "index" => ++$index12]; ?>
                <option value="<?= e(\App\Support\InventoryView::get($c, 'id')) ?>" <?php if ((($selected_cat == strval(\App\Support\InventoryView::get($c, 'id'))))): ?>selected<?php endif; ?>><?= e(\App\Support\InventoryView::get($c, 'name')) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <select name="status" class="filter-select" onchange="this.form.submit()">
                <option value="">-- Semua Status --</option>
                <option value="Aktif Digunakan" <?php if ((($selected_status == 'Aktif Digunakan'))): ?>selected<?php endif; ?>>Aktif Digunakan</option>
                <option value="Sedang Diservis" <?php if ((($selected_status == 'Sedang Diservis'))): ?>selected<?php endif; ?>>Sedang Diservis</option>
                <option value="Cadangan" <?php if ((($selected_status == 'Cadangan'))): ?>selected<?php endif; ?>>Cadangan</option>
                <option value="Rusak" <?php if ((($selected_status == 'Rusak'))): ?>selected<?php endif; ?>>Rusak</option>
                <option value="Afkir" <?php if ((($selected_status == 'Afkir'))): ?>selected<?php endif; ?>>Afkir</option>
            </select>
        </div>

        <div>
            <select name="location" class="filter-select" onchange="this.form.submit()">
                <option value="">-- Semua Lokasi --</option>
                <?php $sequence13 = \App\Support\InventoryView::asArray($locations); $index13 = 0; ?><?php foreach ($sequence13 as $l): $loop = ["index0" => $index13, "index" => ++$index13]; ?>
                <option value="<?= e(\App\Support\InventoryView::get($l, 'id')) ?>" <?php if ((($selected_loc == strval(\App\Support\InventoryView::get($l, 'id'))))): ?>selected<?php endif; ?>><?= e(\App\Support\InventoryView::get($l, 'name')) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-secondary btn-sm">
            <i class="fa-solid fa-filter"></i> Filter
        </button>
        <?php if (((($search ?: $selected_cat) ?: $selected_status) ?: $selected_loc)): ?>
        <a href="<?= e(route('assets_list', [])) ?>" class="btn btn-secondary btn-sm" title="Reset filter">
            <i class="fa-solid fa-rotate-left"></i> Reset
        </a>
        <?php endif; ?>
    </form>
    <?php endif; ?>

    <!-- DATA TABLE (UI-04) -->
    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>No. Inventaris</th>
                    <th>Perangkat & Spesifikasi</th>
                    <th>Serial Number</th>
                    <th>Kategori</th>
                    <th>Lokasi & PIC</th>
                    <th>Status</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $sequence14 = \App\Support\InventoryView::asArray($assets); $index14 = 0; ?><?php if ($sequence14): ?><?php foreach ($sequence14 as $a): $loop = ["index0" => $index14, "index" => ++$index14]; ?>
                <tr>
                    <td>
                        <a href="<?= e(route('asset_detail', ['id' => \App\Support\InventoryView::get($a, 'id')])) ?>" class="code-tag" style="text-decoration: none; color: var(--blue-accent);">
                            <?= e(\App\Support\InventoryView::get($a, 'asset_number')) ?>
                        </a>
                    </td>
                    <td>
                        <strong style="color: var(--slate-900);"><?= e(\App\Support\InventoryView::get($a, 'brand')) ?> <?= e(\App\Support\InventoryView::get($a, 'model')) ?></strong>
                        <div class="small text-muted" style="max-width: 260px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            <?= e((\App\Support\InventoryView::get($a, 'specification') ?: '-')) ?>
                        </div>
                    </td>
                    <td><span class="code-tag"><?= e(\App\Support\InventoryView::get($a, 'serial_number')) ?></span></td>
                    <td><span style="font-size: 12.5px; font-weight: 500;"><?= e(\App\Support\InventoryView::get($a, 'category_name')) ?></span></td>
                    <td>
                        <div style="font-size: 13px; font-weight: 600;"><i class="fa-solid fa-user text-muted"></i> <?= e((\App\Support\InventoryView::get($a, 'pic_name') ?: 'Belum Ditugaskan')) ?></div>
                        <div class="small text-muted"><i class="fa-solid fa-location-dot"></i> <?= e((\App\Support\InventoryView::get($a, 'location_name') ?: 'Tanpa Lokasi')) ?></div>
                    </td>
                    <td>
                        <?php if (((\App\Support\InventoryView::get($a, 'status') == 'Aktif Digunakan'))): ?>
                        <span class="badge-status badge-active">Aktif Digunakan</span>
                        <?php elseif (((\App\Support\InventoryView::get($a, 'status') == 'Sedang Diservis'))): ?>
                        <span class="badge-status badge-service">Sedang Diservis</span>
                        <?php elseif (((\App\Support\InventoryView::get($a, 'status') == 'Cadangan'))): ?>
                        <span class="badge-status badge-backup">Cadangan</span>
                        <?php elseif (((\App\Support\InventoryView::get($a, 'status') == 'Rusak'))): ?>
                        <span class="badge-status badge-broken">Rusak</span>
                        <?php else: ?>
                        <span class="badge-status badge-afkir">Afkir</span>
                        <?php endif; ?>
                    </td>
                    <td style="text-align: right; white-space: nowrap;">
                        <a href="<?= e(route('asset_detail', ['id' => \App\Support\InventoryView::get($a, 'id')])) ?>" class="btn btn-secondary btn-sm" title="Lihat Detail" aria-label="Lihat detail aset <?= e(\App\Support\InventoryView::get($a, 'asset_number')) ?>">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                        <button type="button" class="btn btn-secondary btn-sm" onclick='showQrModal(<?= \App\Support\InventoryView::json(\App\Support\InventoryView::get($a, 'asset_number')) ?>, <?= \App\Support\InventoryView::json((\App\Support\InventoryView::get($a, 'brand') . ' ' . \App\Support\InventoryView::get($a, 'model'))) ?>, <?= \App\Support\InventoryView::json(route('asset_tag', ['asset_number'=>\App\Support\InventoryView::get($a, 'asset_number')])) ?>)' title="Cetak QR Code" aria-label="Cetak label QR <?= e(\App\Support\InventoryView::get($a, 'asset_number')) ?>">
                            <i class="fa-solid fa-qrcode"></i>
                        </button>
                        <?php if ((\App\Support\InventoryView::contains($user_perms, 'assets'))): ?>
                        <a href="<?= e(route('asset_edit', ['id' => \App\Support\InventoryView::get($a, 'id')])) ?>" class="btn btn-secondary btn-sm" title="Edit Data" aria-label="Edit data aset <?= e(\App\Support\InventoryView::get($a, 'asset_number')) ?>">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <?php endif; ?>
                        <?php if (((\App\Support\InventoryView::contains($user_perms, 'maintenances')) && ((\App\Support\InventoryView::get($a, 'status') != 'Sedang Diservis')))): ?>
                        <a href="<?= e(route('maintenance_create', ['asset_id' => \App\Support\InventoryView::get($a, 'id')])) ?>" class="btn btn-secondary btn-sm" title="Servis Aset Ini" aria-label="Buat tiket servis untuk <?= e(\App\Support\InventoryView::get($a, 'asset_number')) ?>">
                            <i class="fa-solid fa-wrench text-amber-warning"></i>
                        </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?><?php else: ?>
                <tr>
                    <td colspan="7">
                        <?php if ($has_filters): ?>
                        <div class="empty-state">
                            <div class="empty-icon"><i class="fa-solid fa-magnifying-glass"></i></div>
                            <h3>Tidak ada aset yang cocok</h3>
                            <p>Coba kata kunci lain, atau hapus filter yang sedang aktif.</p>
                            <div class="empty-actions">
                                <a href="<?= e(route('assets_list', [])) ?>" class="btn btn-secondary">
                                    <i class="fa-solid fa-rotate-left"></i> Reset Filter
                                </a>
                            </div>
                        </div>
                        <?php else: ?>
                        <div class="empty-state">
                            <div class="empty-icon"><i class="fa-solid fa-box-open"></i></div>
                            <h3>Belum ada aset terdaftar</h3>
                            <p>Data aset adalah catatan semua perangkat IT: PC, laptop, printer, switch, router, dan access point. Mulai dengan menambahkan perangkat pertama.</p>
                            <div class="empty-actions">
                                <?php if ((\App\Support\InventoryView::contains($user_perms, 'assets'))): ?>
                                <a href="<?= e(route('asset_create', [])) ?>" class="btn btn-primary">
                                    <i class="fa-solid fa-plus"></i> Tambah Aset Pertama
                                </a>
                                <?php endif; ?>
                                <?php if ((\App\Support\InventoryView::contains($user_perms, 'locations'))): ?>
                                <a href="<?= e(route('locations_manage', [])) ?>" class="btn btn-secondary">
                                    <i class="fa-solid fa-location-dot"></i> Atur Lokasi &amp; PIC
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if ($assets): ?>
    <details class="help-details">
        <summary>
            <i class="fa-regular fa-circle-question"></i> Apa arti ikon di kolom Aksi?
            <i class="fa-solid fa-chevron-down chev"></i>
        </summary>
        <div class="help-details-body">
            <span><i class="fa-solid fa-eye"></i> Lihat detail lengkap aset</span>
            <span><i class="fa-solid fa-qrcode"></i> Cetak label QR</span>
            <span><i class="fa-solid fa-pen-to-square"></i> Edit data aset</span>
            <span><i class="fa-solid fa-wrench"></i> Buat tiket servis</span>
        </div>
    </details>
    <?php endif; ?>
</div>

<!-- MODAL QR CODE PREVIEW (UI-05) -->
<div id="qrModal" class="modal-overlay hidden">
    <div class="modal-dialog" style="max-width: 380px; text-align: center;">
        <div class="modal-header">
            <h5 class="modal-title" id="modalQrTitle">Label QR Code Aset</h5>
            <button type="button" class="btn-close" onclick="closeModal('qrModal')">&times;</button>
        </div>
        <div class="modal-body" style="padding: 24px;">
            <p id="modalQrSub" class="small text-muted" style="margin-bottom: 16px;"></p>
            <div style="background: #FFFFFF; padding: 12px; border: 1px solid var(--slate-200); border-radius: 8px; display: inline-block;">
                <img id="modalQrImg" src="" alt="QR Code" style="width: 200px; height: 200px; display: block;">
            </div>
            <div style="margin-top: 16px; font-size: 11.5px; color: var(--slate-500);">
                Dapat dipindai langsung dengan kamera teknisi di lapangan untuk pelacakan cepat.
            </div>
        </div>
        <div class="modal-footer" style="justify-content: center;">
            <button type="button" class="btn btn-primary" onclick="window.print()">
                <i class="fa-solid fa-print"></i> Cetak Label Stiker
            </button>
            <button type="button" class="btn btn-secondary" onclick="closeModal('qrModal')">Tutup</button>
        </div>
    </div>
</div>

<script>
function showQrModal(code, model, imgUrl) {
    document.getElementById('modalQrTitle').innerText = code;
    document.getElementById('modalQrSub').innerText = model;
    window.renderInventoryQr(document.getElementById('modalQrImg'), imgUrl);
    openModal('qrModal');
}
</script>

@endsection
