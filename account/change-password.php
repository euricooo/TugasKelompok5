
<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';

require_login();

$user = current_user();
$userId = (int) $user['id'];

$pageTitle = 'Ubah Password';
$activeMenu = 'password';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
        $errors[] = 'Semua kolom wajib diisi.';
    } elseif (strlen($newPassword) < 8) {
        $errors[] = 'Password baru minimal 8 karakter.';
    } elseif ($newPassword !== $confirmPassword) {
        $errors[] = 'Konfirmasi password tidak cocok.';
    } else {
        $stmt = $pdo->prepare("
            SELECT password
            FROM users
            WHERE id = ?
            LIMIT 1
        ");
        $stmt->execute([$userId]);
        $account = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$account || !password_verify($currentPassword, $account['password'])) {
            $errors[] = 'Password saat ini salah.';
        } elseif (password_verify($newPassword, $account['password'])) {
            $errors[] = 'Password baru harus berbeda dari password lama.';
        } else {
            $newPasswordHash = password_hash($newPassword, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("
                UPDATE users
                SET password = ?, updated_at = NOW()
                WHERE id = ?
            ");
            $stmt->execute([$newPasswordHash, $userId]);

            record_audit(
                $pdo,
                $userId,
                'UPDATE',
                'Account',
                'Pengguna mengubah password akun sendiri.'
            );

            $success = 'Password berhasil diperbarui.';
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<style>
.password-page {
    max-width: 650px;
}

.password-panel {
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 24px;
}

.password-panel h2 {
    margin: 0 0 10px;
    color: #172554;
    font-size: 20px;
}

.password-description {
    color: #64748b;
    font-size: 13px;
    line-height: 1.7;
    margin-bottom: 22px;
}

.password-form {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.password-form label {
    display: block;
    margin-bottom: 7px;
    color: #334155;
    font-size: 13px;
    font-weight: 600;
}

.password-form input {
    width: 100%;
    padding: 12px;
    box-sizing: border-box;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font: inherit;
}

.password-submit {
    padding: 12px 18px;
    border: 0;
    border-radius: 8px;
    background: #2563eb;
    color: white;
    font-weight: 600;
    cursor: pointer;
    align-self: flex-start;
}

.password-submit:hover {
    background: #1d4ed8;
}

.password-message {
    padding: 13px;
    border-radius: 8px;
    margin-bottom: 16px;
    font-size: 13px;
}

.password-error {
    background: #fee2e2;
    color: #991b1b;
}

.password-success {
    background: #dcfce7;
    color: #166534;
}

.password-hint {
    font-size: 12px;
    color: #64748b;
}
</style>

<main class="main-content">
    <div class="password-page">
        <section class="password-panel">
            <h2>Ubah Password</h2>

            <p class="password-description">
                Perbarui password akun Anda secara berkala untuk menjaga
                keamanan akses ke Sistem Informasi Keamanan Basis Data.
            </p>

            <?php foreach ($errors as $error): ?>
                <div class="password-message password-error">
                    <?= sikbd_escape($error) ?>
                </div>
            <?php endforeach; ?>

            <?php if ($success !== ''): ?>
                <div class="password-message password-success">
                    <?= sikbd_escape($success) ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="password-form">
                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= sikbd_escape(csrf_token()) ?>"
                >

                <div>
                    <label for="current_password">Password Saat Ini</label>
                    <input
                        type="password"
                        id="current_password"
                        name="current_password"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <div>
                    <label for="new_password">Password Baru</label>
                    <input
                        type="password"
                        id="new_password"
                        name="new_password"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >
                    <p class="password-hint">
                        Minimal 8 karakter.
                    </p>
                </div>

                <div>
                    <label for="confirm_password">Konfirmasi Password Baru</label>
                    <input
                        type="password"
                        id="confirm_password"
                        name="confirm_password"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <button type="submit" class="password-submit">
                    Simpan Password Baru
                </button>
            </form>
        </section>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
