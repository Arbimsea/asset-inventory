<?php

namespace App\Support;

use ZipArchive;

/** Dependency-free OOXML export, using PHP's optional zip extension. */
final class InventoryWorkbook
{
    private static function xml(string $text): string
    {
        $text = preg_replace('/[^\x{9}\x{A}\x{D}\x{20}-\x{D7FF}\x{E000}-\x{FFFD}\x{10000}-\x{10FFFF}]/u', '', $text) ?? '';
        return htmlspecialchars($text, ENT_XML1 | ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function rows(iterable $assets): array
    {
        $rows = [];
        foreach ($assets as $asset) {
            $rows[] = [
                count($rows)+1, $asset->asset_number, $asset->category_name, $asset->brand, $asset->model,
                $asset->serial_number, $asset->specification ?: '-', $asset->location_name ?: '-',
                $asset->pic_name ?: '-', (float)$asset->purchase_price, $asset->warranty_until ?: '-', $asset->status,
            ];
        }
        return $rows;
    }

    public const HEADERS = ['No','No. Inventaris','Kategori','Brand','Model / Tipe','Serial Number','Spesifikasi','Lokasi',
        'Penanggung Jawab (PIC)','Nilai Perolehan (Rp)','Garansi Sampai','Status'];

    public static function create(iterable $assets, string $user): ?string
    {
        if (!class_exists(ZipArchive::class)) return null;
        $file = tempnam(sys_get_temp_dir(), 'inventory-xlsx-');
        if ($file === false) return null;
        $zip=new ZipArchive();
        if ($zip->open($file, ZipArchive::CREATE | ZipArchive::OVERWRITE)!==true) { @unlink($file); return null; }

        $ns='http://schemas.openxmlformats.org/spreadsheetml/2006/main';
        $rel='http://schemas.openxmlformats.org/officeDocument/2006/relationships';
        $pre='<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
        $contents=[
            '[Content_Types].xml'=>$pre.'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/><Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/></Types>',
            '_rels/.rels'=>$pre.'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="'.$rel.'/officeDocument" Target="xl/workbook.xml"/></Relationships>',
            'xl/workbook.xml'=>$pre.'<workbook xmlns="'.$ns.'" xmlns:r="'.$rel.'"><sheets><sheet name="Rekap Aset Inventaris" sheetId="1" r:id="rId1"/></sheets></workbook>',
            'xl/_rels/workbook.xml.rels'=>$pre.'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="'.$rel.'/worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="'.$rel.'/styles" Target="styles.xml"/></Relationships>',
            'xl/styles.xml'=>$pre.'<styleSheet xmlns="'.$ns.'"><fonts count="3"><font><sz val="11"/><name val="Calibri"/></font><font><b/><color rgb="FFFFFFFF"/><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="14"/><name val="Calibri"/></font></fonts><fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FF0F172A"/><bgColor indexed="64"/></patternFill></fill></fills><borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders><cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs><cellXfs count="4"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/><xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/><xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0" applyFont="1"/><xf numFmtId="3" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1"/></cellXfs></styleSheet>',
        ];
        $rowData = [
            ['LAPORAN AUDIT REKAPITULASI ASET INVENTARIS SISTEM'],
            ['Tanggal Ekspor: '.now()->format('d-m-Y H:i:s').' | Pengunduh: '.$user],
            [], self::HEADERS, ...self::rows($assets),
        ];
        $sheet=$pre.'<worksheet xmlns="'.$ns.'"><sheetViews><sheetView workbookViewId="0"><pane ySplit="4" topLeftCell="A5" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews><cols>';
        foreach ([7,25,20,18,24,25,45,25,30,22,18,22] as $i=>$width) $sheet.='<col min="'.($i+1).'" max="'.($i+1).'" width="'.$width.'" customWidth="1"/>';
        $sheet.='</cols><sheetData>';
        foreach ($rowData as $index=>$row) {
            $r=$index+1; $sheet.='<row r="'.$r.'">';
            foreach ($row as $i=>$value) {
                $ref=chr(65+$i).$r;
                $style=$r===1?2:($r===4?1:($r>4&&$i===9?3:0));
                if (is_int($value)||is_float($value)) $sheet.='<c r="'.$ref.'" s="'.$style.'"><v>'.$value.'</v></c>';
                else $sheet.='<c r="'.$ref.'" s="'.$style.'" t="inlineStr"><is><t xml:space="preserve">'.self::xml((string)$value).'</t></is></c>';
            }
            $sheet.='</row>';
        }
        $sheet.='</sheetData><autoFilter ref="A4:L'.max(4,count($rowData)).'"/><mergeCells count="2"><mergeCell ref="A1:L1"/><mergeCell ref="A2:L2"/></mergeCells></worksheet>';
        $contents['xl/worksheets/sheet1.xml']=$sheet;
        foreach ($contents as $name=>$xml) {
            if (!$zip->addFromString($name,$xml)) { $zip->close(); @unlink($file); return null; }
        }
        if (!$zip->close()) { @unlink($file); return null; }
        return $file;
    }
}
