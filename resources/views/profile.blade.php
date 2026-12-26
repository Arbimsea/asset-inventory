@extends('layout')


@section('title')Profil Saya
@endsection


@section('extra_head')
<link rel="stylesheet" href="<?= e(asset('static/' . 'css/profile.css') . '?v=' . 2) ?>">

@endsection


@section('content')
<div class="profile-page">
    <div class="page-header">
        <div class="page-title-box">
            <h1>Profil Saya</h1>
            <p>Kelola identitas, foto profil, dan keamanan akun Anda.</p>
        </div>
        <span class="profile-status">Akun Aktif</span>
    </div>

    <form class="profile-layout" id="profileForm" method="POST" action="<?= e(route('profile', [])) ?>" enctype="multipart/form-data">
        <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="remove_avatar" id="removeAvatarFlag" value="0">

        <!-- KARTU IDENTITAS -->
        <aside class="profile-id">
            <div class="profile-id-top">
                <div class="profile-avatar" id="profileAvatar">
                    <?php if (\App\Support\InventoryView::get($user, 'avatar_path')): ?>
                    <img src="<?= e(asset('static/' . \App\Support\InventoryView::add('uploads/', \App\Support\InventoryView::get($user, 'avatar_path')))) ?>" alt="Foto profil <?= e(\App\Support\InventoryView::get($user, 'name')) ?>" id="avatarPreviewImg">
                    <?php else: ?>
                    <span class="profile-avatar-initial"><?= e(strtoupper(\App\Support\InventoryView::get(\App\Support\InventoryView::get($user, 'name'), 0))) ?></span>
                    <?php endif; ?>
                    <label class="profile-avatar-edit" for="avatarInput" title="Ganti foto profil" aria-label="Ganti foto profil">
                        <i class="fa-solid fa-camera"></i>
                    </label>
                </div>

                <div class="profile-id-name"><?= e(\App\Support\InventoryView::get($user, 'name')) ?></div>
                <span class="profile-role is-<?= e(str_replace(' ', '-', strtolower(\App\Support\InventoryView::get($user, 'role')))) ?>"><?= e(\App\Support\InventoryView::get($user, 'role')) ?></span>
                <p class="profile-id-email"><?= e(\App\Support\InventoryView::get($user, 'email')) ?></p>

                <div class="profile-photo-actions">
                    <label for="avatarInput" class="pf-upload">
                        <i class="fa-solid fa-arrow-up-from-bracket"></i> Pilih Foto
                    </label>
                    <button type="button" class="pf-remove" id="avatarRemove" <?php if ((!\App\Support\InventoryView::get($user, 'avatar_path'))): ?>hidden<?php endif; ?>>
                        Hapus foto
                    </button>
                </div>
                <input type="file" name="avatar" id="avatarInput" class="avatar-input" accept="image/jpeg,image/png,image/webp">
                <p class="pf-photo-hint" id="photoHint">JPG, PNG, atau WEBP · maks 2 MB</p>
            </div>

            <div class="profile-id-meta">
                <div class="pf-meta-row">
                    <span>Anggota sejak</span>
                    <b><?= e($member_since) ?></b>
                </div>
                <div class="pf-meta-row">
                    <span>Modul akses</span>
                    <b><?= e(\App\Support\InventoryView::length($user_perms)) ?> modul</b>
                </div>
                <div class="pf-meta-row">
                    <span>Status akun</span>
                    <b>Aktif</b>
                </div>
            </div>
        </aside>

        <!-- FORM -->
        <div class="profile-main">
            <section class="profile-card">
                <div class="profile-card-head">
                    <span class="pc-icon"><i class="fa-solid fa-id-card"></i></span>
                    <div>
                        <h2>Informasi Pribadi</h2>
                        <p>Nama ini tampil pada sidebar, riwayat servis, dan dokumen BAST.</p>
                    </div>
                </div>
                <div class="profile-card-body">
                    <div class="pf-field">
                        <label for="profileName">Nama Lengkap <span class="req">*</span></label>
                        <input type="text" id="profileName" name="name" class="form-control" value="<?= e(\App\Support\InventoryView::get($user, 'name')) ?>" maxlength="150" required autocomplete="name">
                    </div>

                    <div class="pf-grid">
                        <div class="pf-field">
                            <label for="profileEmail">Alamat Email</label>
                            <input type="email" id="profileEmail" class="form-control" value="<?= e(\App\Support\InventoryView::get($user, 'email')) ?>" readonly>
                            <span class="pf-help">Identitas login — tidak dapat diubah sendiri.</span>
                        </div>
                        <div class="pf-field">
                            <label for="profileRole">Peran Sistem</label>
                            <input type="text" id="profileRole" class="form-control" value="<?= e(\App\Support\InventoryView::get($user, 'role')) ?>" readonly>
                            <span class="pf-help">Peran akun ditetapkan oleh Super Admin.</span>
                        </div>
                    </div>
                </div>
            </section>

            <section class="profile-card">
                <div class="profile-card-head">
                    <span class="pc-icon"><i class="fa-solid fa-sliders"></i></span>
                    <div>
                        <h2>Preferensi Pribadi</h2>
                        <p>Disimpan di perangkat yang sedang dipakai, tidak menular ke HP atau laptop lain.</p>
                    </div>
                </div>
                <div class="profile-card-body">
                    <div class="pf-field">
                        <label for="voiceToggle">Suara sapaan saat login</label>
                        <button type="button" id="voiceToggle" class="btn btn-sm">Menyala</button>
                        <span class="pf-help" id="voiceHelp">Sistem membacakan "Selamat datang" sesuai peran Anda begitu berhasil masuk. Kalau perangkat tidak punya suara Indonesia, sapaan memakai bahasa Inggris agar tidak terdengar kaku.</span>
                    </div>
                </div>
                <script>
                (function () {
                    var btn = document.getElementById('voiceToggle');
                    var help = document.getElementById('voiceHelp');
                    function off() { try { return localStorage.getItem('ai-voice') === 'off'; } catch (e) { return false; } }
                    function render() {
                        var mati = off();
                        btn.textContent = mati ? 'Nyalakan suara' : 'Matikan suara';
                        help.textContent = mati
                            ? 'Sapaan suara sedang dimatikan di perangkat ini.'
                            : 'Sistem membacakan "Selamat datang" sesuai peran Anda begitu berhasil masuk. Kalau perangkat tidak punya suara Indonesia, sapaan memakai bahasa Inggris agar tidak terdengar kaku.';
                    }
                    btn.addEventListener('click', function () {
                        try { localStorage.setItem('ai-voice', off() ? 'on' : 'off'); } catch (e) { }
                        render();
                    });
                    render();
                })();
                </script>
            </section>

            <section class="profile-card">
                <div class="profile-card-head">
                    <span class="pc-icon"><i class="fa-solid fa-lock"></i></span>
                    <div>
                        <h2>Keamanan Akun</h2>
                        <p>Biarkan kosong bila kata sandi tidak ingin diganti.</p>
                    </div>
                </div>
                <div class="profile-card-body">
                    <div class="pf-grid">
                        <div class="pf-field">
                            <label for="profilePassword">Kata Sandi Baru</label>
                            <input type="password" id="profilePassword" name="password" class="form-control" placeholder="Minimal 8 karakter" minlength="8" autocomplete="new-password">
                        </div>
                        <div class="pf-field">
                            <label for="profileConfirm">Konfirmasi Kata Sandi</label>
                            <input type="password" id="profileConfirm" name="confirm_password" class="form-control" placeholder="Ulangi kata sandi baru" autocomplete="new-password">
                        </div>
                    </div>
                    <div class="pf-note">
                        <i class="fa-solid fa-circle-info"></i>
                        <span>Gunakan kombinasi huruf dan angka. Setelah kata sandi diubah, gunakan sandi baru pada login berikutnya.</span>
                    </div>
                </div>
            </section>

            <div class="profile-actions">
                <a href="<?= e(route('dashboard', [])) ?>" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
                </button>
            </div>
        </div>
    </form>
