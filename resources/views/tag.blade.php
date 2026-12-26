<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= e(\App\Support\InventoryView::get($asset, 'asset_number')) ?> — <?= e(\App\Support\InventoryView::get($asset, 'brand')) ?> <?= e(\App\Support\InventoryView::get($asset, 'model')) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
<style>
:root{--ink:#1E2A20;--paper:#F4EFE2;--line:#D8CFB9;--accent:#3E6B2E;--muted:#7A7362}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Inter',sans-serif;background:var(--paper);color:var(--ink);min-height:100vh;padding:16px 16px 40px}
.wrap{max-width:560px;margin:0 auto}
.brand{display:flex;align-items:center;gap:10px;padding:10px 0 16px}
.brand img{width:38px;height:38px;object-fit:contain;border-radius:6px;background:#fff;border:1px solid var(--line)}
.brand b{font-family:'Space Grotesk',sans-serif;font-size:15px;display:block}
.brand small{color:var(--muted);font-size:11.5px}
.card{background:#fff;border:1px solid var(--line);border-radius:14px;padding:18px;box-shadow:0 6px 18px rgba(60,45,20,.07)}
.code{font-family:'Space Grotesk',sans-serif;font-size:22px;font-weight:700;letter-spacing:.5px}
.name{font-size:16px;font-weight:600;margin-top:2px}
.badge{display:inline-block;margin-top:10px;padding:5px 12px;border-radius:99px;font-size:12px;font-weight:700;color:#fff}
.b-aktif{background:var(--accent)} .b-servis{background:#B9791C} .b-cadangan{background:#4A6FA5} .b-rusak{background:#A94438} .b-afkir{background:#6B6B6B}
.grid{display:grid;grid-template-columns:1fr 1fr;gap:12px 14px;margin-top:16px}
.f{grid-column:span 1}
.f.full{grid-column:span 2}
.f label{display:block;font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:.6px;color:var(--muted);margin-bottom:3px}
.f div{font-size:13.5px;font-weight:500;word-break:break-word}
h2{font-family:'Space Grotesk',sans-serif;font-size:13px;text-transform:uppercase;letter-spacing:.8px;color:var(--muted);margin:22px 0 10px}
.svc{background:#fff;border:1px solid var(--line);border-radius:12px;padding:12px 14px;margin-bottom:8px}
.svc .t{font-size:11px;color:var(--muted);font-weight:600}
.svc .c{font-size:13px;margin-top:3px}
.svc .st{float:right;font-size:11px;font-weight:700;padding:2px 8px;border-radius:99px}
.st-done{background:#E3F0DB;color:var(--accent)} .st-open{background:#FBEBCF;color:#9A6410}
.empty{background:#fff;border:1px dashed var(--line);border-radius:12px;padding:16px;text-align:center;color:var(--muted);font-size:13px}
.foot{margin-top:22px;text-align:center;font-size:11.5px;color:var(--muted)}
.foot a{color:var(--accent);font-weight:600}
@media(max-width:420px){.grid{grid-template-columns:1fr}.f,.f.full{grid-column:span 1}}
</style>
</head>
<body>
<div class="wrap">
  <div class="brand">
    <?php if (($institution && \App\Support\InventoryView::get($institution, 'logo_path'))): ?>
    <img src="<?= e(asset('static/' . \App\Support\InventoryView::add('uploads/', \App\Support\InventoryView::get($institution, 'logo_path')))) ?>" alt="Logo">
    <?php endif; ?>
    <div><b>Asset Inventory System</b><small>Info Tech Support Jabodetabek</small></div>
  </div>

  <div class="card">
    <div class="code"><?= e(\App\Support\InventoryView::get($asset, 'asset_number')) ?></div>
    <div class="name"><?= e(\App\Support\InventoryView::get($asset, 'brand')) ?> <?= e(\App\Support\InventoryView::get($asset, 'model')) ?></div>
    <?php $st = \App\Support\InventoryView::get($asset, 'status'); ?>
    <span class="badge <?php if ((($st == 'Aktif Digunakan'))): ?>b-aktif<?php elseif ((($st == 'Sedang Diservis'))): ?>b-servis<?php elseif ((($st == 'Cadangan'))): ?>b-cadangan<?php elseif ((($st == 'Rusak'))): ?>b-rusak<?php else: ?>b-afkir<?php endif; ?>"><?= e($st) ?></span>
    <div class="grid">
      <div class="f"><label>Kategori</label><div><?= e((\App\Support\InventoryView::get($asset, 'category_name') ?: '-')) ?></div></div>
      <div class="f"><label>Serial Number</label><div><?= e(\App\Support\InventoryView::get($asset, 'serial_number')) ?></div></div>
      <div class="f"><label>Lokasi</label><div><?= e((\App\Support\InventoryView::get($asset, 'location_name') ?: '-')) ?></div></div>
      <div class="f"><label>PIC / Pemegang</label><div><?= e((\App\Support\InventoryView::get($asset, 'pic_name') ?: '-')) ?><?php if (\App\Support\InventoryView::get($asset, 'pic_dept')): ?> <span style="color:var(--muted)">(<?= e(\App\Support\InventoryView::get($asset, 'pic_dept')) ?>)</span><?php endif; ?></div></div>
      <div class="f"><label>Tanggal Pembelian</label><div><?= e((\App\Support\InventoryView::get($asset, 'purchase_date') ? \App\Support\InventoryView::date(\App\Support\InventoryView::get($asset, 'purchase_date')) : 'Belum dicatat')) ?></div></div>
      <div class="f"><label>Garansi Hingga</label><div><?= e((\App\Support\InventoryView::get($asset, 'warranty_until') ? \App\Support\InventoryView::date(\App\Support\InventoryView::get($asset, 'warranty_until')) : '-')) ?></div></div>
      <?php if (\App\Support\InventoryView::get($asset, 'specification')): ?>
      <div class="f full"><label>Spesifikasi</label><div><?= e(\App\Support\InventoryView::get($asset, 'specification')) ?></div></div>
      <?php endif; ?>
    </div>
  </div>

  <h2>Riwayat Servis</h2>
  <?php $sequence6 = \App\Support\InventoryView::asArray($maintenances); $index6 = 0; ?><?php if ($sequence6): ?><?php foreach ($sequence6 as $m): $loop = ["index0" => $index6, "index" => ++$index6]; ?>
  <div class="svc">
    <span class="st <?php if (((\App\Support\InventoryView::get($m, 'status') == 'Selesai'))): ?>st-done<?php else: ?>st-open<?php endif; ?>"><?= e(\App\Support\InventoryView::get($m, 'status')) ?></span>
    <div class="t"><?= e((\App\Support\InventoryView::get($m, 'started_at') ? \App\Support\InventoryView::date(\App\Support\InventoryView::get($m, 'started_at')) : '-')) ?><?php if (\App\Support\InventoryView::get($m, 'vendor')): ?> · <?= e(\App\Support\InventoryView::get($m, 'vendor')) ?><?php endif; ?></div>
    <div class="c"><?= e(\App\Support\InventoryView::get($m, 'chronology')) ?><?php if (\App\Support\InventoryView::get($m, 'action')): ?> <em style="color:var(--muted)">→ <?= e(\App\Support\InventoryView::get($m, 'action')) ?></em><?php endif; ?></div>
  </div>
  <?php endforeach; ?><?php else: ?>
  <div class="empty">Belum ada riwayat servis untuk perangkat ini.</div>
  <?php endif; ?>

  <div class="foot">
    Halaman baca-saja dari stiker inventaris.<br>
    Untuk mengubah data, <a href="<?= e(route('asset_detail', ['id' => \App\Support\InventoryView::get($asset, 'id')])) ?>">lihat detail aset</a>.
  </div>
</div>
</body>
</html>