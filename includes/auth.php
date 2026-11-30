
<?php

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';

function require_login(): void
{
    if (empty($_SESSION['user_id'])) {
        header('Location: ' . APP_URL . '/auth/login.php');
        exit;
    }
}

function require_role(array $allowed_roles): void
{
    require_login();

    if (!in_array($_SESSION['role'] ?? '', $allowed_roles, true)) {
        http_response_code(403);
        exit('403 - Anda tidak memiliki izin mengakses halaman ini.');
    }
}

function current_user(): array
{
    return [
        'id' => $_SESSION['user_id'] ?? null,
        'name' => $_SESSION['full_name'] ?? '',
        'username' => $_SESSION['username'] ?? '',
        'role' => $_SESSION['role'] ?? ''
    ];
}

function redirect_by_role(): void
{
    $role = $_SESSION['role'] ?? '';

    $pages = [
        'admin' => '/admin/dashboard.php',
        'auditor' => '/auditor/dashboard.php',
        'user' => '/user/dashboard.php'
    ];

    if (isset($pages[$role])) {
        header('Location: ' . APP_URL . $pages[$role]);
        exit;
    }

    session_destroy();
    header('Location: ' . APP_URL . '/auth/login.php');
    exit;
}

function record_audit(
    PDO $pdo,
    ?int $user_id,
    string $action,
    string $module,
    string $description
): void {
    $stmt = $pdo->prepare(
        "INSERT INTO audit_logs
        (user_id, action, module, description, ip_address)
        VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->execute([
        $user_id,
        $action,
        $module,
        $description,
        $_SERVER['REMOTE_ADDR'] ?? null
    ]);
}

// ==========================================
// ROLE-BASED ACCESS CONTROL (RBAC)
// ==========================================

function has_permission(PDO $pdo, string $permission_key): bool
{
    require_login();

    $role = $_SESSION['role'] ?? '';

    $stmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM role_permissions rp
        INNER JOIN roles r ON r.id = rp.role_id
        INNER JOIN permissions p ON p.id = rp.permission_id
        WHERE r.name = ?
        AND p.permission_key = ?
    ");

    $stmt->execute([$role, $permission_key]);

    return (int) $stmt->fetchColumn() > 0;
}

function require_permission(PDO $pdo, string $permission_key): void
{
    require_login();

    if (!has_permission($pdo, $permission_key)) {
        http_response_code(403);
        exit('403 - Anda tidak memiliki izin untuk mengakses fitur ini.');
    }
}