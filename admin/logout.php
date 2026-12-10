<?php
session_start();
unset($_SESSION['Role']);
// TODO(Backend): Tidy this file: destroy the session before the redirect, add exit; after header(),
//                and remove the empty HTML below. Not touched yet because session_destroy()
//                currently only runs thanks to the HTML section below the redirect.
header('Location: admin_login.php?success=Account Logged out');

?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title></title>
</head>
<body>
  <?php
  session_destroy();
  ?>
</body>
</html>