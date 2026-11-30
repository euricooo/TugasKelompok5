
<?php

$role = $_SESSION['role'] ?? 'user';

$dashboardUrls = [
    'admin' => APP_URL . '/admin/dashboard.php',
    'auditor' => APP_URL . '/auditor/dashboard.php',
    'user' => APP_URL . '/user/dashboard.php'
];

$menuItems = [
    [
        'key' => 'dashboard',
        'label' => 'Dashboard',
        'icon' => '▦',
        'url' => $dashboardUrls[$role] ?? APP_URL . '/auth/login.php',
        'permission' => 'dashboard.view'
    ],
    [
        'key' => 'users',
        'label' => 'Manajemen Pengguna',
        'icon' => '♙',
        'url' => APP_URL . '/admin/users/index.php',
        'permission' => 'users.view'
    ],
    [
        'key' => 'employees',
        'label' => 'Data Karyawan',
        'icon' => '♧',
        'url' => APP_URL . '/admin/employees/index.php',
        'permission' => 'employees.view'
    ],
    [
        'key' => 'customers',
        'label' => 'Data Pelanggan',
        'icon' => '♧',
        'url' => APP_URL . '/admin/customers/index.php',
        'permission' => 'customers.view'
    ],
    [
        'key' => 'incidents',
        'label' => 'Insiden Keamanan',
        'icon' => '⚠',
        'url' => APP_URL . '/admin/incidents/index.php',
        'permission' => 'incidents.view'
    ],
    [
        'key' => 'audit',
        'label' => 'Audit Sistem',
        'icon' => '◉',
        'url' => APP_URL . '/admin/audit-logs/index.php',
        'permission' => 'audit_logs.view'
    ],
    [
        'key' => 'findings',
        'label' => 'Temuan Audit',
        'icon' => '⚑',
        'url' => APP_URL . '/admin/audit-findings/index.php',
        'permission' => 'audit_findings.view'
    ],
    [
        'key' => 'password',
        'label' => 'Ubah Password',
        'icon' => '🔑',
        'url' => APP_URL . '/account/change-password.php',
        'permission' => 'dashboard.view'
    ],
    [
        'key' => 'reports',
        'label' => 'Laporan Sistem',
        'icon' => '📊',
        'url' => APP_URL . '/admin/reports/index.php',
        'permission' => 'reports.view'
    ],
    [
        'key' => 'backups',
        'label' => 'Backup Database',
        'icon' => '▤',
        'url' => APP_URL . '/admin/backups/index.php',
        'permission' => 'backups.view'
    ],
];

$menuItems = array_filter($menuItems, function ($item) use ($pdo) {
    return has_permission($pdo, $item['permission']);
});

$roleLabels = [
    'admin' => 'Administrator',
    'auditor' => 'Auditor',
    'user' => 'Pengguna'
];

?>

<aside class="sidebar" id="sidebar">

    <div class="sidebar-brand">
        <div class="brand-icon">S</div>
        <div>
            <h2>SIKBD</h2>
            <span>Database Security</span>
        </div>
    </div>

    <div class="sidebar-section-label">MENU UTAMA</div>

    <nav class="sidebar-nav">
        <?php foreach ($menuItems as $item): ?>
            <a
                href="<?= sikbd_escape($item['url']) ?>"
                class="nav-item <?= $activeMenu === $item['key'] ? 'active' : '' ?>"
            >
                <span class="nav-icon">
                    <?= sikbd_escape($item['icon']) ?>
                </span>

                <span>
                    <?= sikbd_escape($item['label']) ?>
                </span>
            </a>
        <?php endforeach; ?>
    </nav>

    <div class="sidebar-bottom">

        <div class="sidebar-user">
            <div class="user-avatar">
                <?= strtoupper(substr($user['name'] ?? 'A', 0, 1)) ?>
            </div>

            <div class="sidebar-user-info">
                <strong>
                    <?= sikbd_escape($user['name'] ?? 'Pengguna') ?>
                </strong>

                <span>
                    <?= sikbd_escape($roleLabels[$role] ?? 'Pengguna') ?>
                </span>
            </div>
        </div>

        <a href="<?= APP_URL ?>/auth/logout.php" class="logout-link">
            <span>↪</span>
            <span>Keluar</span>
        </a>

    </div>

</aside>
