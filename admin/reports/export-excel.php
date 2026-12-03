<?php
require_once __DIR__ . '/../../includes/report_helper.php';

[$type, $report] = report_boot($pdo);

if (!class_exists('ZipArchive')) {
    report_fail('Ekstensi PHP "zip" tidak aktif di server ini, sehingga file Excel tidak dapat dibuat. Silakan gunakan format CSV atau PDF.');
}

$data = report_fetch($pdo, $report);
$columns = $data['columns'];
$rows = $data['rows'];

// ---------- helper XML ----------
function x_esc(string $s): string
{
    $s = preg_replace('/[^\x{9}\x{A}\x{D}\x{20}-\x{D7FF}\x{E000}-\x{FFFD}]/u', '', $s) ?? '';
    return htmlspecialchars($s, ENT_XML1 | ENT_QUOTES, 'UTF-8');
}

function x_len(string $s): int
{
    return function_exists('mb_strlen') ? mb_strlen($s, 'UTF-8') : strlen($s);
}

function x_col(int $n): string // 1 => A
{
    $s = '';
    while ($n > 0) {
        $m = ($n - 1) % 26;
        $s = chr(65 + $m) . $s;
        $n = intdiv($n - $m - 1, 26);
    }
    return $s;
}

function x_cell(string $ref, string $value, int $style): string
{
    return '<c r="' . $ref . '" s="' . $style . '" t="inlineStr"><is><t xml:space="preserve">'
        . x_esc($value) . '</t></is></c>';
}

$colCount = max(1, count($columns));
$lastCol = x_col($colCount);
$headerRow = 8;
$firstData = $headerRow + 1;
$lastRow = $headerRow + count($rows);

// ---------- sheet1.xml ----------
$sheet = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
    . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
    . '<sheetPr><pageSetUpPr fitToPage="1"/></sheetPr>'
    . '<sheetViews><sheetView workbookViewId="0" showGridLines="0">'
    . '<pane ySplit="' . $headerRow . '" topLeftCell="A' . $firstData . '" activePane="bottomLeft" state="frozen"/>'
    . '</sheetView></sheetViews>'
    . '<sheetFormatPr defaultRowHeight="15"/>';

// Lebar kolom.
$sheet .= '<cols>';
foreach ($columns as $i => $name) {
    $max = x_len($name) + 4;
    foreach (array_slice($rows, 0, 300) as $r) {
        $max = max($max, min(60, x_len($r[$i] ?? '') + 2));
    }
    $max = max(10, min(60, $max));
    $sheet .= '<col min="' . ($i + 1) . '" max="' . ($i + 1) . '" width="' . $max . '" customWidth="1"/>';
}
$sheet .= '</cols><sheetData>';

$titleRows = [
    1 => ['PT ARUNIKA DIGITAL NUSANTARA', 2, 28],
    2 => ['Sistem Informasi Keamanan Basis Data (SIKBD)', 3, 18],
    4 => [$report['title'], 4, 22],
    5 => ['Tanggal Cetak: ' . date('d-m-Y H:i:s'), 6, 15],
    6 => ['Jumlah Data: ' . count($rows), 6, 15],
];
foreach ($titleRows as $r => [$text, $style, $height]) {
    $sheet .= '<row r="' . $r . '" ht="' . $height . '" customHeight="1">' . x_cell('A' . $r, $text, $style) . '</row>';
}

// Header tabel.
$sheet .= '<row r="' . $headerRow . '" ht="25" customHeight="1">';
foreach ($columns as $i => $name) {
    $sheet .= x_cell(x_col($i + 1) . $headerRow, $name, 1);
}
$sheet .= '</row>';

// Data (semua ditulis sebagai teks agar tidak dianggap rumus).
foreach ($rows as $n => $row) {
    $r = $firstData + $n;
    $style = ($n % 2 === 1) ? 7 : 5;
    $sheet .= '<row r="' . $r . '">';
    foreach ($columns as $i => $_) {
        $sheet .= x_cell(x_col($i + 1) . $r, (string) ($row[$i] ?? ''), $style);
    }
    $sheet .= '</row>';
}

