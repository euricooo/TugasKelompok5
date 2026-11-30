
<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/csrf.php';

require_role(['admin']);

$pageTitle = 'Detail Insiden';
$activeMenu = 'incidents';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: ' . APP_URL . '/admin/incidents/index.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT * FROM security_incidents WHERE id = ?
");
$stmt->execute([$id]);
$incident = $stmt->fetch();

if (!$incident) {
    http_response_code(404);
    exit('Insiden tidak ditemukan.');
}

$errors = [];

$title = $incident['title'];
$description = $incident['description'];
$severity = $incident['severity'];
$status = $incident['status'];
$resolution = $incident['resolution'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $severity = $_POST['severity'] ?? '';
    $status = $_POST['status'] ?? '';
    $resolution = trim($_POST['resolution'] ?? '');

    if ($title === '' || strlen($title) > 150) {
        $errors[] = 'Judul wajib diisi dan maksimal 150 karakter.';
    }

    if ($description === '') {
        $errors[] = 'Deskripsi insiden wajib diisi.';
    }

    if (!in_array($severity, ['low', 'medium', 'high', 'critical'], true)) {
        $errors[] = 'Tingkat keparahan tidak valid.';
    }

    if (!in_array($status, ['open', 'investigating', 'resolved', 'closed'], true)) {
        $errors[] = 'Status insiden tidak valid.';
    }

    if (in_array($status, ['resolved', 'closed'], true) && $resolution === '') {
        $errors[] = 'Hasil penyelesaian wajib diisi untuk insiden yang sudah selesai atau ditutup.';
    }

    if (!$errors) {
        try {
            $resolvedAt = in_array($status, ['resolved', 'closed'], true)
                ? ($incident['resolved_at'] ?: date('Y-m-d H:i:s'))
                : null;

            $update = $pdo->prepare("
                UPDATE security_incidents
                SET title = ?,
                    description = ?,
                    severity = ?,
                    status = ?,
                    resolution = ?,
                    resolved_at = ?
                WHERE id = ?
            ");

            $update->execute([
                $title,
                $description,
                $severity,
                $status,
                $resolution !== '' ? $resolution : null,
                $resolvedAt,
                $id
            ]);

            record_audit(
                $pdo,
                (int) current_user()['id'],
                'UPDATE',
                'SECURITY_INCIDENTS',
                'Administrator memperbarui penanganan insiden ID ' . $id .
                ' menjadi ' . $status
            );

            header('Location: ' . APP_URL . '/admin/incidents/index.php?notice=updated');
            exit;

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors[] = 'Data insiden gagal diperbarui.';
        }
    }
}

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<main class="main-content">

    <header class="topbar">
        <div>
            <h1>Detail dan Penanganan Insiden</h1>
            <p>Perbarui informasi serta status penanganan insiden.</p>
        </div>
    </header>

    <section class="panel form-panel">

        <div class="incident-info">
            <p><strong>ID Insiden:</strong> #<?= (int) $incident['id'] ?></p>
            <p><strong>Waktu Laporan:</strong> <?= sikbd_escape($incident['reported_at']) ?></p>
            <p><strong>Waktu Penyelesaian:</strong>
                <?= sikbd_escape($incident['resolved_at'] ?? 'Belum selesai') ?>
            </p>
        </div>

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
                           value="<?= sikbd_escape($title) ?>" required>
                </div>

                <div class="form-group">
                    <label>Tingkat Keparahan</label>
                    <select name="severity">
                        <option value="low" <?= $severity === 'low' ? 'selected' : '' ?>>Low</option>
                        <option value="medium" <?= $severity === 'medium' ? 'selected' : '' ?>>Medium</option>
                        <option value="high" <?= $severity === 'high' ? 'selected' : '' ?>>High</option>
                        <option value="critical" <?= $severity === 'critical' ? 'selected' : '' ?>>Critical</option>
                    </select>
                </div>

                <div class="form-group full-width">
                    <label>Deskripsi Insiden</label>
                    <textarea name="description" rows="6" required><?= sikbd_escape($description) ?></textarea>
                </div>

                <div class="form-group">
                    <label>Status Penanganan</label>
                    <select name="status">
                        <option value="open" <?= $status === 'open' ? 'selected' : '' ?>>Open - Belum ditangani</option>
                        <option value="investigating" <?= $status === 'investigating' ? 'selected' : '' ?>>Investigating - Sedang diselidiki</option>
                        <option value="resolved" <?= $status === 'resolved' ? 'selected' : '' ?>>Resolved - Selesai ditangani</option>
                        <option value="closed" <?= $status === 'closed' ? 'selected' : '' ?>>Closed - Ditutup</option>
                    </select>
                </div>

                <div class="form-group full-width">
                    <label>Hasil Penyelesaian / Tindakan</label>
                    <textarea name="resolution" rows="5"
                              placeholder="Tuliskan tindakan yang dilakukan dan hasil penanganannya..."><?= sikbd_escape($resolution) ?></textarea>
                    <small>Wajib diisi jika statusnya Resolved atau Closed.</small>
                </div>

            </div>

            <div class="form-actions">
                <a href="<?= APP_URL ?>/admin/incidents/index.php" class="btn-secondary">Kembali</a>
                <button type="submit" class="btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </section>
</main>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
