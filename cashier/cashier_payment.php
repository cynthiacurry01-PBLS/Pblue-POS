<?php
declare(strict_types=1);

/* cashier/cashier_payment.php  (Payment + receipt preview)
   Opened from "Process Payment" on cashier_orderdetails.php?order=ORDER_NUMBER

   Uses the same includes and helpers as cashier_vieworders.php:
     db.php ($pdo), auth.php (require_cashier_login, csrf_token),
     cashier_common.php (e, cc_cashier_name, cc_status_info).

   Tables: orderlist, customer_visit, tablenums, and the NEW `payment` table
   (create it with payment_table.sql).

   "?order=" is orderlist.order_number (one order can have several rows).
*/

require_once __DIR__ . '/../bootstrap-4.0.0/_includes/db.php';
require_once __DIR__ . '/../bootstrap-4.0.0/_includes/auth.php';
require_once __DIR__ . '/cashier_common.php';

/* ---------- (1) Session guard (same as the other cashier pages) ---------- */
require_cashier_login();

$cashier   = $_SESSION['cashier'];
$cashierId = (int)$cashier['id'];
$staffName = cc_cashier_name($cashier);

/* ---------- Settings ---------- */
const SHOP_TZ         = 'Asia/Manila';
const TABLE_FREE      = 'available';  // tablenums.status when a table is free
const OWN_ORDERS_ONLY = true;         // same rule as cashier_vieworders.php
const VAT_PERCENT     = 12;
/* VAT rule. TODO: confirm with the owner/accountant.
   'inclusive': prices already include VAT -> VAT = total x 12/112 (matches the Order Details page)
   'sample'   : VAT = total x 12% (the design's sample math) */
const VAT_RULE        = 'inclusive';

date_default_timezone_set(SHOP_TZ);

/* ---------- Helpers ---------- */
function peso_html(int $cents): string
{
    return '&#8369;' . number_format($cents / 100, 2);
}
function cents_to_dec(int $cents): string
{
    return intdiv($cents, 100) . '.' . str_pad((string)($cents % 100), 2, '0', STR_PAD_LEFT);
}
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/* Status numbers come from cc_status_info() in cashier_common.php, so this page
   always agrees with the Order History page. */
function stat_class(int $stat): string
{
    return (string)cc_status_info($stat)[0];
}
function stat_for_class(string $class): int
{
    for ($i = 0; $i <= 9; $i++) {
        if (stat_class($i) === $class) {
            return $i;
        }
    }
    throw new RuntimeException('No order_stat maps to the status class "' . $class . '"');
}

/* "1500", "1,500.5", "₱1500.50" -> centavos, without floats. Null if invalid. */
function parse_pesos_to_cents(string $raw): ?int
{
    $raw = preg_replace('/[\x{20B1},\s]/u', '', $raw);
    if (!preg_match('/^(\d{1,9})(?:\.(\d{1,2}))?$/', $raw, $m)) {
        return null;
    }
    $cents = (int)$m[1] * 100 + (int)str_pad($m[2] ?? '0', 2, '0');
    return $cents > 0 ? $cents : null;
}

/* (4) [amount before VAT, VAT] in centavos. */
function split_vat(int $totalCents): array
{
    if (VAT_RULE === 'sample') {
        $vat = intdiv($totalCents * VAT_PERCENT * 2 + 100, 200);
    } else {
        $vat = intdiv($totalCents * VAT_PERCENT * 2 + (100 + VAT_PERCENT), 2 * (100 + VAT_PERCENT));
    }
    return [$totalCents - $vat, $vat];
}

/* All orderlist rows of one order (optionally locked for the payment transaction). */
function load_lines(PDO $pdo, string $orderNo, bool $lock): array
{
    $sql = 'SELECT id, table_number, order_details, order_quantity, order_stat, order_option,
                   CAST(ROUND(total_price * 100) AS SIGNED) AS line_cents
              FROM orderlist
             WHERE order_number = ?
             ORDER BY id' . ($lock ? ' FOR UPDATE' : '');
    $st = $pdo->prepare($sql);
    $st->execute([$orderNo]);
    return $st->fetchAll(PDO::FETCH_ASSOC);
}
function all_pending(array $lines): bool
{
    if (!$lines) {
        return false;
    }
    foreach ($lines as $l) {
        if (stat_class((int)$l['order_stat']) !== 'pending') {
            return false;
        }
    }
    return true;
}
function sum_cents(array $lines): int
{
    $t = 0;
    foreach ($lines as $l) {
        $t += (int)$l['line_cents'];
    }
    return $t;
}

