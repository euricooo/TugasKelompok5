
<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/csrf.php';

require_role(['admin']);

$pageTitle = 'Data Pelanggan';
$activeMenu = 'customers';

$stmt = $pdo->query("
    SELECT *
    FROM customers
    ORDER BY created_at DESC
");

$customers = $stmt->fetchAll();

$notice = $_GET['notice'] ?? '';
$messages = [
    'created' => 'Pelanggan berhasil ditambahkan.',
    'updated' => 'Data pelanggan berhasil diperbarui.',
    'deleted' => 'Pelanggan berhasil dihapus.'
];

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<main class="main-content">

    <header class="topbar">
        <div>
            <h1>Data Pelanggan</h1>
            <p>Kelola informasi pelanggan perusahaan.</p>
        </div>
        <div class="topbar-date"><?= date('d F Y') ?></div>
    </header>

    <?php if (isset($messages[$notice])): ?>
        <div class="alert alert-success">
            <?= sikbd_escape($messages[$notice]) ?>
        </div>
    <?php endif; ?>

    <section class="panel">

        <div class="panel-header users-heading">
            <div>
                <h3>Daftar Pelanggan</h3>
                <span><?= count($customers) ?> pelanggan terdaftar</span>
            </div>

            <a href="<?= APP_URL ?>/admin/customers/create.php" class="btn-primary">
                + Tambah Pelanggan
            </a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Kode Pelanggan</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Alamat</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                <?php if ($customers): ?>
                    <?php foreach ($customers as $customer): ?>
                        <tr>
                            <td><?= sikbd_escape($customer['customer_code']) ?></td>
                            <td><strong><?= sikbd_escape($customer['name']) ?></strong></td>
                            <td><?= sikbd_escape($customer['email'] ?? '-') ?></td>
                            <td><?= sikbd_escape($customer['phone'] ?? '-') ?></td>
                            <td><?= sikbd_escape($customer['address'] ?? '-') ?></td>
                            <td>
                                <span class="status <?= $customer['status'] === 'active' ? 'success' : 'failed' ?>">
                                    <?= sikbd_escape(ucfirst($customer['status'])) ?>
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a class="btn-edit"
                                       href="<?= APP_URL ?>/admin/customers/edit.php?id=<?= (int) $customer['id'] ?>">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="<?= APP_URL ?>/admin/customers/delete.php"
                                          onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?')">
                                        <input type="hidden" name="csrf_token"
                                               value="<?= sikbd_escape(csrf_token()) ?>">
                                        <input type="hidden" name="id"
                                               value="<?= (int) $customer['id'] ?>">
                                        <button type="submit" class="btn-delete">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="empty-state">
                            Belum ada data pelanggan.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

    </section>
</main>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
