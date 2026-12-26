@extends('layout')


@section('title')Cek Inventori
@endsection


@section('extra_head')
<script src="<?= e(asset('static/' . 'js/vendor/html5-qrcode.min.js')) ?>?v=1"></script>
<script src="<?= e(asset('static/' . 'js/scan-camera.js')) ?>?v=2"></script>
<style>
.scan-box { display: flex; gap: 10px; flex-wrap: wrap; align-items: stretch; }
.scan-box input.scan-input { flex: 1; min-width: 220px; font-size: 18px; font-weight: 700; letter-spacing: 1px; padding: 12px 14px; border: 3px solid #3B291A; background: #FFF9EA; font-family: 'Press Start 2P', monospace; }
.progress-wrap { border: 3px solid #3B291A; background: #DCC79A; height: 26px; position: relative; }
.progress-fill { background: repeating-linear-gradient(90deg, #5D8E3E 0 14px, #4E7A33 14px 28px); height: 100%; transition: width .3s; }
.progress-label { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800; color: #241B0F; }
.chk-list { max-height: 300px; overflow-y: auto; border: 2px solid #4A3828; background: #FFF9EA; }
.chk-row { display: flex; align-items: center; gap: 10px; padding: 7px 10px; border-bottom: 1px dashed #C9B88E; font-size: 13px; }
.chk-row .t { color: #7A6A50; font-size: 11.5px; min-width: 86px; }
.chk-row .c { font-weight: 800; min-width: 120px; }
.chk-row .n { flex: 1; }
.pend-list { max-height: 260px; overflow-y: auto; border: 2px solid #4A3828; background: #F7EED6; display: grid; grid-template-columns: repeat(auto-fill, minmax(210px, 1fr)); gap: 2px; padding: 4px; }
.pend-item { padding: 5px 8px; font-size: 12.5px; border-bottom: 1px dotted #C9B88E; cursor: pointer; }
.pend-item:hover { background: #EADFBD; }
.pend-item b { font-weight: 800; }
#cameraRegion { max-width: 380px; margin-top: 10px; }
.two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
@media (max-width: 900px) { .two-col { grid-template-columns: 1fr; } }
</style>

@endsection


@section('content')
<div class="page-header">
    <div class="page-title-box">
        <h1>Cek Inventori</h1>
        <p>Stok opname perangkat: scan barcode/QR satu-satu, atau ketik kode lalu Enter. Semua role bisa mencatat.</p>
    </div>
    <div class="page-actions">
        <button type="button" class="btn btn-secondary" onclick="exportCsv()"><i class="fa-solid fa-file-csv"></i> Ekspor Excel</button>
    </div>
</div>

<div class="card" style="margin-bottom:14px">
    <div class="table-toolbar" style="align-items:center">
        <form method="GET" style="display:flex;gap:8px;flex:1;flex-wrap:wrap">
            <label style="font-size:13px;font-weight:700;align-self:center">Sesi:</label>
            <input type="text" name="session" class="filter-input" style="flex:1;min-width:200px" value="<?= e($session_name) ?>" list="sesiList">
            <datalist id="sesiList"><?php $sequence3 = \App\Support\InventoryView::asArray($sessions); $index3 = 0; ?><?php foreach ($sequence3 as $s): $loop = ["index0" => $index3, "index" => ++$index3]; ?><option value="<?= e($s) ?>"><?php endforeach; ?></datalist>
            <button type="submit" class="btn btn-secondary btn-sm"><i class="fa-solid fa-rotate"></i> Buka sesi</button>
        </form>
    </div>
    <div style="padding:12px">
        <form method="POST" id="scanForm">
            <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="check">
            <input type="hidden" name="session_name" value="<?= e($session_name) ?>">
            <div class="scan-box">
                <input type="text" name="asset_number" id="scanInput" class="scan-input" placeholder="Scan / ketik kode aset lalu Enter" autocomplete="off" autofocus>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Catat</button>
                <button type="button" class="btn btn-secondary" id="camBtn" onclick="toggleCamera()"><i class="fa-solid fa-camera"></i> Scan Kamera</button>
                <button type="button" class="btn btn-secondary" id="galBtn" onclick="document.getElementById('galInput').click()"><i class="fa-solid fa-image"></i> Dari Galeri</button>
                <input type="file" id="galInput" accept="image/*" style="display:none">
            </div>
            <div id="galMsg" style="font-size:12px;padding:2px 4px;display:none"></div>
        </form>
        <div id="cameraRegion" class="hidden"></div>
        <p class="form-text" id="cameraPetunjuk" style="font-size:12px;margin-top:6px">
            Jarak sekitar 10-15 cm sampai kode mengisi seperempat layar. Label pabrikan yang dicetak
            abu-abu pudar (mis. UniFi) sering gagal terbaca kalau terlalu jauh atau pantulan lampu.
        </p>
        <div id="fileRegion" class="hidden"></div>
    </div>
</div>

<div class="card" style="margin-bottom:14px">
    <div style="padding:12px">
        <div class="progress-wrap"><div class="progress-fill" style="width: <?= e(($total_assets ? intdiv((int)(\App\Support\InventoryView::length($checked) * 100), (int)$total_assets) : 0)) ?>%"></div>
        <div class="progress-label"><?= e(\App\Support\InventoryView::length($checked)) ?> / <?= e($total_assets) ?> perangkat tercatat pada sesi ini</div></div>
    </div>
</div>

<div class="two-col">
    <div class="card">
        <div class="card-header"><span class="card-title"><i class="fa-solid fa-clipboard-check"></i> Sudah Tercatat</span></div>
        <div class="chk-list">
            <?php $sequence4 = \App\Support\InventoryView::asArray($checked); $index4 = 0; ?><?php if ($sequence4): ?><?php foreach ($sequence4 as $c): $loop = ["index0" => $index4, "index" => ++$index4]; ?>
            <form method="POST" class="chk-row" style="border:0;background:none;width:100%">
                <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="uncheck">
                <input type="hidden" name="session_name" value="<?= e($session_name) ?>">
                <input type="hidden" name="asset_id" value="<?= e(\App\Support\InventoryView::get($c, 'asset_id')) ?>">
                <span class="t"><?= e(\App\Support\InventoryView::time(\App\Support\InventoryView::get($c, 'checked_at'))) ?></span>
                <span class="c"><?= e(\App\Support\InventoryView::get($c, 'asset_number')) ?></span>
                <span class="n"><?= e(\App\Support\InventoryView::get($c, 'brand')) ?> <?= e(\App\Support\InventoryView::get($c, 'model')) ?> <small style="color:#7A6A50">· <?= e((\App\Support\InventoryView::get($c, 'checked_by') ?: '-')) ?></small></span>
                <button type="submit" class="btn btn-secondary btn-sm" title="Hapus catatan scan"><i class="fa-solid fa-rotate-left"></i></button>
            </form>
            <?php endforeach; ?><?php else: ?>
            <div class="chk-row">Belum ada yang discan pada sesi ini.</div>
            <?php endif; ?>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title"><i class="fa-solid fa-hourglass-half"></i> Belum Dicek (<?= e(\App\Support\InventoryView::length($pending)) ?>)</span>
            <input type="text" id="pendFilter" class="filter-input" style="width:160px;padding:5px 8px;font-size:12px" placeholder="Saring..."></div>
        <div class="pend-list" id="pendList">
            <?php $sequence5 = \App\Support\InventoryView::asArray($pending); $index5 = 0; ?><?php if ($sequence5): ?><?php foreach ($sequence5 as $p): $loop = ["index0" => $index5, "index" => ++$index5]; ?>
            <div class="pend-item" data-code="<?= e(\App\Support\InventoryView::get($p, 'asset_number')) ?>" title="Klik untuk catat"><b><?= e(\App\Support\InventoryView::get($p, 'asset_number')) ?></b> — <?= e(\App\Support\InventoryView::get($p, 'brand')) ?> <?= e(\App\Support\InventoryView::get($p, 'model')) ?><br><small style="color:#7A6A50"><?= e((\App\Support\InventoryView::get($p, 'location_name') ?: '-')) ?></small></div>
            <?php endforeach; ?><?php else: ?>
            <div class="pend-item">Semua perangkat sudah tercatat. Mantap!</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
var scanInput = document.getElementById('scanInput');
scanInput.focus();

// Klik item "belum dicek" -> isi input scan
document.querySelectorAll('.pend-item[data-code]').forEach(function (el) {
    el.addEventListener('click', function () {
        scanInput.value = el.dataset.code;
        scanInput.focus();
        document.getElementById('scanForm').submit();
    });
});

// Saring daftar belum dicek
document.getElementById('pendFilter').addEventListener('input', function () {
    var q = this.value.toLowerCase();
    document.querySelectorAll('#pendList .pend-item').forEach(function (el) {
        el.style.display = el.textContent.toLowerCase().indexOf(q) > -1 ? '' : 'none';
    });
});

// Scan kamera (QR link /tag/XXX atau teks lama ASSET_CODE:XXX)
var camOn = false;
function region() { return document.getElementById('cameraRegion'); }
function galMsg(text, isErr) {
    var el = document.getElementById('galMsg');
    el.textContent = text;
    el.style.display = text ? 'block' : 'none';
    el.style.color = isErr ? '#A94438' : '#7A6A50';
}
function parseCode(text) {
    text = (text || '').trim();
    var m = text.match(/\/tag\/([^?\/#]+)/);
    if (m) return decodeURIComponent(m[1]);
    m = text.match(/ASSET_CODE:([^|]+)/);
    if (m) return m[1];
    if (/^[A-Za-z0-9\-_.\/]{2,40}$/.test(text)) return text;
    return null;
}
function catatKode(text) {
    var code = parseCode(text);
    if (!code) { galMsg('Terbaca tapi tidak dikenali sebagai kode aset: "' + text.slice(0, 60) + '"', true); return; }
    hentikanKamera();
    scanInput.value = code;
    document.getElementById('scanForm').submit();
}
function hentikanKamera() {
    camOn = false;
    Pemindai.hentikan('cameraRegion').then(function () {
        Pemindai.bersihkan('cameraRegion');
        region().classList.add('hidden');
    });
}
function toggleCamera() {
    if (camOn) { hentikanKamera(); return; }
    region().classList.remove('hidden');
    region().innerHTML = '';
    camOn = true;
    galMsg('Menyalakan kamera ...');
    Pemindai.mulai('cameraRegion', { onCode: catatKode, onInfo: galMsg }).then(function (hidup) {
        if (!hidup) { camOn = false; region().classList.add('hidden'); }
        else galMsg('');
    });
}

// Scan dari galeri / upload gambar (untuk QR/barcode kecil, foto di-zoom dulu lalu upload)
var galBusy = false;
document.getElementById('galInput').addEventListener('change', function () {
    var file = this.files && this.files[0];
    this.value = '';
    if (!file || galBusy) return;
    if (!/^image\//.test(file.type)) { galMsg('File terpilih bukan gambar.', true); return; }
    var regionEl = document.getElementById('fileRegion');
    regionEl.classList.remove('hidden');
    galBusy = true;
    hentikanKamera();
    galMsg('Membaca gambar ...');
    Pemindai.unduhBerkas('fileRegion', file, { onCode: catatKode, onInfo: galMsg })
        .catch(function () { galBusy = false; regionEl.classList.add('hidden'); });
});

// Ekspor Excel hasil sesi
function exportCsv() {
    var rows = [['Waktu', 'Kode Aset', 'Perangkat', 'Oleh']];
    document.querySelectorAll('.chk-row').forEach(function (r) {
        var t = r.querySelector('.t'), c = r.querySelector('.c'), n = r.querySelector('.n');
        if (t && c && n) rows.push([t.textContent, c.textContent, n.textContent.trim(), '']);
    });
    var csv = rows.map(function (r) { return r.map(function (x) {
        var value = String(x);
        if (/^[=+\-@\t\r]/.test(value)) value = "'" + value;
        return '"' + value.replace(/"/g, '""') + '"';
    }).join(','); }).join('\n');
    var a = document.createElement('a');
    a.href = URL.createObjectURL(new Blob([csv], { type: 'text/csv' }));
    a.download = <?= \App\Support\InventoryView::json($session_name . '.csv') ?>;
    a.click();
}
</script>

@endsection
