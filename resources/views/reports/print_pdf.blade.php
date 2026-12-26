<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Rekapitulasi Audit Aset IT</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            color: #0F172A;
            background: #FFFFFF;
            padding: 30px;
            font-size: 11pt;
            line-height: 1.4;
        }
        .header {
            border-bottom: 2px solid #0F172A;
            padding-bottom: 12px;
            margin-bottom: 24px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }
        .header h1 {
            font-size: 16pt;
            font-weight: 800;
            margin: 0 0 4px 0;
            text-transform: uppercase;
        }
        .header p {
            margin: 0;
            font-size: 9pt;
            color: #64748B;
        }
        .meta-info {
            text-align: right;
            font-size: 9pt;
            color: #475569;
        }
        .kpi-row {
            display: flex;
            gap: 20px;
            margin-bottom: 24px;
        }
        .kpi-box {
            flex: 1;
            padding: 12px;
            border: 1px solid #CBD5E1;
            border-radius: 6px;
            background: #F8FAFC;
        }
        .kpi-box span {
            font-size: 8.5pt;
            color: #64748B;
            font-weight: 600;
            display: block;
            margin-bottom: 4px;
        }
        .kpi-box h3 {
            font-size: 13pt;
            margin: 0;
            font-weight: 700;
            color: #0F172A;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9pt;
            margin-bottom: 30px;
        }
        th, td {
            border: 1px solid #CBD5E1;
            padding: 8px 10px;
            text-align: left;
        }
        th {
            background-color: #0F172A;
            color: #FFFFFF;
            font-weight: 600;
        }
        tr:nth-child(even) {
            background-color: #F8FAFC;
        }
        .signature-section {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
            page-break-inside: avoid;
        }
        .sig-box {
            text-align: center;
            width: 200px;
        }
        .sig-line {
            margin-top: 60px;
            border-top: 1px solid #0F172A;
            font-weight: 700;
            padding-top: 4px;
        }
        .no-print {
            margin-bottom: 20px;
            padding: 10px 16px;
            background: #EFF6FF;
            border: 1px solid #BFDBFE;
            border-radius: 6px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .btn-print {
            background: #2563EB;
            color: #FFFFFF;
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            font-weight: 600;
            cursor: pointer;
        }
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <div><strong>Pratinjau Cetak Audit:</strong> Pastikan opsi latar belakang cetak (Background Graphics) diaktifkan jika diperlukan.</div>
        <button class="btn-print" onclick="window.print()">Cetak Dokumen (Ctrl+P)</button>
    </div>

    <div class="header">
        <div>
            <h1>Asset Inventory System</h1>
            <p>Laporan Resmi Rekapitulasi Audit Fisik Aset & Kondisi Operasional IT</p>
        </div>
        <div class="meta-info">
            <div>Tanggal Dokumen: <strong><?= e($date_str) ?></strong></div>
            <div>Sistem: Enterprise Web Version 1.0</div>
        </div>
    </div>

    <div class="kpi-row">
        <div class="kpi-box">
            <span>TOTAL POPULASI ASET</span>
            <h3><?= e(\App\Support\InventoryView::length($assets)) ?> Unit</h3>
        </div>
        <div class="kpi-box">
            <span>TOTAL NILAI ASET (PEROLEHAN)</span>
            <h3>Rp <?= e(number_format((float)($total_value), 0, '.', ',')) ?></h3>
        </div>
        <div class="kpi-box">
            <span>TOTAL BIAYA PEMELIHARAAN</span>
            <h3>Rp <?= e(number_format((float)($total_service), 0, '.', ',')) ?></h3>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 30px; text-align: center;">No</th>
                <th>No. Inventaris</th>
                <th>Kategori</th>
                <th>Brand & Model</th>
                <th>Serial Number</th>
                <th>Lokasi</th>
                <th>Penanggung Jawab (PIC)</th>
                <th style="text-align: right;">Nilai (Rp)</th>
                <th style="text-align: center;">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php $sequence33 = \App\Support\InventoryView::asArray($assets); $index33 = 0; ?><?php foreach ($sequence33 as $a): $loop = ["index0" => $index33, "index" => ++$index33]; ?>
            <tr>
                <td style="text-align: center;"><?= e(\App\Support\InventoryView::get($loop, 'index')) ?></td>
                <td><strong><?= e(\App\Support\InventoryView::get($a, 'asset_number')) ?></strong></td>
                <td><?= e(\App\Support\InventoryView::get($a, 'category_name')) ?></td>
                <td><?= e(\App\Support\InventoryView::get($a, 'brand')) ?> <?= e(\App\Support\InventoryView::get($a, 'model')) ?></td>
                <td><code><?= e(\App\Support\InventoryView::get($a, 'serial_number')) ?></code></td>
                <td><?= e((\App\Support\InventoryView::get($a, 'location_name') ?: '-')) ?></td>
                <td><?= e((\App\Support\InventoryView::get($a, 'pic_name') ?: '-')) ?></td>
                <td style="text-align: right;"><?= e(number_format((float)((\App\Support\InventoryView::get($a, 'purchase_price') ?: 0)), 0, '.', ',')) ?></td>
                <td style="text-align: center;"><?= e(\App\Support\InventoryView::get($a, 'status')) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="signature-section">
        <div class="sig-box">
            <div>Dipersiapkan oleh,</div>
            <div class="sig-line">Staff Inventaris Aset</div>
        </div>
        <div class="sig-box">
            <div>Diverifikasi oleh,</div>
            <div class="sig-line">Auditor Internal IT</div>
        </div>
        <div class="sig-box">
            <div>Disetujui oleh,</div>
            <div class="sig-line">Head of IT Infrastructure</div>
        </div>
    </div>
</body>
</html>