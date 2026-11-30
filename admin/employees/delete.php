
<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/csrf.php';

require_role(['admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metode tidak diizinkan.');
}

verify_csrf();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: ' . APP_URL . '/admin/employees/index.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT employee_code FROM employees WHERE id = ?
");
$stmt->execute([$id]);
$employee = $stmt->fetch();

if (!$employee) {
    header('Location: ' . APP_URL . '/admin/employees/index.php');
    exit;
}

try {
    $delete = $pdo->prepare("DELETE FROM employees WHERE id = ?");
    $delete->execute([$id]);

    record_audit(
        $pdo,
        (int) current_user()['id'],
        'DELETE',
        'EMPLOYEES',
        'Administrator menghapus data karyawan ' . $employee['employee_code']
    );

    header('Location: ' . APP_URL . '/admin/employees/index.php?notice=deleted');
    exit;

} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Data karyawan gagal dihapus.');
}
