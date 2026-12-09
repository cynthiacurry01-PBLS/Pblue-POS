<?php
/* TODO (BACKEND TEAM) - cashier/cashier_vieworder.php  (Order Details)
   ---------------------------------------------------------------------
   This page is FRONTEND-ONLY for now: every value below is SAMPLE data
   (order 1008, table "UP - T1"). It is opened from the rows on
   cashier_vieworders.php (link: cashier_vieworder.php?order=ID).

   1. SESSION GUARD: at the very top, session_start() and require a valid
      CASHIER session. If missing or wrong role, redirect to cashier_login.php
      and exit.
   2. LOAD THE ORDER: read ?order= and cast it to int. Fetch the order with a
      prepared statement. If it does not exist (or the cashier may not see
      it), send the user back to cashier_vieworders.php or show a 404 message.
      Needed fields: id, table display code, order type (Dine in / Take out /
      ...), status, and its lines (product name, qty, unit price).
   3. RENDER HEADER: print the table code, status badge and order type pill.
        - Status class: pending -> od-status--pending, completed ->
          od-status--completed, cancelled -> od-status--cancelled. Add a
          class in cashier-orderdetails.css for any other status you have.
        - Order type pill: replace "Dine in" with the real type.
      Escape every printed value with htmlspecialchars().
   4. RENDER LINES: replace the sample <li class="od-line"> rows with a loop
      (copy the sample row). Line price = qty x unit price. Format money with
      number_format($n, 2) after the peso sign (&#8369;).
   5. TOTALS: compute subtotal, VAT and VATable sales ON THE SERVER.
      WARNING: the original mockup numbers do not add up (items = 1,230.00 but
      Subtotal 1,080.40 + VAT 147.60 = 1,228.00). The sample here assumes
      prices are VAT-INCLUSIVE (12%): VATable sales = total / 1.12,
      VAT = total - VATable sales. Confirm with the owner whether menu prices
      include VAT, then follow ONE rule here and on the payment/receipt.
      Never trust totals sent from the browser.
   6. BUTTON RULES (decide with the owner, then add `disabled` /
      aria-disabled="true" when not allowed):
        - Cancel Order: only while Pending? Does it need a manager PIN or a
          reason? Cancelling must also free the table (see the table page).
        - Edit Order: only while Pending. Link goes to cashier_menu.php with
          the order loaded (placeholder: cashier_menu.php?edit=ID).
        - Print Subtotal: currently calls window.print() as a stand-in. Replace
          with the receipt/thermal printer flow if there is one.
        - Process Payment: placeholder link cashier_payment.php?order=ID.
          Build or rename that page. On success: status -> Completed and the
          table becomes FREE.
   7. CANCEL ORDER (POST): the confirm dialog posts to
      cashier_cancel_order.php (placeholder). That handler must: check the
      session, add a CSRF token (add the hidden field in the form), verify the
      order is still cancellable, update the status, then redirect to
      cashier_vieworders.php.
   8. LIVE STATUS: another device may change this order while the page is
      open. Decide whether to auto-refresh or only update on reload.
   9. TOP BAR: copied from cashier_vieworders.php, but the cashier profile
      button is replaced by a Back button (no side menu on this page). The
      clock uses the device time, same TODO as the other cashier pages. When
      you create the shared cashier_header.php include, keep this variant.
*/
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
  <link rel="stylesheet" href="../assets/css/cashier-tables.css">
  <link rel="stylesheet" href="../assets/css/cashier-orderdetails.css">
</head>

