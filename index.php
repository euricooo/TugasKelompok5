
<?php

require_once __DIR__ . '/config/app.php';

if (!empty($_SESSION['user_id'])) {
    require_once __DIR__ . '/includes/auth.php';
    redirect_by_role();
}

header('Location: auth/login.php');
exit;
