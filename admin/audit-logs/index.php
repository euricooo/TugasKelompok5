
<?php
require_once __DIR__ . '/../../includes/auth.php';

require_permission($pdo, 'audit_logs.view');

$pageTitle = 'Audit Sistem';
$activeMenu = 'audit';

// Mengambil parameter filter
$keyword = trim($_GET['keyword'] ?? '');
$module = trim($_GET['module'] ?? '');
$dateFrom = trim($_GET['date_from'] ?? '');
$dateTo = trim($_GET['date_to'] ?? '');

// Query utama
$sql = "
    SELECT
        al.id,
        al.action,
        al.module,
        al.description,
        al.ip_address,
        al.created_at,
        u.full_name,
        u.username
    FROM audit_logs al
    LEFT JOIN users u ON u.id = al.user_id
    WHERE 1=1
";

$params = [];

// Filter kata kunci
if ($keyword !== '') {
    $sql .= "
        AND (
            al.description LIKE :keyword1
            OR al.action LIKE :keyword2
            OR al.module LIKE :keyword3
            OR u.full_name LIKE :keyword4
            OR u.username LIKE :keyword5
        )
    ";

    $searchKeyword = '%' . $keyword . '%';

    $params['keyword1'] = $searchKeyword;
    $params['keyword2'] = $searchKeyword;
    $params['keyword3'] = $searchKeyword;
    $params['keyword4'] = $searchKeyword;
    $params['keyword5'] = $searchKeyword;
}

// Filter modul
if ($module !== '') {
    $sql .= " AND al.module = :module";
    $params['module'] = $module;
}

// Filter tanggal awal
if ($dateFrom !== '') {
    $sql .= " AND al.created_at >= :date_from";
    $params['date_from'] = $dateFrom . ' 00:00:00';
}

// Filter tanggal akhir
if ($dateTo !== '') {
    $sql .= " AND al.created_at <= :date_to";
    $params['date_to'] = $dateTo . ' 23:59:59';
}

// Urutan data terbaru
$sql .= " ORDER BY al.created_at DESC LIMIT 300";

// Menjalankan query
$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$logs = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Mengambil daftar modul untuk dropdown
$modules = $pdo->query("
    SELECT DISTINCT module
    FROM audit_logs
    WHERE module IS NOT NULL
      AND module <> ''
    ORDER BY module
")->fetchAll(PDO::FETCH_COLUMN);

// Memuat layout
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<main class="main-content">

    <header class="topbar">
        <div>
            <h1>Audit Sistem</h1>
            <p>Monitoring dan pemeriksaan aktivitas sistem</p>
        </div>

        <div class="topbar-date">
            <?= date('d F Y') ?>
        </div>
    </header>

    <!-- FILTER AKTIVITAS -->
    <section class="panel">

        <div class="panel-header">
            <h3>Filter Aktivitas</h3>
            <span>Pencarian log</span>
        </div>

        <form method="GET" style="padding:20px;">

            <div style="
                display:grid;
                grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
                gap:15px;
            ">

                <!-- Kata Kunci -->
                <div>
                    <label for="keyword">Kata Kunci</label>

                    <input
                        type="text"
                        id="keyword"
                        name="keyword"
                        value="<?= sikbd_escape($keyword) ?>"
                        placeholder="Cari aktivitas..."
                    >
                </div>

                <!-- Filter Modul -->
                <div>
                    <label for="module">Modul</label>

                    <select id="module" name="module">

                        <option value="">Semua Modul</option>

                        <?php foreach ($modules as $item): ?>

                            <option
                                value="<?= sikbd_escape($item) ?>"
                                <?= $module === $item ? 'selected' : '' ?>
                            >
                                <?= sikbd_escape($item) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>
                </div>

                <!-- Tanggal Awal -->
                <div>
                    <label for="date_from">Dari Tanggal</label>

                    <input
                        type="date"
                        id="date_from"
                        name="date_from"
                        value="<?= sikbd_escape($dateFrom) ?>"
                    >
                </div>

                <!-- Tanggal Akhir -->
                <div>
                    <label for="date_to">Sampai Tanggal</label>

                    <input
                        type="date"
                        id="date_to"
                        name="date_to"
                        value="<?= sikbd_escape($dateTo) ?>"
                    >
                </div>

            </div>

            <!-- TOMBOL FILTER -->
            <div style="
                display:flex;
                gap:10px;
                margin-top:20px;
                flex-wrap:wrap;
            ">

                <button type="submit" class="btn-primary">
                    Cari Aktivitas
                </button>

                <a href="index.php" class="btn-secondary">
                    Reset
                </a>

            </div>

        </form>

    </section>

    <!-- TABEL AUDIT LOG -->
    <section class="panel">

        <div class="panel-header">
            <h3>Riwayat Aktivitas</h3>

            <span>
                <?= number_format(count($logs)) ?> data
                (maksimal 300)
            </span>
        </div>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Pengguna</th>
                        <th>Aksi</th>
                        <th>Modul</th>
                        <th>Keterangan</th>
                        <th>IP Address</th>
                        <th>Waktu</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($logs)): ?>

                        <?php foreach ($logs as $index => $log): ?>

                            <tr>

                                <td>
                                    <?= $index + 1 ?>
                                </td>

                                <td>
                                    <strong>
                                        <?= sikbd_escape(
                                            $log['full_name'] ?? 'Pengguna tidak tersedia'
                                        ) ?>
                                    </strong>

                                    <div style="
                                        font-size:12px;
                                        color:#888;
                                    ">
                                        <?= sikbd_escape(
                                            $log['username'] ?? '-'
                                        ) ?>
                                    </div>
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
                                    <?= sikbd_escape(
                                        $log['ip_address'] ?? '-'
                                    ) ?>
                                </td>

                                <td>
                                    <?= sikbd_escape($log['created_at']) ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="empty-state">
                                Belum ada aktivitas yang ditemukan.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

</main>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
