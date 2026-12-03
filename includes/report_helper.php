<?php
/**
 * Helper bersama untuk ekspor laporan (CSV, PDF, Excel).
 * Tidak membutuhkan library dari folder vendor.
 */

require_once __DIR__ . '/auth.php';

/** Daftar laporan: judul + query. Satu sumber untuk semua format. */
function report_definitions(): array
{
    return [
        'users' => [
            'title' => 'Laporan Data Pengguna',
            'sql' => "
                SELECT u.id AS 'ID', u.username AS 'Username', u.email AS 'Email',
                       u.full_name AS 'Nama Lengkap', r.name AS 'Role',
                       u.status AS 'Status', u.last_login AS 'Login Terakhir',
                       u.created_at AS 'Tanggal Dibuat'
                FROM users u
                LEFT JOIN roles r ON r.id = u.role_id
                ORDER BY u.id DESC"
        ],
        'employees' => [
            'title' => 'Laporan Data Karyawan',
            'sql' => "
                SELECT id AS 'ID', employee_code AS 'Kode Karyawan', name AS 'Nama',
                       department AS 'Departemen', position AS 'Jabatan',
                       phone AS 'Telepon', address AS 'Alamat',
                       created_at AS 'Tanggal Dibuat'
                FROM employees
                ORDER BY id DESC"
        ],
        'customers' => [
            'title' => 'Laporan Data Pelanggan',
            'sql' => "
                SELECT id AS 'ID', customer_code AS 'Kode Pelanggan', name AS 'Nama',
                       email AS 'Email', phone AS 'Telepon', address AS 'Alamat',
                       status AS 'Status', created_at AS 'Tanggal Dibuat'
                FROM customers
                ORDER BY id DESC"
        ],
        'incidents' => [
            'title' => 'Laporan Insiden Keamanan',
            'sql' => "
                SELECT si.id AS 'ID', si.title AS 'Judul Insiden',
                       si.description AS 'Deskripsi', si.severity AS 'Tingkat Risiko',
                       si.status AS 'Status', si.resolution AS 'Penyelesaian',
                       u.full_name AS 'Dilaporkan Oleh',
                       si.reported_at AS 'Tanggal Laporan',
                       si.resolved_at AS 'Tanggal Selesai'
                FROM security_incidents si
                LEFT JOIN users u ON u.id = si.reported_by
                ORDER BY si.id DESC"
        ],
        'audit_logs' => [
            'title' => 'Laporan Log Aktivitas',
            'sql' => "
                SELECT al.id AS 'ID', u.full_name AS 'Nama Pengguna',
                       al.action AS 'Aktivitas', al.module AS 'Modul',
                       al.description AS 'Deskripsi', al.ip_address AS 'Alamat IP',
                       al.created_at AS 'Waktu Aktivitas'
                FROM audit_logs al
                LEFT JOIN users u ON u.id = al.user_id
                ORDER BY al.id DESC"
        ],
        'audit_findings' => [
            'title' => 'Laporan Temuan Audit',
            'sql' => "
                SELECT af.id AS 'ID', af.title AS 'Judul Temuan',
                       af.description AS 'Deskripsi', af.risk_level AS 'Tingkat Risiko',
                       af.status AS 'Status', af.recommendation AS 'Rekomendasi',
                       u.full_name AS 'Auditor', af.created_at AS 'Tanggal Dibuat',
                       af.updated_at AS 'Terakhir Diperbarui'
                FROM audit_findings af
                LEFT JOIN users u ON u.id = af.auditor_id
                ORDER BY af.id DESC"
        ],
        'backups' => [
            'title' => 'Laporan Riwayat Backup',
            'sql' => "
                SELECT b.id AS 'ID', u.full_name AS 'Dibuat Oleh',
                       b.filename AS 'Nama File', b.file_size AS 'Ukuran File (Byte)',
                       b.backup_type AS 'Jenis Backup', b.status AS 'Status',
                       b.notes AS 'Catatan', b.created_at AS 'Tanggal Backup'
                FROM backups b
                LEFT JOIN users u ON u.id = b.created_by
                ORDER BY b.id DESC"
        ],
    ];
}

