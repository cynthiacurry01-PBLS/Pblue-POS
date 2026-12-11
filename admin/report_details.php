<?php
include_once("../connection/conn.php");
include_once("report_sample.php");   // TODO(Backend): placeholder data, remove with real queries
$conn = connection();

function arEsc($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function arMoney($v) { return '&#8369;' . number_format((float)$v, 2); }

// Validate ?date=YYYY-MM-DD and load that day. Done BEFORE header.php so Back can return to the right month.
$date = isset($_GET['date']) && is_string($_GET['date']) ? $_GET['date'] : '';
$rows = arSampleDetails($date, arAvailableMonths(), arSampleMenu($conn));
$day  = $rows !== null ? new DateTime($date) : null;

$backUrl   = $day ? 'report.php?month=' . $day->format('Y-m') : 'report.php';
$pageCss   = '../assets/css/admin-reports.css';
$bodyClass = 'ad-page ar-body ar-detail';
include("header.php");   // header.php shows the small "Back" link when $backUrl is set (sidebar is hidden by CSS)
?>
<div class="content-wrapper">
  <section class="content">
    <div class="container-fluid ar-page">

      <div class="ar-toolbar">
        <h1 class="ar-title"><?php echo $day ? arEsc($day->format('F j, Y')) . ' Report' : 'Report not found'; ?></h1>

        <form class="ar-search" role="search" id="arSearchForm">
          <label class="sr-only" for="arSearch">Search products</label>
          <input type="search" id="arSearch" class="ar-search__input" placeholder="Search products" autocomplete="off">
          <button type="submit" class="ar-search__btn" aria-label="Search"><i class="fas fa-search"></i></button>
        </form>
      </div>

      <div class="ar-card">
        <div class="ar-scroll">
          <table id="arDetailTable" class="ar-dtable">
            <thead>
              <tr>
                <th class="ar-col-img">Product Image</th>
                <th>Product Name</th>
                <th>Product Price</th>
                <th>Qty</th>
                <th>Total Amount</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach (($rows ?? []) as $r) {
                $pic = !empty($r['pic']) ? 'img/' . rawurlencode($r['pic']) : 'img/admin.png';
              ?>
                <tr>
                  <td class="ar-col-img">
                    <img class="ar-thumb" src="<?php echo arEsc($pic); ?>" alt="<?php echo arEsc($r['product']); ?>" loading="lazy"
                         onerror="this.onerror=null;this.src='img/admin.png';">
                  </td>
                  <td><?php echo arEsc($r['product']); ?></td>
                  <td class="ar-num"><?php echo arMoney($r['unit_price']); ?></td>
                  <td class="ar-num"><?php echo (int)$r['qty']; ?></td>
                  <td class="ar-num"><?php echo arMoney($r['total']); ?></td>
                </tr>
              <?php } ?>
              <tr class="ar-empty-row" id="arEmptyRow" <?php echo empty($rows) ? '' : 'hidden'; ?>>
                <td colspan="5" id="arEmptyText"><?php echo $day ? 'No sales recorded for this day.' : 'There is no report for that date. Use Back to choose another.'; ?></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </section>
</div>

<footer class="main-footer">
  <strong>&copy; <?php echo date('Y'); ?> Cynthia Curry.</strong> All rights reserved.
</footer>
</div>
<!-- ./wrapper -->

<script src="../template/plugins/jquery/jquery.min.js"></script>
<script src="../template/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../template/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<script src="../template/dist/js/adminlte.min.js"></script>
<script src="../assets/js/admin-reports.js"></script>
</body>
</html>