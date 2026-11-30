
<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/csrf.php';

require_role(['admin']);

$pageTitle = 'Tambah Pengguna';
$activeMenu = 'users';

$errors = [];

$roles = $pdo->query("
    SELECT id, name FROM roles ORDER BY id ASC
")->fetchAll();

$fullName = '';
$username = '';
$email = '';
$roleId = '';
$status = 'active';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $fullName = trim($_POST['full_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $roleId = (int) ($_POST['role_id'] ?? 0);
    $status = $_POST['status'] ?? 'active';
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($fullName === '' || strlen($fullName) > 100) {
        $errors[] = 'Nama lengkap wajib diisi dan maksimal 100 karakter.';
    }

    if (!preg_match('/^[a-zA-Z0-9_.-]{4,50}$/', $username)) {
        $errors[] = 'Username harus 4-50 karakter dan hanya boleh berisi huruf, angka, titik, garis bawah, atau tanda hubung.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
        $errors[] = 'Format email tidak valid.';
    }

    if (strlen($password) < 12) {
        $errors[] = 'Password minimal 12 karakter.';
    }

    if ($password !== $confirmPassword) {
        $errors[] = 'Konfirmasi password tidak cocok.';
    }

    if (!in_array($status, ['active', 'inactive', 'locked'], true)) {
        $errors[] = 'Status pengguna tidak valid.';
    }

    $roleCheck = $pdo->prepare("SELECT id FROM roles WHERE id = ?");
    $roleCheck->execute([$roleId]);

    if (!$roleCheck->fetch()) {
        $errors[] = 'Role yang dipilih tidak tersedia.';
    }

    $duplicateCheck = $pdo->prepare("
        SELECT id FROM users
        WHERE username = ? OR email = ?
        LIMIT 1
    ");
    $duplicateCheck->execute([$username, $email]);

    if ($duplicateCheck->fetch()) {
        $errors[] = 'Username atau email sudah digunakan.';
    }

    if (!$errors) {
        try {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("
                INSERT INTO users
                    (role_id, username, email, password, full_name, status)
                VALUES (?, ?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $roleId,
                $username,
                $email,
                $hashedPassword,
                $fullName,
                $status
            ]);

            $newUserId = (int) $pdo->lastInsertId();

            record_audit(
                $pdo,
                (int) current_user()['id'],
                'CREATE',
                'USERS',
                'Administrator menambahkan akun pengguna ID ' . $newUserId
            );

            header('Location: ' . APP_URL . '/admin/users/index.php?notice=created');
            exit;

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors[] = 'Pengguna gagal ditambahkan. Periksa kembali data yang dimasukkan.';
        }
    }
}

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<main class="main-content">

    <header class="topbar">
        <div>
            <h1>Tambah Pengguna</h1>
            <p>Tambahkan akun baru ke dalam sistem.</p>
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
                    <select name="role_id" required>
                        <option value="">Pilih Role</option>
                        <?php foreach ($roles as $role): ?>
                            <option value="<?= (int) $role['id'] ?>"
                                <?= (string) $roleId === (string) $role['id'] ? 'selected' : '' ?>>
                                <?= sikbd_escape(ucfirst($role['name'])) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" minlength="12"
                        autocomplete="new-password" required>
                    <small>Minimal 12 karakter.</small>
                </div>

                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="confirm_password" minlength="12"
                        autocomplete="new-password" required>
                </div>

                <div class="form-group">
                    <label>Status Akun</label>
                    <select name="status">
                        <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>Aktif</option>
                        <option value="inactive" <?= $status === 'inactive' ? 'selected' : '' ?>>Tidak Aktif</option>
                        <option value="locked" <?= $status === 'locked' ? 'selected' : '' ?>>Terkunci</option>
                    </select>
                </div>

            </div>

            <div class="form-actions">
                <a href="<?= APP_URL ?>/admin/users/index.php" class="btn-secondary">
                    Batal
                </a>
                <button type="submit" class="btn-primary">
                    Simpan Pengguna
                </button>
            </div>
        </form>
    </section>

</main>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
