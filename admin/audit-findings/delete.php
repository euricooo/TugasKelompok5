
<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/csrf.php';

require_permission($pdo, 'audit_findings.delete');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metode permintaan tidak diizinkan.');
}

verify_csrf();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    exit('ID temuan tidak valid.');
}

$stmt = $pdo->prepare("SELECT title FROM audit_findings WHERE id = ?");
$stmt->execute([$id]);
$finding = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$finding) {
    http_response_code(404);
    exit('Temuan audit tidak ditemukan.');
}

$stmt = $pdo->prepare("DELETE FROM audit_findings WHERE id = ?");
$stmt->execute([$id]);

$currentUser = current_user();

record_audit(
    $pdo,
    (int) $currentUser['id'],
    'DELETE',
    'Audit Findings',
    'Menghapus temuan audit: ' . $finding['title']
);

header('Location: index.php?success=deleted');
exit;
