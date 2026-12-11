<?php
declare(strict_types=1);

require_once __DIR__ . '/../bootstrap-4.0.0/_includes/db.php';
require_once __DIR__ . '/../bootstrap-4.0.0/_includes/auth.php';
require_once __DIR__ . '/cashier_common.php';

// 1. SESSION GUARD
require_cashier_login();

$cashierId = (int)$_SESSION['cashier']['id'];

// 2. LOAD THE ORDER (order number like "RIP102"; only this cashier's own orders)
$orderNo = strtoupper(trim((string)($_GET['order'] ?? '')));
if (!preg_match('/^[A-Z]{3}[0-9]{3}$/', $orderNo)
    || !cc_order_belongs_to($pdo, $orderNo, $cashierId)) {
    header('Location: cashier_vieworders.php');
    exit;
}

$lines = [];
$head  = false;
try {
    $q = $pdo->prepare(
        "SELECT MIN(o.table_number) AS table_number,
                MAX(o.order_stat)   AS stat,
                MAX(o.order_option) AS opt,
                t.code
           FROM `orderlist` o
           LEFT JOIN `tablenums` t ON t.table_number = o.table_number
          WHERE o.order_number = ?
          GROUP BY t.code"
    );
    $q->execute([$orderNo]);
    $head = $q->fetch();

    $q = $pdo->prepare(
        "SELECT order_details, order_quantity, total_price
           FROM `orderlist`
          WHERE order_number = ? AND order_details <> ''
          ORDER BY id"
    );
    $q->execute([$orderNo]);
    $lines = $q->fetchAll();
} catch (PDOException $ex) {
    error_log('Order details failed: ' . $ex->getMessage());
}
if (!$head) {
    header('Location: cashier_vieworders.php');
    exit;
}

// 3. VALUES TO PRINT
$stat       = (int)$head['stat'];
[$statKey, $statLabel] = cc_status_info($stat);
$tableCode  = ($head['code'] !== null && $head['code'] !== '') ? (string)$head['code'] : 'Table ' . (int)$head['table_number'];
$isTakeout  = strtoupper((string)$head['opt']) === 'T';
$typeLabel  = $isTakeout ? 'Take out' : 'Dine in';
$typeClass  = $isTakeout ? 'od-pill--takeout' : 'od-pill--dinein';
$isPending  = ($stat === CC_ORDER_PENDING);

// 4. TOTALS (server side, from the saved prices). Menu prices are treated as VAT-INCLUSIVE:
//    Total = sum of lines, VATable Sales = Total / 1.12, VAT = Total - VATable Sales.
//    Confirm this rule with the owner/accountant; change it here only.
$total     = cc_order_total($pdo, $orderNo);
$vatable   = round($total / (1 + CC_VAT_RATE), 2);
$vat       = round($total - $vatable, 2);
$money     = static function (float $n): string { return '&#8369;' . number_format($n, 2); };

$flash = flash_get();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Order Details | Cynthia Curry</title>

  <link rel="shortcut icon" type="image/x-icon" href="../assets/imgs/theme/favicon.ico">
  <link rel="stylesheet" href="../assets/css/main.css">
  <link rel="stylesheet" href="../assets/css/cashier-orderdetails.css">
</head>

