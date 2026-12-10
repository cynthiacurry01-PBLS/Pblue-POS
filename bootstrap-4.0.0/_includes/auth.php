<?php
declare(strict_types=1);

date_default_timezone_set('Asia/Manila');

// Age brackets shown in the INFORMATION popup (also used to validate the POST).
const CUSTOMER_AGE_GROUPS = ['Under 13', '13-17', '18-24', '25-34', '35-44', '45-54', '55-64', '65+'];
const CUSTOMER_SEX        = ['Male', 'Female'];

// Secure session start (shared by login, logout and protected pages).
if (session_status() === PHP_SESSION_NONE) {
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_valid($token): bool
{
    return !empty($_SESSION['csrf'])
        && is_string($token)
        && hash_equals($_SESSION['csrf'], $token);
}

function cashier_logged_in(): bool
{
    return !empty($_SESSION['cashier']['id']);
}

// Call at the very top of cashier_tablepage.php and any other cashier page.
function require_cashier_login(): void
{
    if (!cashier_logged_in()) {
        header('Location: cashier_login.php');
        exit;
    }
    // Stop the browser showing protected pages from cache after logout.
    header('Cache-Control: no-store, no-cache, must-revalidate');
    header('Pragma: no-cache');
}

// One-time message shown on the next page (e.g. "Table is no longer free").
function flash_set(string $msg): void
{
    $_SESSION['flash'] = $msg;
}

function flash_get(): string
{
    $msg = (string)($_SESSION['flash'] ?? '');
    unset($_SESSION['flash']);
    return $msg;
}

function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}