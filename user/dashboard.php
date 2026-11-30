<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';

require_role(['user']);

$user = current_user();
$userId = (int) $user['id'];

$pageTitle = 'Dashboard Pengguna';
$activeMenu = 'dashboard';

// Memproses laporan insiden baru
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_incident'])) {
    verify_csrf();

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $severity = $_POST['severity'] ?? 'medium';

    $allowedSeverity = ['low', 'medium', 'high', 'critical'];

    if ($title === '' || $description === '') {
        $_SESSION['user_flash'] = [
            'type' => 'error',
            'message' => 'Judul dan deskripsi laporan wajib diisi.'
        ];
    } elseif (!in_array($severity, $allowedSeverity, true)) {
        $_SESSION['user_flash'] = [
            'type' => 'error',
            'message' => 'Tingkat risiko tidak valid.'
        ];
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO security_incidents
                (reported_by, title, description, severity, status, reported_at)
            VALUES
                (?, ?, ?, ?, 'open', NOW())
        ");

        $stmt->execute([
            $userId,
            $title,
            $description,
            $severity
        ]);

        record_audit(
            $pdo,
            $userId,
            'CREATE',
            'Security Incidents',
            'Melaporkan insiden keamanan: ' . $title
        );

        $_SESSION['user_flash'] = [
            'type' => 'success',
            'message' => 'Laporan insiden berhasil dikirim.'
        ];
    }

    header('Location: ' . APP_URL . '/user/dashboard.php');
    exit;
}

