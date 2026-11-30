
<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/csrf.php';

require_permission($pdo, 'audit_findings.update');

$pageTitle = 'Edit Temuan Audit';
$activeMenu = 'findings';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    exit('ID temuan tidak valid.');
}

$stmt = $pdo->prepare("SELECT * FROM audit_findings WHERE id = ?");
$stmt->execute([$id]);
$finding = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$finding) {
    http_response_code(404);
    exit('Temuan audit tidak ditemukan.');
}

$errors = [];

$title = $finding['title'];
$description = $finding['description'];
$riskLevel = $finding['risk_level'];
$status = $finding['status'];
$recommendation = $finding['recommendation'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $riskLevel = $_POST['risk_level'] ?? '';
    $status = $_POST['status'] ?? '';
    $recommendation = trim($_POST['recommendation'] ?? '');

    $allowedRisks = ['low', 'medium', 'high', 'critical'];
    $allowedStatuses = ['open', 'in_progress', 'resolved'];

    if ($title === '') {
        $errors[] = 'Judul temuan wajib diisi.';
    }

    if ($description === '') {
        $errors[] = 'Deskripsi temuan wajib diisi.';
    }

    if (!in_array($riskLevel, $allowedRisks, true)) {
        $errors[] = 'Tingkat risiko tidak valid.';
    }

    if (!in_array($status, $allowedStatuses, true)) {
        $errors[] = 'Status temuan tidak valid.';
    }

    if ($recommendation === '') {
        $errors[] = 'Rekomendasi perbaikan wajib diisi.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            UPDATE audit_findings
            SET
                title = ?,
                description = ?,
                risk_level = ?,
                status = ?,
                recommendation = ?,
                updated_at = NOW()
            WHERE id = ?
        ");

        $stmt->execute([
            $title,
            $description,
            $riskLevel,
            $status,
            $recommendation,
            $id
        ]);

        $currentUser = current_user();

        record_audit(
            $pdo,
            (int) $currentUser['id'],
            'UPDATE',
            'Audit Findings',
            'Memperbarui temuan audit: ' . $title
        );

        header('Location: index.php?success=updated');
        exit;
    }
}

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<main class="main-content">

    <header class="topbar">
        <div>
            <h1>Edit Temuan Audit</h1>
            <p>Perbarui informasi dan tindak lanjut temuan</p>
        </div>

        <a href="index.php" class="btn-secondary">Kembali</a>
    </header>

    <section class="panel">
        <div class="panel-header">
            <h3>Informasi Temuan</h3>
        </div>

        <div style="padding:20px;">

            <?php if (!empty($errors)): ?>
                <div class="status" style="padding:12px;margin-bottom:20px;">
                    <?php foreach ($errors as $error): ?>
                        <div><?= sikbd_escape($error) ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?= sikbd_escape(csrf_token()) ?>">

                <div style="margin-bottom:18px;">
                    <label for="title">Judul Temuan</label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        required
                        maxlength="255"
                        value="<?= sikbd_escape($title) ?>"
                    >
                </div>

                <div style="margin-bottom:18px;">
                    <label for="description">Deskripsi Temuan</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                        required
                    ><?= sikbd_escape($description) ?></textarea>
                </div>

                <div style="margin-bottom:18px;">
                    <label for="risk_level">Tingkat Risiko</label>
                    <select id="risk_level" name="risk_level" required>
                        <option value="low" <?= $riskLevel === 'low' ? 'selected' : '' ?>>Low - Rendah</option>
                        <option value="medium" <?= $riskLevel === 'medium' ? 'selected' : '' ?>>Medium - Sedang</option>
                        <option value="high" <?= $riskLevel === 'high' ? 'selected' : '' ?>>High - Tinggi</option>
                        <option value="critical" <?= $riskLevel === 'critical' ? 'selected' : '' ?>>Critical - Kritis</option>
                    </select>
                </div>

                <div style="margin-bottom:18px;">
                    <label for="status">Status Penanganan</label>
                    <select id="status" name="status" required>
                        <option value="open" <?= $status === 'open' ? 'selected' : '' ?>>Open - Belum Ditangani</option>
                        <option value="in_progress" <?= $status === 'in_progress' ? 'selected' : '' ?>>In Progress - Dalam Proses</option>
                        <option value="resolved" <?= $status === 'resolved' ? 'selected' : '' ?>>Resolved - Selesai</option>
                    </select>
                </div>

                <div style="margin-bottom:18px;">
                    <label for="recommendation">Rekomendasi Perbaikan</label>
                    <textarea
                        id="recommendation"
                        name="recommendation"
                        rows="5"
                        required
                    ><?= sikbd_escape($recommendation) ?></textarea>
                </div>

                <button type="submit" class="btn-primary">
                    Simpan Perubahan
                </button>

                <a href="index.php" class="btn-secondary">
                    Batal
                </a>
            </form>
        </div>
    </section>

</main>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
