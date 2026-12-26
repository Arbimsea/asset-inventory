@extends('layout')


@section('title')Kelola Lokasi & PIC
@endsection


@section('extra_head')
<link rel="stylesheet" href="<?= e(asset('static/' . 'css/admin.css') . '?v=' . 3) ?>">

@endsection


@section('content')
<div class="page-header">
    <div class="page-title-box">
        <h1>Master Lokasi &amp; PIC</h1>
        <p>Daftarkan tempat penyimpanan dan orang penanggung jawab di sini, sebelum mencatat aset.</p>
    </div>
</div>

<div class="guide-strip">
    <i class="fa-solid fa-circle-info"></i>
    <div>
        <strong>Bedanya apa?</strong> <b>Lokasi</b> adalah tempat perangkat berada (ruangan, gudang, atau site klien). <b>PIC</b> adalah orang yang memegang dan bertanggung jawab atas perangkat tersebut. Keduanya dipilih saat menambah aset atau membuat mutasi.
    </div>
</div>

<div class="settings-wrap equal">
    <!-- MODUL LOKASI -->
    <div class="settings-col">
        <section class="set-panel">
            <div class="set-panel-head">
                <span class="set-panel-title">Tambah Lokasi Baru</span>
            </div>
            <div class="set-panel-body">
                <form method="POST" action="<?= e(route('locations_manage', [])) ?>">
                    <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="add_location">
                    <div class="form-group" style="margin-bottom: 14px;">
                        <label class="form-label">Nama Ruangan / Gedung / Site <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Ruang Rapat Utama Lt. 3" autocomplete="off" required>
                    </div>
                    <div class="form-group" style="margin-bottom: 18px;">
                        <label class="form-label">Tipe Lokasi</label>
                        <select name="type" class="form-control">
                            <option value="Ruangan">Ruangan Internal</option>
                            <option value="Ruang Server">Ruang Server / Data Center</option>
                            <option value="Gudang">Gudang / Storage</option>
                            <option value="Klien">Site Klien Eksternal</option>
                        </select>
                        <span class="form-text">Pilih "Site Klien Eksternal" jika perangkat berada di kantor pelanggan.</span>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Simpan Lokasi</button>
                </form>
            </div>
        </section>

        <section class="set-panel">
            <div class="set-panel-head">
                <span class="set-panel-title">Daftar Lokasi</span>
                <span class="set-chip"><?= e(\App\Support\InventoryView::length($locations)) ?> lokasi</span>
            </div>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Nama Lokasi</th>
                            <th>Tipe</th>
                            <th>Aset</th>
                            <th style="text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $sequence38 = \App\Support\InventoryView::asArray($locations); $index38 = 0; ?><?php if ($sequence38): ?><?php foreach ($sequence38 as $l): $loop = ["index0" => $index38, "index" => ++$index38]; ?>
                        <tr>
                            <td><strong><?= e(\App\Support\InventoryView::get($l, 'name')) ?></strong></td>
                            <td><span class="code-tag"><?= e(\App\Support\InventoryView::get($l, 'type')) ?></span></td>
                            <td><?= e(\App\Support\InventoryView::get($l, 'asset_count')) ?> unit</td>
                            <td style="text-align: right;">
                                <form method="POST" action="<?= e(route('location_delete', ['id' => \App\Support\InventoryView::get($l, 'id')])) ?>" onsubmit="return confirm('Hapus lokasi ini?')" style="display: inline;">
                                    <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
                                    <button type="submit" class="btn btn-secondary btn-sm text-danger" title="Hapus Lokasi" <?php if (((\App\Support\InventoryView::get($l, 'asset_count') > 0))): ?>disabled<?php endif; ?>>
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?><?php else: ?>
                        <tr><td colspan="4" style="text-align:center;color:#9E9E94;">Belum ada lokasi terdaftar.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- MODUL PIC -->
    <div class="settings-col">
        <section class="set-panel">
            <div class="set-panel-head">
                <span class="set-panel-title">Tambah PIC / Staf Baru</span>
            </div>
            <div class="set-panel-body">
                <form method="POST" action="<?= e(route('locations_manage', [])) ?>">
                    <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="add_pic">
                    <div class="form-group" style="margin-bottom: 14px;">
                        <label class="form-label">Nama Lengkap PIC <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Rian Pratama" autocomplete="off" required>
                    </div>
                    <div class="form-group" style="margin-bottom: 14px;">
                        <label class="form-label">Departemen / Divisi / Klien <span class="text-danger">*</span></label>
                        <input type="text" name="department_or_client" class="form-control" list="deptOptions"
                               placeholder="Ketik baru atau pilih yang sudah ada..." autocomplete="off" required>
                        <datalist id="deptOptions">
                            <?php $sequence39 = \App\Support\InventoryView::asArray($departments); $index39 = 0; ?><?php foreach ($sequence39 as $d): $loop = ["index0" => $index39, "index" => ++$index39]; ?>
                            <option value="<?= e($d) ?>"></option>
                            <?php endforeach; ?>
                        </datalist>
                        <span class="form-text">Pilih divisi/perusahaan yang sudah ada, atau ketik nama baru.</span>
                    </div>
                    <div class="form-group" style="margin-bottom: 18px;">
                        <label class="form-label">Nomor Kontak / WhatsApp</label>
                        <input type="tel" inputmode="tel" name="phone" class="form-control" placeholder="08xxxxxxxxxx" autocomplete="off">
                        <span class="form-text">Opsional, untuk menghubungi PIC saat perangkat perlu dicek.</span>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Simpan Data PIC</button>
                </form>
            </div>
        </section>

        <section class="set-panel">
            <div class="set-panel-head">
                <span class="set-panel-title">Daftar PIC</span>
                <span class="set-chip"><?= e(\App\Support\InventoryView::length($pics)) ?> orang</span>
            </div>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Nama PIC</th>
                            <th>Departemen / Klien</th>
                            <th>Aset</th>
                            <th style="text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $sequence40 = \App\Support\InventoryView::asArray($pics); $index40 = 0; ?><?php if ($sequence40): ?><?php foreach ($sequence40 as $p): $loop = ["index0" => $index40, "index" => ++$index40]; ?>
                        <tr>
                            <td>
                                <strong><?= e(\App\Support\InventoryView::get($p, 'name')) ?></strong>
                                <?php if (\App\Support\InventoryView::get($p, 'phone')): ?><div class="small text-muted"><?= e(\App\Support\InventoryView::get($p, 'phone')) ?></div><?php endif; ?>
                            </td>
                            <td><?= e(\App\Support\InventoryView::get($p, 'department_or_client')) ?></td>
                            <td><?= e(\App\Support\InventoryView::get($p, 'asset_count')) ?> unit</td>
                            <td style="text-align: right;">
                                <form method="POST" action="<?= e(route('pic_delete', ['id' => \App\Support\InventoryView::get($p, 'id')])) ?>" onsubmit="return confirm('Hapus PIC ini?')" style="display: inline;">
                                    <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
                                    <button type="submit" class="btn btn-secondary btn-sm text-danger" title="Hapus PIC" <?php if (((\App\Support\InventoryView::get($p, 'asset_count') > 0))): ?>disabled<?php endif; ?>>
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?><?php else: ?>
                        <tr><td colspan="4" style="text-align:center;color:#9E9E94;">Belum ada PIC terdaftar.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>

@endsection
