
<?php

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/auth.php';

if (!empty($_SESSION['user_id'])) {
    redirect_by_role();
}

$error = '';
$success = '';

if (isset($_GET['setup'])) {
    $success = 'Administrator berhasil dibuat. Silakan login.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $identity = trim($_POST['identity'] ?? '');
    $password = $_POST['password'] ?? '';
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';

    // Maksimal 5 percobaan dalam 15 menit
    $limit = $pdo->prepare(
        "SELECT COUNT(*) FROM login_attempts
         WHERE username = ?
         AND ip_address = ?
         AND status IN ('failed', 'blocked')
         AND attempted_at >= DATE_SUB(NOW(), INTERVAL 15 MINUTE)"
    );
    $limit->execute([$identity, $ip]);

    if ((int)$limit->fetchColumn() >= 5) {
        $error = 'Terlalu banyak percobaan login. Coba lagi dalam 15 menit.';

        $log = $pdo->prepare(
            "INSERT INTO login_attempts
            (username, ip_address, status)
            VALUES (?, ?, 'blocked')"
        );
        $log->execute([$identity, $ip]);

    } else {
        $stmt = $pdo->prepare(
            "SELECT u.*, r.name AS role_name
             FROM users u
             INNER JOIN roles r ON u.role_id = r.id
             WHERE u.username = ? OR u.email = ?
             LIMIT 1"
        );
        $stmt->execute([$identity, $identity]);
        $user = $stmt->fetch();

        if (
            $user &&
            $user['status'] === 'active' &&
            password_verify($password, $user['password'])
        ) {
            session_regenerate_id(true);

            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role_name'];

            $update = $pdo->prepare(
                "UPDATE users SET last_login = NOW() WHERE id = ?"
            );
            $update->execute([$user['id']]);

            $log = $pdo->prepare(
                "INSERT INTO login_attempts
                (user_id, username, ip_address, status)
                VALUES (?, ?, ?, 'success')"
            );
            $log->execute([$user['id'], $identity, $ip]);

            record_audit(
                $pdo,
                (int)$user['id'],
                'LOGIN',
                'Authentication',
                'Pengguna berhasil login'
            );

            redirect_by_role();

        } else {
            $log = $pdo->prepare(
                "INSERT INTO login_attempts
                (user_id, username, ip_address, status)
                VALUES (?, ?, ?, 'failed')"
            );

            $log->execute([
                $user ? $user['id'] : null,
                $identity,
                $ip
            ]);

            $error = 'Username/email atau password salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - SIKBD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
<style>.demo-box{background:#f1f6fd;border:1px dashed #2675c9;border-radius:12px;padding:14px}</style>
</head>
<body class="login-body">

<div class="login-container">
    <div class="login-brand">
        <div class="brand-icon">S</div>
        <h2>SIKBD</h2>
        <p>Sistem Informasi Keamanan Basis Data</p>
        <div class="brand-line"></div>
        <h4>Secure Your Data.</h4>
        <p>Pengelolaan keamanan basis data secara terpusat.</p>
        <small>PT Arunika Digital Nusantara</small>
    </div>

    <div class="login-form">
        <h3>Selamat Datang</h3>
        <p class="text-muted">Silakan login untuk melanjutkan.</p>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars(csrf_token()) ?>">

            <label class="form-label">Username atau Email</label>
            <input type="text" name="identity" class="form-control"
                   maxlength="120" autocomplete="username" required>

            <label class="form-label mt-3">Password</label>
            <input type="password" name="password" class="form-control"
                   autocomplete="current-password" required>

            <button class="btn btn-primary w-100 mt-4">
                Login ke Sistem
            </button>
        </form>

        <div class="demo-box mt-4">
            <div class="fw-bold mb-2">Akun Demo <span class="text-muted fw-normal">(klik untuk mengisi otomatis)</span></div>
            <div class="d-grid gap-2">
                <button type="button" class="btn btn-outline-primary btn-sm text-start" onclick="fillDemo('demo_admin')"><b>Admin</b> &middot; demo_admin</button>
                <button type="button" class="btn btn-outline-primary btn-sm text-start" onclick="fillDemo('demo_auditor')"><b>Auditor</b> &middot; demo_auditor</button>
                <button type="button" class="btn btn-outline-primary btn-sm text-start" onclick="fillDemo('demo_user')"><b>User</b> &middot; demo_user</button>
            </div>
            <small class="text-muted d-block mt-2">Password semua akun demo: <code>Demo@Sikbd2026</code></small>
            <a href="../tentang.php" class="d-block mt-2 small">Tentang sistem: studi kasus, SDLC &amp; PHP &rarr;</a>
        </div>

        <div class="text-center mt-4 text-muted small">
            &copy; <?= date('Y') ?> PT Arunika Digital Nusantara
        </div>
    </div>
</div>

<script>
function fillDemo(u){
    document.querySelector('[name=identity]').value=u;
    document.querySelector('[name=password]').value='Demo@Sikbd2026';
}
</script>
</body>
</html>
