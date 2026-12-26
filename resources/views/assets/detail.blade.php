@extends('layout')


@section('title')Detail Aset <?= e(\App\Support\InventoryView::get($asset, 'asset_number')) ?>
@endsection


@section('content')
<div class="page-header">
    <div class="page-title-box">
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 4px; flex-wrap: wrap;">
            <h1><?= e(\App\Support\InventoryView::get($asset, 'brand')) ?> <?= e(\App\Support\InventoryView::get($asset, 'model')) ?></h1>
            <span class="code-tag" style="font-size: 14px;"><?= e(\App\Support\InventoryView::get($asset, 'asset_number')) ?></span>
            <?php if (((\App\Support\InventoryView::get($asset, 'status') == 'Aktif Digunakan'))): ?>
            <span class="badge-status badge-active">Aktif Digunakan</span>
            <?php elseif (((\App\Support\InventoryView::get($asset, 'status') == 'Sedang Diservis'))): ?>
            <span class="badge-status badge-service">Sedang Diservis</span>
            <?php elseif (((\App\Support\InventoryView::get($asset, 'status') == 'Cadangan'))): ?>
            <span class="badge-status badge-backup">Cadangan</span>
            <?php elseif (((\App\Support\InventoryView::get($asset, 'status') == 'Rusak'))): ?>
            <span class="badge-status badge-broken">Rusak</span>
            <?php else: ?>
            <span class="badge-status badge-afkir">Afkir</span>
            <?php endif; ?>
        </div>
        <p>Kategori: <strong><?= e(\App\Support\InventoryView::get($asset, 'category_name')) ?></strong> | Serial Number: <strong><?= e(\App\Support\InventoryView::get($asset, 'serial_number')) ?></strong></p>
    </div>
    <div class="page-actions">
        <a href="<?= e(route('assets_list', [])) ?>" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>
        <button type="button" class="btn btn-secondary" onclick="window.print()">
            <i class="fa-solid fa-print"></i> Cetak Lembar Aset
        </button>
        <?php if ((\App\Support\InventoryView::contains($user_perms, 'assets'))): ?>
        <a href="<?= e(route('asset_edit', ['id' => \App\Support\InventoryView::get($asset, 'id')])) ?>" class="btn btn-primary">
            <i class="fa-solid fa-pen-to-square"></i> Edit Aset
        </a>
        <?php if (in_array(auth()->user()->role, ['Super Admin','Admin'], true)): ?><form method="POST" action="<?= e(route('asset_delete', ['id' => \App\Support\InventoryView::get($asset, 'id')])) ?>" onsubmit="return confirm('Hapus aset ini secara permanen?')" style="display: inline;">
            <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
            <button type="submit" class="btn btn-danger">
                <i class="fa-solid fa-trash"></i> Hapus
            </button>
        </form><?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<!-- INFORMASI UTAMA & QR STIKER (UI-05) -->
