
<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/csrf.php';

require_role(['admin']);

$pageTitle = 'Data Karyawan';
$activeMenu = 'employees';

$stmt = $pdo->query("
    SELECT
        employees.*,
        users.username
    FROM employees
    LEFT JOIN users ON users.id = employees.user_id
    ORDER BY employees.created_at DESC
");

$employees = $stmt->fetchAll();

$notice = $_GET['notice'] ?? '';
$messages = [
    'created' => 'Data karyawan berhasil ditambahkan.',
    'updated' => 'Data karyawan berhasil diperbarui.',
    'deleted' => 'Data karyawan berhasil dihapus.'
];

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<main class="main-content">

    <header class="topbar">
        <div>
            <h1>Data Karyawan</h1>
            <p>Kelola informasi karyawan PT Arunika Digital Nusantara.</p>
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
                <h3>Daftar Karyawan</h3>
                <span><?= count($employees) ?> karyawan terdaftar</span>
            </div>

            <a href="<?= APP_URL ?>/admin/employees/create.php" class="btn-primary">
                + Tambah Karyawan
            </a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Kode Karyawan</th>
                        <th>Nama</th>
                        <th>Departemen</th>
                        <th>Jabatan</th>
                        <th>Telepon</th>
                        <th>Akun Sistem</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                <?php if ($employees): ?>
                    <?php foreach ($employees as $employee): ?>
                        <tr>
                            <td><?= sikbd_escape($employee['employee_code']) ?></td>
                            <td><strong><?= sikbd_escape($employee['name']) ?></strong></td>
                            <td><?= sikbd_escape($employee['department'] ?? '-') ?></td>
                            <td><?= sikbd_escape($employee['position'] ?? '-') ?></td>
                            <td><?= sikbd_escape($employee['phone'] ?? '-') ?></td>
                            <td>
                                <?php if ($employee['username']): ?>
                                    <span class="status success">
                                        <?= sikbd_escape($employee['username']) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="status">Belum terhubung</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a class="btn-edit"
                                       href="<?= APP_URL ?>/admin/employees/edit.php?id=<?= (int) $employee['id'] ?>">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="<?= APP_URL ?>/admin/employees/delete.php"
                                          onsubmit="return confirm('Yakin ingin menghapus data karyawan ini?')">
                                        <input type="hidden" name="csrf_token"
                                               value="<?= sikbd_escape(csrf_token()) ?>">
                                        <input type="hidden" name="id"
                                               value="<?= (int) $employee['id'] ?>">
                                        <button type="submit" class="btn-delete">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="empty-state">
                            Belum ada data karyawan.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
