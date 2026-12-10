<?php
declare(strict_types=1);

require_once __DIR__ . '/../bootstrap-4.0.0/_includes/auth.php';

// Only a POST with a valid CSRF token can log out (a plain link can't).
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid($_POST['csrf'] ?? null)) {
    header('Location: ' . (cashier_logged_in() ? 'cashier_tablepage.php' : 'cashier_login.php'));
    exit;
}

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}
session_destroy();

header('Location: cashier_login.php');
exit;