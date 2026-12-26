@extends('layout')


@section('title')Laporan & Audit Inventaris
@endsection


@section('content')
<div class="page-header">
    <div class="page-title-box">
        <h1>Laporan & Audit Inventaris Aset</h1>
        <p>Ringkasan otomatis dari data aset, servis, dan mutasi. Halaman ini tidak perlu diisi manual.</p>
    </div>
    <div class="page-actions">
        <a href="<?= e(route('export_excel', [])) ?>" class="btn btn-success">
            <i class="fa-solid fa-file-excel"></i> Ekspor ke Excel (.xlsx)
        </a>
        <a href="<?= e(route('print_pdf_view', [])) ?>" target="_blank" class="btn btn-primary">
            <i class="fa-solid fa-file-pdf"></i> Pratinjau Cetak / PDF
        </a>
    </div>
</div>

<?php if ((!$assets)): ?>
<div class="guide-strip">
    <i class="fa-regular fa-lightbulb"></i>
    <div>
        <strong>Laporan masih kosong.</strong> Semua angka dan tabel di bawah terisi otomatis setelah ada data aset, servis, atau mutasi.
        <?php if ((\App\Support\InventoryView::contains($user_perms, 'assets'))): ?>
        Mulai dengan <a href="<?= e(route('asset_create', [])) ?>">menambahkan aset pertama</a>.
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<!-- REKAPITULASI DUA CARD -->
<div class="reports-duo">
    <!-- REKAP PER KONDISI STATUS -->
    <div class="card" style="margin-bottom: 0;">
        <div class="card-header">
            <span class="card-title"><i class="fa-solid fa-chart-pie text-primary"></i> Rekapitulasi Kondisi Operasional</span>
        </div>
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Status</th>
                        <th style="text-align: center;">Jumlah Unit</th>
                        <th style="text-align: right;">Estimasi Nilai (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $sequence29 = \App\Support\InventoryView::asArray($status_summary); $index29 = 0; ?><?php if ($sequence29): ?><?php foreach ($sequence29 as $s): $loop = ["index0" => $index29, "index" => ++$index29]; ?>
                    <tr>
                        <td>
                            <?php if (((\App\Support\InventoryView::get($s, 'status') == 'Aktif Digunakan'))): ?>
                            <span class="badge-status badge-active">Aktif Digunakan</span>
                            <?php elseif (((\App\Support\InventoryView::get($s, 'status') == 'Sedang Diservis'))): ?>
                            <span class="badge-status badge-service">Sedang Diservis</span>
                            <?php elseif (((\App\Support\InventoryView::get($s, 'status') == 'Cadangan'))): ?>
                            <span class="badge-status badge-backup">Cadangan</span>
                            <?php elseif (((\App\Support\InventoryView::get($s, 'status') == 'Rusak'))): ?>
                            <span class="badge-status badge-broken">Rusak</span>
                            <?php else: ?>
                            <span class="badge-status badge-afkir">Afkir</span>
                            <?php endif; ?>
                        </td>
                        <td style="text-align: center; font-weight: 700;"><?= e(\App\Support\InventoryView::get($s, 'count')) ?></td>
                        <td style="text-align: right; font-weight: 600;">Rp <?= e(number_format((float)(\App\Support\InventoryView::get($s, 'total_value')), 0, '.', ',')) ?></td>
                    </tr>
                    <?php endforeach; ?><?php else: ?>
                    <tr>
                        <td colspan="3" class="text-center p-3 text-muted">Belum ada aset terdaftar.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- REKAP PER KATEGORI -->
    <div class="card" style="margin-bottom: 0;">
        <div class="card-header">
            <span class="card-title"><i class="fa-solid fa-layer-group text-primary"></i> Sebaran 6 Kategori Perangkat</span>
        </div>
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Kategori</th>
                        <th style="text-align: center;">Jumlah Unit</th>
                        <th style="text-align: right;">Total Nilai (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $sequence30 = \App\Support\InventoryView::asArray($category_summary); $index30 = 0; ?><?php foreach ($sequence30 as $c): $loop = ["index0" => $index30, "index" => ++$index30]; ?>
                    <tr>
                        <td><strong><?= e(\App\Support\InventoryView::get($c, 'category_name')) ?></strong></td>
                        <td style="text-align: center; font-weight: 700;"><?= e(\App\Support\InventoryView::get($c, 'count')) ?></td>
                        <td style="text-align: right; font-weight: 600;">Rp <?= e(number_format((float)(\App\Support\InventoryView::get($c, 'total_value')), 0, '.', ',')) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- TOP PENGELUARAN SERVIS PER ASET -->
<div class="card" style="margin-bottom: 24px;">
    <div class="card-header">
        <span class="card-title"><i class="fa-solid fa-money-bill-wave text-amber-warning"></i> Histori Biaya Pemeliharaan Tertinggi per Perangkat</span>
    </div>
    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>No. Inventaris</th>
                    <th>Perangkat</th>
                    <th style="text-align: center;">Frekuensi Servis</th>
                    <th style="text-align: right;">Total Pengeluaran (Rp)</th>
                </tr>
            </thead>
            <tbody>
                <?php $sequence31 = \App\Support\InventoryView::asArray($maintenance_summary); $index31 = 0; ?><?php if ($sequence31): ?><?php foreach ($sequence31 as $m): $loop = ["index0" => $index31, "index" => ++$index31]; ?>
                <tr>
                    <td><span class="code-tag"><?= e(\App\Support\InventoryView::get($m, 'asset_number')) ?></span></td>
                    <td><strong><?= e(\App\Support\InventoryView::get($m, 'brand')) ?> <?= e(\App\Support\InventoryView::get($m, 'model')) ?></strong></td>
                    <td style="text-align: center;"><?= e(\App\Support\InventoryView::get($m, 'service_count')) ?> kali</td>
                    <td style="text-align: right; font-weight: 700; color: var(--rose-danger);">
                        Rp <?= e(number_format((float)(\App\Support\InventoryView::get($m, 'total_spent')), 0, '.', ',')) ?>
                    </td>
                </tr>
                <?php endforeach; ?><?php else: ?>
                <tr><td colspan="4" class="text-center p-3 text-muted">Belum ada pengeluaran biaya perbaikan tercatat.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- TABEL REKAP ASET LENGKAP -->
<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fa-solid fa-list-check"></i> Daftar Komprehensif Seluruh Aset Terdaftar</span>
    </div>
    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>No. Inventaris</th>
                    <th>Perangkat</th>
                    <th>Serial Number</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>PIC</th>
                    <th>Nilai (Rp)</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $sequence32 = \App\Support\InventoryView::asArray($assets); $index32 = 0; ?><?php if ($sequence32): ?><?php foreach ($sequence32 as $a): $loop = ["index0" => $index32, "index" => ++$index32]; ?>
                <tr>
                    <td><span class="code-tag"><?= e(\App\Support\InventoryView::get($a, 'asset_number')) ?></span></td>
                    <td><strong><?= e(\App\Support\InventoryView::get($a, 'brand')) ?> <?= e(\App\Support\InventoryView::get($a, 'model')) ?></strong></td>
                    <td><small><?= e(\App\Support\InventoryView::get($a, 'serial_number')) ?></small></td>
                    <td><?= e(\App\Support\InventoryView::get($a, 'category_name')) ?></td>
                    <td><?= e((\App\Support\InventoryView::get($a, 'location_name') ?: '-')) ?></td>
                    <td><?= e((\App\Support\InventoryView::get($a, 'pic_name') ?: '-')) ?></td>
                    <td style="font-weight: 600;">Rp <?= e(number_format((float)((\App\Support\InventoryView::get($a, 'purchase_price') ?: 0)), 0, '.', ',')) ?></td>
                    <td>
                        <?php if (((\App\Support\InventoryView::get($a, 'status') == 'Aktif Digunakan'))): ?>
                        <span class="badge-status badge-active">Aktif</span>
                        <?php elseif (((\App\Support\InventoryView::get($a, 'status') == 'Sedang Diservis'))): ?>
                        <span class="badge-status badge-service">Diservis</span>
                        <?php elseif (((\App\Support\InventoryView::get($a, 'status') == 'Cadangan'))): ?>
                        <span class="badge-status badge-backup">Cadangan</span>
                        <?php elseif (((\App\Support\InventoryView::get($a, 'status') == 'Rusak'))): ?>
                        <span class="badge-status badge-broken">Rusak</span>
                        <?php else: ?>
                        <span class="badge-status badge-afkir">Afkir</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?><?php else: ?>
                <tr>
                    <td colspan="8">
                        <div class="empty-state" style="padding: 30px 20px;">
                            <div class="empty-icon" style="width:48px;height:48px;font-size:19px;"><i class="fa-solid fa-box-open"></i></div>
                            <h3>Belum ada aset terdaftar</h3>
                            <p style="margin-bottom:0;">Daftar ini akan terisi otomatis setelah aset pertama ditambahkan.</p>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

@endsection