<body class="od-body">

  <svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
    <symbol id="icon-chevron-left" viewBox="0 0 24 24">
      <path d="M16 3L6 12l10 9"></path>
    </symbol>
  </svg>

  <div class="od">

    <!-- Fixed top bar: Back (left), logo (center), order type (right) -->
    <header class="od-top" id="od-top">
      <a class="od-back" href="cashier_vieworders.php">
        <svg aria-hidden="true" focusable="false"><use href="#icon-chevron-left"></use></svg>
        Back
      </a>

      <!-- Shows only the round emblem: CSS crops it from the full logo file -->
      <span class="od-top__logo">
        <img src="../assets/00_Branding_extra/Cynthia_Curry_Logo.png" alt="Cynthia Curry Japanese Cuisine">
      </span>

      <p class="od-pill <?= e($typeClass) ?>"><span class="od-vh">Order type: </span><?= e($typeLabel) ?></p>
    </header>

    <main class="od-main">
      <h1 class="od-title">Order Details</h1>

      <?php if ($flash !== ''): ?>
        <p role="alert" style="margin:0 0 16px;padding:12px 16px;border-radius:8px;background:#fdecea;color:#8a1c14;font-weight:600;">
          <?= e($flash) ?>
        </p>
      <?php endif; ?>

      <div class="od-head">
        <h2 class="od-table-name"><?= e($tableCode) ?></h2>
        <p class="od-pill od-pill--<?= e($statKey) ?>"><span class="od-vh">Status: </span><?= e($statLabel) ?></p>
      </div>

      <table class="od-items">
        <caption class="od-vh">Items in this order</caption>
        <thead>
          <tr>
            <th scope="col">Product</th>
            <th scope="col" class="od-col-qty">Qty</th>
            <th scope="col" class="od-col-price">Price</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$lines): ?>
            <tr>
              <td colspan="3">No items in this order.</td>
            </tr>
          <?php endif; ?>
          <?php foreach ($lines as $l): ?>
          <tr>
            <td><span class="od-leader"><span class="od-name"><?= e((string)$l['order_details']) ?></span></span></td>
            <td class="od-col-qty"><?= (int)$l['order_quantity'] ?> Pc(s)</td>
            <td class="od-col-price"><?= $money((float)$l['total_price']) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <section class="od-summary" aria-labelledby="od-summary-title">
        <h2 class="od-summary__title" id="od-summary-title">Order Summary</h2>
        <dl class="od-sum">
          <div class="od-sum__row"><dt>Subtotal</dt><dd><?= $money($total) ?></dd></div>
          <div class="od-sum__row"><dt>VAT (12%)</dt><dd><?= $money($vat) ?></dd></div>
          <div class="od-sum__row"><dt>VATable Sales</dt><dd><?= $money($vatable) ?></dd></div>
        </dl>
      </section>

      <div class="od-total">
        <span>Total Amount Due</span>
        <span class="od-total__amount"><?= $money($total) ?></span>
      </div>
    </main>

    <!-- Fixed bottom bar: order actions (white, so rows never show through) -->
    <div class="od-actions-wrap" id="od-actions-wrap">
      <div class="od-actions" role="group" aria-label="Order actions">
        <?php if ($isPending): ?>
          <button type="button" class="od-btn" id="od-cancel-btn" aria-haspopup="dialog">Cancel Order</button>
          <a class="od-btn" href="cashier_menu.php?order=<?= e(rawurlencode($orderNo)) ?>">Edit Order</a>
        <?php else: ?>
          <button type="button" class="od-btn" disabled>Cancel Order</button>
          <button type="button" class="od-btn" disabled>Edit Order</button>
        <?php endif; ?>

        <button type="button" class="od-btn" id="od-print-btn">Print Subtotal</button>

        <?php if ($isPending): ?>
          <!-- cashier_payment.php is a PLACEHOLDER page name (not built yet) -->
          <a class="od-btn" href="cashier_payment.php?order=<?= e(rawurlencode($orderNo)) ?>">Process Payment</a>
        <?php else: ?>
          <button type="button" class="od-btn" disabled>Process Payment</button>
        <?php endif; ?>
      </div>
    </div>

    <?php if ($isPending): ?>
    <!-- Cancel Order confirmation -->
    <dialog class="od-confirm" id="od-confirm" role="alertdialog"
            aria-labelledby="od-confirm-title" aria-describedby="od-confirm-text">
      <div class="od-confirm__inner">
        <h2 class="od-confirm__title" id="od-confirm-title">Cancel this order?</h2>
        <p class="od-confirm__text" id="od-confirm-text">This will cancel the order for <?= e($tableCode) ?> and free the table.</p>
        <div class="od-confirm__actions">
          <button type="button" class="od-confirm__btn od-confirm__btn--ghost" id="od-confirm-keep" autofocus>Keep order</button>
          <form method="post" action="cashier_cancel_order.php" style="display:contents">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="order" value="<?= e($orderNo) ?>">
            <button type="submit" class="od-confirm__btn od-confirm__btn--danger">Yes, cancel order</button>
          </form>
        </div>
      </div>
    </dialog>
    <?php endif; ?>

  </div>

  <script>
    (function () {
      // Soft shadow on the fixed bars only while rows are sliding underneath them
      var top = document.getElementById('od-top');
      var bottom = document.getElementById('od-actions-wrap');
      function shadows() {
        top.classList.toggle('is-shadow', window.scrollY > 2);
        var left = document.documentElement.scrollHeight - window.innerHeight - window.scrollY;
        bottom.classList.toggle('is-shadow', left > 2);
      }
      window.addEventListener('scroll', shadows, { passive: true });
      window.addEventListener('resize', shadows);
      shadows();

      var box = document.getElementById('od-confirm');
      if (box) {
        document.getElementById('od-cancel-btn').addEventListener('click', function () { box.showModal(); });
        document.getElementById('od-confirm-keep').addEventListener('click', function () { box.close(); });
        box.addEventListener('click', function (e) { if (e.target === box) box.close(); });
      }
      // Browser print dialog. Replace with the receipt printer flow if you use one.
      document.getElementById('od-print-btn').addEventListener('click', function () { window.print(); });
    })();
  </script>
</body>

</html>
