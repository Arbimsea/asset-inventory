@extends('layout')


@section('title')<?php if ($is_edit): ?>Edit Data Aset<?php else: ?>Registrasi Aset Baru<?php endif; ?>
@endsection


@section('content')
<div class="page-header">
    <div class="page-title-box">
        <h1><?php if ($is_edit): ?>Edit Data Aset <?= e(\App\Support\InventoryView::get($asset, 'asset_number')) ?><?php else: ?>Registrasi Aset Baru<?php endif; ?></h1>
        <p>Isi data perangkat yang akan dicatat. Kolom bertanda <span class="text-danger">*</span> wajib diisi.</p>
    </div>
    <div class="page-actions">
        <a href="<?= e(route('assets_list', [])) ?>" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Katalog
        </a>
    </div>
</div>

<div class="guide-strip" style="max-width: 900px; margin-left: auto; margin-right: auto;">
    <i class="fa-regular fa-lightbulb"></i>
    <div>
        <strong>Baru pertama kali?</strong> Isi minimal kategori, merek/model, dan serial number. Nomor inventaris dibuat otomatis oleh sistem. Lokasi dan PIC boleh dikosongkan dulu dan diisi belakangan.
    </div>
</div>

<div class="card" style="max-width: 900px; margin: 0 auto;">
    <div class="card-header">
        <span class="card-title">Formulir Spesifikasi & Penomoran Inventaris</span>
    </div>
    <div class="card-body">
        <form method="POST" action="" enctype="multipart/form-data">
            <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
            <div class="form-grid">
                <!-- Kategori Aset (6 Kategori BR-07) -->
                <div class="form-group">
                    <label class="form-label">Kategori Perangkat <span class="text-danger">*</span></label>
                    <select name="category_id" id="categorySelect" class="form-control" required <?php if ($is_edit): ?>disabled<?php endif; ?>>
                        <option value="">-- Pilih Kategori --</option>
                        <?php $sequence17 = \App\Support\InventoryView::asArray($categories); $index17 = 0; ?><?php foreach ($sequence17 as $c): $loop = ["index0" => $index17, "index" => ++$index17]; ?>
                        <option value="<?= e(\App\Support\InventoryView::get($c, 'id')) ?>" <?php if (((strval(\App\Support\InventoryView::get($asset, 'category_id')) == strval(\App\Support\InventoryView::get($c, 'id'))))): ?>selected<?php endif; ?>>
                            <?= e(\App\Support\InventoryView::get($c, 'name')) ?> (Kode: <?= e(\App\Support\InventoryView::get($c, 'code')) ?>)
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if ($is_edit): ?>
                    <input type="hidden" name="category_id" value="<?= e(\App\Support\InventoryView::get($asset, 'category_id')) ?>">
                    <?php endif; ?>
                    <span class="form-text">Kategori menentukan format kode nomor urut inventaris otomatis.</span>
                </div>

                <!-- Nomor Inventaris (BR-01) -->
                <div class="form-group">
                    <label class="form-label">Nomor Inventaris (Otomatis)</label>
                    <input type="text" name="asset_number" id="assetNumberInput" class="form-control" 
                           value="<?= e((\App\Support\InventoryView::get($asset, 'asset_number') ?: '')) ?>" placeholder="Akan digenerate otomatis..." readonly>
                    <span class="form-text">Contoh: AST-SW-2026-004</span>
                </div>

                <!-- Brand / Merk -->
                <div class="form-group">
                    <label class="form-label">Brand / Merk Pabrikan <span class="text-danger">*</span></label>
                    <input type="text" name="brand" class="form-control" list="brandOptions"
                           value="<?= e((\App\Support\InventoryView::get($asset, 'brand') ?: '')) ?>" placeholder="Ketik atau pilih merek..." autocomplete="off" required>
                    <datalist id="brandOptions">
                        <?php $sequence18 = \App\Support\InventoryView::asArray($brands); $index18 = 0; ?><?php foreach ($sequence18 as $b): $loop = ["index0" => $index18, "index" => ++$index18]; ?>
                        <option value="<?= e($b) ?>"></option>
                        <?php endforeach; ?>
                    </datalist>
                    <span class="form-text">Ketik merek baru, atau pilih dari daftar merek yang sudah pernah dipakai.</span>
                </div>

                <!-- Model / Tipe -->
                <div class="form-group">
                    <label class="form-label">Model / Tipe Perangkat <span class="text-danger">*</span></label>
                    <input type="text" name="model" class="form-control" 
                           value="<?= e((\App\Support\InventoryView::get($asset, 'model') ?: '')) ?>" placeholder="Contoh: Catalyst 2960-X, ThinkPad T14..." required>
                </div>

                <!-- Serial Number (BR-02 Unik) -->
                <div class="form-group">
                    <label class="form-label">Serial Number Pabrikan (Unik) <span class="text-danger">*</span></label>
                    <div class="serial-scan-row">
                        <input type="text" name="serial_number" id="serialInput" class="form-control" 
                               value="<?= e((\App\Support\InventoryView::get($asset, 'serial_number') ?: '')) ?>" placeholder="Ketik manual atau scan QR..." required>
                        <button type="button" class="btn btn-secondary serial-cam-btn" id="serialCamBtn" title="Scan QR / barcode serial number dengan kamera" aria-label="Scan QR serial number">
                            <i class="fa-solid fa-camera"></i>
                        </button>
                    </div>
                    <span class="form-text">Klik tombol kamera untuk memindai QR/barcode pada label perangkat, atau ketik manual. Satu serial hanya boleh terdaftar pada satu unit aset.</span>
                </div>

                <!-- Status Perangkat -->
                <div class="form-group">
                    <label class="form-label">Status Operasional</label>
                    <select name="status" class="form-control">
                        <option value="Aktif Digunakan" <?php if (((\App\Support\InventoryView::get($asset, 'status') == 'Aktif Digunakan'))): ?>selected<?php endif; ?>>Aktif Digunakan</option>
                        <option value="Cadangan" <?php if (((\App\Support\InventoryView::get($asset, 'status') == 'Cadangan'))): ?>selected<?php endif; ?>>Cadangan (Standby)</option>
                        <option value="Sedang Diservis" <?php if (((\App\Support\InventoryView::get($asset, 'status') == 'Sedang Diservis'))): ?>selected<?php endif; ?>>Sedang Diservis</option>
                        <option value="Rusak" <?php if (((\App\Support\InventoryView::get($asset, 'status') == 'Rusak'))): ?>selected<?php endif; ?>>Rusak</option>
                        <option value="Afkir" <?php if (((\App\Support\InventoryView::get($asset, 'status') == 'Afkir'))): ?>selected<?php endif; ?>>Afkir (Dihapuskan)</option>
                    </select>
                    <span class="form-text">Pilih "Aktif Digunakan" jika perangkat siap dipakai.</span>
                </div>

                <!-- Lokasi Penempatan Fisik -->
                <div class="form-group">
                    <label class="form-label">Lokasi Penempatan</label>
                    <select name="location_id" class="form-control" data-searchable
                            data-placeholder="Ketik nama lokasi...">
                        <option value="">-- Pilih Lokasi --</option>
                        <?php $sequence19 = \App\Support\InventoryView::asArray($locations); $index19 = 0; ?><?php foreach ($sequence19 as $l): $loop = ["index0" => $index19, "index" => ++$index19]; ?>
                        <option value="<?= e(\App\Support\InventoryView::get($l, 'id')) ?>" data-desc="<?= e(\App\Support\InventoryView::get($l, 'type')) ?>" <?php if (((strval(\App\Support\InventoryView::get($asset, 'location_id')) == strval(\App\Support\InventoryView::get($l, 'id'))))): ?>selected<?php endif; ?>>
                            <?= e(\App\Support\InventoryView::get($l, 'name')) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if ((!$locations)): ?>
                    <span class="form-text">Belum ada pilihan. <a href="<?= e(route('locations_manage', [])) ?>">Tambahkan lokasi dulu</a>.</span>
                    <?php else: ?>
                    <span class="form-text">Ketik nama lokasi untuk mencari, lalu pilih dari daftar.</span>
                    <?php endif; ?>
                </div>

                <!-- Penanggung Jawab (PIC) -->
                <div class="form-group">
                    <label class="form-label">Penanggung Jawab (PIC)</label>
                    <select name="pic_id" class="form-control" data-searchable
                            data-placeholder="Ketik nama PIC atau departemen...">
                        <option value="">-- Pilih PIC / Klien --</option>
                        <?php $sequence20 = \App\Support\InventoryView::asArray($pics); $index20 = 0; ?><?php foreach ($sequence20 as $p): $loop = ["index0" => $index20, "index" => ++$index20]; ?>
                        <option value="<?= e(\App\Support\InventoryView::get($p, 'id')) ?>" data-desc="<?= e(\App\Support\InventoryView::get($p, 'department_or_client')) ?><?php if (\App\Support\InventoryView::get($p, 'phone')): ?> · <?= e(\App\Support\InventoryView::get($p, 'phone')) ?><?php endif; ?>" <?php if (((strval(\App\Support\InventoryView::get($asset, 'pic_id')) == strval(\App\Support\InventoryView::get($p, 'id'))))): ?>selected<?php endif; ?>>
                            <?= e(\App\Support\InventoryView::get($p, 'name')) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if ((!$pics)): ?>
                    <span class="form-text">Belum ada pilihan. <a href="<?= e(route('locations_manage', [])) ?>">Tambahkan PIC dulu</a>.</span>
                    <?php else: ?>
                    <span class="form-text">Ketik nama PIC atau departemen, lalu pilih dari daftar.</span>
                    <?php endif; ?>
                </div>

                <!-- Nilai Perolehan -->
                <div class="form-group">
                    <label class="form-label">Tanggal Pembelian</label>
                    <input type="date" name="purchase_date" class="form-control" 
                           value="<?= e((\App\Support\InventoryView::get($asset, 'purchase_date') ?: '')) ?>">
                    <span class="form-text">Opsional, tampil di label stiker & halaman hasil scan QR.</span>
                </div>

                <div class="form-group">
                    <label class="form-label">Nilai Perolehan / Pembelian (Rp)</label>
                    <input type="number" name="purchase_price" class="form-control" 
                           value="<?= e((\App\Support\InventoryView::get($asset, 'purchase_price') ?: 0)) ?>" min="0" step="1000">
                    <span class="form-text">Opsional, dipakai untuk laporan nilai aset.</span>
                </div>

                <!-- Masa Garansi & Foto Aset -->
                <div class="form-group">
                    <label class="form-label">Masa Berlaku Garansi Hingga</label>
                    <input type="date" name="warranty_until" class="form-control" 
                           value="<?= e((\App\Support\InventoryView::get($asset, 'warranty_until') ?: '')) ?>">
                    <span class="form-text">Opsional, untuk pengingat garansi di dashboard.</span>
                </div>

                <div class="form-group">
                    <label class="form-label">Foto Fisik Unit (JPG, PNG, WEBP, Maks 2MB)</label>
                    <input type="file" name="photo" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                    <?php if (\App\Support\InventoryView::get($asset, 'photo_path')): ?>
                    <span class="form-text text-success"><i class="fa-solid fa-image"></i> Foto tersimpan: <?= e(\App\Support\InventoryView::get($asset, 'photo_path')) ?></span>
                    <?php endif; ?>
                </div>

                <!-- Spesifikasi Teknis Lengkap -->
                <div class="form-group col-span-2">
                    <label class="form-label">Spesifikasi Teknis Detail</label>
                    <textarea name="specification" class="form-control" rows="3" 
                              placeholder="Detail CPU, RAM, Port, Kapasitas, Fitur khusus perangkat..."><?= e((\App\Support\InventoryView::get($asset, 'specification') ?: '')) ?></textarea>
                    <span class="form-text">Opsional, membantu teknisi mengenali perangkat saat servis.</span>
                </div>
            </div>

            <div class="form-actions">
                <a href="<?= e(route('assets_list', [])) ?>" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Data Aset
                </button>
            </div>
        </form>
    </div>
