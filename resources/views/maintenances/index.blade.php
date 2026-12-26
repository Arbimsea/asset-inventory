@extends('layout')


@section('title')Riwayat Servis & Maintenance
@endsection


@section('content')
<div class="page-header">
    <div class="page-title-box">
        <h1>Riwayat Servis & Tiket Pemeliharaan</h1>
        <p>Catat kerusakan dan perbaikan perangkat di sini. Tiket baru otomatis menandai aset sebagai <strong>Sedang Diservis</strong>.</p>
    </div>
    <div class="page-actions">
        <?php if ((\App\Support\InventoryView::contains($user_perms, 'maintenances'))): ?>
        <a href="<?= e(route('maintenance_create', [])) ?>" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Catat Tiket Servis Baru
        </a>
        <?php endif; ?>
    </div>
</div>

<div class="card">
    <?php if (($maintenances ?: $selected_status)): ?>
    <div class="table-toolbar">
        <div>
            <form method="GET" action="<?= e(route('maintenances_list', [])) ?>">
                <select name="status" class="filter-select" onchange="this.form.submit()">
                    <option value="">-- Semua Status Servis --</option>
                    <option value="Sedang Diservis" <?php if ((($selected_status == 'Sedang Diservis'))): ?>selected<?php endif; ?>>Sedang Diservis</option>
                    <option value="Selesai" <?php if ((($selected_status == 'Selesai'))): ?>selected<?php endif; ?>>Selesai</option>
                </select>
                <?php if ($selected_status): ?>
                <a href="<?= e(route('maintenances_list', [])) ?>" class="btn btn-secondary btn-sm" style="margin-left: 8px;">Reset</a>
                <?php endif; ?>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Aset Inventaris</th>
                    <th>Kronologi Gangguan</th>
                    <th>Tindakan / Solusi</th>
                    <th>Vendor / Teknisi</th>
                    <th>Biaya (Rp)</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $sequence28 = \App\Support\InventoryView::asArray($maintenances); $index28 = 0; ?><?php if ($sequence28): ?><?php foreach ($sequence28 as $m): $loop = ["index0" => $index28, "index" => ++$index28]; ?>
                <tr>
                    <td>
                        <a href="<?= e(route('asset_detail', ['id' => \App\Support\InventoryView::get($m, 'asset_id')])) ?>" class="code-tag" style="text-decoration: none;">
                            <?= e(\App\Support\InventoryView::get($m, 'asset_number')) ?>
                        </a>
                        <div style="font-weight: 600; color: var(--slate-900); font-size: 13px;"><?= e(\App\Support\InventoryView::get($m, 'brand')) ?> <?= e(\App\Support\InventoryView::get($m, 'model')) ?></div>
                        <small class="text-muted">SN: <?= e(\App\Support\InventoryView::get($m, 'serial_number')) ?></small>
                    </td>
                    <td style="max-width: 250px;">
                        <div><?= e(\App\Support\InventoryView::get($m, 'chronology')) ?></div>
                    </td>
                    <td style="max-width: 200px;">
                        <?= e((\App\Support\InventoryView::get($m, 'action') ?: \App\Support\InventoryView::identity('<span class="text-muted">Menunggu perbaikan...</span>'))) ?>
                    </td>
                    <td>
                        <div><strong><?= e(\App\Support\InventoryView::get($m, 'technician_name')) ?></strong></div>
                        <small class="text-muted"><?= e((\App\Support\InventoryView::get($m, 'vendor') ?: 'Internal')) ?></small>
                    </td>
                    <td style="font-weight: 600; color: var(--slate-900);">
                        Rp <?= e(number_format((float)((\App\Support\InventoryView::get($m, 'cost') ?: 0)), 0, '.', ',')) ?>
                    </td>
                    <td>
                        <div>Mulai: <?= e(\App\Support\InventoryView::truncate(strval(\App\Support\InventoryView::get($m, 'started_at')), 10, true, '')) ?></div>
                        <?php if (\App\Support\InventoryView::get($m, 'finished_at')): ?>
                        <small class="text-muted">Selesai: <?= e(\App\Support\InventoryView::truncate(strval(\App\Support\InventoryView::get($m, 'finished_at')), 10, true, '')) ?></small>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if (((\App\Support\InventoryView::get($m, 'status') == 'Sedang Diservis'))): ?>
                        <span class="badge-status badge-service">Sedang Diservis</span>
                        <?php else: ?>
                        <span class="badge-status badge-active">Selesai</span>
                        <?php endif; ?>
                    </td>
                    <td style="text-align: right; white-space: nowrap;">
                        <?php if ((((\App\Support\InventoryView::get($m, 'status') == 'Sedang Diservis')) && (\App\Support\InventoryView::contains($user_perms, 'maintenances')))): ?>
                        <button type="button" class="btn btn-success btn-sm" 
                                onclick='openCompleteModal(<?= \App\Support\InventoryView::json(\App\Support\InventoryView::get($m, 'id')) ?>, <?= \App\Support\InventoryView::json(\App\Support\InventoryView::get($m, 'asset_number')) ?>, <?= \App\Support\InventoryView::json((\App\Support\InventoryView::get($m, 'brand') . ' ' . \App\Support\InventoryView::get($m, 'model'))) ?>)'>
                            <i class="fa-solid fa-check"></i> Selesaikan
                        </button>
                        <?php endif; ?>
                        <a href="<?= e(route('asset_detail', ['id' => \App\Support\InventoryView::get($m, 'asset_id')])) ?>" class="btn btn-secondary btn-sm" title="Detail Unit">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?><?php else: ?>
                <tr>
                    <td colspan="8">
                        <?php if ($selected_status): ?>
                        <div class="empty-state">
                            <div class="empty-icon"><i class="fa-solid fa-magnifying-glass"></i></div>
                            <h3>Tidak ada tiket dengan status itu</h3>
                            <p>Belum ada tiket servis yang cocok dengan filter status saat ini.</p>
                            <div class="empty-actions">
                                <a href="<?= e(route('maintenances_list', [])) ?>" class="btn btn-secondary">
                                    <i class="fa-solid fa-rotate-left"></i> Tampilkan Semua Status
                                </a>
                            </div>
                        </div>
                        <?php elseif ((($asset_count == 0))): ?>
                        <div class="empty-state">
                            <div class="empty-icon"><i class="fa-solid fa-cubes-stacked"></i></div>
                            <h3>Belum ada aset untuk diservis</h3>
                            <p>Tiket servis selalu terhubung ke satu perangkat. Tambahkan aset terlebih dahulu, lalu buka tiket saat perangkat mengalami kerusakan.</p>
                            <div class="empty-actions">
                                <?php if ((\App\Support\InventoryView::contains($user_perms, 'assets'))): ?>
                                <a href="<?= e(route('asset_create', [])) ?>" class="btn btn-primary">
                                    <i class="fa-solid fa-plus"></i> Tambah Aset Dulu
                                </a>
                                <?php endif; ?>
                                <?php if ((\App\Support\InventoryView::contains($user_perms, 'locations'))): ?>
                                <a href="<?= e(route('locations_manage', [])) ?>" class="btn btn-secondary">
                                    <i class="fa-solid fa-location-dot"></i> Atur Lokasi &amp; PIC
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php else: ?>
                        <div class="empty-state">
                            <div class="empty-icon"><i class="fa-solid fa-wrench"></i></div>
                            <h3>Belum ada tiket servis</h3>
                            <p>Buat tiket saat perangkat rusak, perlu diperbaiki, atau dikirim ke vendor. Setelah selesai, tandai tiket agar status aset kembali diperbarui.</p>
                            <div class="empty-actions">
                                <a href="<?= e(route('maintenance_create', [])) ?>" class="btn btn-primary">
                                    <i class="fa-solid fa-plus"></i> Catat Tiket Servis
                                </a>
                            </div>
                        </div>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL SELESAIKAN SERVIS (BR-04) -->
