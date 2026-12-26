@extends('layout')


@section('title')Berita Acara Serah Terima <?= e(\App\Support\InventoryView::get($m, 'bast_number')) ?>
@endsection


@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <a href="<?= e(route('mutations_list', [])) ?>" class="btn btn-secondary btn-sm" style="margin-bottom: 8px;">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Mutasi
        </a>
        <h1>Berita Acara Serah Terima (BAST)</h1>
    </div>
    <div>
        <button type="button" class="btn btn-primary" onclick="window.print()">
            <i class="fa-solid fa-print"></i> Cetak / Simpan PDF
        </button>
    </div>
</div>

<!-- PRINTABLE BAST DOCUMENT (BR-06, FR-28) -->
<div class="card document-sheet" style="max-width: 850px; margin: 0 auto; padding: 40px; background: #FFFFFF; border: 1px solid var(--slate-300); box-shadow: var(--shadow-md);">
    <!-- KOP SURAT -->
    <div style="border-bottom: 2px solid var(--slate-900); padding-bottom: 16px; margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h2 style="font-size: 18px; font-weight: 800; text-transform: uppercase; color: var(--slate-900); letter-spacing: 0.05em;">ENTERPRISE ASSET MANAGEMENT SYSTEM</h2>
            <div style="font-size: 12px; color: var(--slate-600);">Divisi Pengelolaan Aset & Infrastruktur Teknologi Informasi</div>
        </div>
        <div style="text-align: right;">
            <div class="code-tag" style="font-size: 13px; font-weight: 700; color: var(--blue-accent);"><?= e(\App\Support\InventoryView::get($m, 'bast_number')) ?></div>
            <div style="font-size: 11px; color: var(--slate-500); margin-top: 4px;">Tanggal: <?= e(\App\Support\InventoryView::get($m, 'effective_date')) ?></div>
        </div>
    </div>

    <div style="text-align: center; margin-bottom: 28px;">
        <h3 style="font-size: 16px; font-weight: 700; text-decoration: underline; text-transform: uppercase; margin-bottom: 4px;">BERITA ACARA SERAH TERIMA ASET</h3>
        <span style="font-size: 12px; color: var(--slate-600);">Nomor: <?= e(\App\Support\InventoryView::get($m, 'bast_number')) ?></span>
    </div>

    <p style="font-size: 13.5px; line-height: 1.6; margin-bottom: 16px;">
        Pada hari ini, tanggal <strong><?= e(\App\Support\InventoryView::get($m, 'effective_date')) ?></strong>, telah dilaksanakan serah terima fisik dan tanggung jawab operasional atas perangkat inventaris IT berikut:
    </p>

    <!-- RINCIAN ASET -->
    <table class="custom-table" style="margin-bottom: 24px; border: 1px solid var(--slate-200);">
        <tbody>
            <tr>
                <td style="width: 28%; font-weight: 600; background: var(--slate-50);">Nomor Inventaris</td>
                <td style="font-weight: 700; color: var(--blue-accent);"><?= e(\App\Support\InventoryView::get($m, 'asset_number')) ?></td>
            </tr>
            <tr>
                <td style="font-weight: 600; background: var(--slate-50);">Kategori / Jenis</td>
                <td><?= e(\App\Support\InventoryView::get($m, 'category_name')) ?></td>
            </tr>
            <tr>
                <td style="font-weight: 600; background: var(--slate-50);">Brand & Model</td>
                <td><strong><?= e(\App\Support\InventoryView::get($m, 'brand')) ?> <?= e(\App\Support\InventoryView::get($m, 'model')) ?></strong></td>
            </tr>
            <tr>
                <td style="font-weight: 600; background: var(--slate-50);">Serial Number (SN)</td>
                <td><span class="code-tag"><?= e(\App\Support\InventoryView::get($m, 'serial_number')) ?></span></td>
            </tr>
            <tr>
                <td style="font-weight: 600; background: var(--slate-50);">Spesifikasi</td>
                <td><?= e((\App\Support\InventoryView::get($m, 'specification') ?: '-')) ?></td>
            </tr>
            <tr>
                <td style="font-weight: 600; background: var(--slate-50);">Alasan Mutasi</td>
                <td><?= e(\App\Support\InventoryView::get($m, 'reason')) ?></td>
            </tr>
        </tbody>
    </table>

    <!-- PERPINDAHAN LOKASI & PIC -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 32px;">
        <div style="border: 1px solid var(--slate-200); padding: 14px; border-radius: 6px; background: var(--slate-50);">
            <div style="font-size: 11px; font-weight: 700; color: var(--slate-500); text-transform: uppercase; margin-bottom: 8px;">PIHAK PERTAMA (YANG MENYERAHKAN)</div>
            <div style="font-size: 13.5px; font-weight: 700;"><?= e((\App\Support\InventoryView::get($m, 'from_pic_name') ?: 'Divisi IT / Gudang')) ?></div>
            <div style="font-size: 12px; color: var(--slate-600);"><?= e((\App\Support\InventoryView::get($m, 'from_pic_dept') ?: '-')) ?></div>
            <div style="font-size: 12px; color: var(--slate-500); margin-top: 4px;">Lokasi Asal: <?= e((\App\Support\InventoryView::get($m, 'from_loc_name') ?: '-')) ?></div>
        </div>

        <div style="border: 1px solid var(--slate-200); padding: 14px; border-radius: 6px; background: #EFF6FF;">
            <div style="font-size: 11px; font-weight: 700; color: var(--blue-accent); text-transform: uppercase; margin-bottom: 8px;">PIHAK KEDUA (YANG MENERIMA)</div>
            <div style="font-size: 13.5px; font-weight: 700;"><?= e(\App\Support\InventoryView::get($m, 'to_pic_name')) ?></div>
            <div style="font-size: 12px; color: var(--slate-600);"><?= e((\App\Support\InventoryView::get($m, 'to_pic_dept') ?: '-')) ?></div>
            <div style="font-size: 12px; color: var(--slate-500); margin-top: 4px;">Lokasi Tujuan: <?= e(\App\Support\InventoryView::get($m, 'to_loc_name')) ?></div>
        </div>
    </div>

    <p style="font-size: 12.5px; line-height: 1.5; color: var(--slate-600); margin-bottom: 36px;">
        Dengan ditandatanganinya Berita Acara ini, maka hak pemakaian serta tanggung jawab pemeliharaan fisik perangkat berpindah sepenuhnya kepada PIHAK KEDUA sesuai standar operasional prosedur perusahaan.
    </p>

    <!-- KOLOM TANDA TANGAN -->
    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; text-align: center; margin-top: 40px;">
        <div>
            <div style="font-size: 12px; color: var(--slate-500); margin-bottom: 60px;">Yang Menyerahkan,</div>
            <div style="font-weight: 700; font-size: 13px; text-decoration: underline;"><?= e((\App\Support\InventoryView::get($m, 'from_pic_name') ?: 'Petugas IT')) ?></div>
            <div style="font-size: 11px; color: var(--slate-500);">PIHAK PERTAMA</div>
        </div>

        <div>
            <div style="font-size: 12px; color: var(--slate-500); margin-bottom: 60px;">Yang Menerima,</div>
            <div style="font-weight: 700; font-size: 13px; text-decoration: underline;"><?= e(\App\Support\InventoryView::get($m, 'to_pic_name')) ?></div>
            <div style="font-size: 11px; color: var(--slate-500);">PIHAK KEDUA</div>
        </div>

        <div>
            <div style="font-size: 12px; color: var(--slate-500); margin-bottom: 60px;">Mengetahui (Admin IT),</div>
            <div style="font-weight: 700; font-size: 13px; text-decoration: underline;"><?= e(\App\Support\InventoryView::get($m, 'creator_name')) ?></div>
            <div style="font-size: 11px; color: var(--slate-500);">ADMINISTRATOR</div>
        </div>
    </div>
</div>

@endsection
