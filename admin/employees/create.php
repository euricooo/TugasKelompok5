
<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/csrf.php';

require_role(['admin']);

$pageTitle = 'Tambah Karyawan';
$activeMenu = 'employees';

$errors = [];

$accounts = $pdo->query("
    SELECT id, username, full_name
    FROM users
    WHERE status = 'active'
    ORDER BY full_name
")->fetchAll();

$employeeCode = '';
$name = '';
$department = '';
$position = '';
$phone = '';
$address = '';
$userId = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $employeeCode = strtoupper(trim($_POST['employee_code'] ?? ''));
    $name = trim($_POST['name'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $position = trim($_POST['position'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $userIdInput = $_POST['user_id'] ?? '';
    $userId = $userIdInput === '' ? null : (int) $userIdInput;

    if (!preg_match('/^[A-Z0-9-]{3,30}$/', $employeeCode)) {
        $errors[] = 'Kode karyawan harus 3-30 karakter berupa huruf, angka, atau tanda hubung.';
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
        SELECT id FROM employees WHERE employee_code = ?
    ");
    $duplicate->execute([$employeeCode]);

    if ($duplicate->fetch()) {
        $errors[] = 'Kode karyawan sudah digunakan.';
    }

    if ($userId !== null) {
        $accountCheck = $pdo->prepare("
            SELECT id FROM users WHERE id = ? AND status = 'active'
        ");
        $accountCheck->execute([$userId]);

        if (!$accountCheck->fetch()) {
            $errors[] = 'Akun pengguna tidak ditemukan atau tidak aktif.';
        }

        $linkedCheck = $pdo->prepare("
            SELECT id FROM employees WHERE user_id = ?
        ");
        $linkedCheck->execute([$userId]);

        if ($linkedCheck->fetch()) {
            $errors[] = 'Akun tersebut sudah terhubung dengan karyawan lain.';
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO employees
                    (user_id, employee_code, name, department, position, phone, address)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $userId,
                $employeeCode,
                $name,
                $department ?: null,
                $position ?: null,
                $phone ?: null,
                $address ?: null
            ]);

            $newId = (int) $pdo->lastInsertId();

            record_audit(
                $pdo,
                (int) current_user()['id'],
                'CREATE',
                'EMPLOYEES',
                'Administrator menambahkan karyawan ' . $employeeCode
            );

            header('Location: ' . APP_URL . '/admin/employees/index.php?notice=created');
            exit;

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors[] = 'Data karyawan gagal disimpan.';
        }
    }
}

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<main class="main-content">
    <header class="topbar">
        <div>
            <h1>Tambah Karyawan</h1>
            <p>Masukkan informasi karyawan baru.</p>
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
                           value="<?= sikbd_escape($employeeCode) ?>"
                           placeholder="Contoh: EMP-001" required>
                </div>

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" maxlength="100"
                           value="<?= sikbd_escape($name) ?>" required>
                </div>

                <div class="form-group">
                    <label>Departemen</label>
                    <input type="text" name="department" maxlength="100"
                           value="<?= sikbd_escape($department) ?>"
                           placeholder="Contoh: Teknologi Informasi">
                </div>

                <div class="form-group">
                    <label>Jabatan</label>
                    <input type="text" name="position" maxlength="100"
                           value="<?= sikbd_escape($position) ?>"
                           placeholder="Contoh: Staf IT">
                </div>

                <div class="form-group">
                    <label>Nomor Telepon</label>
                    <input type="text" name="phone" maxlength="30"
                           value="<?= sikbd_escape($phone) ?>">
                </div>

                <div class="form-group">
                    <label>Akun Pengguna (Opsional)</label>
                    <select name="user_id">
                        <option value="">Tidak dihubungkan</option>
                        <?php foreach ($accounts as $account): ?>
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
                <button type="submit" class="btn-primary">Simpan Karyawan</button>
            </div>
        </form>
    </section>
</main>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
