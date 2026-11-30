
<?php

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../vendor/autoload.php';

require_role(['admin']);
require_permission($pdo, 'reports.export');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

// Daftar laporan dan query database.
$reports = [
    'users' => [
        'title' => 'Laporan Data Pengguna',
        'sql' => "
            SELECT
                u.id AS ID,
                u.username AS Username,
                u.email AS Email,
                u.full_name AS Nama,
                r.name AS Role,
                u.status AS Status,
                u.last_login AS 'Login Terakhir',
                u.created_at AS 'Tanggal Dibuat'
            FROM users u
            LEFT JOIN roles r ON r.id = u.role_id
            ORDER BY u.id DESC
        "
    ],

    'employees' => [
        'title' => 'Laporan Data Karyawan',
        'sql' => "
            SELECT
                id AS ID,
                employee_code AS 'Kode Karyawan',
                name AS Nama,
                department AS Departemen,
                position AS Jabatan,
                phone AS Telepon,
                address AS Alamat,
                created_at AS 'Tanggal Dibuat'
            FROM employees
            ORDER BY id DESC
        "
    ],

    'customers' => [
        'title' => 'Laporan Data Pelanggan',
        'sql' => "
            SELECT
                id AS ID,
                customer_code AS 'Kode Pelanggan',
                name AS Nama,
                email AS Email,
                phone AS Telepon,
                address AS Alamat,
                status AS Status,
                created_at AS 'Tanggal Dibuat'
            FROM customers
            ORDER BY id DESC
        "
    ],

    'incidents' => [
        'title' => 'Laporan Insiden Keamanan',
        'sql' => "
            SELECT
                si.id AS ID,
                si.title AS Judul,
                si.description AS Deskripsi,
                si.severity AS Tingkat,
                si.status AS Status,
                si.resolution AS Penyelesaian,
                u.full_name AS 'Dilaporkan Oleh',
                si.reported_at AS 'Tanggal Laporan',
                si.resolved_at AS 'Tanggal Selesai'
            FROM security_incidents si
            LEFT JOIN users u ON u.id = si.reported_by
            ORDER BY si.id DESC
        "
    ],

    'audit_logs' => [
        'title' => 'Laporan Log Aktivitas',
        'sql' => "
            SELECT
                al.id AS ID,
                u.full_name AS Pengguna,
                al.action AS Aksi,
                al.module AS Modul,
                al.description AS Deskripsi,
                al.ip_address AS 'Alamat IP',
                al.created_at AS 'Waktu Aktivitas'
            FROM audit_logs al
            LEFT JOIN users u ON u.id = al.user_id
            ORDER BY al.id DESC
        "
    ],

    'audit_findings' => [
        'title' => 'Laporan Temuan Audit',
        'sql' => "
            SELECT
                af.id AS ID,
                af.title AS Judul,
                af.description AS Deskripsi,
                af.risk_level AS Risiko,
                af.status AS Status,
                af.recommendation AS Rekomendasi,
                u.full_name AS Auditor,
                af.created_at AS 'Tanggal Dibuat',
                af.updated_at AS 'Terakhir Diperbarui'
            FROM audit_findings af
            LEFT JOIN users u ON u.id = af.auditor_id
            ORDER BY af.id DESC
        "
    ],

    'backups' => [
        'title' => 'Laporan Riwayat Backup',
        'sql' => "
            SELECT
                b.id AS ID,
                u.full_name AS 'Dibuat Oleh',
                b.filename AS Filename,
                b.file_size AS 'Ukuran File (Byte)',
                b.backup_type AS 'Jenis Backup',
                b.status AS Status,
                b.notes AS Catatan,
                b.created_at AS 'Tanggal Backup'
            FROM backups b
            LEFT JOIN users u ON u.id = b.created_by
            ORDER BY b.id DESC
        "
    ]
];

// Validasi jenis laporan.
$type = $_GET['type'] ?? '';

if (!isset($reports[$type])) {
    http_response_code(400);
    exit('Jenis laporan tidak valid.');
}

$report = $reports[$type];

// Ambil data dari database.
$stmt = $pdo->query($report['sql']);
$columns = [];

for ($i = 0; $i < $stmt->columnCount(); $i++) {
    $meta = $stmt->getColumnMeta($i);
    $columns[] = $meta['name'] ?? 'Kolom ' . ($i + 1);
}

$rows = $stmt->fetchAll(PDO::FETCH_NUM);

// Buat spreadsheet.
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

$sheet->setTitle('Laporan');

// Judul dan identitas perusahaan.
$lastColumn = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(
    max(1, count($columns))
);

$sheet->mergeCells("A1:{$lastColumn}1");
$sheet->setCellValue('A1', 'PT ARUNIKA DIGITAL NUSANTARA');

$sheet->mergeCells("A2:{$lastColumn}2");
$sheet->setCellValue('A2', 'Sistem Informasi Keamanan Basis Data (SIKBD)');

