@extends('layout')


@section('title')Mutasi Aset & BAST Digital
@endsection


@section('content')
<div class="page-header">
    <div class="page-title-box">
        <h1>Mutasi Aset & Berita Acara Serah Terima (BAST)</h1>
        <p>Gunakan halaman ini saat perangkat dipindahkan ke ruangan lain atau berganti penanggung jawab. Dokumen BAST dibuat otomatis.</p>
    </div>
    <div class="page-actions">
        <?php if ((\App\Support\InventoryView::contains($user_perms, 'mutations'))): ?>
        <a href="<?= e(route('mutation_create', [])) ?>" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Buat Mutasi Baru
        </a>
        <?php endif; ?>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Nomor BAST</th>
                    <th>Aset</th>
                    <th>Perpindahan Lokasi</th>
                    <th>Pergantian PIC</th>
                    <th>Alasan Mutasi</th>
                    <th>Tanggal</th>
                    <th>Petugas</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $sequence34 = \App\Support\InventoryView::asArray($mutations); $index34 = 0; ?><?php if ($sequence34): ?><?php foreach ($sequence34 as $m): $loop = ["index0" => $index34, "index" => ++$index34]; ?>
                <tr>
                    <td>
                        <a href="<?= e(route('mutation_bast', ['id' => \App\Support\InventoryView::get($m, 'id')])) ?>" class="code-tag" style="text-decoration: none; color: var(--blue-accent);">
                            <i class="fa-solid fa-file-contract"></i> <?= e(\App\Support\InventoryView::get($m, 'bast_number')) ?>
                        </a>
                    </td>
                    <td>
                        <a href="<?= e(route('asset_detail', ['id' => \App\Support\InventoryView::get($m, 'asset_id')])) ?>" style="font-weight: 600; text-decoration: none; color: var(--slate-900);">
                            <?= e(\App\Support\InventoryView::get($m, 'asset_number')) ?>
                        </a>
                        <div class="small text-muted"><?= e(\App\Support\InventoryView::get($m, 'brand')) ?> <?= e(\App\Support\InventoryView::get($m, 'model')) ?></div>
                    </td>
                    <td>
                        <span class="text-muted"><?= e((\App\Support\InventoryView::get($m, 'from_loc_name') ?: 'Awal')) ?></span>
                        <i class="fa-solid fa-arrow-right" style="font-size: 10px; margin: 0 4px; color: var(--blue-accent);"></i>
                        <strong><?= e(\App\Support\InventoryView::get($m, 'to_loc_name')) ?></strong>
                    </td>
                    <td>
                        <span class="text-muted"><?= e((\App\Support\InventoryView::get($m, 'from_pic_name') ?: 'Awal')) ?></span>
                        <i class="fa-solid fa-arrow-right" style="font-size: 10px; margin: 0 4px; color: var(--blue-accent);"></i>
                        <strong><?= e(\App\Support\InventoryView::get($m, 'to_pic_name')) ?></strong>
                    </td>
                    <td style="max-width: 200px;"><?= e(\App\Support\InventoryView::get($m, 'reason')) ?></td>
                    <td><small><?= e(\App\Support\InventoryView::get($m, 'effective_date')) ?></small></td>
                    <td><small><?= e(\App\Support\InventoryView::get($m, 'creator_name')) ?></small></td>
                    <td style="text-align: right; white-space: nowrap;">
                        <a href="<?= e(route('mutation_bast', ['id' => \App\Support\InventoryView::get($m, 'id')])) ?>" class="btn btn-secondary btn-sm" title="Lihat & Cetak BAST">
                            <i class="fa-solid fa-print"></i> BAST
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?><?php else: ?>
                <tr>
                    <td colspan="8">
                        <?php if ((($asset_count == 0))): ?>
                        <div class="empty-state">
                            <div class="empty-icon"><i class="fa-solid fa-cubes-stacked"></i></div>
                            <h3>Belum ada aset untuk dipindahkan</h3>
                            <p>Mutasi mencatat perpindahan satu perangkat. Tambahkan aset terlebih dahulu, lalu catat mutasinya di sini.</p>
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
                        <?php elseif (((($location_count == 0)) ?: (($pic_count == 0)))): ?>
                        <div class="empty-state">
                            <div class="empty-icon"><i class="fa-solid fa-location-dot"></i></div>
                            <h3>Lengkapi Lokasi &amp; PIC terlebih dahulu</h3>
                            <p>Untuk memindahkan aset, sistem membutuhkan minimal satu lokasi tujuan dan satu PIC penerima.</p>
                            <div class="empty-actions">
                                <a href="<?= e(route('locations_manage', [])) ?>" class="btn btn-primary">
                                    <i class="fa-solid fa-plus"></i> Atur Lokasi &amp; PIC
                                </a>
                            </div>
                        </div>
                        <?php else: ?>
                        <div class="empty-state">
                            <div class="empty-icon"><i class="fa-solid fa-arrows-split-up-and-left"></i></div>
                            <h3>Belum ada riwayat mutasi</h3>
                            <p>Catat perpindahan perangkat antarruangan atau pergantian penanggung jawab. Setiap mutasi menghasilkan nomor BAST resmi.</p>
                            <div class="empty-actions">
                                <a href="<?= e(route('mutation_create', [])) ?>" class="btn btn-primary">
                                    <i class="fa-solid fa-plus"></i> Buat Mutasi Baru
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

@endsection