$sheet .= '</sheetData>';
if (count($rows) > 0) {
    $sheet .= '<autoFilter ref="A' . $headerRow . ':' . $lastCol . $lastRow . '"/>';
}
$sheet .= '<mergeCells count="3">'
    . '<mergeCell ref="A1:' . $lastCol . '1"/>'
    . '<mergeCell ref="A2:' . $lastCol . '2"/>'
    . '<mergeCell ref="A4:' . $lastCol . '4"/>'
    . '</mergeCells>'
    . '<pageMargins left="0.4" right="0.4" top="0.6" bottom="0.6" header="0.3" footer="0.3"/>'
    . '<pageSetup paperSize="9" orientation="landscape" fitToWidth="1" fitToHeight="0"/>'
    . '</worksheet>';

// ---------- styles.xml ----------
$styles = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
    . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
    . '<fonts count="6">'
    . '<font><sz val="11"/><name val="Calibri"/></font>'                                            // 0 normal
    . '<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'                 // 1 header
    . '<font><b/><sz val="18"/><color rgb="FF1D4ED8"/><name val="Calibri"/></font>'                 // 2 judul
    . '<font><i/><sz val="11"/><color rgb="FF64748B"/><name val="Calibri"/></font>'                 // 3 sub
    . '<font><b/><sz val="14"/><name val="Calibri"/></font>'                                        // 4 judul laporan
    . '<font><sz val="10"/><name val="Calibri"/></font>'                                            // 5 info
    . '</fonts>'
    . '<fills count="4">'
    . '<fill><patternFill patternType="none"/></fill>'
    . '<fill><patternFill patternType="gray125"/></fill>'
    . '<fill><patternFill patternType="solid"><fgColor rgb="FF1D4ED8"/><bgColor indexed="64"/></patternFill></fill>'
    . '<fill><patternFill patternType="solid"><fgColor rgb="FFEFF6FF"/><bgColor indexed="64"/></patternFill></fill>'
    . '</fills>'
    . '<borders count="2">'
    . '<border><left/><right/><top/><bottom/><diagonal/></border>'
    . '<border>'
    . '<left style="thin"><color rgb="FFCBD5E1"/></left><right style="thin"><color rgb="FFCBD5E1"/></right>'
    . '<top style="thin"><color rgb="FFCBD5E1"/></top><bottom style="thin"><color rgb="FFCBD5E1"/></bottom><diagonal/>'
    . '</border>'
    . '</borders>'
    . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
    . '<cellXfs count="8">'
    . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
    . '<xf numFmtId="49" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
    . '<xf numFmtId="49" fontId="2" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
    . '<xf numFmtId="49" fontId="3" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
    . '<xf numFmtId="49" fontId="4" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
    . '<xf numFmtId="49" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment vertical="top" wrapText="1"/></xf>'
    . '<xf numFmtId="49" fontId="5" fillId="0" borderId="0" xfId="0" applyFont="1"/>'
    . '<xf numFmtId="49" fontId="0" fillId="3" borderId="1" xfId="0" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="top" wrapText="1"/></xf>'
    . '</cellXfs>'
    . '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
    . '</styleSheet>';

$contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
    . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
    . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
    . '<Default Extension="xml" ContentType="application/xml"/>'
    . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
    . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
    . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
    . '</Types>';

$rels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
    . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
    . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
    . '</Relationships>';

$workbook = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
    . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
    . '<sheets><sheet name="Laporan" sheetId="1" r:id="rId1"/></sheets>'
    . '</workbook>';

$workbookRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
    . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
    . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
    . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
    . '</Relationships>';

// ---------- zip ----------
$tmp = tempnam(report_tmp_dir(), 'xlsx');
if ($tmp === false) {
    report_fail('Tidak dapat membuat file sementara di server.');
}

$zip = new ZipArchive();
if ($zip->open($tmp, ZipArchive::OVERWRITE | ZipArchive::CREATE) !== true) {
    @unlink($tmp);
    report_fail('Tidak dapat membuat file Excel (gagal membuka arsip zip).');
}
$zip->addFromString('[Content_Types].xml', $contentTypes);
$zip->addFromString('_rels/.rels', $rels);
$zip->addFromString('xl/workbook.xml', $workbook);
$zip->addFromString('xl/_rels/workbook.xml.rels', $workbookRels);
$zip->addFromString('xl/styles.xml', $styles);
$zip->addFromString('xl/worksheets/sheet1.xml', $sheet);
if (!$zip->close()) {
    @unlink($tmp);
    report_fail('Gagal menyimpan file Excel.');
}

$filename = $type . '_sikbd_' . date('Y-m-d_H-i-s') . '.xlsx';
report_start_download(
    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    $filename,
    (int) filesize($tmp)
);

readfile($tmp);
@unlink($tmp);
exit;
