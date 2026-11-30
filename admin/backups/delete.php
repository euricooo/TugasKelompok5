
<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/csrf.php';

require_role(['admin']);
require_permission($pdo, 'backups.delete');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . APP_URL . '/admin/backups/index.php');
    exit;
}

verify_csrf();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: ' . APP_URL . '/admin/backups/index.php?error=' . urlencode('ID backup tidak valid.'));
    exit;
}

$stmt = $pdo->prepare("SELECT filename FROM backups WHERE id = ?");
$stmt->execute([$id]);
$backup = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$backup) {
    header('Location: ' . APP_URL . '/admin/backups/index.php?error=' . urlencode('Data backup tidak ditemukan.'));
    exit;
}

$backupDir = realpath(__DIR__ . '/../../storage/backups');
$filePath = $backupDir
    ? realpath($backupDir . DIRECTORY_SEPARATOR . basename($backup['filename']))
    : false;

if (
    $filePath &&
    $backupDir &&
    str_starts_with($filePath, $backupDir . DIRECTORY_SEPARATOR) &&
    is_file($filePath)
) {
    if (!unlink($filePath)) {
        header('Location: ' . APP_URL . '/admin/backups/index.php?error=' . urlencode('File backup gagal dihapus.'));
        exit;
    }
}

$delete = $pdo->prepare("DELETE FROM backups WHERE id = ?");
$delete->execute([$id]);

record_audit(
    $pdo,
    (int) current_user()['id'],
    'DELETE',
    'BACKUPS',
    'Menghapus backup: ' . $backup['filename']
);

header('Location: ' . APP_URL . '/admin/backups/index.php?success=' . urlencode('Backup berhasil dihapus.'));
exit;