<div id="completeModal" class="modal-overlay hidden">
    <div class="modal-dialog">
        <form id="completeForm" method="POST" action="">
            <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
            <div class="modal-header">
                <h5 class="modal-title">Selesaikan Servis Aset</h5>
                <button type="button" class="btn-close" onclick="closeModal('completeModal')">&times;</button>
            </div>
            <div class="modal-body">
                <p id="modalCompleteSub" class="small text-muted" style="margin-bottom: 16px;"></p>
                
                <div class="form-group" style="margin-bottom: 14px;">
                    <label class="form-label">Tindakan Teknis / Solusi yang Dikerjakan <span class="text-danger">*</span></label>
                    <textarea name="action" class="form-control" rows="2" placeholder="Contoh: Penggantian pasta termal, instal ulang OS, atau re-crimping kabel..." required></textarea>
                </div>

                <div class="form-group" style="margin-bottom: 14px;">
                    <label class="form-label">Vendor Eksternal / Pihak Ketiga</label>
                    <input type="text" name="vendor" class="form-control" placeholder="Contoh: Service Center Resmi Lenovo / Dikerjakan Internal">
                </div>

                <div class="form-group" style="margin-bottom: 14px;">
                    <label class="form-label">Total Biaya Perbaikan (Rp) <span class="text-danger">*</span></label>
                    <input type="number" name="cost" class="form-control" value="0" min="0" step="1000" required>
                    <span class="form-text">Isi 0 jika tidak memerlukan biaya (garansi / pembersihan rutin).</span>
                </div>

                <div class="form-group">
                    <label class="form-label">Status Aset Setelah Servis Selesai</label>
                    <select name="resulting_status" class="form-control">
                        <option value="Aktif Digunakan">Aktif Digunakan (Normal)</option>
                        <option value="Cadangan">Cadangan (Disimpan di Gudang)</option>
                        <option value="Rusak">Rusak (Tidak Dapat Diperbaiki)</option>
                        <option value="Afkir">Afkir (Penghapusan Aset)</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('completeModal')">Batal</button>
                <button type="submit" class="btn btn-success">
                    <i class="fa-solid fa-check"></i> Simpan & Perbarui Status
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openCompleteModal(id, code, model) {
    document.getElementById('completeForm').action = `/maintenances/${id}/complete`;
    document.getElementById('modalCompleteSub').innerText = `Aset: ${code} - ${model}`;
    openModal('completeModal');
}
</script>

@endsection
