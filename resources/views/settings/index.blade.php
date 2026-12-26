@extends('layout')


@section('title')Pengaturan Sistem & Hak Akses
@endsection


@section('extra_head')
<link rel="stylesheet" href="<?= e(asset('static/' . 'css/admin.css') . '?v=' . 5) ?>">

@endsection


@section('content')
<div class="page-header">
    <div class="page-title-box">
        <h1>Pengaturan Sistem</h1>
        <p>Kelola akun staf, hak akses, identitas institusi, dan format penomoran inventaris.</p>
    </div>
</div>

<div class="guide-strip">
    <i class="fa-solid fa-user-shield"></i>
    <div>
        <strong>Arti role:</strong> <b>Super Admin</b> mengatur akun dan sistem. <b>Admin</b> mengelola aset, mutasi, lokasi, servis, dan laporan. <b>Teknisi</b> mencatat aset dan riwayat servis. <b>Auditor</b> hanya melihat laporan.
    </div>
</div>

<div class="settings-wrap">
    <!-- MANAJEMEN AKUN & ROLE -->
    <div class="settings-col">
        <section class="set-panel">
            <div class="set-panel-head">
                <span class="set-panel-title">Daftar Pengguna &amp; Hak Akses</span>
                <span class="set-chip"><?= e(\App\Support\InventoryView::length($users)) ?> akun</span>
            </div>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Nama Lengkap</th>
                            <th>Email Login</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th style="text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $sequence25 = \App\Support\InventoryView::asArray($users); $index25 = 0; ?><?php foreach ($sequence25 as $u): $loop = ["index0" => $index25, "index" => ++$index25]; ?>
                        <tr>
                            <td><strong><?= e(\App\Support\InventoryView::get($u, 'name')) ?></strong></td>
                            <td><?= e(\App\Support\InventoryView::get($u, 'email')) ?></td>
                            <td>
                                <span class="role-badge role-<?= e(str_replace(' ', '-', strtolower(\App\Support\InventoryView::get($u, 'role')))) ?>">
                                    <?= e(\App\Support\InventoryView::get($u, 'role')) ?>
                                </span>
                            </td>
                            <td>
                                <?php if (\App\Support\InventoryView::get($u, 'is_active')): ?>
                                <span class="badge-status badge-active">Aktif</span>
                                <?php else: ?>
                                <span class="badge-status badge-broken">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <button type="button" class="btn btn-secondary btn-sm"
                                        onclick='openEditUserModal(<?= \App\Support\InventoryView::json(\App\Support\InventoryView::get($u, 'id')) ?>, <?= \App\Support\InventoryView::json(\App\Support\InventoryView::get($u, 'name')) ?>, <?= \App\Support\InventoryView::json(\App\Support\InventoryView::get($u, 'role')) ?>, <?= \App\Support\InventoryView::json(\App\Support\InventoryView::get($u, 'is_active')) ?>)'>
                                    Kelola
                                </button>
                                <?php if (((\App\Support\InventoryView::get($u, 'id') != \App\Support\InventoryView::get($current_user, 'id')))): ?>
                                <form method="POST" action="<?= e(route('user_delete', ['id' => \App\Support\InventoryView::get($u, 'id')])) ?>" onsubmit="return confirm('Hapus akun pengguna ini?')" style="display: inline;">
                                    <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
                                    <button type="submit" class="btn btn-secondary btn-sm text-danger" title="Hapus Akun">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- FORM TAMBAH PENGGUNA BARU -->
        <section class="set-panel">
            <div class="set-panel-head">
                <span class="set-panel-title">Tambah Akun Pengguna Baru</span>
            </div>
            <div class="set-panel-body">
                <form method="POST" action="<?= e(route('settings', [])) ?>">
                    <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="add_user">
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="Nama staf..." required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email Akun <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" placeholder="email@inventory.local" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Kata Sandi Awal <span class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Peran / Role Akses <span class="text-danger">*</span></label>
                            <select name="role" class="form-control" required>
                                <option value="Teknisi">Teknisi (Aset, Servis &amp; Lokasi Lapangan)</option>
                                <option value="Admin">Admin (Aset, Mutasi BAST, Servis &amp; Laporan)</option>
                                <option value="Auditor">Auditor (Dashboard &amp; Laporan Audit Read-only)</option>
                                <option value="Super Admin">Super Admin (Akses Penuh Seluruh Sistem)</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Buat Akun Staf</button>
                    </div>
                </form>
            </div>
        </section>
    </div>

    <!-- KONFIGURASI PENOMORAN & MATRIKS AKSES -->
    <div class="settings-col">
        <section class="set-panel">
            <div class="set-panel-head"><span class="set-panel-title">Mode Terang / Gelap</span></div>
            <div class="set-panel-body">
                @php($mode = \Illuminate\Support\Facades\DB::table('system_settings')->where('key', 'mode_web')->value('value') ?: 'bebas')
                <form method="post" action="{{ route('settings') }}">
                    @csrf
                    <input type="hidden" name="csrf_token" value="{{ csrf_token() }}">
                    <input type="hidden" name="action" value="mode_web">
                    @foreach(['terang' => 'Ubah semua akun ke terang', 'gelap' => 'Ubah semua akun ke gelap', 'bebas' => 'Jangan diseragamkan'] as $nilai => $label)
                    <label style="display:block;padding:8px 0"><input type="radio" name="mode_web" value="{{ $nilai }}" @checked($mode === $nilai)> {{ $label }}</label>
                    @endforeach
                    <button type="submit" class="btn btn-primary" style="width:100%">Simpan Mode</button>
                </form>
            </div>
        </section>
        <section class="set-panel">
            <div class="set-panel-head"><span class="set-panel-title">WhatsApp Admin</span></div>
            <div class="set-panel-body">
                @if(session('ok'))<p><strong>{{ session('ok') }}</strong></p>@endif
                @if($errors->any())<p><strong>{{ $errors->first() }}</strong></p>@endif
                <form method="post" action="{{ route('settings') }}">
                    @csrf
                    <input type="hidden" name="csrf_token" value="{{ csrf_token() }}">
                    <input type="hidden" name="action" value="wa_admin">
                    <label for="wa_admin">Nomor untuk bantuan lupa password</label>
                    <input id="wa_admin" name="wa_admin" type="tel" class="form-control" placeholder="Contoh: 081234567890" style="width:100%;margin:8px 0" value="{{ \Illuminate\Support\Facades\DB::table('system_settings')->where('key', 'wa_admin')->value('value') }}">
                    <p>Dipakai tautan "Hubungi admin" di halaman login. Kosongkan untuk menonaktifkan.</p>
                    <button type="submit" class="btn btn-primary">Simpan Nomor</button>
                </form>
            </div>
        </section>
        <section class="set-panel">
            <div class="set-panel-head">
                <span class="set-panel-title">Logo Institusi</span>
                <span class="set-chip">Sidebar</span>
            </div>
            <div class="set-panel-body">
                <div class="logo-setting">
                    <div class="logo-current">
                        <?php if (\App\Support\InventoryView::get($institution, 'logo_path')): ?>
                        <img src="<?= e(asset('static/' . \App\Support\InventoryView::add('uploads/', \App\Support\InventoryView::get($institution, 'logo_path')))) ?>" alt="Logo institusi saat ini">
                        <?php else: ?>
                        <i class="fa-solid fa-boxes-stacked"></i>
                        <?php endif; ?>
                    </div>
                    <div class="logo-copy">
                        <b><?php if (\App\Support\InventoryView::get($institution, 'logo_path')): ?>Logo kustom aktif<?php else: ?>Ikon bawaan sistem<?php endif; ?></b>
                        <p>Logo tampil di pojok kiri sidebar, termasuk pada menu mobile.</p>
                    </div>
                </div>

                <form method="POST" action="<?= e(route('settings', [])) ?>" enctype="multipart/form-data">
                    <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="upload_logo">
                    <div class="form-group">
                        <label class="form-label">Unggah Logo Baru</label>
                        <input type="file" name="logo" class="form-control logo-file" accept="image/png,image/jpeg,image/webp" required>
                        <span class="form-text">PNG transparan disarankan, minimal 128 × 128 px, maks 2 MB.</span>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 12px;">Unggah Logo</button>
                </form>

                <?php if (\App\Support\InventoryView::get($institution, 'logo_path')): ?>
                <form method="POST" action="<?= e(route('settings', [])) ?>" onsubmit="return confirm('Hapus logo kustom dan kembali ke ikon bawaan?')">
                    <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="remove_logo">
                    <button type="submit" class="btn btn-secondary" style="width: 100%; margin-top: 8px;">Hapus Logo Kustom</button>
                </form>
                <?php endif; ?>
            </div>
        </section>

        <section class="set-panel">
            <div class="set-panel-head">
                <span class="set-panel-title">Gambar Login</span>
                <span class="set-chip">Dipertahankan</span>
            </div>
            <div class="set-panel-body">
                <div class="slider-thumbs">
                    <?php foreach ($login_slides as $slide): ?>
                    <div class="slider-thumb"><img src="<?= e(asset('static/uploads/'.$slide)) ?>" alt="Gambar login"></div>
                    <?php endforeach; ?>
                </div>
                <p class="form-text">Tampilan login tetap menggunakan desain Laravel saat ini.</p>
            </div>
        </section>
 
        <section class="set-panel">
            <div class="set-panel-head">
                <span class="set-panel-title">Tema Tampilan Default</span>
            </div>
            <div class="set-panel-body">
                <form method="POST" action="<?= e(route('settings', [])) ?>">
                    <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="update_theme">
                    <span class="form-label">Pilih tema untuk semua pengguna</span>
                    <div class="theme-choice-grid">
                        <label class="theme-choice {{ $web_theme == 'emerald' ? 'on' : '' }}">
                            <input type="radio" name="web_theme" value="emerald" @checked($web_theme == 'emerald')>
                            <span class="theme-choice-name">Emerald Office</span>
                            <span class="theme-choice-desc">Putih, abu muda, aksen hijau tua.</span>
                        </label>
                        <label class="theme-choice {{ $web_theme == 'navy' ? 'on' : '' }}">
                            <input type="radio" name="web_theme" value="navy" @checked($web_theme == 'navy')>
                            <span class="theme-choice-name">Corporate Navy</span>
                            <span class="theme-choice-desc">Biru tua dan putih, sedikit oranye.</span>
                        </label>
                        <label class="theme-choice <?php if ((($web_theme == 'pro'))): ?>on<?php endif; ?>">
                            <input type="radio" name="web_theme" value="pro" <?php if ((($web_theme == 'pro'))): ?>checked<?php endif; ?>>
                            <span class="theme-choice-name">Profesional</span>
                            <span class="theme-choice-desc">Navy tenang, teks besar, ramah mata.</span>
                        </label>
                        <label class="theme-choice <?php if ((($web_theme == 'cyber'))): ?>on<?php endif; ?>">
                            <input type="radio" name="web_theme" value="cyber" <?php if ((($web_theme == 'cyber'))): ?>checked<?php endif; ?>>
                            <span class="theme-choice-name">Transhumanisme</span>
                            <span class="theme-choice-desc">Neon cyan di atas navy, sudut terpotong.</span>
                        </label>
                    </div>
                    <span class="form-text">Mode gelap / terang tetap bisa dipilih tiap pengguna lewat tombol "Mode Gelap / Terang" di sidebar.</span>
                    <button type="submit" class="btn btn-secondary" style="width: 100%;">Simpan Tema Default</button>
                </form>
            </div>
        </section>

        <section class="set-panel">
            <div class="set-panel-head">
                <span class="set-panel-title">Format Kode Inventaris</span>
            </div>
            <div class="set-panel-body">
                <form method="POST" action="<?= e(route('settings', [])) ?>">
                    <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="update_settings">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Pola Penomoran Otomatis</label>
                        <input type="text" name="code_format" class="form-control" value="<?= e($code_format) ?>" required>
                        <span class="form-text">Variabel: <code>[CODE]</code> kategori, <code>[YEAR]</code> tahun berjalan, <code>[SEQ]</code> nomor urut 3 digit.</span>
                    </div>
                    <div class="code-preview">
                        Contoh nomor terbit:
                        <strong>AST-SW-2026-004</strong>
                    </div>
                    <button type="submit" class="btn btn-secondary" style="width: 100%;">Simpan Format Kode</button>
                </form>
            </div>
        </section>

        <section class="set-panel">
            <div class="set-panel-head">
                <span class="set-panel-title">Matriks Hak Akses</span>
            </div>
            <div class="set-panel-body" style="padding: 8px 20px 14px;">
                <ul class="matrix-list">
                    <li><span class="matrix-dot" style="--md:#F89B29;"></span><span><b>Super Admin</b> — akses seluruh modul, manajemen staf dan pengaturan sistem.</span></li>
                    <li><span class="matrix-dot" style="--md:#F7CE26;"></span><span><b>Admin</b> — registrasi aset, mutasi BAST, tiket servis, laporan audit.</span></li>
                    <li><span class="matrix-dot" style="--md:#8CC63F;"></span><span><b>Teknisi</b> — update aset, eksekusi tiket servis, input biaya perbaikan.</span></li>
                    <li><span class="matrix-dot" style="--md:#C3C7CC;"></span><span><b>Auditor</b> — tinjauan dashboard, ekspor Excel, cetak PDF audit (read-only).</span></li>
                </ul>
            </div>
        </section>
    </div>