</div>

<?php if ((!$is_edit)): ?>
<script>
// Auto-generate code when category changes
document.getElementById('categorySelect').addEventListener('change', function() {
    const catId = this.value;
    const input = document.getElementById('assetNumberInput');
    if (!catId) {
        input.value = '';
        return;
    }
    fetch(`/api/generate-asset-code/${catId}`)
        .then(res => res.json())
        .then(data => {
            if (data.code) {
                input.value = data.code;
            }
        });
});
</script>
<?php endif; ?>

<!-- MODAL SCAN KAMERA SERIAL -->
<div id="serialCamModal" class="modal-overlay hidden">
    <div class="modal-dialog" role="dialog" aria-modal="true" aria-labelledby="serialCamTitle">
        <div class="modal-header">
            <h5 class="modal-title" id="serialCamTitle"><i class="fa-solid fa-camera"></i> Scan Serial Number</h5>
            <button type="button" class="btn-close" id="serialCamClose" aria-label="Tutup">&times;</button>
        </div>
        <div class="modal-body">
            <div id="serialCamRegion"></div>
            <p class="form-text" id="serialCamMsg">Arahkan kamera ke QR/barcode serial number pada label perangkat. Jarak sekitar 10-15 cm sampai kode mengisi seperempat layar; label abu-abu pudar butuh cahaya cukup dan jangan sampai silau.</p>
            <div class="serial-gal-row">
                <button type="button" class="btn btn-secondary" id="serialGalBtn"><i class="fa-regular fa-image"></i> Unggah Foto QR</button>
                <input type="file" id="serialGalInput" accept="image/*" class="hidden">
            </div>
        </div>
    </div>
