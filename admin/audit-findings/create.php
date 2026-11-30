
<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/csrf.php';

require_permission($pdo, 'audit_findings.create');

$pageTitle = 'Tambah Temuan Audit';
$activeMenu = 'findings';

$errors = [];

$title = '';
$description = '';
$riskLevel = 'medium';
$recommendation = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $riskLevel = $_POST['risk_level'] ?? 'medium';
    $recommendation = trim($_POST['recommendation'] ?? '');

    $allowedRisks = ['low', 'medium', 'high', 'critical'];

    if ($title === '') {
        $errors[] = 'Judul temuan wajib diisi.';
    }

    if ($description === '') {
        $errors[] = 'Deskripsi temuan wajib diisi.';
    }

    if (!in_array($riskLevel, $allowedRisks, true)) {
        $errors[] = 'Tingkat risiko tidak valid.';
    }

    if ($recommendation === '') {
        $errors[] = 'Rekomendasi perbaikan wajib diisi.';
    }

    if (empty($errors)) {
        $currentUser = current_user();

        $stmt = $pdo->prepare("
            INSERT INTO audit_findings
            (auditor_id, title, description, risk_level, status, recommendation)
            VALUES (?, ?, ?, ?, 'open', ?)
        ");

        $stmt->execute([
            $currentUser['id'],
            $title,
            $description,
            $riskLevel,
            $recommendation
        ]);

        record_audit(
            $pdo,
            (int) $currentUser['id'],
            'CREATE',
            'Audit Findings',
            'Menambahkan temuan audit: ' . $title
        );

        header('Location: index.php?success=created');
        exit;
    }
}

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<main class="main-content">

    <header class="topbar">
        <div>
            <h1>Tambah Temuan Audit</h1>
            <p>Catat masalah keamanan yang ditemukan</p>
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
                        placeholder="Contoh: Hak akses pengguna belum dibatasi"
                    >
                </div>

                <div style="margin-bottom:18px;">
                    <label for="description">Deskripsi Temuan</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                        required
                        placeholder="Jelaskan masalah keamanan yang ditemukan..."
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
                    <label for="recommendation">Rekomendasi Perbaikan</label>
                    <textarea
                        id="recommendation"
                        name="recommendation"
                        rows="5"
                        required
                        placeholder="Tuliskan langkah yang disarankan untuk memperbaiki masalah..."
                    ><?= sikbd_escape($recommendation) ?></textarea>
                </div>

                <button type="submit" class="btn-primary">
                    Simpan Temuan
                </button>

                <a href="index.php" class="btn-secondary">
                    Batal
                </a>
            </form>
        </div>
    </section>

</main>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