<body class="cc-body">

  <!-- Icon (drawn once, reused with <use>) -->
  <svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
    <symbol id="icon-chevron" viewBox="0 0 24 24">
      <path d="M9 4l8 8-8 8"></path>
    </symbol>
  </svg>

  <div class="cc-tables">

    <!-- Fixed top bar (same as cashier_vieworders.php): Back button, logo, date/time -->
    <header class="cc-bar">
      <a class="cc-bar__user od-bar__back" href="cashier_vieworders.php">
        <svg class="od-bar__arrow" aria-hidden="true" focusable="false"><use href="#icon-chevron"></use></svg>
        <span class="od-bar__label">Back</span>
      </a>

      <img class="cc-bar__logo" src="../assets/00_Branding_extra/Cynthia_Curry_Logo.png" alt="Cynthia Curry Japanese Cuisine">

      <!-- BACKEND TODO (optional): this uses the device clock via the script at the bottom -->
      <div class="cc-bar__clock">
        <p>Date: <span id="cc-date">11/12/2029</span></p>
        <p id="cc-time">1:45:00 PM</p>
      </div>
    </header>

    <!-- BACKEND TODO (2): put the real order id in data-order-id -->
    <main class="cc-main od-page" data-order-id="1008">

    <h1 class="od-title">Order Details</h1>

    <!-- BACKEND TODO (3): table code + status (see class list in the top comment) -->
    <div class="od-ident">
      <h2 class="od-ident__table">UP - T1</h2>
      <span class="od-status od-status--pending">Pending</span>
      <!-- BACKEND TODO (3): real order type -->
      <span class="od-type">Dine in</span>
    </div>

    <!-- BACKEND TODO (4): everything inside this <ul> is SAMPLE DATA.
         Generate one <li> per order line using this template:
           <li class="od-line">
             <span class="od-line__name"><span>PRODUCT NAME</span></span>
             <span class="od-num">QTY Pc(s)</span>
             <span class="od-num">&#8369;LINE_TOTAL</span>
           </li> -->
    <ul class="od-lines" aria-label="Ordered items">
      <li class="od-lines__head" aria-hidden="true">
        <span>Product</span>
        <span class="od-num">Qty</span>
        <span class="od-num">Price</span>
      </li>
      <li class="od-line">
        <span class="od-line__name"><span>Longganisa Curry</span></span>
        <span class="od-num">1 Pc(s)</span>
        <span class="od-num">&#8369;220.00</span>
      </li>
      <li class="od-line">
        <span class="od-line__name"><span>Liempo Curry</span></span>
        <span class="od-num">1 Pc(s)</span>
        <span class="od-num">&#8369;280.00</span>
      </li>
      <li class="od-line">
        <span class="od-line__name"><span>Salmon Nabe</span></span>
        <span class="od-num">1 Pc(s)</span>
        <span class="od-num">&#8369;380.00</span>
      </li>
      <li class="od-line">
        <span class="od-line__name"><span>Miduzaki</span></span>
        <span class="od-num">1 Pc(s)</span>
        <span class="od-num">&#8369;350.00</span>
      </li>
    </ul>

    <!-- BACKEND TODO (5): totals computed on the server (sample assumes VAT-inclusive prices) -->
    <section class="od-sum" aria-labelledby="od-sum-title">
      <h2 class="od-sum__title" id="od-sum-title">Order Summary</h2>
      <dl>
        <div class="od-sum__row"><dt>Subtotal</dt><dd>&#8369;1,230.00</dd></div>
        <div class="od-sum__row"><dt>VAT (12%)</dt><dd>&#8369;131.79</dd></div>
        <div class="od-sum__row"><dt>VATable Sales</dt><dd>&#8369;1,098.21</dd></div>
      </dl>
    </section>

    <p class="od-total">
      <span>Total Amount Due</span>
      <span>&#8369;1,230.00</span>
    </p>

    <!-- BACKEND TODO (6): enable/disable these by order status -->
    <nav class="od-actions" aria-label="Order actions">
      <button type="button" class="od-btn" id="od-cancel-btn" aria-haspopup="dialog">Cancel Order</button>
      <a class="od-btn" href="cashier_menu.php?edit=1008">Edit Order</a>
      <button type="button" class="od-btn" id="od-print-btn">Print Subtotal</button>
      <a class="od-btn" href="cashier_payment.php?order=1008">Process Payment</a>
    </nav>
    </main>

  <!-- ================= CANCEL CONFIRMATION ================= -->
  <dialog class="cc-confirm" id="od-confirm" role="alertdialog"
          aria-labelledby="od-confirm-title" aria-describedby="od-confirm-text">
    <div class="cc-confirm__inner">
      <h2 class="cc-confirm__title" id="od-confirm-title">Cancel this order?</h2>
      <p class="cc-confirm__text" id="od-confirm-text">Order UP - T1 will be cancelled. This cannot be undone.</p>
      <!-- BACKEND TODO (7): real handler + CSRF token + order id -->
      <form class="od-confirm-form" method="post" action="cashier_cancel_order.php">
        <input type="hidden" name="order_id" value="1008">
        <!-- <input type="hidden" name="csrf_token" value="..."> -->
        <div class="cc-confirm__actions">
          <button type="button" class="cc-btn-ghost" id="od-confirm-no" autofocus>Keep order</button>
          <button type="submit" class="cc-btn-danger">Yes, cancel order</button>
        </div>
      </form>
    </div>
  </dialog>

  </div>

  <script>
    // Live clock (device time). BACKEND TODO: swap for server time if needed.
    (function () {
      var d = document.getElementById('cc-date');
      var t = document.getElementById('cc-time');
      function tick() {
        var now = new Date();
        d.textContent = now.toLocaleDateString('en-US');
        t.textContent = now.toLocaleTimeString('en-US');
      }
      tick();
      setInterval(tick, 1000);
    })();

    // Fill exactly the space under the top bar, so the page only scrolls
    // when the order is long (and the buttons sit at the bottom otherwise).
    (function () {
      var page = document.querySelector('.od-page');
      function fit() {
        var top = page.getBoundingClientRect().top + window.pageYOffset;
        page.style.minHeight = Math.max(0, window.innerHeight - top) + 'px';
      }
      fit();
      window.addEventListener('resize', fit);
      window.addEventListener('load', fit);
    })();

    (function () {
      var box = document.getElementById('od-confirm');

      document.getElementById('od-cancel-btn').addEventListener('click', function () {
        box.showModal();
      });
      document.getElementById('od-confirm-no').addEventListener('click', function () {
        box.close();
      });
      // A click on the dim area lands on the dialog itself
      box.addEventListener('click', function (e) { if (e.target === box) box.close(); });

      // BACKEND TODO (6): replace with the real receipt / printer flow
      document.getElementById('od-print-btn').addEventListener('click', function () {
        window.print();
      });
    })();
  </script>
</body>

</html>