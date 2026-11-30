
<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/csrf.php';
require_once __DIR__ . '/../../includes/backup.php';

require_role(['admin']);
require_permission($pdo, 'backups.create');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . APP_URL . '/admin/backups/index.php');
    exit;
}

verify_csrf();

$backupDir = __DIR__ . '/../../storage/backups';

if (!is_dir($backupDir) && !mkdir($backupDir, 0700, true)) {
    header('Location: ' . APP_URL . '/admin/backups/index.php?error=' . urlencode('Folder backup tidak dapat dibuat.'));
    exit;
}

$filename = 'sikbd_backup_' . date('Ymd_His') . '_' . bin2hex(random_bytes(3)) . '.sql';
$filePath = $backupDir . DIRECTORY_SEPARATOR . $filename;

$currentUser = current_user();

try {
    create_database_backup($pdo, $filePath);

    clearstatcache(true, $filePath);
    $fileSize = filesize($filePath);

    if ($fileSize === false || $fileSize <= 0) {
        throw new RuntimeException('File backup kosong atau tidak valid.');
    }

    $stmt = $pdo->prepare("
        INSERT INTO backups
        (created_by, filename, file_size, backup_type, status, notes)
        VALUES (?, ?, ?, 'full', 'success', ?)
    ");

    $stmt->execute([
        (int) $currentUser['id'],
        $filename,
        $fileSize,
        'Backup database SIKBD berhasil dibuat.'
    ]);

    record_audit(
        $pdo,
        (int) $currentUser['id'],
        'CREATE',
        'BACKUPS',
        'Membuat backup database: ' . $filename
    );

    header('Location: ' . APP_URL . '/admin/backups/index.php?success=' . urlencode('Backup database berhasil dibuat.'));
    exit;

} catch (Throwable $e) {
    if (is_file($filePath)) {
        unlink($filePath);
    }

    $stmt = $pdo->prepare("
        INSERT INTO backups
        (created_by, filename, file_size, backup_type, status, notes)
        VALUES (?, ?, 0, 'full', 'failed', ?)
    ");

    $stmt->execute([
        (int) $currentUser['id'],
        $filename,
        'Backup gagal: ' . $e->getMessage()
    ]);

    header('Location: ' . APP_URL . '/admin/backups/index.php?error=' . urlencode('Backup gagal. Periksa konfigurasi dan izin folder penyimpanan.'));
    exit;
}