</div>

@endsection


@section('extra_scripts')
<script>
(function () {
    const input = document.getElementById('avatarInput');
    const box = document.getElementById('profileAvatar');
    const removeBtn = document.getElementById('avatarRemove');
    const removeFlag = document.getElementById('removeAvatarFlag');
    const hint = document.getElementById('photoHint');
    const initial = <?= \App\Support\InventoryView::json(strtoupper(\App\Support\InventoryView::get(\App\Support\InventoryView::get($user, 'name'), 0))) ?>;
    const defaultHint = 'JPG, PNG, atau WEBP · maks 2 MB';

    function showInitial() {
        const img = box.querySelector('img');
        if (img) img.remove();
        let span = box.querySelector('.profile-avatar-initial');
        if (!span) {
            span = document.createElement('span');
            span.className = 'profile-avatar-initial';
            box.prepend(span);
        }
        span.textContent = initial;
    }

    input.addEventListener('change', function () {
        const file = input.files[0];
        if (!file) return;

        if (!/^image\/(jpeg|png|webp)$/.test(file.type)) {
            hint.textContent = 'Format foto harus JPG, PNG, atau WEBP.';
            hint.classList.add('is-error');
            input.value = '';
            return;
        }
        if (file.size > 2 * 1024 * 1024) {
            hint.textContent = 'Ukuran foto melebihi batas 2 MB.';
            hint.classList.add('is-error');
            input.value = '';
            return;
        }

        hint.textContent = defaultHint;
        hint.classList.remove('is-error');
        removeFlag.value = '0';
        removeBtn.hidden = true;

        const oldImg = box.querySelector('img');
        if (oldImg) URL.revokeObjectURL(oldImg.src);
        const span = box.querySelector('.profile-avatar-initial');
        if (span) span.remove();

        let img = box.querySelector('img');
        if (!img) {
            img = document.createElement('img');
            img.id = 'avatarPreviewImg';
            img.alt = 'Pratinjau foto profil';
            box.prepend(img);
        }
        img.src = URL.createObjectURL(file);
    });

    removeBtn.addEventListener('click', function () {
        removeFlag.value = '1';
        input.value = '';
        showInitial();
        removeBtn.hidden = true;
        hint.textContent = 'Foto akan dihapus saat Anda menyimpan perubahan.';
        hint.classList.remove('is-error');
    });
})();
</script>

@endsection