$sheet->mergeCells("A4:{$lastColumn}4");
$sheet->setCellValue('A4', $report['title']);

$sheet->mergeCells("A5:{$lastColumn}5");
$sheet->setCellValue(
    'A5',
    'Tanggal Cetak: ' . date('d-m-Y H:i:s')
);

$sheet->mergeCells("A6:{$lastColumn}6");
$sheet->setCellValue(
    'A6',
    'Jumlah Data: ' . count($rows)
);

// Header tabel.
$headerRow = 8;

foreach ($columns as $index => $column) {
    $cell = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($index + 1)
        . $headerRow;

    $sheet->setCellValue($cell, $column);
}

// Isi data tabel.
$dataStartRow = $headerRow + 1;

foreach ($rows as $rowIndex => $row) {
    foreach ($row as $columnIndex => $value) {
        $cell = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($columnIndex + 1)
            . ($dataStartRow + $rowIndex);

        // Semua nilai database ditulis sebagai teks agar tidak
        // dianggap sebagai rumus Excel.
        $sheet->setCellValueExplicit(
            $cell,
            (string) ($value ?? '-'),
            DataType::TYPE_STRING
        );
    }
}

// Gaya judul utama.
$sheet->getStyle("A1:{$lastColumn}1")->applyFromArray([
    'font' => [
        'bold' => true,
        'size' => 18,
        'color' => ['rgb' => '1D4ED8']
    ],
    'alignment' => [
        'horizontal' => Alignment::HORIZONTAL_CENTER
    ]
]);

// Gaya identitas sistem.
$sheet->getStyle("A2:{$lastColumn}2")->applyFromArray([
    'font' => [
        'italic' => true,
        'size' => 11,
        'color' => ['rgb' => '64748B']
    ],
    'alignment' => [
        'horizontal' => Alignment::HORIZONTAL_CENTER
    ]
]);

// Gaya judul laporan.
$sheet->getStyle("A4:{$lastColumn}4")->applyFromArray([
    'font' => [
        'bold' => true,
        'size' => 14
    ],
    'alignment' => [
        'horizontal' => Alignment::HORIZONTAL_CENTER
    ]
]);

// Gaya informasi tanggal dan jumlah data.
$sheet->getStyle("A5:A6")->getFont()->setSize(10);

// Gaya header tabel.
$sheet->getStyle("A{$headerRow}:{$lastColumn}{$headerRow}")
    ->applyFromArray([
        'font' => [
            'bold' => true,
            'color' => ['rgb' => 'FFFFFF']
        ],
        'fill' => [
            'fillType' => Fill::FILL_SOLID,
            'startColor' => ['rgb' => '1D4ED8']
        ],
        'alignment' => [
            'horizontal' => Alignment::HORIZONTAL_CENTER,
            'vertical' => Alignment::VERTICAL_CENTER,
            'wrapText' => true
        ],
        'borders' => [
            'allBorders' => [
                'borderStyle' => Border::BORDER_THIN,
                'color' => ['rgb' => 'CBD5E1']
            ]
        ]
    ]);

$sheet->getRowDimension($headerRow)->setRowHeight(25);

// Gaya isi tabel.
if (count($rows) > 0) {
    $lastDataRow = $dataStartRow + count($rows) - 1;

    $sheet->getStyle("A{$dataStartRow}:{$lastColumn}{$lastDataRow}")
        ->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'E2E8F0']
                ]
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true
            ]
        ]);

    // Warna baris selang-seling.
    for ($row = $dataStartRow; $row <= $lastDataRow; $row++) {
        if (($row - $dataStartRow) % 2 === 1) {
            $sheet->getStyle("A{$row}:{$lastColumn}{$row}")
                ->getFill()
                ->setFillType(Fill::FILL_SOLID);

            $sheet->getStyle("A{$row}:{$lastColumn}{$row}")
                ->getFill()
                ->getStartColor()
                ->setRGB('EFF6FF');
        }
    }

    // Filter tabel.
    $sheet->setAutoFilter(
        "A{$headerRow}:{$lastColumn}{$lastDataRow}"
    );
}

// Lebar kolom otomatis.
for ($i = 1; $i <= count($columns); $i++) {
    $letter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i);
    $sheet->getColumnDimension($letter)->setAutoSize(true);
}

// Bekukan header agar tetap terlihat saat scroll.
$sheet->freezePane('A9');

// Pengaturan halaman cetak.
$sheet->getPageSetup()
    ->setOrientation(
        \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE
    );

$sheet->getPageSetup()
    ->setPaperSize(
        \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4
    );

$sheet->getPageSetup()->setFitToWidth(1);
$sheet->getPageSetup()->setFitToHeight(0);
$sheet->getPageSetup()->setFitToPage(true);

// Nama file.
$filename = $type . '_sikbd_' . date('Y-m-d_H-i-s') . '.xlsx';

// Kirim file ke browser.
while (ob_get_level() > 0) {
    ob_end_clean();
}

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');

$spreadsheet->disconnectWorksheets();

exit;
