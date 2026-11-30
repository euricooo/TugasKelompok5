
<?php
require_once __DIR__ . '/../includes/auth.php';

require_role(['admin']);

$pageTitle = 'Dashboard Admin';
$activeMenu = 'dashboard';

function get_count(PDO $pdo, string $sql): int {
    return (int) $pdo->query($sql)->fetchColumn();
}

// Statistik database
$totalUsers = get_count($pdo, "SELECT COUNT(*) FROM users");
$totalEmployees = get_count($pdo, "SELECT COUNT(*) FROM employees");
$totalCustomers = get_count($pdo, "SELECT COUNT(*) FROM customers");
$openIncidents = get_count(
    $pdo,
    "SELECT COUNT(*) FROM security_incidents
     WHERE status IN ('open', 'investigating')"
);

// Aktivitas audit terbaru
$recentLogs = $pdo->query("
    SELECT
        audit_logs.action,
        audit_logs.module,
        audit_logs.description,
        audit_logs.created_at,
        users.full_name
    FROM audit_logs
    LEFT JOIN users ON users.id = audit_logs.user_id
    ORDER BY audit_logs.created_at DESC
    LIMIT 7
")->fetchAll();

// Aktivitas login 7 hari terakhir
$loginRows = $pdo->query("
    SELECT
        DATE(attempted_at) AS login_date,
        SUM(CASE WHEN status = 'success' THEN 1 ELSE 0 END) AS successful,
        SUM(CASE WHEN status IN ('failed', 'blocked') THEN 1 ELSE 0 END) AS failed
    FROM login_attempts
    WHERE attempted_at >= CURDATE() - INTERVAL 6 DAY
    GROUP BY DATE(attempted_at)
")->fetchAll();

// Siapkan tanggal agar grafik tetap menampilkan 7 hari
$loginMap = [];

foreach ($loginRows as $row) {
    $loginMap[$row['login_date']] = $row;
}

$chartLabels = [];
$chartSuccess = [];
$chartFailed = [];

for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));

    $chartLabels[] = date('d/m', strtotime($date));
    $chartSuccess[] = (int) ($loginMap[$date]['successful'] ?? 0);
    $chartFailed[] = (int) ($loginMap[$date]['failed'] ?? 0);
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<main class="main-content">

    <header class="topbar">
        <div>
            <h1>Dashboard</h1>
            <p>Ringkasan keamanan dan pengelolaan basis data</p>
        </div>

        <div class="topbar-date">
            <?= date('d F Y') ?>
        </div>
    </header>

    <section class="welcome-card">
        <h2>Selamat datang, <?= sikbd_escape($user['name'] ?? 'Administrator') ?>!</h2>
        <p>
            Selamat bekerja di Sistem Informasi Keamanan Basis Data.
            Pantau aktivitas, data, dan keamanan sistem perusahaan melalui dashboard ini.
        </p>
    </section>

    <section class="stats-grid">

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Total Pengguna</span>
                <span class="stat-icon blue">♙</span>
            </div>
            <div class="stat-value"><?= number_format($totalUsers) ?></div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Total Karyawan</span>
                <span class="stat-icon green">♧</span>
            </div>
            <div class="stat-value"><?= number_format($totalEmployees) ?></div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Total Pelanggan</span>
                <span class="stat-icon purple">♧</span>
            </div>
            <div class="stat-value"><?= number_format($totalCustomers) ?></div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Insiden Belum Selesai</span>
                <span class="stat-icon orange">⚠</span>
            </div>
            <div class="stat-value"><?= number_format($openIncidents) ?></div>
        </div>

    </section>

    <section class="content-grid">

        <div class="panel">
            <div class="panel-header">
                <h3>Aktivitas Login</h3>
                <span>7 hari terakhir</span>
            </div>

            <div class="chart-container">
                <canvas id="loginChart"></canvas>
            </div>
        </div>

        <div class="panel">
            <div class="panel-header">
                <h3>Informasi Sistem</h3>
                <span>Status</span>
            </div>

            <table>
                <tr>
                    <td>Nama Sistem</td>
                    <td><strong>SIKBD</strong></td>
                </tr>
                <tr>
                    <td>Perusahaan</td>
                    <td>PT Arunika Digital Nusantara</td>
                </tr>
                <tr>
                    <td>Database</td>
                    <td><span class="status success">Terhubung</span></td>
                </tr>
                <tr>
                    <td>Hak Akses</td>
                    <td>Administrator</td>
                </tr>
                <tr>
                    <td>Waktu Server</td>
                    <td><?= date('H:i:s') ?></td>
                </tr>
            </table>
        </div>

    </section>

    <section class="panel">
        <div class="panel-header">
            <h3>Aktivitas Sistem Terbaru</h3>
            <span>7 aktivitas terakhir</span>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th>Aktivitas</th>
                        <th>Modul</th>
                        <th>Keterangan</th>
                        <th>Waktu</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (count($recentLogs) > 0): ?>
                        <?php foreach ($recentLogs as $log): ?>
                            <tr>
                                <td>
                                    <?= sikbd_escape($log['full_name'] ?? 'Pengguna tidak tersedia') ?>
                                </td>
                                <td>
                                    <?= sikbd_escape($log['action']) ?>
                                </td>
                                <td>
                                    <?= sikbd_escape($log['module']) ?>
                                </td>
                                <td>
                                    <?= sikbd_escape($log['description']) ?>
                                </td>
                                <td>
                                    <?= sikbd_escape($log['created_at']) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="empty-state">
                                Belum ada aktivitas yang tercatat.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

</main>

<script>
window.sikbdLoginChart = {
    labels: <?= json_encode($chartLabels) ?>,
    successful: <?= json_encode($chartSuccess) ?>,
    failed: <?= json_encode($chartFailed) ?>
};
</script>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