/* The visit row (customer, table, cashier) for this order. */
function load_visit(PDO $pdo, string $orderNo): array
{
    $st = $pdo->prepare(
        'SELECT cv.cust_name, cv.cashier_id, cv.table_number, t.code
           FROM customer_visit cv
           LEFT JOIN tablenums t ON t.table_number = cv.table_number
          WHERE cv.order_number = ?'
    );
    $st->execute([$orderNo]);
    return $st->fetch(PDO::FETCH_ASSOC) ?: [];
}
function owns_order(array $visit, int $cashierId): bool
{
    return !OWN_ORDERS_ONLY || (isset($visit['cashier_id']) && (int)$visit['cashier_id'] === $cashierId);
}

/* ---------- (2) Which order? ---------- */
$orderNo = (string)($_POST['order'] ?? $_GET['order'] ?? '');
if (!preg_match('/^[A-Za-z0-9_-]{1,20}$/', $orderNo)) {
    redirect('cashier_vieworders.php');
}
$detailsUrl = 'cashier_orderdetails.php?order=' . rawurlencode($orderNo);
$csrf       = csrf_token();

/* ---------- (5, 6) Complete Order (POST) ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($csrf, (string)($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        exit('Invalid request. Please go back and try again.');
    }

    $back      = 'cashier_payment.php?order=' . rawurlencode($orderNo);
    $cashCents = parse_pesos_to_cents((string)($_POST['cash_received'] ?? ''));
    if ($cashCents === null) {
        $_SESSION['pay_error'] = 'Enter the amount received, for example 1500 or 1500.50.';
        redirect($back);
    }

    try {
        $paidStat = stat_for_class('completed');

        $pdo->beginTransaction();

        // Lock this order's rows so two clicks / two tabs can't both pay it.
        $lines = load_lines($pdo, $orderNo, true);
        $visit = load_visit($pdo, $orderNo);
        if (!all_pending($lines) || !owns_order($visit, $cashierId)) {
            $pdo->rollBack();
            redirect('cashier_vieworders.php');
        }

        // Total recalculated from the database. Never from the browser.
        $totalCents = sum_cents($lines);
        if ($totalCents <= 0) {
            $pdo->rollBack();
            $_SESSION['pay_error'] = 'This order has nothing to charge.';
            redirect($back);
        }
        if ($cashCents < $totalCents) {
            $pdo->rollBack();
            $_SESSION['pay_error'] = 'Amount is less than the total due (PHP ' . number_format($totalCents / 100, 2) . ').';
            redirect($back);
        }

        [, $vatCents] = split_vat($totalCents);
        $changeCents  = $cashCents - $totalCents;
        $paidAt       = (new DateTime('now', new DateTimeZone(SHOP_TZ)))->format('Y-m-d H:i:s');

        // Save the payment (UNIQUE(order_number) is a second guard against double charging).
        $ins = $pdo->prepare(
            'INSERT INTO payment (order_number, total_amount, vat_amount, cash_received, change_amount, paid_at, cashier_id)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $ins->execute([
            $orderNo, cents_to_dec($totalCents), cents_to_dec($vatCents),
            cents_to_dec($cashCents), cents_to_dec($changeCents),
            $paidAt, $cashierId,
        ]);

        // Mark the order completed.
        $up = $pdo->prepare('UPDATE orderlist SET order_stat = ? WHERE order_number = ?');
        $up->execute([$paidStat, $orderNo]);

        // Free the table.
        if (isset($visit['table_number'])) {
            $tb = $pdo->prepare('UPDATE tablenums SET status = ? WHERE table_number = ?');
            $tb->execute([TABLE_FREE, (int)$visit['table_number']]);
        }

        $pdo->commit();
    } catch (Throwable $ex) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($ex instanceof PDOException && (string)$ex->getCode() === '23000') {   // already has a payment row
            redirect('cashier_vieworders.php');
        }
        error_log('cashier_payment failed: ' . $ex->getMessage());
        $_SESSION['pay_error'] = 'Could not save the payment. Nothing was charged. Please try again.';
        redirect($back);
    }

    // Post/Redirect/Get: refreshing can't re-send the payment.
    // ?new= makes the Order History page highlight this order.
    redirect('cashier_vieworders.php?new=' . rawurlencode($orderNo));
}

/* ---------- GET: data for the receipt preview ---------- */
$lines = load_lines($pdo, $orderNo, false);
$visit = load_visit($pdo, $orderNo);
if (!all_pending($lines) || !owns_order($visit, $cashierId)) {
    redirect('cashier_vieworders.php');
}

