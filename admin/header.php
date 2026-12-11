<?php
session_start();
if (($_SESSION['Role'] ?? '') != 'Admin') {
  header('Location: admin_login.php?error=Access denied');
  exit; // without this, the page below keeps rendering for unauthorized users
}
// TODO(Backend): Replace this per-page check with one shared auth guard
//                (e.g. auth_check.php) so every admin page is protected the same way.
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Ordering System</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../template/plugins/fontawesome-free/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="../template/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="../template/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- JQVMap -->
  <link rel="stylesheet" href="../template/plugins/jqvmap/jqvmap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../template/dist/css/adminlte.min.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="../template/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="../template/plugins/daterangepicker/daterangepicker.css">
  <!-- summernote -->
  <link rel="stylesheet" href="../template/plugins/summernote/summernote-bs4.min.css">
  <!-- Shared admin layout behavior applies to every page using this header. -->
  <link rel="stylesheet" href="../assets/css/admin-global.css">
  <?php if (!empty($bodyClass)) { ?>
  <!-- Shared redesigned admin shell (sidebar, top bar, Log-out pill) -->
  <link rel="stylesheet" href="../assets/css/admin-shell.css">
  <?php } ?>
  <?php if (!empty($pageCss)) { ?>
  <!-- Page-specific stylesheet: set $pageCss before including this file -->
  <link rel="stylesheet" href="<?php echo htmlspecialchars($pageCss, ENT_QUOTES, 'UTF-8'); ?>">
  <?php } ?>
</head>
<body class="hold-transition sidebar-mini layout-fixed <?php echo htmlspecialchars($bodyClass ?? '', ENT_QUOTES, 'UTF-8'); ?>">
<div class="wrapper">

  <!-- Preloader -->
  <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="../assets/00_Branding_Extra/Logo_nobg.png" alt="Cynthia Curry" height="60">
  </div>

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <?php /* Detail pages set $backUrl before including this file: the hamburger is replaced by a small Back link
             (the sidebar is hidden on those pages by their own CSS). */ ?>
    <ul class="navbar-nav<?php echo !empty($backUrl) ? ' ad-back-nav' : ''; ?>">
      <?php if (!empty($backUrl)) { ?>
      <li class="nav-item">
        <a class="nav-link ad-back" href="<?php echo htmlspecialchars($backUrl, ENT_QUOTES, 'UTF-8'); ?>"><i class="fas fa-chevron-left" aria-hidden="true"></i> Back</a>
      </li>
      <?php } else { ?>
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <?php } ?>
    </ul>
    <ul class="navbar-nav ml-auto">
      <!-- TODO(Backend): set date_default_timezone_set('Asia/Manila') once, globally (e.g. in conn.php),
                          otherwise XAMPP may show the wrong day around midnight. -->
      <li class="nav-item ad-date"><time datetime="<?php echo date(DATE_ATOM); ?>"><?php echo date('l, M j Y'); ?> &bull; <?php echo date('g:i A'); ?></time></li>
    </ul>
  </nav>
  <!-- /.navbar -->
    <?php $currentPage = basename($_SERVER['PHP_SELF']); ?>
    <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">

    <!-- Brand Logo -->
    <a href="admin_dashboard.php" class="brand-link">
      <img class="ad-brand__logo" src="../assets/00_Branding_Extra/Cynthia_Curry_Logo.png" alt="Cynthia Curry">
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="info">
          <a href="admin_dashboard.php" class="d-block">Administrator</a>
        </div>
      </div>

      <!-- SidebarSearch Form (hidden by CSS on redesigned pages) -->
      <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" role="menu">

          <li class="nav-item">
            <a href="admin_dashboard.php" class="nav-link <?php echo ($currentPage === 'admin_dashboard.php') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-chart-line"></i>
              <p>Dashboard</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="user.php" class="nav-link <?php echo in_array($currentPage, ['user.php', 'edituser.php', 'adduser.php'], true) ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-users"></i>
              <p>Users</p>
            </a>
          </li>
          <?php /* TODO(Backend): Categories, Orders and Tables were removed from the sidebar (management request).
                    The pages (category.php, orders.php, table.php) still exist and are still reachable by URL.
                    category.php is the ONLY screen that manages the category list used by Add Product,
                    so decide where category management lives now, or protect/retire those pages. */ ?>
          <li class="nav-item">
            <a href="products.php" class="nav-link <?php echo in_array($currentPage, ['products.php', 'addproduct.php', 'editprod.php'], true) ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-store"></i>
              <p>Products</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="report.php" class="nav-link <?php echo in_array($currentPage, ['report.php', 'report_details.php', 'print1.php'], true) ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-chart-bar"></i>
              <p>Reports</p>
            </a>
          </li>

          <?php /* Old pages (no $bodyClass) keep their Log-out inside the menu.
                   Delete this block once every admin page is redesigned. */ ?>
          <?php if (empty($bodyClass)) { ?>
          <hr>
          <li class="nav-item">
            <a href="logout.php" class="nav-link" onclick="return confirm('Are you sure you want to log out?');">
              <i class="nav-icon fas fa-sign-out-alt"></i>
              <p>Log-out</p>
            </a>
          </li>
          <?php } ?>

        </ul>
      </nav>
    </div>
    <!-- /.sidebar -->

    <!-- Redesigned pages: Log-out pill pinned to the bottom of the sidebar.
         It lives OUTSIDE the menu list, so it can never cover a menu item. -->
    <?php if (!empty($bodyClass)) { ?>
    <div class="ad-logout">
      <a href="logout.php" class="ad-logout__btn" onclick="return confirm('Are you sure you want to log out?');">Log-out</a>
    </div>
    <?php } ?>
  </aside>
