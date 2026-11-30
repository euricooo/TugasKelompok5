
<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/csrf.php';

require_role(['admin']);

$pageTitle = 'Insiden Keamanan';
$activeMenu = 'incidents';

$stmt = $pdo->query("
    SELECT
        security_incidents.*,
        users.full_name AS reporter_name
    FROM security_incidents
    LEFT JOIN users ON users.id = security_incidents.reported_by
    ORDER BY security_incidents.reported_at DESC
");

$incidents = $stmt->fetchAll();

$notice = $_GET['notice'] ?? '';
$messages = [
    'created' => 'Insiden berhasil dilaporkan.',
    'updated' => 'Data insiden berhasil diperbarui.',
    'deleted' => 'Data insiden berhasil dihapus.'
];

function severity_class(string $severity): string {
    return match ($severity) {
        'low' => 'severity-low',
        'medium' => 'severity-medium',
        'high' => 'severity-high',
        'critical' => 'severity-critical',
        default => ''
    };
}

function incident_status_class(string $status): string {
    return match ($status) {
        'open' => 'incident-open',
        'investigating' => 'incident-investigating',
        'resolved' => 'incident-resolved',
        'closed' => 'incident-closed',
        default => ''
    };
}

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<main class="main-content">

    <header class="topbar">
        <div>
            <h1>Insiden Keamanan</h1>
            <p>Catat dan pantau penanganan insiden keamanan sistem.</p>
        </div>
        <div class="topbar-date"><?= date('d F Y') ?></div>
    </header>

    <?php if (isset($messages[$notice])): ?>
        <div class="alert alert-success">
            <?= sikbd_escape($messages[$notice]) ?>
        </div>
    <?php endif; ?>

    <?php
    $total = count($incidents);
    $open = 0;
    $investigating = 0;
    $resolved = 0;
    $critical = 0;

    foreach ($incidents as $incident) {
        if ($incident['status'] === 'open') $open++;
        if ($incident['status'] === 'investigating') $investigating++;
        if (in_array($incident['status'], ['resolved', 'closed'], true)) $resolved++;
        if ($incident['severity'] === 'critical') $critical++;
    }
    ?>

    <section class="stats-grid incident-stats">
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Total Insiden</span>
                <span class="stat-icon blue">▤</span>
            </div>
            <div class="stat-value"><?= number_format($total) ?></div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Menunggu Penanganan</span>
                <span class="stat-icon orange">!</span>
            </div>
            <div class="stat-value"><?= number_format($open) ?></div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Sedang Diselidiki</span>
                <span class="stat-icon purple">⌕</span>
            </div>
            <div class="stat-value"><?= number_format($investigating) ?></div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Insiden Critical</span>
                <span class="stat-icon orange">⚠</span>
            </div>
            <div class="stat-value"><?= number_format($critical) ?></div>
        </div>
    </section>

    <section class="panel">
        <div class="panel-header users-heading">
            <div>
                <h3>Daftar Insiden</h3>
                <span><?= $total ?> insiden tercatat</span>
            </div>

            <a href="<?= APP_URL ?>/admin/incidents/create.php" class="btn-primary">
                + Laporkan Insiden
            </a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Judul Insiden</th>
                        <th>Keparahan</th>
                        <th>Status</th>
                        <th>Pelapor</th>
                        <th>Waktu Laporan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($incidents): ?>
                    <?php foreach ($incidents as $incident): ?>
                        <tr>
                            <td>
                                <strong><?= sikbd_escape($incident['title']) ?></strong>
                            </td>
                            <td>
                                <span class="incident-badge <?= severity_class($incident['severity']) ?>">
                                    <?= sikbd_escape(ucfirst($incident['severity'])) ?>
                                </span>
                            </td>
                            <td>
                                <span class="incident-badge <?= incident_status_class($incident['status']) ?>">
                                    <?= sikbd_escape(ucfirst($incident['status'])) ?>
                                </span>
                            </td>
                            <td><?= sikbd_escape($incident['reporter_name'] ?? 'Akun tidak tersedia') ?></td>
                            <td><?= sikbd_escape($incident['reported_at']) ?></td>
                            <td>
                                <div class="action-buttons">
                                    <a class="btn-edit"
                                       href="<?= APP_URL ?>/admin/incidents/edit.php?id=<?= (int) $incident['id'] ?>">
                                        Detail / Edit
                                    </a>

                                    <form method="POST"
                                          action="<?= APP_URL ?>/admin/incidents/delete.php"
                                          onsubmit="return confirm('Yakin ingin menghapus laporan insiden ini?')">
                                        <input type="hidden" name="csrf_token"
                                               value="<?= sikbd_escape(csrf_token()) ?>">
                                        <input type="hidden" name="id"
                                               value="<?= (int) $incident['id'] ?>">
                                        <button type="submit" class="btn-delete">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="empty-state">
                            Belum ada insiden keamanan yang dilaporkan.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
