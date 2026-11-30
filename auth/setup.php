
<?php

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/csrf.php';

$check = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();

if ((int)$check > 0) {
    exit('Setup sudah selesai. Silakan login.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $name = trim($_POST['full_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (
        $name === '' ||
        !preg_match('/^[a-zA-Z0-9_.-]{4,50}$/', $username) ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($password) < 12
    ) {
        $error = 'Periksa data. Password minimal 12 karakter.';
    } elseif ($password !== $confirm) {
        $error = 'Konfirmasi password tidak cocok.';
    } else {
        $role = $pdo->prepare(
            "SELECT id FROM roles WHERE name = 'admin' LIMIT 1"
        );
        $role->execute();
        $role_id = $role->fetchColumn();

        if (!$role_id) {
            $error = 'Role admin belum tersedia di database.';
        } else {
            try {
                $stmt = $pdo->prepare(
                    "INSERT INTO users
                    (role_id, username, email, password, full_name)
                    VALUES (?, ?, ?, ?, ?)"
                );

                $stmt->execute([
                    $role_id,
                    $username,
                    $email,
                    password_hash($password, PASSWORD_DEFAULT),
                    $name
                ]);

                header('Location: login.php?setup=success');
                exit;

            } catch (PDOException $e) {
                if ($e->getCode() === '23000') {
                    $error = 'Username atau email sudah digunakan.';
                } else {
                    error_log($e->getMessage());
                    $error = 'Terjadi kesalahan saat membuat akun.';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Setup Administrator - SIKBD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-sm mx-auto" style="max-width:500px">
        <div class="card-body p-4">
            <h3 class="fw-bold text-primary">SIKBD</h3>
            <h5>Setup Administrator</h5>
            <p class="text-muted">Buat akun administrator pertama.</p>

            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <input type="hidden" name="csrf_token"
                       value="<?= htmlspecialchars(csrf_token()) ?>">

                <label class="form-label">Nama lengkap</label>
                <input class="form-control mb-3" name="full_name"
                       maxlength="120" required>

                <label class="form-label">Username</label>
                <input class="form-control mb-3" name="username"
                       minlength="4" maxlength="50" required>

                <label class="form-label">Email</label>
                <input type="email" class="form-control mb-3"
                       name="email" maxlength="120" required>

                <label class="form-label">Password</label>
                <input type="password" class="form-control mb-3"
                       name="password" minlength="12" required>

                <label class="form-label">Konfirmasi password</label>
                <input type="password" class="form-control mb-3"
                       name="confirm_password" minlength="12" required>

                <button class="btn btn-primary w-100">
                    Buat Administrator
                </button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