<div class="detail-grid">
    <!-- INFORMASI TEKNIS & LOKASI -->
    <div class="card" style="margin-bottom: 0;">
        <div class="card-header">
            <span class="card-title"><i class="fa-solid fa-circle-info text-primary"></i> Spesifikasi & Penempatan Fisik</span>
        </div>
        <div class="card-body">
            <div class="detail-fields">
                <div>
                    <label class="form-text">PABRIKAN / MERK</label>
                    <div style="font-weight: 600; color: var(--slate-900);"><?= e(\App\Support\InventoryView::get($asset, 'brand')) ?></div>
                </div>
                <div>
                    <label class="form-text">MODEL / TIPE</label>
                    <div style="font-weight: 600; color: var(--slate-900);"><?= e(\App\Support\InventoryView::get($asset, 'model')) ?></div>
                </div>
                <div>
                    <label class="form-text">SERIAL NUMBER (PABRIK)</label>
                    <div class="code-tag" style="display: inline-block;"><?= e(\App\Support\InventoryView::get($asset, 'serial_number')) ?></div>
                </div>
                <div>
                    <label class="form-text">KATEGORI PERANGKAT</label>
                    <div style="font-weight: 600;"><?= e(\App\Support\InventoryView::get($asset, 'category_name')) ?> (<?= e(\App\Support\InventoryView::get($asset, 'category_code')) ?>)</div>
                </div>
                <div>
                    <label class="form-text">LOKASI PENEMPATAN</label>
                    <div style="font-weight: 600;"><i class="fa-solid fa-location-dot text-danger"></i> <?= e((\App\Support\InventoryView::get($asset, 'location_name') ?: '-')) ?> (<?= e((\App\Support\InventoryView::get($asset, 'location_type') ?: '-')) ?>)</div>
                </div>
                <div>
                    <label class="form-text">PENANGGUNG JAWAB (PIC)</label>
                    <div style="font-weight: 600;"><i class="fa-solid fa-user text-primary"></i> <?= e((\App\Support\InventoryView::get($asset, 'pic_name') ?: '-')) ?></div>
                    <small class="text-muted"><?= e((\App\Support\InventoryView::get($asset, 'department_or_client') ?: '')) ?> <?php if (\App\Support\InventoryView::get($asset, 'pic_phone')): ?>(Telp: <?= e(\App\Support\InventoryView::get($asset, 'pic_phone')) ?>)<?php endif; ?></small>
                </div>
                <div>
                    <label class="form-text">TANGGAL PEMBELIAN</label>
                    <div style="font-weight: 600;"><?= e((\App\Support\InventoryView::get($asset, 'purchase_date') ?: 'Belum dicatat')) ?></div>
                </div>
                <div>
                    <label class="form-text">NILAI PEROLEHAN</label>
                    <div style="font-weight: 700; color: var(--emerald-dark);">Rp <?= e(number_format((float)((\App\Support\InventoryView::get($asset, 'purchase_price') ?: 0)), 0, '.', ',')) ?></div>
                </div>
                <div>
                    <label class="form-text">MASA BERLAKU GARANSI</label>
                    <div style="font-weight: 600;"><?= e((\App\Support\InventoryView::get($asset, 'warranty_until') ?: 'Tidak Ada Data')) ?></div>
                </div>
                <div style="grid-column: span 2; background: var(--slate-50); padding: 12px; border-radius: 6px; border: 1px solid var(--slate-200);">
                    <label class="form-text">SPESIFIKASI DETAIL</label>
                    <div style="margin-top: 4px; white-space: pre-wrap;"><?= e((\App\Support\InventoryView::get($asset, 'specification') ?: 'Tidak ada catatan spesifikasi tambahan.')) ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- STIKER LABEL QR CODE (UI-05) -->
    <div class="card" style="margin-bottom: 0; text-align: center;">
        <div class="card-header">
            <span class="card-title"><i class="fa-solid fa-qrcode"></i> Label Barcode / QR</span>
        </div>
        <div class="card-body" style="display: flex; flex-direction: column; align-items: center; justify-content: center;">
            <div style="border: 2px dashed var(--slate-300); padding: 16px; border-radius: 8px; background: #FFFFFF; width: 100%; max-width: 240px;">
                <?php if (\App\Support\InventoryView::get($asset, 'photo_path')): ?>
                <img src="<?= e(asset('static/' . \App\Support\InventoryView::add('uploads/', \App\Support\InventoryView::get($asset, 'photo_path')))) ?>" alt="Foto Aset" style="width: 100%; max-height: 140px; object-fit: cover; border-radius: 4px; margin-bottom: 12px; border: 1px solid var(--slate-200);">
                <?php endif; ?>
                <div style="font-size: 11px; font-weight: 700; color: var(--slate-500); margin-bottom: 8px; letter-spacing: 0.05em;">PROPERTY OF ENTERPRISE</div>
                <img data-inventory-qr="<?= e(route('asset_tag', ['asset_number' => \App\Support\InventoryView::get($asset, 'asset_number')])) ?>" alt="QR Code" style="width: 168px; height: 168px; margin: 0 auto; display: block;">
                <div style="font-weight: 700; font-size: 13px; margin-top: 8px; color: var(--slate-900);"><?= e(\App\Support\InventoryView::get($asset, 'asset_number')) ?></div>
                <div style="font-size: 10px; color: var(--slate-500);">SN: <?= e(\App\Support\InventoryView::get($asset, 'serial_number')) ?></div>
            </div>
            <div style="margin-top: 16px; display: flex; gap: 8px;">
                <a data-inventory-qr="<?= e(route('asset_tag', ['asset_number' => \App\Support\InventoryView::get($asset, 'asset_number')])) ?>" download="QR_<?= e(\App\Support\InventoryView::get($asset, 'asset_number')) ?>.png" class="btn btn-secondary btn-sm">
                    <i class="fa-solid fa-download"></i> Unduh PNG
                </a>
                <button type="button" class="btn btn-primary btn-sm" onclick="window.print()">
                    <i class="fa-solid fa-print"></i> Cetak Stiker
                </button>
            </div>
        </div>
    </div>
</div>

