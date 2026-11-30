
<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/csrf.php';

require_role(['admin']);

$pageTitle = 'Edit Karyawan';
$activeMenu = 'employees';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: ' . APP_URL . '/admin/employees/index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM employees WHERE id = ?");
$stmt->execute([$id]);
$employee = $stmt->fetch();

if (!$employee) {
    http_response_code(404);
    exit('Data karyawan tidak ditemukan.');
}

$accounts = $pdo->prepare("
    SELECT id, username, full_name
    FROM users
    WHERE status = 'active'
      AND id NOT IN (
          SELECT user_id FROM employees
          WHERE user_id IS NOT NULL AND id != ?
      )
    ORDER BY full_name
");
$accounts->execute([$id]);
$availableAccounts = $accounts->fetchAll();

$errors = [];

$employeeCode = $employee['employee_code'];
$name = $employee['name'];
$department = $employee['department'] ?? '';
$position = $employee['position'] ?? '';
$phone = $employee['phone'] ?? '';
$address = $employee['address'] ?? '';
$userId = $employee['user_id'] === null ? '' : (string) $employee['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $employeeCode = strtoupper(trim($_POST['employee_code'] ?? ''));
    $name = trim($_POST['name'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $position = trim($_POST['position'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $userInput = $_POST['user_id'] ?? '';
    $userId = $userInput === '' ? null : (int) $userInput;

    if (!preg_match('/^[A-Z0-9-]{3,30}$/', $employeeCode)) {
        $errors[] = 'Format kode karyawan tidak valid.';
    }

    if ($name === '' || strlen($name) > 100) {
        $errors[] = 'Nama wajib diisi dan maksimal 100 karakter.';
    }

    if (strlen($department) > 100 || strlen($position) > 100) {
        $errors[] = 'Departemen atau jabatan terlalu panjang.';
    }

    if (strlen($phone) > 30 || strlen($address) > 255) {
        $errors[] = 'Nomor telepon atau alamat terlalu panjang.';
    }

    $duplicate = $pdo->prepare("
        SELECT id FROM employees
        WHERE employee_code = ? AND id != ?
    ");
    $duplicate->execute([$employeeCode, $id]);

    if ($duplicate->fetch()) {
        $errors[] = 'Kode karyawan sudah digunakan.';
    }

    if ($userId !== null) {
        $accountCheck = $pdo->prepare("
            SELECT id FROM users WHERE id = ? AND status = 'active'
        ");
        $accountCheck->execute([$userId]);

        if (!$accountCheck->fetch()) {
            $errors[] = 'Akun pengguna tidak tersedia atau tidak aktif.';
        }

        $linkedCheck = $pdo->prepare("
            SELECT id FROM employees WHERE user_id = ? AND id != ?
        ");
        $linkedCheck->execute([$userId, $id]);

        if ($linkedCheck->fetch()) {
            $errors[] = 'Akun tersebut sudah terhubung dengan karyawan lain.';
        }
    }

    if (!$errors) {
        try {
            $update = $pdo->prepare("
                UPDATE employees
                SET user_id = ?, employee_code = ?, name = ?,
                    department = ?, position = ?, phone = ?, address = ?
                WHERE id = ?
            ");

            $update->execute([
                $userId,
                $employeeCode,
                $name,
                $department ?: null,
                $position ?: null,
                $phone ?: null,
                $address ?: null,
                $id
            ]);

            record_audit(
                $pdo,
                (int) current_user()['id'],
                'UPDATE',
                'EMPLOYEES',
                'Administrator memperbarui data karyawan ' . $employeeCode
            );

            header('Location: ' . APP_URL . '/admin/employees/index.php?notice=updated');
            exit;

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors[] = 'Data karyawan gagal diperbarui.';
        }
    }
}

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<main class="main-content">
    <header class="topbar">
        <div>
            <h1>Edit Karyawan</h1>
            <p>Perbarui informasi karyawan.</p>
        </div>
    </header>

    <section class="panel form-panel">

        <?php foreach ($errors as $error): ?>
            <div class="alert alert-error"><?= sikbd_escape($error) ?></div>
        <?php endforeach; ?>

        <form method="POST">
            <input type="hidden" name="csrf_token"
                   value="<?= sikbd_escape(csrf_token()) ?>">

            <div class="form-grid">

                <div class="form-group">
                    <label>Kode Karyawan</label>
                    <input type="text" name="employee_code" maxlength="30"
                           value="<?= sikbd_escape($employeeCode) ?>" required>
                </div>

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" maxlength="100"
                           value="<?= sikbd_escape($name) ?>" required>
                </div>

                <div class="form-group">
                    <label>Departemen</label>
                    <input type="text" name="department" maxlength="100"
                           value="<?= sikbd_escape($department) ?>">
                </div>

                <div class="form-group">
                    <label>Jabatan</label>
                    <input type="text" name="position" maxlength="100"
                           value="<?= sikbd_escape($position) ?>">
                </div>

                <div class="form-group">
                    <label>Nomor Telepon</label>
                    <input type="text" name="phone" maxlength="30"
                           value="<?= sikbd_escape($phone) ?>">
                </div>

                <div class="form-group">
                    <label>Akun Pengguna</label>
                    <select name="user_id">
                        <option value="">Tidak dihubungkan</option>
                        <?php foreach ($availableAccounts as $account): ?>
                            <option value="<?= (int) $account['id'] ?>"
                                <?= (string) $userId === (string) $account['id'] ? 'selected' : '' ?>>
                                <?= sikbd_escape($account['full_name']) ?>
                                (<?= sikbd_escape($account['username']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <input type="text" name="address" maxlength="255"
                           value="<?= sikbd_escape($address) ?>">
                </div>

            </div>

            <div class="form-actions">
                <a href="<?= APP_URL ?>/admin/employees/index.php" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </section>
</main>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
