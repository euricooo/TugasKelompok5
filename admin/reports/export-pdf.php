
<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/csrf.php';
require_once __DIR__ . '/../../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

require_role(['admin']);
require_permission($pdo, 'reports.export');

// Daftar laporan yang boleh diekspor.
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

$type = $_GET['type'] ?? '';

if (!isset($reports[$type])) {
    http_response_code(400);
    exit('Jenis laporan tidak valid.');
}

$report = $reports[$type];

$stmt = $pdo->query($report['sql']);
$columnCount = $stmt->columnCount();

$columns = [];
for ($i = 0; $i < $columnCount; $i++) {
    $meta = $stmt->getColumnMeta($i);
    $columns[] = $meta['name'] ?? 'Kolom ' . ($i + 1);
}

$rows = $stmt->fetchAll(PDO::FETCH_NUM);

// Siapkan HTML PDF.
$html = '
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
    @page {
        margin: 25px;
    }

    body {
        font-family: DejaVu Sans, sans-serif;
        font-size: 9px;
        color: #263445;
    }

    .header {
        text-align: center;
        border-bottom: 2px solid #1d4ed8;
        padding-bottom: 12px;
        margin-bottom: 18px;
    }

    .header h2 {
        color: #1d4ed8;
        margin: 0 0 5px;
        font-size: 18px;
    }

    .header p {
        margin: 3px 0;
        color: #64748b;
    }

    h3 {
        text-align: center;
        margin-bottom: 15px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        background-color: #1d4ed8;
        color: white;
        padding: 7px 5px;
        text-align: left;
    }

    td {
        border: 1px solid #dbe2ea;
        padding: 6px 5px;
        word-wrap: break-word;
    }

    tr:nth-child(even) {
        background-color: #f1f5f9;
    }

    .empty {
        text-align: center;
        padding: 20px;
    }

    .footer {
        margin-top: 18px;
        text-align: right;
        color: #64748b;
        font-size: 8px;
    }
</style>
</head>
<body>

<div class="header">
    <h2>PT ARUNIKA DIGITAL NUSANTARA</h2>
    <p>Sistem Informasi Keamanan Basis Data (SIKBD)</p>
</div>

<h3>' . htmlspecialchars($report['title'], ENT_QUOTES, 'UTF-8') . '</h3>

<p>
    Tanggal Cetak: ' . date('d-m-Y H:i:s') . '<br>
    Jumlah Data: ' . count($rows) . '
</p>

<table>
<thead>
<tr>';

foreach ($columns as $column) {
    $html .= '<th>' . htmlspecialchars((string) $column, ENT_QUOTES, 'UTF-8') . '</th>';
}

$html .= '</tr>
</thead>
<tbody>';

if (empty($rows)) {
    $html .= '<tr><td class="empty" colspan="' . max(1, count($columns)) . '">Belum ada data.</td></tr>';
} else {
    foreach ($rows as $row) {
        $html .= '<tr>';

        foreach ($row as $value) {
            $html .= '<td>' .
                nl2br(htmlspecialchars((string) ($value ?? '-'), ENT_QUOTES, 'UTF-8')) .
                '</td>';
        }

        $html .= '</tr>';
    }
}

$html .= '
</tbody>
</table>

<div class="footer">
    Dokumen dibuat secara otomatis oleh sistem SIKBD.
</div>

</body>
</html>';

// Buat PDF.
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('defaultFont', 'DejaVu Sans');

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html, 'UTF-8');
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();

$filename = $type . '_sikbd_' . date('Y-m-d_H-i-s') . '.pdf';

$dompdf->stream($filename, [
    'Attachment' => true
]);

exit;
