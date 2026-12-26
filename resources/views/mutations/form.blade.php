@extends('layout')


@section('title')Form Mutasi Aset
@endsection


@section('content')
<div class="page-header">
    <div class="page-title-box">
        <h1>Formulir Mutasi & Pemindahan Aset</h1>
        <p>Pindahkan perangkat ke lokasi atau penanggung jawab baru. Dokumen BAST dibuat otomatis.</p>
    </div>
    <div class="page-actions">
        <a href="<?= e(route('mutations_list', [])) ?>" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Mutasi
        </a>
    </div>
</div>

<?php if ((!$assets)): ?>
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <div class="empty-state">
        <div class="empty-icon"><i class="fa-solid fa-cubes-stacked"></i></div>
        <h3>Belum ada aset untuk dimutasi</h3>
        <p>Mutasi harus terhubung ke satu perangkat. Tambahkan aset terlebih dahulu, lalu kembali ke halaman ini.</p>
        <div class="empty-actions">
            <?php if ((\App\Support\InventoryView::contains($user_perms, 'assets'))): ?>
            <a href="<?= e(route('asset_create', [])) ?>" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tambah Aset Dulu</a>
            <?php endif; ?>
            <a href="<?= e(route('mutations_list', [])) ?>" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>
<?php elseif (((!$locations) ?: (!$pics))): ?>
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <div class="empty-state">
        <div class="empty-icon"><i class="fa-solid fa-location-dot"></i></div>
        <h3>Lengkapi Lokasi &amp; PIC terlebih dahulu</h3>
        <p>Untuk mencatat perpindahan, sistem membutuhkan minimal satu lokasi tujuan dan satu PIC penerima.</p>
        <div class="empty-actions">
            <a href="<?= e(route('locations_manage', [])) ?>" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Atur Lokasi &amp; PIC</a>
            <a href="<?= e(route('mutations_list', [])) ?>" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>
<?php else: ?>

<div class="guide-strip" style="max-width: 800px; margin-left: auto; margin-right: auto;">
    <i class="fa-regular fa-lightbulb"></i>
    <div>
        <strong>Formulir ini dipakai saat perangkat berpindah tempat atau berganti penanggung jawab.</strong> Setelah disimpan, lokasi dan PIC pada data aset ikut diperbarui, dan nomor BAST dibuat otomatis.
    </div>
</div>

<div class="card" style="max-width: 800px; margin: 0 auto;">
    <div class="card-header">
        <span class="card-title">Rincian Pemindahan & Penugasan Baru</span>
    </div>
    <div class="card-body">
        <form method="POST" action="">
            <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
            <div class="form-group" style="margin-bottom: 18px;">
                <label class="form-label">Pilih Aset yang Dimutasi <span class="text-danger">*</span></label>
                <select name="asset_id" id="mutationAssetSelect" class="form-control" required
                        data-searchable data-placeholder="Ketik nomor aset, merek, atau model...">
                    <option value="">-- Pilih Unit Aset --</option>
                    <?php $sequence35 = \App\Support\InventoryView::asArray($assets); $index35 = 0; ?><?php foreach ($sequence35 as $a): $loop = ["index0" => $index35, "index" => ++$index35]; ?>
                    <option value="<?= e(\App\Support\InventoryView::get($a, 'id')) ?>" data-loc="<?= e((\App\Support\InventoryView::get($a, 'loc_name') ?: 'Belum ada')) ?>" data-pic="<?= e((\App\Support\InventoryView::get($a, 'pic_name') ?: 'Belum ada')) ?>"
                            data-desc="Saat ini di <?= e((\App\Support\InventoryView::get($a, 'loc_name') ?: 'Belum ada')) ?> · PIC <?= e((\App\Support\InventoryView::get($a, 'pic_name') ?: 'Belum ada')) ?>">
                        <?= e(\App\Support\InventoryView::get($a, 'asset_number')) ?> — <?= e(\App\Support\InventoryView::get($a, 'brand')) ?> <?= e(\App\Support\InventoryView::get($a, 'model')) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
                <span class="form-text">Ketik nomor aset, merek, atau model, lalu pilih dari daftar.</span>
                <div id="currentAssetInfo" style="margin-top: 6px; font-size: 12px; color: var(--blue-accent); font-weight: 500;"></div>
            </div>

            <div class="form-grid" style="margin-bottom: 18px;">
                <div class="form-group">
                    <label class="form-label">Lokasi Penempatan Baru <span class="text-danger">*</span></label>
                    <select name="to_location_id" class="form-control" required
                            data-searchable data-placeholder="Ketik nama lokasi tujuan...">
                        <option value="">-- Pilih Lokasi Tujuan --</option>
                        <?php $sequence36 = \App\Support\InventoryView::asArray($locations); $index36 = 0; ?><?php foreach ($sequence36 as $l): $loop = ["index0" => $index36, "index" => ++$index36]; ?>
                        <option value="<?= e(\App\Support\InventoryView::get($l, 'id')) ?>" data-desc="<?= e(\App\Support\InventoryView::get($l, 'type')) ?>"><?= e(\App\Support\InventoryView::get($l, 'name')) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <span class="form-text">Ketik nama lokasi tujuan, lalu pilih dari daftar.</span>
                </div>

                <div class="form-group">
                    <label class="form-label">PIC / Penanggung Jawab Baru <span class="text-danger">*</span></label>
                    <select name="to_pic_id" class="form-control" required
                            data-searchable data-placeholder="Ketik nama PIC penerima...">
                        <option value="">-- Pilih PIC Penerima --</option>
                        <?php $sequence37 = \App\Support\InventoryView::asArray($pics); $index37 = 0; ?><?php foreach ($sequence37 as $p): $loop = ["index0" => $index37, "index" => ++$index37]; ?>
                        <option value="<?= e(\App\Support\InventoryView::get($p, 'id')) ?>" data-desc="<?= e(\App\Support\InventoryView::get($p, 'department_or_client')) ?><?php if (\App\Support\InventoryView::get($p, 'phone')): ?> · <?= e(\App\Support\InventoryView::get($p, 'phone')) ?><?php endif; ?>"><?= e(\App\Support\InventoryView::get($p, 'name')) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <span class="form-text">Ketik nama PIC atau departemen, lalu pilih dari daftar.</span>
                </div>
            </div>

            <div class="form-grid" style="margin-bottom: 18px;">
                <div class="form-group">
                    <label class="form-label">Tanggal Efektif Mutasi <span class="text-danger">*</span></label>
                    <input type="date" name="effective_date" class="form-control" value="<?= e($today) ?>" required>
                    <span class="form-text">Tanggal perpindahan mulai berlaku.</span>
                </div>

                <div class="form-group">
                    <label class="form-label">Alasan / Dasar Mutasi <span class="text-danger">*</span></label>
                    <input type="text" name="reason" class="form-control" 
                           placeholder="Contoh: Penugasan proyek klien baru, pergantian staf kantor..." required>
                    <span class="form-text">Alasan ini akan tercetak pada dokumen BAST.</span>
                </div>
            </div>

            <div class="form-actions">
                <a href="<?= e(route('mutations_list', [])) ?>" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-file-contract"></i> Proses Mutasi & Terbitkan BAST
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('mutationAssetSelect').addEventListener('change', function() {
    const opt = this.options[this.selectedIndex];
    const info = document.getElementById('currentAssetInfo');
    if (opt.value) {
        info.innerText = `Lokasi sekarang: ${opt.dataset.loc} | PIC saat ini: ${opt.dataset.pic}`;
    } else {
        info.innerText = '';
    }
});
</script>
<?php endif; ?>

@endsection
