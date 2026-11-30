
<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/csrf.php';

require_role(['admin']);

$pageTitle = 'Edit Pelanggan';
$activeMenu = 'customers';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: ' . APP_URL . '/admin/customers/index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM customers WHERE id = ?");
$stmt->execute([$id]);
$customer = $stmt->fetch();

if (!$customer) {
    http_response_code(404);
    exit('Pelanggan tidak ditemukan.');
}

$errors = [];

$customerCode = $customer['customer_code'];
$name = $customer['name'];
$email = $customer['email'] ?? '';
$phone = $customer['phone'] ?? '';
$address = $customer['address'] ?? '';
$status = $customer['status'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $customerCode = strtoupper(trim($_POST['customer_code'] ?? ''));
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $status = $_POST['status'] ?? '';

    if (!preg_match('/^[A-Z0-9-]{3,30}$/', $customerCode)) {
        $errors[] = 'Format kode pelanggan tidak valid.';
    }

    if ($name === '' || strlen($name) > 100) {
        $errors[] = 'Nama wajib diisi dan maksimal 100 karakter.';
    }

    if ($email !== '' &&
        (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100)) {
        $errors[] = 'Format email tidak valid.';
    }

    if (strlen($phone) > 30 || strlen($address) > 255) {
        $errors[] = 'Nomor telepon atau alamat terlalu panjang.';
    }

    if (!in_array($status, ['active', 'inactive'], true)) {
        $errors[] = 'Status pelanggan tidak valid.';
    }

    $duplicate = $pdo->prepare("
        SELECT id FROM customers
        WHERE customer_code = ? AND id != ?
    ");
    $duplicate->execute([$customerCode, $id]);

    if ($duplicate->fetch()) {
        $errors[] = 'Kode pelanggan sudah digunakan.';
    }

    if (!$errors) {
        try {
            $update = $pdo->prepare("
                UPDATE customers
                SET customer_code = ?, name = ?, email = ?,
                    phone = ?, address = ?, status = ?
                WHERE id = ?
            ");

            $update->execute([
                $customerCode,
                $name,
                $email ?: null,
                $phone ?: null,
                $address ?: null,
                $status,
                $id
            ]);

            record_audit(
                $pdo,
                (int) current_user()['id'],
                'UPDATE',
                'CUSTOMERS',
                'Administrator memperbarui pelanggan ' . $customerCode
            );

            header('Location: ' . APP_URL . '/admin/customers/index.php?notice=updated');
            exit;

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors[] = 'Data pelanggan gagal diperbarui.';
        }
    }
}

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<main class="main-content">

    <header class="topbar">
        <div>
            <h1>Edit Pelanggan</h1>
            <p>Perbarui informasi pelanggan.</p>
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
                    <label>Kode Pelanggan</label>
                    <input type="text" name="customer_code" maxlength="30"
                           value="<?= sikbd_escape($customerCode) ?>" required>
                </div>

                <div class="form-group">
                    <label>Nama Pelanggan</label>
                    <input type="text" name="name" maxlength="100"
                           value="<?= sikbd_escape($name) ?>" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" maxlength="100"
                           value="<?= sikbd_escape($email) ?>">
                </div>

                <div class="form-group">
                    <label>Nomor Telepon</label>
                    <input type="text" name="phone" maxlength="30"
                           value="<?= sikbd_escape($phone) ?>">
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <input type="text" name="address" maxlength="255"
                           value="<?= sikbd_escape($address) ?>">
                </div>

                <div class="form-group">
                    <label>Status Pelanggan</label>
                    <select name="status">
                        <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>Aktif</option>
                        <option value="inactive" <?= $status === 'inactive' ? 'selected' : '' ?>>Tidak Aktif</option>
                    </select>
                </div>

            </div>

            <div class="form-actions">
                <a href="<?= APP_URL ?>/admin/customers/index.php" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </section>

</main>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
