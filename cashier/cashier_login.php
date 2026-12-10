<?php
declare(strict_types=1);

require_once __DIR__ . '/../bootstrap-4.0.0/_includes/db.php';
require_once __DIR__ . '/../bootstrap-4.0.0/_includes/auth.php';

// Roles (values in user.role, compared case-insensitively) allowed to use the cashier.
const CASHIER_ROLES = ['staff', 'admin'];
const MAX_ATTEMPTS  = 5;     // failed logins before a temporary lock
const LOCK_SECONDS  = 300;   // lock length (5 min)

if (cashier_logged_in()) {
    header('Location: cashier_tablepage.php');
    exit;
}

$error    = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $cashRaw  = trim((string)($_POST['initial_cash'] ?? ''));

    if (($_SESSION['lock_until'] ?? 0) > time()) {
        $error = 'Too many attempts. Please try again in a few minutes.';
    } elseif (!csrf_valid($_POST['csrf'] ?? null)) {
        $error = 'Your session expired. Please try again.';
    } elseif ($username === '' || $password === '' || $cashRaw === '') {
        $error = 'Please fill in all fields.';
    } else {
        $cash = filter_var($cashRaw, FILTER_VALIDATE_FLOAT);

        if ($cash === false || $cash < 0 || $cash > 10000000) {
            $error = 'Please enter a valid initial cash amount.';
        } else {
            $stmt = $pdo->prepare(
                'SELECT id, name, username, password, role FROM `user` WHERE username = ? LIMIT 1'
            );
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            $ok = false;
            if ($user) {
                $stored = (string)$user['password'];
                if (password_get_info($stored)['algo'] !== null) {
                    // Already hashed
                    $ok = password_verify($password, $stored);
                } else {
                    // Legacy plaintext row: compare, then upgrade to a hash
                    $ok = hash_equals($stored, $password);
                    if ($ok) {
                        try {
                            $upd = $pdo->prepare('UPDATE `user` SET password = ? WHERE id = ?');
                            $upd->execute([password_hash($password, PASSWORD_DEFAULT), $user['id']]);
                        } catch (PDOException $e) {
                            // Column too short for a hash - run the ALTER TABLE in migration.sql
                            error_log('Password rehash failed: ' . $e->getMessage());
                        }
                    }
                }
            } else {
                // Dummy check so timing doesn't reveal whether the username exists
                password_verify($password, '$2y$10$usesomesillystringforsalt$2y$10$abcdefghijklmnopqrstuv');
            }

            $roleOk = $ok && in_array(strtolower((string)$user['role']), CASHIER_ROLES, true);

            if ($roleOk) {
                session_regenerate_id(true);
                unset($_SESSION['fails'], $_SESSION['lock_until']);
                $_SESSION['csrf']    = bin2hex(random_bytes(32));
                $_SESSION['cashier'] = [
                    'id'           => (int)$user['id'],
                    'name'         => $user['name'],
                    'username'     => $user['username'],
                    'role'         => $user['role'],
                    'initial_cash' => round((float)$cash, 2),
                    'login_time'   => date('Y-m-d H:i:s'),
                ];
                header('Location: cashier_tablepage.php');
                exit;
            }

            // Failed login: same generic message whatever the reason
            $_SESSION['fails'] = ($_SESSION['fails'] ?? 0) + 1;
            if ($_SESSION['fails'] >= MAX_ATTEMPTS) {
                $_SESSION['lock_until'] = time() + LOCK_SECONDS;
                $_SESSION['fails']      = 0;
            }
            $error = 'Invalid username or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cashier Log In | Cynthia Curry</title>

  <link rel="shortcut icon" type="image/x-icon" href="../assets/imgs/theme/favicon.ico">
  <link rel="stylesheet" href="../assets/css/main.css">
  <link rel="stylesheet" href="../assets/css/custom.css">
  <link rel="stylesheet" href="../assets/css/cashier-login.css">
</head>

<body class="cc-body">
  <div class="cc-login">

    <!-- Logo: top-left -->
    <header class="cc-login__brand">
      <img src="../assets/00_Branding_extra/Cynthia_Curry_Logo.png" alt="Cynthia Curry Japanese Cuisine">
    </header>

    <main class="cc-card" aria-labelledby="cc-title">
      <h1 class="cc-card__title" id="cc-title">Log In</h1>

      <!-- Login error (shown only when login fails) -->
      <div class="cc-error" id="cc-error" role="alert" <?= $error === '' ? 'hidden' : '' ?>>
        <?= e($error) ?>
      </div>

      <form class="cc-form" method="post" action="cashier_login.php">

        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

        <div class="cc-field">
          <label class="cc-label" for="cc-username">Username</label>
          <input class="cc-input" type="text" id="cc-username" name="username"
                 value="<?= e($username) ?>"
                 autocomplete="username" autocapitalize="none" spellcheck="false" required>
        </div>

        <div class="cc-field">
          <label class="cc-label" for="cc-password">Password</label>
          <input class="cc-input" type="password" id="cc-password" name="password"
                 autocomplete="current-password" required>
        </div>

        <div class="cc-field">
          <label class="cc-label" for="cc-cash">Initial Cash</label>
          <input class="cc-input" type="number" id="cc-cash" name="initial_cash"
                 inputmode="decimal" min="0" step="0.01" aria-describedby="cc-cash-hint" required>
          <p class="cc-hint" id="cc-cash-hint">Cash in the drawer at the start of your shift.</p>
        </div>

        <div class="cc-actions">
          <button class="cc-btn" type="submit">Login</button>
        </div>
      </form>
    </main>

    <!-- Chef: bottom-left (decorative) -->
    <img class="cc-login__chef" src="../assets/00_Branding_extra/Chef_Cynthia.png" alt="" aria-hidden="true">

  </div>
</body>

</html>