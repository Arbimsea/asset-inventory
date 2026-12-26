@extends('layout')


@section('title')Catat Servis Baru
@endsection


@section('content')
<style>
.asset-combo { position: relative; }
.asset-combo-input { width: 100%; }
.asset-combo-list {
    position: absolute; top: calc(100% + 4px); left: 0; right: 0; z-index: 30;
    max-height: 280px; overflow-y: auto;
    background: #FFFFFF; border: 1px solid #E7E4DA;
    border-radius: 10px; box-shadow: 0 14px 34px -12px rgba(60,55,40,0.25);
    display: none;
}
.asset-combo-list.open { display: block; }
.asset-opt {
    display: flex; align-items: center; gap: 10px;
    padding: 9px 14px; cursor: pointer; border-bottom: 1px solid #EFEEE6;
}
.asset-opt:last-child { border-bottom: none; }
.asset-opt:hover, .asset-opt.hl { background: rgba(247,206,38,0.18); }
.asset-opt .ao-code { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: 12px; font-weight: 700; color: #3E3E39; flex-shrink: 0; }
.asset-opt .ao-desc { font-size: 12px; color: #8B8B82; flex: 1; min-width: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.asset-opt .ao-status { font-size: 10px; font-weight: 700; letter-spacing: 0.04em; padding: 2px 8px; border-radius: 99px; border: 1px solid #E7E4DA; color: #6E6E66; flex-shrink: 0; white-space: nowrap; }
.asset-combo-empty { padding: 12px 14px; font-size: 12.5px; color: #9E9E94; text-align: center; }
.asset-selected-tag {
    display: none; align-items: center; gap: 8px; margin-top: 8px;
    font-size: 12px; color: #4E7A17;
}
.asset-selected-tag.show { display: inline-flex; }
.asset-selected-tag button { background: none; border: 0; color: #8B8B82; cursor: pointer; font-size: 14px; padding: 0 2px; }
.asset-selected-tag button:hover { color: #3E3E39; }
:root[data-theme="dark"] .asset-combo-list { background: #2B2F36; border-color: #3C424B; box-shadow: 0 14px 34px -12px rgba(0,0,0,0.55); }
:root[data-theme="dark"] .asset-opt { border-bottom-color: #343941; }
:root[data-theme="dark"] .asset-opt:hover, :root[data-theme="dark"] .asset-opt.hl { background: rgba(247,206,38,0.14); }
:root[data-theme="dark"] .asset-opt .ao-code { color: #ECECE4; }
:root[data-theme="dark"] .asset-opt .ao-desc { color: #9B9D94; }
:root[data-theme="dark"] .asset-opt .ao-status { border-color: #3C424B; color: #C9CAC0; }
:root[data-theme="dark"] .asset-combo-empty { color: #8B8D84; }
:root[data-theme="dark"] .asset-selected-tag { color: #A5D95C; }
:root[data-theme="dark"] .asset-selected-tag button { color: #9B9D94; }
:root[data-theme="dark"] .asset-selected-tag button:hover { color: #ECECE4; }
</style>

<div class="page-header">
    <div class="page-title-box">
        <h1>Buka Tiket Pemeliharaan Baru</h1>
        <p>Isi kronologi kerusakan perangkat. Setelah disimpan, status aset otomatis menjadi <strong>Sedang Diservis</strong>.</p>
    </div>
    <div class="page-actions">
        <a href="<?= e(route('maintenances_list', [])) ?>" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Servis
        </a>
    </div>
</div>

<?php if ((!$assets)): ?>
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <div class="empty-state">
        <div class="empty-icon"><i class="fa-solid fa-cubes-stacked"></i></div>
        <h3>Belum ada aset untuk dibuatkan tiket</h3>
        <p>Tiket servis harus terhubung ke satu perangkat. Tambahkan aset terlebih dahulu, lalu kembali ke halaman ini.</p>
        <div class="empty-actions">
            <?php if ((\App\Support\InventoryView::contains($user_perms, 'assets'))): ?>
            <a href="<?= e(route('asset_create', [])) ?>" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tambah Aset Dulu</a>
            <?php endif; ?>
            <a href="<?= e(route('maintenances_list', [])) ?>" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>
<?php else: ?>

<div class="guide-strip" style="max-width: 800px; margin-left: auto; margin-right: auto;">
    <i class="fa-regular fa-lightbulb"></i>
    <div>
        <strong>Sebelum mengisi:</strong> tiket ini mencatat kerusakan dan tindakan perbaikan. Saat disimpan, status aset otomatis menjadi <b>Sedang Diservis</b>. Setelah perbaikan selesai, tekan tombol <b>Selesaikan</b> di daftar servis.
    </div>
</div>

<div class="card" style="max-width: 800px; margin: 0 auto;">
    <div class="card-header">
        <span class="card-title">Formulir Tiket Servis Lapangan</span>
    </div>
    <div class="card-body">
        <form method="POST" action="" id="serviceForm">
            <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
            <div class="form-group" style="margin-bottom: 18px;">
                <label class="form-label" for="assetSearchInput">Unit Aset <span class="text-danger">*</span></label>
                <div class="asset-combo">
                    <input type="hidden" name="asset_id" id="assetIdInput">
                    <input type="text" id="assetSearchInput" class="form-control asset-combo-input"
                           placeholder="Ketik nomor aset, merek, model, serial number, atau lokasi..."
                           autocomplete="off" required>
                    <div class="asset-combo-list" id="assetComboList"></div>
                </div>
                <span class="asset-selected-tag" id="assetSelectedTag">
                    <i class="fa-solid fa-circle-check"></i>
                    <span id="assetSelectedText"></span>
                    <button type="button" id="assetClearBtn" title="Ganti aset" aria-label="Ganti aset">&times;</button>
                </span>
                <span class="form-text">Membuat tiket servis akan mengubah status aset menjadi <strong>Sedang Diservis</strong> secara otomatis.</span>
            </div>

            <div class="form-group" style="margin-bottom: 18px;">
                <label class="form-label">Kronologi Kerusakan / Gejala Gangguan <span class="text-danger">*</span></label>
                <textarea name="chronology" class="form-control" rows="3"
                          placeholder="Jelaskan detail keluhan, error code, atau indikasi fisik (misal: port LAN 3 mati, kipas berbunyi keras)..." required></textarea>
                <span class="form-text">Tulis apa yang terjadi dan kapan mulai terjadi, sedetail mungkin.</span>
            </div>

            <div class="form-group" style="margin-bottom: 18px;">
                <label class="form-label">Rencana Tindakan Awal (Opsional)</label>
                <textarea name="action" class="form-control" rows="2"
                          placeholder="Pemeriksaan fisik awal, backup konfigurasi, atau pengujian tegangan..."></textarea>
                <span class="form-text">Boleh dikosongkan jika tindakan belum ditentukan.</span>
            </div>

            <div class="form-group" style="margin-bottom: 24px;">
                <label class="form-label">Vendor Rujukan / Lokasi Service Center (Opsional)</label>
                <input type="text" name="vendor" class="form-control"
                       placeholder="Contoh: Authorized Service Center Cisco, atau Bengkel Internal">
                <span class="form-text">Isi jika perbaikan dilakukan pihak ketiga.</span>
            </div>

            <div class="form-actions">
                <a href="<?= e(route('maintenances_list', [])) ?>" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-wrench"></i> Buka Tiket Servis
                </button>
            </div>
        </form>
    </div>
</div>

<script>
(function () {
    const ASSETS = <?= \App\Support\InventoryView::json($assets) ?>;
    const PREFILL = "<?= e($prefill_asset_id) ?>";

    const input = document.getElementById('assetSearchInput');
    const hidden = document.getElementById('assetIdInput');
    const list = document.getElementById('assetComboList');
    const tag = document.getElementById('assetSelectedTag');
    const tagText = document.getElementById('assetSelectedText');
    const clearBtn = document.getElementById('assetClearBtn');
    const form = document.getElementById('serviceForm');

    let hlIndex = -1;
    let current = [];

    const label = a => `${a.asset_number} — ${a.brand} ${a.model}`;
    const detail = a => `${a.cat_name || '-'} · SN: ${a.serial_number || '-'} · Lokasi: ${a.loc_name || '-'}`;

    function labelOf(id) {
        const a = ASSETS.find(x => String(x.id) === String(id));
        return a ? label(a) : '';
    }

    function filter(q) {
        const tokens = q.toLowerCase().split(/\s+/).filter(Boolean);
        if (!tokens.length) return ASSETS.slice(0, 20);
        return ASSETS.filter(a => {
            const hay = [a.asset_number, a.brand, a.model, a.serial_number, a.loc_name, a.cat_name, a.status]
                .map(v => (v || '').toLowerCase()).join(' ');
            return tokens.every(t => hay.includes(t));
        }).slice(0, 30);
    }

    function render() {
        list.innerHTML = '';
        hlIndex = -1;
        if (!current.length) {
            list.innerHTML = '<div class="asset-combo-empty">Tidak ada aset yang cocok.</div>';
        } else {
            current.forEach((a, i) => {
                const div = document.createElement('div');
                div.className = 'asset-opt';
                div.dataset.index = i;
                const code = document.createElement('span');
                code.className = 'ao-code';
                code.textContent = a.asset_number;
                const desc = document.createElement('span');
                desc.className = 'ao-desc';
                desc.textContent = `${a.brand} ${a.model} · ${detail(a)}`;
                const st = document.createElement('span');
                st.className = 'ao-status';
                st.textContent = a.status;
                div.append(code, desc, st);
                div.addEventListener('mousedown', e => { e.preventDefault(); pick(a); });
                list.appendChild(div);
            });
        }
        list.classList.add('open');
    }

    function open() { current = filter(input.value); render(); }
    function close() { list.classList.remove('open'); }

    function pick(a) {
        hidden.value = a.id;
        input.value = label(a);
        input.required = false;
        tagText.textContent = detail(a);
        tag.classList.add('show');
        close();
    }

    function resetSelection() {
        hidden.value = '';
        input.required = true;
        tag.classList.remove('show');
    }

    input.addEventListener('input', () => { resetSelection(); open(); });
    input.addEventListener('focus', open);
    input.addEventListener('blur', () => setTimeout(close, 100));
    clearBtn.addEventListener('click', () => {
        resetSelection();
        input.value = '';
        input.focus();
    });

    input.addEventListener('keydown', e => {
        if (!list.classList.contains('open') && ['ArrowDown', 'ArrowUp'].includes(e.key)) { open(); return; }
        if (e.key === 'ArrowDown') { e.preventDefault(); hlIndex = Math.min(hlIndex + 1, current.length - 1); }
        else if (e.key === 'ArrowUp') { e.preventDefault(); hlIndex = Math.max(hlIndex - 1, 0); }
        else if (e.key === 'Enter') {
            if (current.length) { e.preventDefault(); pick(current[Math.max(hlIndex, 0)]); }
            return;
        } else if (e.key === 'Escape') { close(); return; }
        else return;
        list.querySelectorAll('.asset-opt').forEach((el, i) => el.classList.toggle('hl', i === hlIndex));
        const hl = list.querySelector('.asset-opt.hl');
        if (hl) hl.scrollIntoView({ block: 'nearest' });
    });

    form.addEventListener('submit', e => {
        if (!hidden.value) {
            e.preventDefault();
            input.focus();
            open();
        }
    });

    if (PREFILL) {
        const a = ASSETS.find(x => String(x.id) === String(PREFILL));
        if (a) pick(a);
    }
})();
</script>
<?php endif; ?>

@endsection