<!-- TABS RIWAYAT: SERVIS & MUTASI (UI-05, NFR-02) -->
<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fa-solid fa-history"></i> Log Audit & Rekam Jejak Permanen</span>
        <div style="display: flex; gap: 8px;">
            <?php if (((\App\Support\InventoryView::contains($user_perms, 'maintenances')) && ((\App\Support\InventoryView::get($asset, 'status') != 'Sedang Diservis')))): ?>
            <a href="<?= e(route('maintenance_create', ['asset_id' => \App\Support\InventoryView::get($asset, 'id')])) ?>" class="btn btn-secondary btn-sm">
                <i class="fa-solid fa-wrench"></i> Catat Servis
            </a>
            <?php endif; ?>
            <?php if ((\App\Support\InventoryView::contains($user_perms, 'mutations'))): ?>
            <a href="<?= e(route('mutation_create', [])) ?>" class="btn btn-secondary btn-sm">
                <i class="fa-solid fa-arrows-split-up-and-left"></i> Mutasi Unit
            </a>
            <?php endif; ?>
        </div>
    </div>

    <div class="card-body">
        <h5 style="font-size: 14px; font-weight: 700; margin-bottom: 12px; color: var(--slate-800);">Riwayat Pemeliharaan & Servis Teknis</h5>
        <div class="table-responsive" style="margin-bottom: 24px;">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Tanggal Mulai</th>
                        <th>Kronologi Kendala</th>
                        <th>Tindakan Teknis</th>
                        <th>Vendor / Pelaksana</th>
                        <th>Biaya (Rp)</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $sequence15 = \App\Support\InventoryView::asArray($maintenances); $index15 = 0; ?><?php if ($sequence15): ?><?php foreach ($sequence15 as $m): $loop = ["index0" => $index15, "index" => ++$index15]; ?>
                    <tr>
                        <td><?= e(\App\Support\InventoryView::truncate(strval(\App\Support\InventoryView::get($m, 'started_at')), 10, true, '')) ?></td>
                        <td><?= e(\App\Support\InventoryView::get($m, 'chronology')) ?></td>
                        <td><?= e((\App\Support\InventoryView::get($m, 'action') ?: '-')) ?></td>
                        <td><?= e((\App\Support\InventoryView::get($m, 'vendor') ?: 'Internal IT')) ?></td>
                        <td style="font-weight: 600;">Rp <?= e(number_format((float)((\App\Support\InventoryView::get($m, 'cost') ?: 0)), 0, '.', ',')) ?></td>
                        <td>
                            <?php if (((\App\Support\InventoryView::get($m, 'status') == 'Sedang Diservis'))): ?>
                            <span class="badge-status badge-service">Sedang Diservis</span>
                            <?php else: ?>
                            <span class="badge-status badge-active">Selesai</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?><?php else: ?>
                    <tr><td colspan="6" class="text-center p-3 text-muted">Belum ada riwayat perbaikan pada perangkat ini.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <h5 style="font-size: 14px; font-weight: 700; margin-bottom: 12px; color: var(--slate-800);">Riwayat Mutasi & Dokumen BAST</h5>
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>No. BAST</th>
                        <th>Tanggal Efektif</th>
                        <th>Lokasi Asal &rarr; Tujuan</th>
                        <th>PIC Asal &rarr; Penerima</th>
                        <th>Alasan Perpindahan</th>
                        <th>Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $sequence16 = \App\Support\InventoryView::asArray($mutations); $index16 = 0; ?><?php if ($sequence16): ?><?php foreach ($sequence16 as $mt): $loop = ["index0" => $index16, "index" => ++$index16]; ?>
                    <tr>
                        <td>
                            <a href="<?= e(route('mutation_bast', ['id' => \App\Support\InventoryView::get($mt, 'id')])) ?>" class="code-tag" style="text-decoration: none;">
                                <?= e(\App\Support\InventoryView::get($mt, 'bast_number')) ?>
                            </a>
                        </td>
                        <td><?= e(\App\Support\InventoryView::get($mt, 'effective_date')) ?></td>
                        <td><?= e((\App\Support\InventoryView::get($mt, 'from_loc_name') ?: '-')) ?> &rarr; <strong><?= e(\App\Support\InventoryView::get($mt, 'to_loc_name')) ?></strong></td>
                        <td><?= e((\App\Support\InventoryView::get($mt, 'from_pic_name') ?: '-')) ?> &rarr; <strong><?= e(\App\Support\InventoryView::get($mt, 'to_pic_name')) ?></strong></td>
                        <td><?= e(\App\Support\InventoryView::get($mt, 'reason')) ?></td>
                        <td><?= e(\App\Support\InventoryView::get($mt, 'creator_name')) ?></td>
                    </tr>
                    <?php endforeach; ?><?php else: ?>
                    <tr><td colspan="6" class="text-center p-3 text-muted">Perangkat ini belum pernah mengalami mutasi penempatan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
