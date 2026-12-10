<?php
include_once(__DIR__ . "/../connection/conn.php");
session_start();

$loginError = '';
$conn = connection();

if (isset($_POST['submit'])) {
  $email = $_POST['email'];
  $password = $_POST['password'];

  // TODO(Backend): Passwords are compared in plain text. Store hashes with
  //                password_hash() and verify with password_verify().
  // TODO(Backend): Add CSRF token + login attempt throttling (brute-force protection).
  $stmt = $conn->prepare("SELECT id, role FROM user WHERE email = ? AND password = ?");
  $stmt->bind_param("ss", $email, $password);
  $stmt->execute();
  $result = $stmt->get_result();
  $row = $result->fetch_assoc();

  if ($row) {
    // TODO(Backend): Call session_regenerate_id(true) here to prevent session fixation.
    $_SESSION['login'] = $row['id'];
    $_SESSION['Role'] = $row['role'];
    $_SESSION['username'] = $email;

    // TODO(Backend): This compares role in lowercase, but admin/header.php checks
    //                $_SESSION['Role'] != 'Admin' (capital A). If the DB stores "admin",
    //                the admin gets bounced back to this page. Standardize the casing.
    $role = strtolower((string)$row['role']);
    if ((int)$row['id'] === 1 || $role === 'admin') {
      header('Location: home.php');
      exit;
    }
    if ($role === 'staff') {
      header('Location: ../staff/index.php');
      exit;
    }
    if ($role === 'client') {
      header('Location: ../client/clientaccount.php');
      exit;
    }
    if ($role === 'user') {
      header('Location: ../user/index.php');
      exit;
    }
  }

  $loginError = 'Wrong email or password';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Log In | Cynthia Curry</title>
  <link rel="stylesheet" href="../assets/css/admin-login.css">
</head>
<body class="al-page">

  <header class="al-brand">
    <img class="al-brand__logo" src="../assets/00_Branding_Extra/Cynthia_Curry_Logo.png" alt="Cynthia Curry">
  </header>

  <main class="al-stage">
    <section class="al-card" aria-labelledby="al-title">
      <h1 id="al-title" class="al-card__title">Admin Log In</h1>

      <?php if ($loginError !== '') { ?>
        <div class="al-alert al-alert--error" role="alert">
          <?php echo htmlspecialchars($loginError, ENT_QUOTES, 'UTF-8'); ?>
        </div>
      <?php } ?>

      <?php /* TODO(Backend): success/error arrive through the URL, so anyone can craft a link
                with any message. Replace with session flash messages. Escaped below as a stopgap. */ ?>
      <?php if (isset($_GET['success'])) { ?>
        <div class="al-alert al-alert--success" role="status">
          <?php echo htmlspecialchars($_GET['success'], ENT_QUOTES, 'UTF-8'); ?>
        </div>
      <?php } ?>
      <?php if (isset($_GET['error'])) { ?>
        <div class="al-alert al-alert--error" role="alert">
          <?php echo htmlspecialchars($_GET['error'], ENT_QUOTES, 'UTF-8'); ?>
        </div>
      <?php } ?>

      <form action="" method="post" id="adminLoginForm">
        <div class="al-field">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" autocomplete="username" required autofocus
                 value="<?php echo htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="al-field">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" autocomplete="current-password" required>
        </div>

        <input type="hidden" name="staff" value="active">
        <button type="submit" name="submit" class="al-btn">Login</button>
      </form>

      <!-- TODO(Backend): The old "Register a new account" link pointed to index.php (which was just
           another login page), so I removed it. If admin/staff registration or a
           "forgot password" flow is needed, add the page and link it here. -->
    </section>
  </main>

</body>
</html>