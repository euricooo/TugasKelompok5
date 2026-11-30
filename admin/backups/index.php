
<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/csrf.php';

require_role(['admin']);
require_permission($pdo, 'backups.view');

$pageTitle = 'Backup Database';
$activeMenu = 'backups';

$stmt = $pdo->query("
    SELECT b.*, u.full_name
    FROM backups b
    LEFT JOIN users u ON u.id = b.created_by
    ORDER BY b.created_at DESC
");
$backups = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = count($backups);
$successful = count(array_filter(
    $backups,
    fn($b) => $b['status'] === 'success'
));
$failed = count(array_filter(
    $backups,
    fn($b) => $b['status'] === 'failed'
));

function backup_size($bytes): string
{
    $bytes = (float) $bytes;

    if ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    }

    if ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' KB';
    }

    return number_format($bytes, 0) . ' B';
}

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<main class="main-content backup-page">
    <div class="page-header">
        <div>
            <h1>Backup Database</h1>
            <p>Kelola salinan cadangan database sistem SIKBD.</p>
        </div>

        <form action="<?= APP_URL ?>/admin/backups/create.php"
              method="POST"
              onsubmit="return confirm('Buat backup database sekarang?')">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= sikbd_escape(csrf_token()) ?>">

            <button type="submit" class="btn btn-primary">
                + Buat Backup
            </button>
        </form>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">
            <?= sikbd_escape($_GET['success']) ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger">
            <?= sikbd_escape($_GET['error']) ?>
        </div>
    <?php endif; ?>

    <div class="stats-grid">
        <div class="stat-card">
            <span>Total Backup</span>
            <h2><?= $total ?></h2>
        </div>

        <div class="stat-card">
            <span>Berhasil</span>
            <h2><?= $successful ?></h2>
        </div>

        <div class="stat-card">
            <span>Gagal</span>
            <h2><?= $failed ?></h2>
        </div>
    </div>

    <section class="content-card">
        <div class="section-heading">
            <h2>Riwayat Backup</h2>
            <span><?= $total ?> file tercatat</span>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama File</th>
                        <th>Ukuran</th>
                        <th>Tipe</th>
                        <th>Dibuat Oleh</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                <?php if (!$backups): ?>
                    <tr>
                        <td colspan="8">Belum ada backup database.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($backups as $i => $backup): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= sikbd_escape($backup['filename']) ?></td>
                            <td><?= backup_size($backup['file_size']) ?></td>
                            <td><?= sikbd_escape($backup['backup_type']) ?></td>
                            <td><?= sikbd_escape($backup['full_name'] ?? 'Tidak diketahui') ?></td>
                            <td><?= sikbd_escape($backup['created_at']) ?></td>
                            <td>
                                <?php if ($backup['status'] === 'success'): ?>
                                    <span class="status-badge status-active">Berhasil</span>
                                <?php else: ?>
                                    <span class="status-badge status-inactive">Gagal</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($backup['status'] === 'success'): ?>
                                    <a class="btn btn-sm btn-primary"
                                       href="<?= APP_URL ?>/admin/backups/download.php?id=<?= (int) $backup['id'] ?>">
                                        Unduh
                                    </a>
                                <?php endif; ?>

                                <form action="<?= APP_URL ?>/admin/backups/delete.php"
                                      method="POST"
                                      style="display:inline"
                                      onsubmit="return confirm('Hapus catatan dan file backup ini?')">

                                    <input type="hidden" name="csrf_token"
                                           value="<?= sikbd_escape(csrf_token()) ?>">
                                    <input type="hidden" name="id"
                                           value="<?= (int) $backup['id'] ?>">

                                    <button class="btn btn-sm btn-danger" type="submit">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