$totalCents = sum_cents($lines);
if ($totalCents <= 0) {
    redirect($detailsUrl);
}
[$netCents, $vatCents] = split_vat($totalCents);

$tableLabel   = ($visit['code'] ?? '') !== '' ? $visit['code'] : $lines[0]['table_number'];
$customerName = $visit['cust_name'] ?? '';
$orderType    = $lines[0]['order_option'];

$nowObj = new DateTime('now', new DateTimeZone(SHOP_TZ));
$when   = $nowObj->format('m/d/Y') . '&nbsp;&nbsp;' . $nowObj->format('g:i A');

$payError = $_SESSION['pay_error'] ?? '';
unset($_SESSION['pay_error']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Payment | Cynthia Curry</title>

  <link rel="shortcut icon" type="image/x-icon" href="../assets/imgs/theme/favicon.ico">
  <link rel="stylesheet" href="../assets/css/main.css">
  <link rel="stylesheet" href="../assets/css/cashier-payment.css">
</head>

<body class="pay-body">

  <svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
    <symbol id="icon-chevron-left" viewBox="0 0 24 24">
      <path d="M16 3L6 12l10 9"></path>
    </symbol>
  </svg>

  <div class="pay">

    <header class="pay-top">
      <a class="pay-back" href="<?= e($detailsUrl) ?>">
        <svg aria-hidden="true" focusable="false"><use href="#icon-chevron-left"></use></svg>
        Back
      </a>
    </header>

    <main class="pay-main">
      <h1 class="pay-vh">Payment</h1>

      <?php if ($payError !== ''): ?>
        <p class="pay-error" role="alert"><?= e($payError) ?></p>
      <?php endif; ?>

      <!-- Left: amount received. Browser preview only; the real payment is saved
           by the Complete Order form below. -->
      <form class="pay-form" id="pay-form" method="post" action="" novalidate>
        <label class="pay-label" for="pay-cash">Input Customer Payment <span class="pay-vh">(in pesos)</span></label>
        <div class="pay-input">
          <span class="pay-input__sign" aria-hidden="true">&#8369;</span>
          <input class="pay-input__field" type="text" id="pay-cash"
                 inputmode="decimal" autocomplete="off" placeholder="0.00"
                 aria-describedby="pay-error">
        </div>
        <p class="pay-error" id="pay-error" role="alert" hidden></p>
        <button type="submit" class="pay-btn pay-confirm">Confirm Amount</button>
        <p class="pay-vh" id="pay-status" role="status"></p>
      </form>

      <!-- Real submit: the server re-checks everything. -->
      <form id="complete-form" method="post" action="cashier_payment.php?order=<?= e(rawurlencode($orderNo)) ?>">
        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
        <input type="hidden" name="order" value="<?= e($orderNo) ?>">
        <input type="hidden" name="cash_received" id="complete-cash" value="">
      </form>

      <!-- Right: receipt preview -->
      <div class="pay-receipt-wrap">
        <!-- data-total-cents is used only by the browser preview math. -->
        <article class="rcpt" id="rcpt" aria-label="Receipt preview" data-total-cents="<?= (int)$totalCents ?>">
          <header class="rcpt__head">
            <span class="rcpt__logo">
              <img src="../assets/00_Branding_extra/Cynthia_Curry_Logo.png" alt="Cynthia Curry Japanese Cuisine">
            </span>
            <h2 class="rcpt__shop">Pacific Blue<br>Cynthia Curry</h2>
          </header>

          <p class="rcpt__when" id="rcpt-when"><?= $when ?></p>

          <dl class="rcpt__info">
            <div><dt>Table:</dt><dd><?= e($tableLabel) ?></dd></div>
            <div><dt>Staff Name:</dt><dd><?= e($staffName) ?></dd></div>
            <div><dt>Customer Name:</dt><dd><?= e($customerName) ?></dd></div>
            <div><dt>Order Type:</dt><dd><?= e($orderType) ?></dd></div>
          </dl>

          <h3 class="rcpt__sub">Order Details:</h3>
          <table class="rcpt__items">
            <caption class="pay-vh">Items in this order</caption>
            <thead>
              <tr>
                <th scope="col">Items</th>
                <th scope="col" class="c-qty">Qty</th>
                <th scope="col" class="c-price">Price</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($lines as $l): ?>
                <tr>
                  <td><?= e($l['order_details']) ?></td>
                  <td class="c-qty"><?= (int)$l['order_quantity'] ?></td>
                  <td class="c-price"><?= peso_html((int)$l['line_cents']) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>

          <dl class="rcpt__sum">
            <div><dt>Total Amount:</dt><dd><?= peso_html($netCents) ?></dd></div>
            <div class="is-rule"><dt>Tax (<?= (int)VAT_PERCENT ?>% VAT):</dt><dd><?= peso_html($vatCents) ?></dd></div>
            <div class="is-rule is-total"><dt>Total Price:</dt><dd><?= peso_html($totalCents) ?></dd></div>
          </dl>

          <!-- Filled in by the Confirm Amount preview -->
          <dl class="rcpt__pay">
            <div><dt>Cash:</dt><dd id="rcpt-cash">&#8369;0.00</dd></div>
            <div><dt>Change:</dt><dd id="rcpt-change">&#8369;0.00</dd></div>
          </dl>

          <div class="rcpt__thanks"><p>THANK YOU!</p></div>
        </article>
      </div>

      <!-- Bottom-left actions (off until an amount is confirmed) -->
      <div class="pay-actions">
        <button type="button" class="pay-btn pay-big pay-big--ghost" id="pay-print" disabled>Print</button>
        <button type="submit" form="complete-form" class="pay-btn pay-big pay-big--solid" id="pay-complete" disabled>Complete Order</button>
      </div>
    </main>
  </div>

  <script>
    (function () {
      var form = document.getElementById('pay-form');
      var input = document.getElementById('pay-cash');
      var errorBox = document.getElementById('pay-error');
      var status = document.getElementById('pay-status');
      var rcpt = document.getElementById('rcpt');
      var cashEl = document.getElementById('rcpt-cash');
      var changeEl = document.getElementById('rcpt-change');
      var printBtn = document.getElementById('pay-print');
      var completeBtn = document.getElementById('pay-complete');
      var completeForm = document.getElementById('complete-form');
      var completeCash = document.getElementById('complete-cash');

      // Preview only. The server recalculates the total and re-checks the cash.
      var totalCents = parseInt(rcpt.getAttribute('data-total-cents'), 10);
      var submitting = false;

      function peso(cents) {
        return '\u20B1' + (cents / 100).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
      }
      function showError(msg) {
        errorBox.textContent = msg;
        errorBox.hidden = false;
        input.setAttribute('aria-invalid', 'true');
      }
      function clearError() {
        errorBox.hidden = true;
        errorBox.textContent = '';
        input.removeAttribute('aria-invalid');
      }
      function setConfirmed(on) {
        printBtn.disabled = !on;
        completeBtn.disabled = !on || submitting;
      }
      function resetReceipt() {
        cashEl.textContent = peso(0);
        changeEl.textContent = peso(0);
        completeCash.value = '';
        setConfirmed(false);
      }

      // Changing the amount after confirming switches everything off again,
      // so the receipt can never show a different amount than the input.
      input.addEventListener('input', function () {
        clearError();
        status.textContent = '';
        resetReceipt();
      });

      form.addEventListener('submit', function (e) {
        e.preventDefault();
        clearError();
        var raw = input.value.replace(/[\u20B1,\s]/g, '');
        if (!/^\d+(\.\d{1,2})?$/.test(raw) || parseFloat(raw) <= 0) {
          resetReceipt();
          showError('Enter the amount received, for example 1500 or 1500.50.');
          return;
        }
        var cashCents = Math.round(parseFloat(raw) * 100);
        if (cashCents < totalCents) {
          resetReceipt();
          showError('Amount is less than the total due (' + peso(totalCents) + ').');
          return;
        }
        cashEl.textContent = peso(cashCents);
        changeEl.textContent = peso(cashCents - totalCents);
        completeCash.value = raw;
        setConfirmed(true);
        status.textContent = 'Amount confirmed. Cash ' + peso(cashCents) + ', change ' + peso(cashCents - totalCents) + '.';
      });

      // Browser print dialog; print styles show only the receipt.
      printBtn.addEventListener('click', function () { window.print(); });

      // Block double-clicks. (The server also locks the order and the payment table
      // has a UNIQUE order_number, so a second charge is impossible anyway.)
      completeForm.addEventListener('submit', function (e) {
        if (submitting || !completeCash.value) {
          e.preventDefault();
          return;
        }
        submitting = true;
        completeBtn.disabled = true;
        printBtn.disabled = true;
        input.readOnly = true;
      });
    })();
  </script>
</body>

</html>