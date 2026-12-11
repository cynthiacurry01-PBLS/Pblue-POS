<?php
/* TODO (BACKEND TEAM) - cashier/cashier_vieworder.php  (Order Details)
   ---------------------------------------------------------------------
   This page is FRONTEND-ONLY for now: the order below is SAMPLE data.
   "cashier_vieworder.php" is the name the rows on cashier_vieworders.php
   already link to (cashier_vieworder.php?order=ID). Rename it if you want
   and update that link too.

   1. SESSION GUARD: at the very top, session_start() and require a valid
      CASHIER session. If missing or wrong role, redirect to cashier_login.php
      and exit.
   2. LOAD THE ORDER: read ?order=ID, make sure it is a whole number, and load
      that order. If it does not exist, redirect to cashier_vieworders.php.
      Use the same rule as the list page for who may open it (only this
      cashier's orders, or every cashier's?). Never put the id straight into
      SQL; use a prepared statement.
   3. PRINT THE DATA: table display code (e.g. "UP - T1"), order type
      (Dine in / Take out), status, and one <tr> per order line (product name,
      qty, line price). Copy the sample <tr> inside the loop. Escape every
      value with htmlspecialchars().
        STATUS PILL class: pending -> od-pill--pending, completed ->
        od-pill--completed, cancelled -> od-pill--cancelled (colors are
        placeholders; match them to the order list page).
        ORDER TYPE pill: "Dine in" uses od-pill--dinein.
   4. TOTALS: calculate on the SERVER from the prices in the database, never
      from anything the browser sends. The design's sample numbers did not add
      up (Subtotal 1,080.40 + VAT 147.60 is not 1,230.00), so the sample uses
      Subtotal 1,082.40 + VAT 147.60 = 1,230.00. Confirm the REAL VAT rule with
      the owner/accountant (prices VAT-inclusive or added on top? what does
      "VATable Sales" show?) and round the same way everywhere.
   5. STATUS RULES: Cancel Order, Edit Order and Process Payment should only be
      available while the order is PENDING. For Completed or Cancelled orders,
      hide or disable them here AND refuse them on the server.
   6. CANCEL ORDER: the confirmation's "Yes, cancel order" is only a link back
      to cashier_vieworders.php, so NOTHING is cancelled yet. Replace it with a
      real server-side cancel (POST + CSRF token). Decide: does the table
      become FREE again, is the order kept as "cancelled" or deleted, and who
      is allowed to cancel.
   7. EDIT ORDER: links to cashier_menu.php?tblnum=... The menu page must load
      this order's existing lines instead of starting a new order. Decide what
      is allowed once the kitchen already has the order.
   8. PRINT SUBTOTAL: uses the browser print dialog (window.print) with print
      styles. Replace with the receipt/thermal printer flow if you use one.
   9. PROCESS PAYMENT: links to cashier_payment.php, a PLACEHOLDER page name
      (that page is not designed yet). Create it or change the link.
  10. BACK: goes to cashier_vieworders.php.
  11. LIVE STATUS: the kitchen or another cashier may change this order while it
      is open. Decide whether the page refreshes itself or only on reload.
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

      <!-- BACKEND TODO (3): "Dine in" or "Take out" from the order -->
      <p class="od-pill od-pill--dinein"><span class="od-vh">Order type: </span>Dine in</p>
    </header>

    <main class="od-main">
      <h1 class="od-title">Order Details</h1>

      <div class="od-head">
        <!-- BACKEND TODO (3): table display code of this order -->
        <h2 class="od-table-name">UP - T1</h2>
        <!-- BACKEND TODO (3, 5): status text + class (pending / completed / cancelled) -->
        <p class="od-pill od-pill--pending"><span class="od-vh">Status: </span>Pending</p>
      </div>

      <!-- BACKEND TODO (3): everything inside <tbody> is SAMPLE DATA.
           Print one <tr> per order line (copy the sample row in your loop). -->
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
          <tr>
            <td><span class="od-leader"><span class="od-name">Longganisa Curry</span></span></td>
            <td class="od-col-qty">1 Pc(s)</td>
            <td class="od-col-price">₱220.00</td>
          </tr>
          <tr>
            <td><span class="od-leader"><span class="od-name">Liempo Curry</span></span></td>
            <td class="od-col-qty">1 Pc(s)</td>
            <td class="od-col-price">₱280.00</td>
          </tr>
          <tr>
            <td><span class="od-leader"><span class="od-name">Salmon Nabe</span></span></td>
            <td class="od-col-qty">1 Pc(s)</td>
            <td class="od-col-price">₱380.00</td>
          </tr>
          <tr>
            <td><span class="od-leader"><span class="od-name">Miduzaki</span></span></td>
            <td class="od-col-qty">1 Pc(s)</td>
            <td class="od-col-price">₱350.00</td>
          </tr>
        </tbody>
      </table>

      <!-- BACKEND TODO (4): these amounts are SAMPLE numbers. Calculate on the server. -->
      <section class="od-summary" aria-labelledby="od-summary-title">
        <h2 class="od-summary__title" id="od-summary-title">Order Summary</h2>
        <dl class="od-sum">
          <div class="od-sum__row"><dt>Subtotal</dt><dd>&#8369;1,082.40</dd></div>
          <div class="od-sum__row"><dt>VAT (12%)</dt><dd>&#8369;147.60</dd></div>
          <div class="od-sum__row"><dt>VATable Sales</dt><dd>&#8369;0.00</dd></div>
        </dl>
      </section>

      <div class="od-total">
        <span>Total Amount Due</span>
        <span class="od-total__amount">&#8369;1,230.00</span>
      </div>
    </main>

    <!-- Fixed bottom bar: order actions (white, so rows never show through) -->
    <div class="od-actions-wrap" id="od-actions-wrap">
      <div class="od-actions" role="group" aria-label="Order actions">
        <!-- BACKEND TODO (5, 6): hide/disable these for Completed or Cancelled orders -->
        <button type="button" class="od-btn" id="od-cancel-btn" aria-haspopup="dialog">Cancel Order</button>

        <!-- BACKEND TODO (7): menu must load this order's lines. tblnum is the table code. -->
        <a class="od-btn" href="cashier_menu.php?tblnum=UP%20-%20T1">Edit Order</a>

        <!-- BACKEND TODO (8): browser print for now -->
        <button type="button" class="od-btn" id="od-print-btn">Print Subtotal</button>

        <!-- BACKEND TODO (9): cashier_payment.php is a PLACEHOLDER page name -->
        <a class="od-btn" href="cashier_payment.php">Process Payment</a>
      </div>
    </div>

    <!-- Cancel Order confirmation -->
    <dialog class="od-confirm" id="od-confirm" role="alertdialog"
            aria-labelledby="od-confirm-title" aria-describedby="od-confirm-text">
      <div class="od-confirm__inner">
        <h2 class="od-confirm__title" id="od-confirm-title">Cancel this order?</h2>
        <p class="od-confirm__text" id="od-confirm-text">This will cancel the order for UP - T1.</p>
        <div class="od-confirm__actions">
          <button type="button" class="od-confirm__btn od-confirm__btn--ghost" id="od-confirm-keep" autofocus>Keep order</button>
          <!-- BACKEND TODO (6): change this href to the real cancel handler (POST + CSRF),
               then redirect to cashier_vieworders.php. For now it only navigates;
               nothing is really cancelled. -->
          <a class="od-confirm__btn od-confirm__btn--danger" href="cashier_vieworders.php">Yes, cancel order</a>
        </div>
      </div>
    </dialog>

  </div>

  <script>
    (function () {
      // Soft shadow on the fixed bars only while rows are sliding underneath themm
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
      document.getElementById('od-cancel-btn').addEventListener('click', function () { box.showModal(); });
      document.getElementById('od-confirm-keep').addEventListener('click', function () { box.close(); });
      box.addEventListener('click', function (e) { if (e.target === box) box.close(); });
      // BACKEND TODO (8): replace with the receipt printer flow if you use one
      document.getElementById('od-print-btn').addEventListener('click', function () { window.print(); });
    })();
  </script>
</body>

</html>