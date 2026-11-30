
<?php

// ========================================
// KONFIGURASI APLIKASI
// ========================================

define('APP_NAME', 'SIKBD');
define('COMPANY_NAME', 'PT Arunika Digital Nusantara');

// Lokal:
// http://localhost/sikbd

// Hosting:
// https://sikbd-project.infinityfreeapp.com

$httpsEnabled = (
    !empty($_SERVER['HTTPS']) &&
    $_SERVER['HTTPS'] !== 'off'
);

if (($_SERVER['HTTP_HOST'] ?? '') === 'localhost') {
    define('APP_URL', 'http://localhost/sikbd');
    $sessionPath = '/sikbd/';
} else {
    define('APP_URL', 'https://sikbd-project.infinityfreeapp.com/');
    $sessionPath = '/';
}

// ========================================
// KONFIGURASI SESSION
// ========================================

if (session_status() === PHP_SESSION_NONE) {

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => $sessionPath,
        'secure' => $httpsEnabled,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}
