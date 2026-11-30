
<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/csrf.php';

require_role(['admin']);

$user = current_user();

$pageTitle = 'Edit Pengguna';
$activeMenu = 'users';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: ' . APP_URL . '/admin/users/index.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT users.*, roles.name AS role_name
    FROM users
    INNER JOIN roles ON roles.id = users.role_id
    WHERE users.id = ?
");
$stmt->execute([$id]);
$target = $stmt->fetch();

if (!$target) {
    http_response_code(404);
    exit('Pengguna tidak ditemukan.');
}

$roles = $pdo->query("SELECT id, name FROM roles ORDER BY id")->fetchAll();
$errors = [];

$fullName = $target['full_name'];
$username = $target['username'];
$email = $target['email'];
$roleId = (int) $target['role_id'];
$status = $target['status'];

$isSelf = (int) $target['id'] === (int) $user['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $fullName = trim($_POST['full_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $newRoleId = (int) ($_POST['role_id'] ?? 0);
    $newStatus = $_POST['status'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($fullName === '' || strlen($fullName) > 100) {
        $errors[] = 'Nama lengkap wajib diisi dan maksimal 100 karakter.';
    }

    if (!preg_match('/^[a-zA-Z0-9_.-]{4,50}$/', $username)) {
        $errors[] = 'Username harus 4-50 karakter dengan format yang valid.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
        $errors[] = 'Format email tidak valid.';
    }

    if (!in_array($newStatus, ['active', 'inactive', 'locked'], true)) {
        $errors[] = 'Status akun tidak valid.';
    }

    if ($password !== '' && strlen($password) < 12) {
        $errors[] = 'Password baru minimal 12 karakter.';
    }

    if ($password !== $confirmPassword) {
        $errors[] = 'Konfirmasi password tidak cocok.';
    }

    $roleCheck = $pdo->prepare("SELECT id FROM roles WHERE id = ?");
    $roleCheck->execute([$newRoleId]);

    if (!$roleCheck->fetch()) {
        $errors[] = 'Role tidak ditemukan.';
    }

    $duplicateCheck = $pdo->prepare("
        SELECT id FROM users
        WHERE (username = ? OR email = ?) AND id != ?
        LIMIT 1
    ");
    $duplicateCheck->execute([$username, $email, $id]);

    if ($duplicateCheck->fetch()) {
        $errors[] = 'Username atau email sudah digunakan oleh akun lain.';
    }

    // Akun sendiri tidak boleh kehilangan akses administrator.
    if ($isSelf) {
        $newRoleId = (int) $target['role_id'];
        $newStatus = $target['status'];
    }

    // Jangan sampai administrator aktif terakhir dinonaktifkan atau diturunkan role-nya.
    $isCurrentlyActiveAdmin =
        $target['role_name'] === 'admin' &&
        $target['status'] === 'active';

    $newRoleName = '';

    foreach ($roles as $role) {
        if ((int) $role['id'] === $newRoleId) {
            $newRoleName = $role['name'];
            break;
        }
    }

    $removingAdminAccess =
        $newRoleName !== 'admin' || $newStatus !== 'active';

    if ($isCurrentlyActiveAdmin && $removingAdminAccess) {
        $adminCount = (int) $pdo->query("
            SELECT COUNT(*)
            FROM users
            INNER JOIN roles ON roles.id = users.role_id
            WHERE roles.name = 'admin' AND users.status = 'active'
        ")->fetchColumn();

        if ($adminCount <= 1) {
            $errors[] = 'Administrator aktif terakhir tidak boleh dinonaktifkan atau diubah rolenya.';
        }
    }

    if (!$errors) {
        try {
            if ($password !== '') {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                $update = $pdo->prepare("
                    UPDATE users
                    SET full_name = ?, username = ?, email = ?,
                        role_id = ?, status = ?, password = ?,
                        updated_at = NOW()
                    WHERE id = ?
                ");

                $update->execute([
                    $fullName,
                    $username,
                    $email,
                    $newRoleId,
                    $newStatus,
                    $hashedPassword,
                    $id
                ]);
            } else {
                $update = $pdo->prepare("
                    UPDATE users
                    SET full_name = ?, username = ?, email = ?,
                        role_id = ?, status = ?, updated_at = NOW()
                    WHERE id = ?
                ");

                $update->execute([
                    $fullName,
                    $username,
                    $email,
                    $newRoleId,
                    $newStatus,
                    $id
                ]);
            }

            record_audit(
                $pdo,
                (int) current_user()['id'],
                'UPDATE',
                'USERS',
                'Administrator memperbarui akun pengguna ID ' . $id
            );

            // Perbarui nama di sesi jika akun sendiri diedit.
            if ($isSelf) {
                $_SESSION['full_name'] = $fullName;
            }

            header('Location: ' . APP_URL . '/admin/users/index.php?notice=updated');
            exit;

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors[] = 'Data pengguna gagal diperbarui.';
        }
    }

    $roleId = $newRoleId;
    $status = $newStatus;
}

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<main class="main-content">

    <header class="topbar">
        <div>
            <h1>Edit Pengguna</h1>
            <p>Perbarui informasi dan hak akses akun.</p>
        </div>
    </header>

    <section class="panel form-panel">

        <?php foreach ($errors as $error): ?>
            <div class="alert alert-error">
                <?= sikbd_escape($error) ?>
            </div>
        <?php endforeach; ?>

        <form method="POST">
            <input type="hidden" name="csrf_token"
                value="<?= sikbd_escape(csrf_token()) ?>">

            <div class="form-grid">

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="full_name" maxlength="100"
                        value="<?= sikbd_escape($fullName) ?>" required>
                </div>

                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" minlength="4" maxlength="50"
                        value="<?= sikbd_escape($username) ?>" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" maxlength="100"
                        value="<?= sikbd_escape($email) ?>" required>
                </div>

                <div class="form-group">
                    <label>Role / Hak Akses</label>
                    <select name="role_id" <?= $isSelf ? 'disabled' : '' ?>>
                        <?php foreach ($roles as $role): ?>
                            <option value="<?= (int) $role['id'] ?>"
                                <?= $roleId === (int) $role['id'] ? 'selected' : '' ?>>
                                <?= sikbd_escape(ucfirst($role['name'])) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if ($isSelf): ?>
                        <small>Role akun yang sedang digunakan tidak dapat diubah.</small>
                        <input type="hidden" name="role_id" value="<?= (int) $target['role_id'] ?>">
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label>Password Baru (Opsional)</label>
                    <input type="password" name="password" minlength="12"
                        autocomplete="new-password">
                    <small>Kosongkan jika tidak ingin mengganti password.</small>
                </div>

                <div class="form-group">
                    <label>Konfirmasi Password Baru</label>
                    <input type="password" name="confirm_password" minlength="12"
                        autocomplete="new-password">
                </div>

                <div class="form-group">
                    <label>Status Akun</label>
                    <select name="status" <?= $isSelf ? 'disabled' : '' ?>>
                        <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>Aktif</option>
                        <option value="inactive" <?= $status === 'inactive' ? 'selected' : '' ?>>Tidak Aktif</option>
                        <option value="locked" <?= $status === 'locked' ? 'selected' : '' ?>>Terkunci</option>
                    </select>
                    <?php if ($isSelf): ?>
                        <small>Status akun sendiri tidak dapat diubah.</small>
                        <input type="hidden" name="status" value="<?= sikbd_escape($target['status']) ?>">
                    <?php endif; ?>
                </div>

            </div>

            <div class="form-actions">
                <a href="<?= APP_URL ?>/admin/users/index.php" class="btn-secondary">
                    Batal
                </a>
                <button type="submit" class="btn-primary">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </section>

</main>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
