
<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/csrf.php';

require_role(['admin']);

$pageTitle = 'Laporkan Insiden';
$activeMenu = 'incidents';

$errors = [];

$title = '';
$description = '';
$severity = 'medium';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $severity = $_POST['severity'] ?? 'medium';

    if ($title === '' || strlen($title) > 150) {
        $errors[] = 'Judul wajib diisi dan maksimal 150 karakter.';
    }

    if ($description === '') {
        $errors[] = 'Deskripsi insiden wajib diisi.';
    }

    if (!in_array($severity, ['low', 'medium', 'high', 'critical'], true)) {
        $errors[] = 'Tingkat keparahan tidak valid.';
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO security_incidents
                    (reported_by, title, description, severity, status, reported_at)
                VALUES (?, ?, ?, ?, 'open', NOW())
            ");

            $stmt->execute([
                $user['id'],
                $title,
                $description,
                $severity
            ]);

            $newId = (int) $pdo->lastInsertId();

            record_audit(
                $pdo,
                (int) current_user()['id'],
                'CREATE',
                'SECURITY_INCIDENTS',
                'Insiden keamanan baru dilaporkan dengan ID ' . $newId
            );

            header('Location: ' . APP_URL . '/admin/incidents/index.php?notice=created');
            exit;

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors[] = 'Laporan insiden gagal disimpan.';
        }
    }
}

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<main class="main-content">

    <header class="topbar">
        <div>
            <h1>Laporkan Insiden</h1>
            <p>Catat kejadian yang berpotensi mengganggu keamanan basis data.</p>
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
                    <label>Judul Insiden</label>
                    <input type="text" name="title" maxlength="150"
                           placeholder="Contoh: Percobaan Login Mencurigakan"
                           value="<?= sikbd_escape($title) ?>" required>
                </div>

                <div class="form-group">
                    <label>Tingkat Keparahan</label>
                    <select name="severity" required>
                        <option value="low" <?= $severity === 'low' ? 'selected' : '' ?>>Low - Rendah</option>
                        <option value="medium" <?= $severity === 'medium' ? 'selected' : '' ?>>Medium - Sedang</option>
                        <option value="high" <?= $severity === 'high' ? 'selected' : '' ?>>High - Tinggi</option>
                        <option value="critical" <?= $severity === 'critical' ? 'selected' : '' ?>>Critical - Kritis</option>
                    </select>
                </div>

                <div class="form-group full-width">
                    <label>Deskripsi Insiden</label>
                    <textarea name="description" rows="7"
                              placeholder="Jelaskan kejadian, waktu, dampak, dan informasi yang diketahui..."
                              required><?= sikbd_escape($description) ?></textarea>
                </div>

            </div>

            <div class="form-actions">
                <a href="<?= APP_URL ?>/admin/incidents/index.php" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">Kirim Laporan</button>
            </div>
        </form>
    </section>
</main>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
