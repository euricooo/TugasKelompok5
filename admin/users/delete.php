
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
    header('Location: ' . APP_URL . '/admin/users/index.php');
    exit;
}

if ((int) $id === (int) $user['id']) {
    exit('Kamu tidak dapat menghapus akun yang sedang digunakan.');
}

$stmt = $pdo->prepare("
    SELECT users.id, users.username, users.status, roles.name AS role_name
    FROM users
    INNER JOIN roles ON roles.id = users.role_id
    WHERE users.id = ?
");
$stmt->execute([$id]);
$target = $stmt->fetch();

if (!$target) {
    header('Location: ' . APP_URL . '/admin/users/index.php');
    exit;
}

if ($target['role_name'] === 'admin' && $target['status'] === 'active') {
    $adminCount = (int) $pdo->query("
        SELECT COUNT(*)
        FROM users
        INNER JOIN roles ON roles.id = users.role_id
        WHERE roles.name = 'admin' AND users.status = 'active'
    ")->fetchColumn();

    if ($adminCount <= 1) {
        exit('Administrator aktif terakhir tidak boleh dihapus.');
    }
}

try {
    $delete = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $delete->execute([$id]);

    record_audit(
        $pdo,
        (int) current_user()['id'],
        'DELETE',
        'USERS',
        'Administrator menghapus akun ' . $target['username']
    );

    header('Location: ' . APP_URL . '/admin/users/index.php?notice=deleted');
    exit;

} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Pengguna gagal dihapus. Periksa relasi data pada database.');
}
