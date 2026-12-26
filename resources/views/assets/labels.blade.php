@extends('layout')


@section('title')Cetak Label Stiker
@endsection


@section('extra_head')
<script src="<?= e(asset('static/' . 'js/vendor/JsBarcode.all.min.js')) ?>?v=1"></script>
<style>
.label-picker .filter-input, .label-picker .filter-select { padding: 8px 10px; border: 2px solid #4A3828; background: #FFF9EA; font-size: 13px; }
.picker-list { max-height: 320px; overflow-y: auto; border: 2px solid #4A3828; background: #FFF9EA; }
.picker-row { display: flex; align-items: center; gap: 10px; padding: 7px 10px; border-bottom: 1px dashed #C9B88E; font-size: 13px; }
.picker-row input[type=checkbox] { width: 16px; height: 16px; accent-color: #5D8E3E; }
.picker-row .pk-code { font-weight: 700; min-width: 130px; }
.picker-row .pk-name { flex: 1; }
.picker-row .pk-loc { color: #7A6A50; font-size: 12px; }

.sticker-sheet { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 8mm; padding: 4px; }
.sticker { border: 2px dashed #9E835C; padding: 8px; text-align: center; background: #FFFFFF; color: #111; break-inside: avoid; }
.sticker img { width: 116px; height: 116px; display: block; margin: 0 auto 4px; }
.sticker svg { max-width: 100%; height: 34px; display: block; margin: 0 auto; }
.sticker .st-code { font-weight: 800; font-size: 14px; letter-spacing: .5px; margin-top: 2px; }
.sticker .st-name { font-size: 12px; }
.sticker .st-meta { font-size: 10.5px; color: #444; }
.sheet-note { font-size: 12px; color: #6C5B45; margin: 6px 0 10px; }
@media print {
  body * { visibility: hidden !important; }
  #stickerSheet, #stickerSheet * { visibility: visible !important; }
  #stickerSheet { position: absolute; left: 0; top: 0; width: 100%; grid-template-columns: repeat(3, 1fr); gap: 4mm; }
  .sticker { border: 1px solid #000; }
  /* Ukuran fisik dalam mm: kamera HP butuh modul QR minimal ~0,6 mm supaya tidak kabur. */
  .sticker img { width: 30mm; height: 30mm; }
}
</style>

@endsection


@section('content')
<div class="page-header no-print">
    <div class="page-title-box">
        <h1>Cetak Label Stiker</h1>
        <p>Pilih perangkat, lalu cetak lembar stiker berisi <strong>QR code</strong> (scan dengan kamera HP → langsung buka info aset) dan <strong>barcode</strong> (untuk scanner USB).</p>
    </div>
    <div class="page-actions">
        <a href="<?= e(route('assets_list', [])) ?>" class="btn btn-secondary"><i class="fa-solid fa-rotate-left"></i> Kembali</a>
        <button type="button" class="btn btn-primary" onclick="window.print()"><i class="fa-solid fa-print"></i> Cetak</button>
    </div>
</div>

<div class="card label-picker no-print" style="margin-bottom:16px">
    <div class="table-toolbar">
        <form method="GET" action="<?= e(route('assets_labels', [])) ?>" style="display:flex;gap:8px;flex:1;flex-wrap:wrap">
            <input type="text" name="search" class="filter-input" style="flex:1;min-width:180px" placeholder="Cari kode, serial, merek..." value="<?= e($search) ?>">
            <select name="status" class="filter-select">
                <option value="">Semua status</option>
                <?php $sequence21 = \App\Support\InventoryView::asArray(['Aktif Digunakan', 'Sedang Diservis', 'Cadangan', 'Rusak', 'Afkir']); $index21 = 0; ?><?php foreach ($sequence21 as $s): $loop = ["index0" => $index21, "index" => ++$index21]; ?>
                <option value="<?= e($s) ?>" <?php if ((($selected_status == $s))): ?>selected<?php endif; ?>><?= e($s) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="location" class="filter-select">
                <option value="">Semua lokasi</option>
                <?php $sequence22 = \App\Support\InventoryView::asArray($locations); $index22 = 0; ?><?php foreach ($sequence22 as $l): $loop = ["index0" => $index22, "index" => ++$index22]; ?>
                <option value="<?= e(\App\Support\InventoryView::get($l, 'name')) ?>" <?php if ((($selected_loc == \App\Support\InventoryView::get($l, 'name')))): ?>selected<?php endif; ?>><?= e(\App\Support\InventoryView::get($l, 'name')) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-secondary btn-sm"><i class="fa-solid fa-filter"></i> Terapkan</button>
        </form>
    </div>
    <div style="padding:10px">
        <div style="display:flex;gap:10px;align-items:center;margin-bottom:8px;flex-wrap:wrap">
            <button type="button" class="btn btn-secondary btn-sm" onclick="toggleAll(true)">Pilih semua</button>
            <button type="button" class="btn btn-secondary btn-sm" onclick="toggleAll(false)">Kosongkan</button>
            <span style="font-size:13px"><b id="pickCount">0</b> dari <?= e(\App\Support\InventoryView::length($assets)) ?> dipilih</span>
        </div>
        <div class="picker-list">
            <?php $sequence23 = \App\Support\InventoryView::asArray($assets); $index23 = 0; ?><?php if ($sequence23): ?><?php foreach ($sequence23 as $a): $loop = ["index0" => $index23, "index" => ++$index23]; ?>
            <label class="picker-row">
                <input type="checkbox" class="pk" value="<?= e(\App\Support\InventoryView::get($a, 'id')) ?>" checked>
                <span class="pk-code"><?= e(\App\Support\InventoryView::get($a, 'asset_number')) ?></span>
                <span class="pk-name"><?= e(\App\Support\InventoryView::get($a, 'brand')) ?> <?= e(\App\Support\InventoryView::get($a, 'model')) ?></span>
                <span class="pk-loc"><?= e((\App\Support\InventoryView::get($a, 'location_name') ?: '-')) ?></span>
            </label>
            <?php endforeach; ?><?php else: ?>
            <div class="picker-row">Tidak ada aset yang cocok dengan filter.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="no-print sheet-note">
    <i class="fa-solid fa-circle-info"></i>
    QR berisi link ke halaman info aset. Pastikan mencetak dari <b>alamat publik</b> web ini (bukan <code>localhost</code>) supaya QR bisa discan dari HP di lapangan.
</div>

<div id="stickerSheet" class="sticker-sheet">
    <?php $sequence24 = \App\Support\InventoryView::asArray($assets); $index24 = 0; ?><?php foreach ($sequence24 as $a): $loop = ["index0" => $index24, "index" => ++$index24]; ?>
    <div class="sticker" data-id="<?= e(\App\Support\InventoryView::get($a, 'id')) ?>">
        <img data-inventory-qr="<?= e(route('asset_tag', ['asset_number' => \App\Support\InventoryView::get($a, 'asset_number')])) ?>" alt="QR <?= e(\App\Support\InventoryView::get($a, 'asset_number')) ?>">
        <svg class="bc" data-val="<?= e(\App\Support\InventoryView::get($a, 'asset_number')) ?>"></svg>
        <div class="st-code"><?= e(\App\Support\InventoryView::get($a, 'asset_number')) ?></div>
        <div class="st-name"><?= e(\App\Support\InventoryView::get($a, 'brand')) ?> <?= e(\App\Support\InventoryView::get($a, 'model')) ?></div>
        <div class="st-meta">SN: <?= e(\App\Support\InventoryView::get($a, 'serial_number')) ?></div>
        <div class="st-meta">Beli: <?= e((\App\Support\InventoryView::get($a, 'purchase_date') ? \App\Support\InventoryView::date(\App\Support\InventoryView::get($a, 'purchase_date')) : '-')) ?> · <?= e((\App\Support\InventoryView::get($a, 'location_name') ?: '-')) ?></div>
    </div>
    <?php endforeach; ?>
</div>

<script>
function paintBarcodes() {
    document.querySelectorAll('#stickerSheet .sticker').forEach(function (st) {
        var svg = st.querySelector('svg.bc');
        if (svg && !svg.dataset.done) {
            try { JsBarcode(svg, svg.dataset.val, { format: 'CODE128', height: 34, fontSize: 11, margin: 0, displayValue: true }); svg.dataset.done = '1'; } catch (e) {}
        }
    });
}
function syncSheet() {
    var n = 0;
    document.querySelectorAll('.pk').forEach(function (cb) {
        var st = document.querySelector('#stickerSheet .sticker[data-id="' + cb.value + '"]');
        if (st) { st.style.display = cb.checked ? '' : 'none'; }
        if (cb.checked) n++;
    });
    document.getElementById('pickCount').textContent = n;
}
function toggleAll(v) {
    document.querySelectorAll('.pk').forEach(function (cb) { cb.checked = v; });
    syncSheet();
}
document.querySelectorAll('.pk').forEach(function (cb) { cb.addEventListener('change', syncSheet); });
window.addEventListener('load', function () { paintBarcodes(); syncSheet(); });
</script>

@endsection
