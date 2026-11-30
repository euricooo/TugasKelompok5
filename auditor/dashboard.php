<?php
require_once __DIR__ . '/../includes/auth.php';

require_role(['auditor']);

$user = current_user();

$pageTitle = 'Dashboard Auditor';
$activeMenu = 'dashboard';

// 1. Menghitung jumlah seluruh aktivitas audit
$stmt = $pdo->query("
    SELECT COUNT(*)
    FROM audit_logs
");
$totalLogs = (int) $stmt->fetchColumn();

// 2. Menghitung aktivitas dalam 7 hari terakhir
$stmt = $pdo->query("
    SELECT COUNT(*)
    FROM audit_logs
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
");
$weeklyLogs = (int) $stmt->fetchColumn();

// 3. Menghitung insiden yang belum selesai
$stmt = $pdo->query("
    SELECT COUNT(*)
    FROM security_incidents
    WHERE status IN ('open', 'investigating')
");
$activeIncidents = (int) $stmt->fetchColumn();

// 4. Menghitung temuan audit yang belum selesai
$stmt = $pdo->query("
    SELECT COUNT(*)
    FROM audit_findings
    WHERE status IN ('open', 'in_progress')
");
$openFindings = (int) $stmt->fetchColumn();

// 5. Menghitung temuan dengan risiko tinggi atau kritis
$stmt = $pdo->query("
    SELECT COUNT(*)
    FROM audit_findings
    WHERE risk_level IN ('high', 'critical')
      AND status != 'resolved'
");
$highRiskFindings = (int) $stmt->fetchColumn();

// 6. Mengambil aktivitas audit selama 7 hari terakhir
$stmt = $pdo->query("
    SELECT DATE(created_at) AS activity_date, COUNT(*) AS total
    FROM audit_logs
    WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
    GROUP BY DATE(created_at)
    ORDER BY activity_date ASC
");

$activityRows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Menyiapkan data agar semua 7 hari tetap muncul di grafik
$activityMap = [];

foreach ($activityRows as $row) {
    $activityMap[$row['activity_date']] = (int) $row['total'];
}

$chartData = [];

for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));

    $chartData[] = [
        'label' => date('d/m', strtotime($date)),
        'total' => $activityMap[$date] ?? 0
    ];
}

$maxActivity = max(array_column($chartData, 'total'));
$maxActivity = max($maxActivity, 1);

// 7. Mengambil aktivitas terbaru
$stmt = $pdo->query("
    SELECT
        audit_logs.action,
        audit_logs.module,
        audit_logs.description,
        audit_logs.created_at,
        users.full_name
    FROM audit_logs
    LEFT JOIN users ON users.id = audit_logs.user_id
    ORDER BY audit_logs.created_at DESC
    LIMIT 5
");

$recentLogs = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 8. Mengambil insiden keamanan terbaru
$stmt = $pdo->query("
    SELECT
        title,
        severity,
        status,
        reported_at
    FROM security_incidents
    ORDER BY reported_at DESC
    LIMIT 5
");

$recentIncidents = $stmt->fetchAll(PDO::FETCH_ASSOC);

function auditor_status_label(string $status): string
{
    return match ($status) {
        'open' => 'Terbuka',
        'investigating' => 'Sedang diperiksa',
        'resolved' => 'Selesai',
        'closed' => 'Ditutup',
        default => ucfirst($status)
    };
}

function auditor_severity_label(string $severity): string
{
    return match ($severity) {
        'low' => 'Rendah',
        'medium' => 'Sedang',
        'high' => 'Tinggi',
        'critical' => 'Kritis',
        default => ucfirst($severity)
    };
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<style>
.auditor-dashboard {
    display: flex;
    flex-direction: column;
    gap: 22px;
}

.auditor-welcome {
    background: linear-gradient(120deg, #123b70, #2563eb);
    color: white;
    padding: 26px;
    border-radius: 14px;
}

.auditor-welcome h2 {
    margin: 0 0 8px;
    font-size: 23px;
}

.auditor-welcome p {
    margin: 0;
    opacity: .9;
}

.auditor-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
}

.auditor-stat {
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 20px;
}

.auditor-stat small {
    display: block;
    color: #64748b;
    margin-bottom: 12px;
}

.auditor-stat strong {
    font-size: 28px;
    color: #172554;
}

.auditor-stat .stat-note {
    display: block;
    font-size: 12px;
    color: #64748b;
    margin-top: 8px;
}

.auditor-panel {
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 20px;
    min-width: 0;
}

.auditor-panel h3 {
    margin: 0 0 18px;
    color: #172554;
    font-size: 17px;
}

.auditor-grid {
    display: grid;
    grid-template-columns: 1.2fr 1fr;
    gap: 18px;
}

.auditor-chart {
    display: flex;
    align-items: end;
    justify-content: space-around;
    gap: 12px;
    height: 190px;
    padding: 15px 5px 0;
    border-bottom: 1px solid #e5e7eb;
}

.auditor-chart-item {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: end;
    height: 100%;
    gap: 8px;
}

.auditor-chart-bar {
    width: min(32px, 75%);
    min-height: 3px;
    background: #3b82f6;
    border-radius: 6px 6px 0 0;
}

.auditor-chart-item span {
    font-size: 12px;
    color: #64748b;
}

.auditor-chart-item b {
    font-size: 11px;
    color: #334155;
}

.auditor-table-wrap {
    overflow-x: auto;
}

.auditor-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}

.auditor-table th,
.auditor-table td {
    padding: 12px 10px;
    border-bottom: 1px solid #edf0f4;
    text-align: left;
    white-space: nowrap;
}

.auditor-table th {
    color: #64748b;
    font-weight: 600;
}

.auditor-table td {
    color: #334155;
}

.auditor-pill {
    display: inline-block;
    padding: 5px 9px;
    border-radius: 20px;
    background: #eff6ff;
    color: #1d4ed8;
    font-size: 11px;
}

.auditor-pill.high,
.auditor-pill.critical {
    background: #fee2e2;
    color: #b91c1c;
}

.auditor-pill.medium {
    background: #fef3c7;
    color: #92400e;
}

.auditor-pill.resolved,
.auditor-pill.closed {
    background: #dcfce7;
    color: #166534;
}

.auditor-links {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.auditor-link {
    display: inline-block;
    padding: 10px 14px;
    background: #eff6ff;
    color: #1d4ed8;
    border-radius: 8px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
}

.auditor-link:hover {
    background: #dbeafe;
}

.auditor-empty {
    color: #64748b;
    padding: 18px 0;
    text-align: center;
}

@media (max-width: 1000px) {
    .auditor-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .auditor-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 600px) {
    .auditor-stats {
        grid-template-columns: 1fr;
    }

    .auditor-welcome {
        padding: 20px;
    }
}
</style>

<main class="main-content">
    <div class="auditor-dashboard">

        <section class="auditor-welcome">
            <h2>Selamat datang, <?= sikbd_escape($user['name']) ?>!</h2>
            <p>
                Ini adalah dashboard Auditor SIKBD.
                Pantau aktivitas sistem, insiden keamanan, dan temuan audit
                dari halaman ini.
            </p>
        </section>

        <section class="auditor-stats">
            <div class="auditor-stat">
                <small>Total Aktivitas Audit</small>
                <strong><?= number_format($totalLogs) ?></strong>
                <span class="stat-note">Seluruh aktivitas yang tercatat</span>
            </div>

            <div class="auditor-stat">
                <small>Aktivitas 7 Hari Terakhir</small>
                <strong><?= number_format($weeklyLogs) ?></strong>
                <span class="stat-note">Aktivitas terbaru dalam satu minggu</span>
            </div>

            <div class="auditor-stat">
                <small>Insiden Aktif</small>
                <strong><?= number_format($activeIncidents) ?></strong>
                <span class="stat-note">Insiden yang belum selesai</span>
            </div>

            <div class="auditor-stat">
                <small>Temuan Audit Terbuka</small>
                <strong><?= number_format($openFindings) ?></strong>
                <span class="stat-note">
                    <?= number_format($highRiskFindings) ?> temuan berisiko tinggi/kritis
                </span>
            </div>
        </section>

        <section class="auditor-grid">

            <div class="auditor-panel">
                <h3>Aktivitas Audit 7 Hari Terakhir</h3>

                <div class="auditor-chart">
                    <?php foreach ($chartData as $item): ?>
                        <?php
                        $barHeight = $item['total'] > 0
                            ? max(8, ($item['total'] / $maxActivity) * 130)
                            : 3;
                        ?>
                        <div class="auditor-chart-item">
                            <b><?= number_format($item['total']) ?></b>
                            <div
                                class="auditor-chart-bar"
                                style="height: <?= $barHeight ?>px"
                                title="<?= number_format($item['total']) ?> aktivitas"
                            ></div>
                            <span><?= sikbd_escape($item['label']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="auditor-panel">
                <h3>Akses Cepat</h3>
                <div class="auditor-links">
                    <a class="auditor-link"
                       href="<?= APP_URL ?>/admin/audit-logs/index.php">
                        Lihat Audit Log
                    </a>

                    <a class="auditor-link"
                       href="<?= APP_URL ?>/admin/audit-findings/index.php">
                        Lihat Temuan Audit
                    </a>
                </div>

                <p style="color:#64748b;font-size:13px;line-height:1.7;margin-top:18px;">
                    Gunakan menu tersebut untuk memeriksa aktivitas pengguna
                    dan mencatat hasil pemeriksaan keamanan database.
                </p>
            </div>

        </section>

        <section class="auditor-panel">
            <h3>Aktivitas Sistem Terbaru</h3>

            <div class="auditor-table-wrap">
                <table class="auditor-table">
                    <thead>
                        <tr>
                            <th>Pengguna</th>
                            <th>Aktivitas</th>
                            <th>Modul</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recentLogs)): ?>
                            <tr>
                                <td colspan="4" class="auditor-empty">
                                    Belum ada aktivitas yang tercatat.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($recentLogs as $log): ?>
                                <tr>
                                    <td>
                                        <?= sikbd_escape($log['full_name'] ?? 'Pengguna tidak tersedia') ?>
                                    </td>
                                    <td><?= sikbd_escape($log['description']) ?></td>
                                    <td><?= sikbd_escape($log['module']) ?></td>
                                    <td>
                                        <?= sikbd_escape(date(
                                            'd-m-Y H:i',
                                            strtotime($log['created_at'])
                                        )) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="auditor-panel">
            <h3>Insiden Keamanan Terbaru</h3>

            <div class="auditor-table-wrap">
                <table class="auditor-table">
                    <thead>
                        <tr>
                            <th>Nama Insiden</th>
                            <th>Tingkat Risiko</th>
                            <th>Status</th>
                            <th>Tanggal Laporan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recentIncidents)): ?>
                            <tr>
                                <td colspan="4" class="auditor-empty">
                                    Belum ada insiden keamanan.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($recentIncidents as $incident): ?>
                                <tr>
                                    <td><?= sikbd_escape($incident['title']) ?></td>
                                    <td>
                                        <span class="auditor-pill <?= sikbd_escape($incident['severity']) ?>">
                                            <?= sikbd_escape(auditor_severity_label($incident['severity'])) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="auditor-pill <?= sikbd_escape($incident['status']) ?>">
                                            <?= sikbd_escape(auditor_status_label($incident['status'])) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?= sikbd_escape(date(
                                            'd-m-Y H:i',
                                            strtotime($incident['reported_at'])
                                        )) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>