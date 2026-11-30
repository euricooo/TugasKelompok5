
<?php
require_once __DIR__ . '/../../includes/auth.php';

require_role(['admin']);
require_permission($pdo, 'backups.view');

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    http_response_code(400);
    exit('ID backup tidak valid.');
}

$stmt = $pdo->prepare("
    SELECT filename, status
    FROM backups
    WHERE id = ?
    LIMIT 1
");
$stmt->execute([$id]);
$backup = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$backup || $backup['status'] !== 'success') {
    http_response_code(404);
    exit('Data backup tidak ditemukan.');
}

$backupDir = realpath(__DIR__ . '/../../storage/backups');
$filePath = realpath(
    __DIR__ . '/../../storage/backups/' . basename($backup['filename'])
);

if (
    !$backupDir ||
    !$filePath ||
    !str_starts_with($filePath, $backupDir . DIRECTORY_SEPARATOR) ||
    !is_file($filePath)
) {
    http_response_code(404);
    exit('File backup tidak ditemukan.');
}

header('Content-Type: application/sql');
header('Content-Disposition: attachment; filename="' . basename($backup['filename']) . '"');
header('Content-Length: ' . filesize($filePath));
header('X-Content-Type-Options: nosniff');

readfile($filePath);
exit;
