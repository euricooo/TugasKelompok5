
<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/csrf.php';

require_role(['admin']);

$pageTitle = 'Manajemen Pengguna';
$activeMenu = 'users';

$stmt = $pdo->query("
    SELECT
        users.id,
        users.full_name,
        users.username,
        users.email,
        users.status,
        users.created_at,
        roles.name AS role_name
    FROM users
    INNER JOIN roles ON roles.id = users.role_id
    ORDER BY users.created_at DESC
");

$users = $stmt->fetchAll();

$notice = $_GET['notice'] ?? '';
$messages = [
    'created' => 'Pengguna berhasil ditambahkan.',
    'updated' => 'Data pengguna berhasil diperbarui.',
    'deleted' => 'Pengguna berhasil dihapus.'
];

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<main class="main-content">

    <header class="topbar">
        <div>
            <h1>Manajemen Pengguna</h1>
            <p>Kelola akun dan hak akses pengguna sistem SIKBD.</p>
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
                <h3>Daftar Pengguna</h3>
                <span><?= count($users) ?> akun terdaftar</span>
            </div>

            <a href="<?= APP_URL ?>/admin/users/create.php" class="btn-primary">
                + Tambah Pengguna
            </a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Tanggal Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                <?php if ($users): ?>
                    <?php foreach ($users as $item): ?>
                        <tr>
                            <td>
                                <strong><?= sikbd_escape($item['full_name']) ?></strong>
                            </td>
                            <td><?= sikbd_escape($item['username']) ?></td>
                            <td><?= sikbd_escape($item['email']) ?></td>
                            <td>
                                <span class="role-badge">
                                    <?= sikbd_escape(ucfirst($item['role_name'])) ?>
                                </span>
                            </td>
                            <td>
                                <span class="status <?= $item['status'] === 'active' ? 'success' : 'failed' ?>">
                                    <?= sikbd_escape(ucfirst($item['status'])) ?>
                                </span>
                            </td>
                            <td><?= sikbd_escape($item['created_at']) ?></td>
                            <td>
                                <div class="action-buttons">
                                    <a
                                        class="btn-edit"
                                        href="<?= APP_URL ?>/admin/users/edit.php?id=<?= (int) $item['id'] ?>"
                                    >Edit</a>

                                    <?php if ((int) $item['id'] !== (int) $user['id']): ?>
                                        <form
                                            method="POST"
                                            action="<?= APP_URL ?>/admin/users/delete.php"
                                            onsubmit="return confirm('Yakin ingin menghapus akun ini?')"
                                        >
                                            <input type="hidden" name="csrf_token"
                                                value="<?= sikbd_escape(csrf_token()) ?>">
                                            <input type="hidden" name="id"
                                                value="<?= (int) $item['id'] ?>">
                                            <button type="submit" class="btn-delete">
                                                Hapus
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="empty-state">
                            Belum ada pengguna.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

    </section>
</main>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