/** Tampilkan pesan error yang terbaca (bukan layar putih). */
function report_fail(string $message, int $code = 500): void
{
    while (ob_get_level() > 0) {
        @ob_end_clean();
    }
    if (!headers_sent()) {
        http_response_code($code);
        header('Content-Type: text/html; charset=UTF-8');
    }
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">'
        . '<title>Gagal membuat laporan</title></head>'
        . '<body style="font-family:Arial,sans-serif;max-width:560px;margin:60px auto;padding:0 20px;color:#334155">'
        . '<h2 style="color:#b91c1c">Gagal membuat laporan</h2>'
        . '<p>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p>'
        . '<p><a href="index.php">&larr; Kembali ke halaman laporan</a></p>'
        . '</body></html>';
    exit;
}

/** Siapkan environment: akses, error handler, buffer bersih. */
function report_boot(PDO $pdo): array
{
    require_role(['admin']);
    require_permission($pdo, 'reports.export');

    @ini_set('display_errors', '0');
    @set_time_limit(120);
    @ini_set('memory_limit', '256M');

    set_exception_handler(function (Throwable $e) {
        error_log('[report export] ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
        report_fail('Terjadi kesalahan saat memproses laporan: ' . $e->getMessage());
    });

    register_shutdown_function(function () {
        $err = error_get_last();
        if ($err && in_array($err['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
            error_log('[report export fatal] ' . $err['message'] . ' @ ' . $err['file'] . ':' . $err['line']);
            if (!headers_sent()) {
                report_fail('Terjadi kesalahan fatal di server: ' . $err['message']);
            }
        }
    });

    $reports = report_definitions();
    $type = $_GET['type'] ?? '';

    if (!is_string($type) || !isset($reports[$type])) {
        report_fail('Jenis laporan tidak valid.', 400);
    }

    return [$type, $reports[$type]];
}

/** Ambil data laporan: ['columns' => [...], 'rows' => [[...], ...]] */
function report_fetch(PDO $pdo, array $report): array
{
    $stmt = $pdo->query($report['sql']);
    $assoc = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!empty($assoc)) {
        $columns = array_keys($assoc[0]);
    } else {
        $columns = [];
        try {
            for ($i = 0, $n = $stmt->columnCount(); $i < $n; $i++) {
                $meta = $stmt->getColumnMeta($i);
                $columns[] = $meta['name'] ?? ('Kolom ' . ($i + 1));
            }
        } catch (Throwable $e) {
            $columns = ['Data'];
        }
    }

    $rows = [];
    foreach ($assoc as $row) {
        $line = [];
        foreach ($row as $value) {
            $line[] = ($value === null || $value === '') ? '-' : (string) $value;
        }
        $rows[] = $line;
    }

    return ['columns' => array_map('strval', $columns), 'rows' => $rows];
}

/** Buang output apa pun sebelum mengirim file biner. */
function report_start_download(string $contentType, string $filename, ?int $length = null): void
{
    while (ob_get_level() > 0) {
        @ob_end_clean();
    }
    if (headers_sent($file, $line)) {
        report_fail("Header sudah terkirim (output dimulai di $file baris $line). Hapus spasi/baris kosong sebelum tag <?php.");
    }
    header('Content-Type: ' . $contentType);
    header('Content-Disposition: attachment; filename="' . $filename . '"; filename*=UTF-8\'\'' . rawurlencode($filename));
    header('Cache-Control: private, max-age=0, must-revalidate');
    header('Pragma: public');
    header('X-Content-Type-Options: nosniff');
    if ($length !== null) {
        header('Content-Length: ' . $length);
    }
}

/** Folder sementara yang bisa ditulis. */
function report_tmp_dir(): string
{
    $local = __DIR__ . '/../storage/tmp';
    if (!is_dir($local)) {
        @mkdir($local, 0755, true);
    }
    if (is_dir($local) && is_writable($local)) {
        return $local;
    }
    return sys_get_temp_dir();
}