</div>

@endsection


@section('extra_scripts')
<script src="<?= e(asset('static/' . 'js/vendor/html5-qrcode.min.js')) ?>?v=1"></script>
<script src="<?= e(asset('static/' . 'js/scan-camera.js')) ?>?v=2"></script>
<script>
(function () {
    var region = document.getElementById('serialCamRegion');
    var msg = document.getElementById('serialCamMsg');
    var modal = document.getElementById('serialCamModal');
    var input = document.getElementById('serialInput');
    var DEFAULT_MSG = msg.textContent;
    var galBusy = false;

    function tampilkanPesan(teks, salah) {
        msg.textContent = teks;
        msg.style.color = salah ? '#A94438' : '';
    }

    function bersihkan() {
        Pemindai.bersihkan('serialCamRegion');
    }

    function tutupKamera() {
        Pemindai.hentikan('serialCamRegion').then(bersihkan);
    }

    function serialFromText(text) {
        text = (text || '').trim();
        var m = text.match(/\/tag\/([^?\/#]+)/);       // QR stiker internal -> ambil kodenya
        if (m) return decodeURIComponent(m[1]);
        if (/^https?:\/\//i.test(text)) return null;   // link lain tidak relevan jadi serial
        return text.slice(0, 150);
    }

    function pakaiKode(text) {
        var sn = serialFromText(text);
        galBusy = false;
        if (!sn) {
            tampilkanPesan('Terbaca tapi bukan serial number yang dikenali: "' + text.slice(0, 60) +
                '". Coba scan ulang atau ketik manual.', true);
            return;
        }
        input.value = sn;
        tutupKamera();
        closeModal('serialCamModal');
        input.focus();
    }

    document.getElementById('serialCamBtn').addEventListener('click', function () {
        openModal('serialCamModal');
        region.innerHTML = '';
        msg.textContent = DEFAULT_MSG;
        msg.style.color = '';
        Pemindai.mulai('serialCamRegion', { onCode: pakaiKode, onInfo: tampilkanPesan });
    });

    // Unggah foto QR: jalan walau browser memblokir kamera (halaman http://)
    document.getElementById('serialGalBtn').addEventListener('click', function () {
        document.getElementById('serialGalInput').click();
    });
    document.getElementById('serialGalInput').addEventListener('change', function () {
        var file = this.files && this.files[0];
        this.value = '';
        if (!file || galBusy) return;
        if (!/^image\//.test(file.type)) { tampilkanPesan('File terpilih bukan gambar.', true); return; }
        galBusy = true;
        tutupKamera();
        setTimeout(function () {
            tampilkanPesan('Membaca gambar ...');
            Pemindai.unduhBerkas('serialCamRegion', file, { onCode: pakaiKode, onInfo: tampilkanPesan })
                .catch(function () { galBusy = false; });
        }, 400);
    });

    document.getElementById('serialCamClose').addEventListener('click', function () {
        tutupKamera();
        closeModal('serialCamModal');
    });
    // tutup lewat backdrop/Escape (closeModal global) -> matikan kamera juga
    new MutationObserver(function () {
        if (modal.classList.contains('hidden')) tutupKamera();
    }).observe(modal, { attributes: true, attributeFilter: ['class'] });
})();
</script>

@endsection