</div>

<!-- MODAL EDIT ROLE USER -->
<div id="editUserModal" class="modal-overlay set-modal hidden">
    <div class="modal-dialog" style="max-width: 440px;">
        <form id="editUserForm" method="POST" action="">
            <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
            <div class="modal-header">
                <h5 class="modal-title">Ubah Peran & Status Pengguna</h5>
                <button type="button" class="btn-close" onclick="closeModal('editUserModal')">&times;</button>
            </div>
            <div class="modal-body">
                <p id="editUserName" style="font-weight: 700; margin-bottom: 16px; color: var(--slate-900);"></p>
                <div class="form-group" style="margin-bottom: 14px;">
                    <label class="form-label">Role / Hak Akses</label>
                    <select name="role" id="editUserRoleSelect" class="form-control">
                        <option value="Teknisi">Teknisi</option>
                        <option value="Admin">Admin</option>
                        <option value="Auditor">Auditor</option>
                        <option value="Super Admin">Super Admin</option>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom: 14px;">
                    <label class="form-label">Status Akun</label>
                    <select name="is_active" id="editUserStatusSelect" class="form-control">
                        <option value="1">Aktif (Dapat Login)</option>
                        <option value="0">Nonaktif (Akses Dicekal)</option>
                    </select>
                    <span class="form-text">Jika dinonaktifkan, pengguna tidak dapat masuk ke sistem.</span>
                </div>
                <div class="form-group">
                    <label class="form-label">Reset Password (Opsional)</label>
                    <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diganti">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('editUserModal')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
// Pindahkan tanda "terpilih" begitu kartu tema diklik (sebelum disimpan).
document.querySelectorAll('.theme-choice input').forEach(function (input) {
    input.addEventListener('change', function () {
        document.querySelectorAll('.theme-choice').forEach(function (card) {
            card.classList.toggle('on', card.contains(input));
        });
    });
});
</script>
<script>
function openEditUserModal(id, name, role, isActive) {
    document.getElementById('editUserForm').action = `/settings/users/${id}/edit`;
    document.getElementById('editUserName').innerText = `Pengguna: ${name}`;
    document.getElementById('editUserRoleSelect').value = role;
    document.getElementById('editUserStatusSelect').value = (isActive == '1' || isActive == 'True') ? '1' : '0';
    openModal('editUserModal');
}
</script>

@endsection
