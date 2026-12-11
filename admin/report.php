<?php
include_once("../connection/conn.php");
include_once("report_sample.php");   // TODO(Backend): placeholder data, remove with real queries
$conn = connection();

$pageCss   = '../assets/css/admin-reports.css';
$bodyClass = 'ad-page ar-body';
include("header.php");

function arEsc($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function arMoney($v) { return '&#8369;' . number_format((float)$v, 2); }

$months = arAvailableMonths();
$ym = isset($_GET['month']) && is_string($_GET['month']) && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $_GET['month'])
  ? $_GET['month']
  : array_key_first($months);                  // first open = the latest month
$monthLabel = (new DateTime($ym . '-01'))->format('F Y');
$days = arSampleMonth($ym, $months, arSampleMenu($conn));
?>
<div class="content-wrapper">
  <section class="content">
    <div class="container-fluid ar-page">

      <?php /* TODO(Backend): success/error come from the URL, so anyone can craft a link with any message.
                Replace with session flash messages. Escaped below as a stopgap. */ ?>
      <?php if (isset($_GET['success'])) { ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <?php echo arEsc($_GET['success']); ?>
          <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
      <?php } ?>
      <?php if (isset($_GET['error'])) { ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <?php echo arEsc($_GET['error']); ?>
          <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
      <?php } ?>

      <div class="ar-toolbar">
        <h1 class="ar-title">Reports</h1>

        <div class="ar-filter">
          <span class="ar-period"><?php echo arEsc($monthLabel); ?></span>
          <button type="button" class="ar-pill ar-pill--primary" id="arMonthBtn" aria-haspopup="true" aria-expanded="false" aria-controls="arMonthMenu">Select Date</button>
          <?php /* Plain links (?month=YYYY-MM), so it works without JS and in every browser. */ ?>
          <ul class="ar-menu" id="arMonthMenu" role="menu" hidden>
            <?php foreach ($months as $key => $label) { ?>
              <li role="none">
                <a role="menuitem" href="report.php?month=<?php echo arEsc($key); ?>" class="<?php echo $key === $ym ? 'is-current' : ''; ?>"<?php echo $key === $ym ? ' aria-current="true"' : ''; ?>>
                  <?php echo arEsc($label); ?>
                </a>
              </li>
            <?php } ?>
          </ul>
        </div>
      </div>

      <div class="ar-card">
        <div class="ar-scroll">
          <div class="ar-table" role="table" aria-label="Sales reports for <?php echo arEsc($monthLabel); ?>">
            <div class="ar-head" role="row">
              <div role="columnheader">Date</div>
              <div role="columnheader">Summary / Orders</div>
              <div role="columnheader">Revenue</div>
              <div role="columnheader">Action</div>
            </div>

            <?php if (empty($days)) { ?>
              <p class="ar-empty">No sales recorded for <?php echo arEsc($monthLabel); ?>.</p>
            <?php } ?>

            <?php foreach ($days as $g) {
              $url = 'report_details.php?date=' . urlencode($g['date']);
            ?>
              <article class="ar-item">
                <div class="ar-row" role="row">
                  <div role="cell" class="ar-date"><?php echo arEsc((new DateTime($g['date']))->format('M j, Y')); ?></div>
                  <div role="cell"><?php echo (int)$g['orders']; ?></div>
                  <div role="cell" class="ar-num"><?php echo arMoney($g['revenue']); ?></div>
                  <div role="cell" class="ar-actions">
                    <a class="ar-btn ar-btn--open" href="<?php echo arEsc($url); ?>">Open</a>
                    <?php /* Prints this day's details WITHOUT leaving the list: admin-reports.js loads
                              report_details.php in a hidden frame and opens the print dialog for it.
                              TODO(Backend): a proper printable daily report (PDF) needs a server page. */ ?>
                    <button type="button" class="ar-btn ar-btn--print" data-ar-print="<?php echo arEsc($url); ?>"><i class="fas fa-print" aria-hidden="true"></i> Print</button>
                  </div>
                </div>
              </article>
            <?php } ?>
          </div>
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