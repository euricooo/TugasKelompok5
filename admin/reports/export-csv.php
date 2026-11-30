
<?php
require_once __DIR__ . '/../../includes/auth.php';

require_role(['admin']);
require_permission($pdo, 'reports.export');

$reports = [
    'users' => [
        'title' => 'Laporan Data Pengguna',
        'sql' => "
            SELECT
                u.id AS 'ID',
                u.username AS 'Username',
                u.email AS 'Email',
                u.full_name AS 'Nama Lengkap',
                r.name AS 'Role',
                u.status AS 'Status',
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
                id AS 'ID',
                employee_code AS 'Kode Karyawan',
                name AS 'Nama',
                department AS 'Departemen',
                position AS 'Jabatan',
                phone AS 'Telepon',
                address AS 'Alamat',
                created_at AS 'Tanggal Dibuat'
            FROM employees
            ORDER BY id DESC
        "
    ],

    'customers' => [
        'title' => 'Laporan Data Pelanggan',
        'sql' => "
            SELECT
                id AS 'ID',
                customer_code AS 'Kode Pelanggan',
                name AS 'Nama',
                email AS 'Email',
                phone AS 'Telepon',
                address AS 'Alamat',
                status AS 'Status',
                created_at AS 'Tanggal Dibuat'
            FROM customers
            ORDER BY id DESC
        "
    ],

    'incidents' => [
        'title' => 'Laporan Insiden Keamanan',
        'sql' => "
            SELECT
                si.id AS 'ID',
                si.title AS 'Judul Insiden',
                si.description AS 'Deskripsi',
                si.severity AS 'Tingkat Risiko',
                si.status AS 'Status',
                si.resolution AS 'Penyelesaian',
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
                al.id AS 'ID',
                u.full_name AS 'Nama Pengguna',
                al.action AS 'Aktivitas',
                al.module AS 'Modul',
                al.description AS 'Deskripsi',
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
                af.id AS 'ID',
                af.title AS 'Judul Temuan',
                af.description AS 'Deskripsi',
                af.risk_level AS 'Tingkat Risiko',
                af.status AS 'Status',
                af.recommendation AS 'Rekomendasi',
                u.full_name AS 'Auditor',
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
                b.id AS 'ID',
                u.full_name AS 'Dibuat Oleh',
                b.filename AS 'Nama File',
                b.file_size AS 'Ukuran File (Byte)',
                b.backup_type AS 'Jenis Backup',
                b.status AS 'Status',
                b.notes AS 'Catatan',
                b.created_at AS 'Tanggal Backup'
            FROM backups b
            LEFT JOIN users u ON u.id = b.created_by
            ORDER BY b.id DESC
        "
    ]
];

$type = $_GET['type'] ?? '';

if (!isset($reports[$type])) {
    http_response_code(404);
    exit('Jenis laporan tidak ditemukan.');
}

$report = $reports[$type];

$stmt = $pdo->query($report['sql']);

$filename = $type . '_' . date('Y-m-d_H-i-s') . '.csv';

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');
header('Expires: 0');

$output = fopen('php://output', 'w');

// BOM agar karakter Indonesia terbaca dengan baik di Excel.
fwrite($output, "\xEF\xBB\xBF");

// Header kolom.
$columns = array_keys($reports[$type]['sql'] ? $stmt->fetch(PDO::FETCH_ASSOC) ?: [] : []);
if (empty($columns)) {
    // Ambil ulang metadata kolom bila laporan tidak memiliki data.
    $stmt = $pdo->query($report['sql']);
    $columnCount = $stmt->columnCount();
    $columns = [];

    for ($i = 0; $i < $columnCount; $i++) {
        $meta = $stmt->getColumnMeta($i);
        $columns[] = $meta['name'] ?? 'Kolom ' . ($i + 1);
    }
} else 
 

$stmt = $pdo->query($report['sql']);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$filename = $type . '_' . date('Y-m-d_H-i-s') . '.csv';

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');
header('Expires: 0');

$output = fopen('php://output', 'w');

// BOM agar karakter Indonesia terbaca dengan baik di Excel.
fwrite($output, "\xEF\xBB\xBF");

// Ambil nama kolom dari hasil query.
$columns = !empty($rows)
    ? array_keys($rows[0])
    : array_map(
        fn($i) => $stmt->getColumnMeta($i)['name'] ?? 'Kolom ' . ($i + 1),
        range(0, $stmt->columnCount() - 1)
    );

fputcsv($output, $columns);

foreach ($rows as $row) {
    $values = [];

    foreach ($row as $value) {
        $value = (string) ($value ?? '');

        if (preg_match('/^[\s]*[=+\-@]/u', $value)) {
            $value = "'" . $value;
        }

        $values[] = $value;
    }

    fputcsv($output, $values);
}

fclose($output);
exit;
