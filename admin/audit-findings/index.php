
<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/csrf.php';
require_permission($pdo, 'audit_findings.view');

$pageTitle = 'Temuan Audit';
$activeMenu = 'findings';

$keyword = trim($_GET['keyword'] ?? '');
$status = trim($_GET['status'] ?? '');
$risk = trim($_GET['risk'] ?? '');

$sql = "
    SELECT
        af.*,
        u.full_name AS auditor_name
    FROM audit_findings af
    LEFT JOIN users u ON u.id = af.auditor_id
    WHERE 1=1
";

$params = [];

if ($keyword !== '') {
    $sql .= " AND (
        af.title LIKE :keyword
        OR af.description LIKE :keyword
        OR af.recommendation LIKE :keyword
    )";
    $params['keyword'] = "%{$keyword}%";
}

if (in_array($status, ['open', 'in_progress', 'resolved'], true)) {
    $sql .= " AND af.status = :status";
    $params['status'] = $status;
}

if (in_array($risk, ['low', 'medium', 'high', 'critical'], true)) {
    $sql .= " AND af.risk_level = :risk";
    $params['risk'] = $risk;
}

$sql .= " ORDER BY af.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$findings = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalFindings = (int) $pdo->query(
    "SELECT COUNT(*) FROM audit_findings"
)->fetchColumn();

$openFindings = (int) $pdo->query(
    "SELECT COUNT(*) FROM audit_findings WHERE status = 'open'"
)->fetchColumn();

$highRiskFindings = (int) $pdo->query(
    "SELECT COUNT(*) FROM audit_findings
     WHERE risk_level IN ('high', 'critical')
     AND status <> 'resolved'"
)->fetchColumn();

function finding_status_label(string $status): string
{
    return match ($status) {
        'open' => 'Open',
        'in_progress' => 'Dalam Proses',
        'resolved' => 'Selesai',
        default => $status
    };
}

function finding_risk_label(string $risk): string
{
    return match ($risk) {
        'low' => 'Low',
        'medium' => 'Medium',
        'high' => 'High',
        'critical' => 'Critical',
        default => $risk
    };
}

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<main class="main-content">

    <header class="topbar">
        <div>
            <h1>Temuan Audit</h1>
            <p>Pengelolaan hasil pemeriksaan keamanan basis data</p>
        </div>

        <div class="topbar-date">
            <?= date('d F Y') ?>
        </div>
    </header>

    <?php if (isset($_GET['success'])): ?>
        <div class="status success" style="padding:12px;margin-bottom:20px;">
            <?php if ($_GET['success'] === 'created'): ?>
                Temuan audit berhasil ditambahkan.
            <?php elseif ($_GET['success'] === 'updated'): ?>
                Temuan audit berhasil diperbarui.
            <?php elseif ($_GET['success'] === 'deleted'): ?>
                Temuan audit berhasil dihapus.
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <section class="stats-grid">
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Total Temuan</span>
                <span class="stat-icon blue">▤</span>
            </div>
            <div class="stat-value"><?= number_format($totalFindings) ?></div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Belum Ditangani</span>
                <span class="stat-icon orange">⚠</span>
            </div>
            <div class="stat-value"><?= number_format($openFindings) ?></div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Risiko Tinggi</span>
                <span class="stat-icon purple">!</span>
            </div>
            <div class="stat-value"><?= number_format($highRiskFindings) ?></div>
        </div>
    </section>

    <section class="panel">
        <div class="panel-header">
            <h3>Daftar Temuan Audit</h3>
            <a href="create.php" class="btn-primary">
                + Tambah Temuan
            </a>
        </div>

        <form method="GET" style="padding:20px;">
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:15px;">

                <div>
                    <label for="keyword">Cari Temuan</label>
                    <input
                        type="text"
                        id="keyword"
                        name="keyword"
                        placeholder="Masukkan kata kunci..."
                        value="<?= sikbd_escape($keyword) ?>"
                    >
                </div>

                <div>
                    <label for="status">Status</label>
                    <select name="status" id="status">
                        <option value="">Semua Status</option>
                        <option value="open" <?= $status === 'open' ? 'selected' : '' ?>>Open</option>
                        <option value="in_progress" <?= $status === 'in_progress' ? 'selected' : '' ?>>Dalam Proses</option>
                        <option value="resolved" <?= $status === 'resolved' ? 'selected' : '' ?>>Selesai</option>
                    </select>
                </div>

                <div>
                    <label for="risk">Tingkat Risiko</label>
                    <select name="risk" id="risk">
                        <option value="">Semua Risiko</option>
                        <option value="low" <?= $risk === 'low' ? 'selected' : '' ?>>Low</option>
                        <option value="medium" <?= $risk === 'medium' ? 'selected' : '' ?>>Medium</option>
                        <option value="high" <?= $risk === 'high' ? 'selected' : '' ?>>High</option>
                        <option value="critical" <?= $risk === 'critical' ? 'selected' : '' ?>>Critical</option>
                    </select>
                </div>
            </div>

            <div style="display:flex;gap:10px;margin-top:18px;">
                <button type="submit" class="btn-primary">Filter</button>
                <a href="index.php" class="btn-secondary">Reset</a>
            </div>
        </form>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Judul Temuan</th>
                        <th>Auditor</th>
                        <th>Tingkat Risiko</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($findings)): ?>
                        <?php foreach ($findings as $index => $finding): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>

                                <td>
                                    <strong><?= sikbd_escape($finding['title']) ?></strong>
                                    <div style="font-size:12px;color:#888;">
                                        <?= sikbd_escape(mb_strimwidth($finding['description'], 0, 75, '...')) ?>
                                    </div>
                                </td>

                                <td><?= sikbd_escape($finding['auditor_name'] ?? 'Tidak tersedia') ?></td>

                                <td>
                                    <?= sikbd_escape(finding_risk_label($finding['risk_level'])) ?>
                                </td>

                                <td>
                                    <?= sikbd_escape(finding_status_label($finding['status'])) ?>
                                </td>

                                <td><?= sikbd_escape($finding['created_at']) ?></td>

                                <td>
                                    <a
                                        href="edit.php?id=<?= (int) $finding['id'] ?>"
                                        class="btn-secondary"
                                    >Edit</a>

                                    <form
                                        action="delete.php"
                                        method="POST"
                                        style="display:inline;"
                                        onsubmit="return confirm('Yakin ingin menghapus temuan ini?')"
                                    >
                                        <input type="hidden" name="id" value="<?= (int) $finding['id'] ?>">
                                        <input type="hidden" name="csrf_token" value="<?= sikbd_escape(csrf_token()) ?>">
                                        <button type="submit" class="btn-secondary">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="empty-state">
                                Belum ada temuan audit.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

</main>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