// Mengambil statistik laporan milik user
$stmt = $pdo->prepare("
    SELECT
        COUNT(*) AS total,
        SUM(status IN ('open', 'investigating')) AS active,
        SUM(status = 'resolved') AS resolved,
        SUM(status = 'closed') AS closed
    FROM security_incidents
    WHERE reported_by = ?
");

$stmt->execute([$userId]);
$incidentStats = $stmt->fetch(PDO::FETCH_ASSOC);

// Mengambil riwayat laporan user
$stmt = $pdo->prepare("
    SELECT
        id,
        title,
        description,
        severity,
        status,
        reported_at
    FROM security_incidents
    WHERE reported_by = ?
    ORDER BY reported_at DESC
");

$stmt->execute([$userId]);
$myIncidents = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Mengambil informasi akun
$stmt = $pdo->prepare("
    SELECT username, email, full_name, status, created_at, last_login
    FROM users
    WHERE id = ?
");

$stmt->execute([$userId]);
$account = $stmt->fetch(PDO::FETCH_ASSOC);

$flash = $_SESSION['user_flash'] ?? null;
unset($_SESSION['user_flash']);

function user_status_label(string $status): string
{
    return match ($status) {
        'open' => 'Menunggu pemeriksaan',
        'investigating' => 'Sedang diperiksa',
        'resolved' => 'Selesai',
        'closed' => 'Ditutup',
        default => ucfirst($status)
    };
}

function user_severity_label(string $severity): string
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
.user-dashboard {
    display: flex;
    flex-direction: column;
    gap: 22px;
}

.user-welcome {
    padding: 26px;
    border-radius: 14px;
    color: white;
    background: linear-gradient(120deg, #123b70, #2563eb);
}

.user-welcome h2 {
    margin: 0 0 8px;
    font-size: 23px;
}

.user-welcome p {
    margin: 0;
    opacity: .9;
}

.user-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
}

.user-stat,
.user-panel {
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 20px;
}

.user-stat small {
    display: block;
    color: #64748b;
    margin-bottom: 12px;
}

.user-stat strong {
    font-size: 28px;
    color: #172554;
}

.user-panel h3 {
    margin: 0 0 18px;
    font-size: 17px;
    color: #172554;
}

.user-account-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
}

.user-account-item small {
    display: block;
    color: #64748b;
    margin-bottom: 5px;
}

.user-account-item strong {
    color: #334155;
    overflow-wrap: anywhere;
}

.user-form {
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.user-form label {
    display: block;
    color: #334155;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 7px;
}

.user-form input,
.user-form textarea,
.user-form select {
    width: 100%;
    padding: 11px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font: inherit;
    box-sizing: border-box;
    background: white;
}

.user-form textarea {
    min-height: 110px;
    resize: vertical;
}

.user-submit {
    align-self: flex-start;
    padding: 11px 17px;
    border: 0;
    border-radius: 8px;
    background: #2563eb;
    color: white;
    font-weight: 600;
    cursor: pointer;
}

.user-submit:hover {
    background: #1d4ed8;
}

.user-alert {
    padding: 13px 15px;
    border-radius: 8px;
    font-size: 13px;
}

.user-alert.success {
    background: #dcfce7;
    color: #166534;
}

.user-alert.error {
    background: #fee2e2;
    color: #991b1b;
}

.user-table-wrap {
    overflow-x: auto;
}

.user-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}

.user-table th,
.user-table td {
    padding: 12px 10px;
    text-align: left;
    border-bottom: 1px solid #edf0f4;
    white-space: nowrap;
}

.user-table th {
    color: #64748b;
}

.user-table td {
    color: #334155;
}

.user-pill {
    display: inline-block;
    padding: 5px 9px;
    border-radius: 20px;
    background: #eff6ff;
    color: #1d4ed8;
    font-size: 11px;
}

.user-pill.high,
.user-pill.critical {
    background: #fee2e2;
    color: #b91c1c;
}

.user-pill.medium {
    background: #fef3c7;
    color: #92400e;
}

.user-pill.resolved,
.user-pill.closed {
    background: #dcfce7;
    color: #166534;
}

.user-empty {
    text-align: center;
    color: #64748b;
    padding: 20px !important;
}

@media (max-width: 900px) {
    .user-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 600px) {
    .user-stats,
    .user-account-grid {
        grid-template-columns: 1fr;
    }

    .user-welcome {
        padding: 20px;
    }
}
</style>

<main class="main-content">
    <div class="user-dashboard">

        <section class="user-welcome">
            <h2>Selamat datang, <?= sikbd_escape($user['name']) ?>!</h2>
            <p>
                Selamat datang di Sistem Informasi Keamanan Basis Data.
                Anda dapat memantau akun dan melaporkan insiden keamanan melalui halaman ini.
            </p>
        </section>

        <?php if ($flash): ?>
            <div class="user-alert <?= sikbd_escape($flash['type']) ?>">
                <?= sikbd_escape($flash['message']) ?>
            </div>
        <?php endif; ?>

        <section class="user-stats">
            <div class="user-stat">
                <small>Total Laporan</small>
                <strong><?= number_format((int) ($incidentStats['total'] ?? 0)) ?></strong>
            </div>

            <div class="user-stat">
                <small>Menunggu / Diproses</small>
                <strong><?= number_format((int) ($incidentStats['active'] ?? 0)) ?></strong>
            </div>

            <div class="user-stat">
                <small>Laporan Selesai</small>
                <strong><?= number_format((int) ($incidentStats['resolved'] ?? 0)) ?></strong>
            </div>

            <div class="user-stat">
                <small>Laporan Ditutup</small>
                <strong><?= number_format((int) ($incidentStats['closed'] ?? 0)) ?></strong>
            </div>
        </section>

        <section class="user-panel">
            <h3>Informasi Akun Saya</h3>

            <div class="user-account-grid">
                <div class="user-account-item">
                    <small>Nama Lengkap</small>
                    <strong><?= sikbd_escape($account['full_name'] ?? '-') ?></strong>
                </div>

                <div class="user-account-item">
                    <small>Username</small>
                    <strong><?= sikbd_escape($account['username'] ?? '-') ?></strong>
                </div>

                <div class="user-account-item">
                    <small>Email</small>
                    <strong><?= sikbd_escape($account['email'] ?? '-') ?></strong>
                </div>

                <div class="user-account-item">
                    <small>Status Akun</small>
                    <strong><?= sikbd_escape(ucfirst($account['status'] ?? '-')) ?></strong>
                </div>

                <div class="user-account-item">
                    <small>Tanggal Bergabung</small>
                    <strong>
                        <?= !empty($account['created_at'])
                            ? sikbd_escape(date('d-m-Y', strtotime($account['created_at'])))
                            : '-' ?>
                    </strong>
                </div>

                <div class="user-account-item">
                    <small>Login Terakhir</small>
                    <strong>
                        <?= !empty($account['last_login'])
                            ? sikbd_escape(date('d-m-Y H:i', strtotime($account['last_login'])))
                            : 'Belum tersedia' ?>
                    </strong>
                </div>
            </div>
        </section>

        <section class="user-panel">
            <h3>Laporkan Insiden Keamanan</h3>

            <p style="color:#64748b;font-size:13px;line-height:1.7;">
                Gunakan formulir ini jika menemukan aktivitas mencurigakan,
                dugaan kebocoran data, atau masalah keamanan lainnya.
            </p>

            <form method="POST" class="user-form">
                <input type="hidden" name="csrf_token"
                       value="<?= sikbd_escape(csrf_token()) ?>">

                <div>
                    <label for="title">Judul Insiden</label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        maxlength="150"
                        placeholder="Contoh: Aktivitas login mencurigakan"
                        required
                    >
                </div>

                <div>
                    <label for="description">Deskripsi Insiden</label>
                    <textarea
                        id="description"
                        name="description"
                        placeholder="Jelaskan kejadian yang Anda temukan..."
                        required
                    ></textarea>
                </div>

                <div>
                    <label for="severity">Tingkat Risiko</label>
                    <select id="severity" name="severity" required>
                        <option value="low">Rendah</option>
                        <option value="medium" selected>Sedang</option>
                        <option value="high">Tinggi</option>
                        <option value="critical">Kritis</option>
                    </select>
                </div>

                <button type="submit" name="submit_incident" class="user-submit">
                    Kirim Laporan
                </button>
            </form>
        </section>

        <section class="user-panel">
            <h3>Riwayat Laporan Saya</h3>

            <div class="user-table-wrap">
                <table class="user-table">
                    <thead>
                        <tr>
                            <th>Judul Insiden</th>
                            <th>Tingkat Risiko</th>
                            <th>Status</th>
                            <th>Tanggal Laporan</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (empty($myIncidents)): ?>
                            <tr>
                                <td colspan="4" class="user-empty">
                                    Anda belum memiliki laporan insiden.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($myIncidents as $incident): ?>
                                <tr>
                                    <td><?= sikbd_escape($incident['title']) ?></td>
                                    <td>
                                        <span class="user-pill <?= sikbd_escape($incident['severity']) ?>">
                                            <?= sikbd_escape(user_severity_label($incident['severity'])) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="user-pill <?= sikbd_escape($incident['status']) ?>">
                                            <?= sikbd_escape(user_status_label($incident['status'])) ?>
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