<?php
/* TODO (BACKEND TEAM) - cashier/cashier_payment.php  (Payment + receipt preview)
   ---------------------------------------------------------------------
   Opened from the "Process Payment" button on cashier_vieworder.php.
   This page is FRONTEND-ONLY for now: the receipt content is SAMPLE data and
   the Confirm Amount / Print / Complete Order behavior is a browser preview.

   1. SESSION GUARD: at the very top, session_start() and require a valid
      CASHIER session. If missing or wrong role, redirect to cashier_login.php
      and exit.
   2. LOAD THE ORDER: the Process Payment link on cashier_vieworder.php has no
      order id yet. Add ?order=ID to it, then here validate it (whole number),
      load the order with a prepared statement, and only continue while it is
      PENDING. Otherwise redirect to cashier_vieworders.php.
   3. RECEIPT DATA (everything inside .rcpt): shop name, DATE/TIME of payment
      (the sample is filled with the device clock by the script below; the
      server must set the real time), table code, staff name (from the
      session), customer name (from the Information popup), order type, one
      <tr> per order line, Total Amount, VAT, Total Price. Escape every value
      with htmlspecialchars().
   4. TOTALS: calculate on the SERVER from the prices in the database. The
      design's sample numbers did not add up, so the sample uses Total Amount
      1,082.40 + VAT 147.60 = 1,230.00 (same as the Order Details page).
      Confirm the real VAT rule with the owner/accountant. data-total on
      <article class="rcpt"> is a SAMPLE value used only by the preview math;
      replace it with the server's total (never trust a browser value).
   5. CASH + CHANGE: "Confirm Amount" only checks, in the browser, that cash is
      at least the total and shows the change on the receipt. When the order
      is completed the SERVER must check again that cash >= total, calculate
      the change itself, and save cash, change and payment time with the order.
      Decide: cash only, or also card / e-wallet? partial payments? Work in
      whole centavos to avoid rounding errors.
   6. COMPLETE ORDER: it only navigates to cashier_vieworders.php, so NOTHING
      is saved yet. Replace it with a real POST + CSRF token that marks the
      order Completed/Paid, frees the table, and saves the payment. Block
      double-clicks and page refreshes so a customer can never be charged
      twice.
   7. PRINT: uses the browser print dialog and prints ONLY the receipt (print
      styles). Replace with the receipt/thermal printer flow if you use one.
      Decide whether a receipt may be reprinted later.
   8. BACK: goes to cashier_vieworder.php (add ?order=ID).
*/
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
      <!-- BACKEND TODO (8): add ?order=ID -->
      <a class="pay-back" href="cashier_orderdetails.php">
        <svg aria-hidden="true" focusable="false"><use href="#icon-chevron-left"></use></svg>
        Back
      </a>
    </header>

    <main class="pay-main">
      <h1 class="pay-vh">Payment</h1>

      <!-- Left: amount received -->
      <!-- BACKEND TODO (5): this form is a BROWSER PREVIEW only (the script at the
           bottom stops it from submitting). The real payment is saved by the
           Complete Order handler. -->
      <form class="pay-form" id="pay-form" method="post" action="" novalidate>
        <label class="pay-label" for="pay-cash">Input Customer Payment <span class="pay-vh">(in pesos)</span></label>
        <div class="pay-input">
          <span class="pay-input__sign" aria-hidden="true">&#8369;</span>
          <input class="pay-input__field" type="text" id="pay-cash" name="cash_received"
                 inputmode="decimal" autocomplete="off" placeholder="0.00"
                 aria-describedby="pay-error">
        </div>
        <p class="pay-error" id="pay-error" role="alert" hidden></p>
        <button type="submit" class="pay-btn pay-confirm">Confirm Amount</button>
        <p class="pay-vh" id="pay-status" role="status"></p>
      </form>

      <!-- Right: receipt preview -->
      <div class="pay-receipt-wrap">
        <!-- BACKEND TODO (3, 4): every value in this receipt is SAMPLE data.
             data-total is a SAMPLE total used only by the preview math. -->
        <article class="rcpt" id="rcpt" aria-label="Receipt preview" data-total="1230.00">
          <header class="rcpt__head">
            <span class="rcpt__logo">
              <img src="../assets/00_Branding_extra/Cynthia_Curry_Logo.png" alt="Cynthia Curry Japanese Cuisine">
            </span>
            <h2 class="rcpt__shop">Pacific Blue<br>Cynthia Curry</h2>
          </header>

          <!-- BACKEND TODO (3): the server sets the real payment date/time -->
          <p class="rcpt__when" id="rcpt-when">12/25/2027&nbsp;&nbsp;8:00 PM</p>

          <dl class="rcpt__info">
            <div><dt>Table:</dt><dd>UP - T1</dd></div>
            <div><dt>Staff Name:</dt><dd>Poks Perez</dd></div>
            <div><dt>Customer Name:</dt><dd>Jomari</dd></div>
            <div><dt>Order Type:</dt><dd>Dine-in</dd></div>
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
              <tr>
                <td>Longganisa Curry</td>
                <td class="c-qty">1</td>
                <td class="c-price">&#8369;220.00</td>
              </tr>
              <tr>
                <td>Liempo Curry</td>
                <td class="c-qty">1</td>
                <td class="c-price">&#8369;280.00</td>
              </tr>
              <tr>
                <td>Salmon Nabe</td>
                <td class="c-qty">1</td>
                <td class="c-price">&#8369;380.00</td>
              </tr>
              <tr>
                <td>Miduzaki</td>
                <td class="c-qty">1</td>
                <td class="c-price">&#8369;350.00</td>
              </tr>
            </tbody>
          </table>

          <dl class="rcpt__sum">
            <div><dt>Total Amount:</dt><dd>&#8369;1,082.40</dd></div>
            <div class="is-rule"><dt>Tax (12% VAT):</dt><dd>&#8369;147.60</dd></div>
            <div class="is-rule is-total"><dt>Total Price:</dt><dd>&#8369;1,230.00</dd></div>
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
        <!-- BACKEND TODO (7): browser print for now -->
        <button type="button" class="pay-btn pay-big pay-big--ghost" id="pay-print" disabled>Print</button>
        <!-- BACKEND TODO (6): only navigates for now; nothing is saved -->
        <button type="button" class="pay-btn pay-big pay-big--solid" id="pay-complete" disabled>Complete Order</button>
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

      // Work in whole centavos to avoid rounding errors
      var totalCents = Math.round(parseFloat(rcpt.getAttribute('data-total')) * 100);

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
        completeBtn.disabled = !on;
      }
      function resetReceipt() {
        cashEl.textContent = peso(0);
        changeEl.textContent = peso(0);
        setConfirmed(false);
      }

      // Receipt date/time (device clock for the preview)
      var now = new Date();
      document.getElementById('rcpt-when').textContent =
        now.toLocaleDateString('en-US') + '\u00A0\u00A0' + now.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' });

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
        setConfirmed(true);
        status.textContent = 'Amount confirmed. Cash ' + peso(cashCents) + ', change ' + peso(cashCents - totalCents) + '.';
      });

      // BACKEND TODO (7): replace with the receipt printer flow if you use one
      printBtn.addEventListener('click', function () { window.print(); });

      // BACKEND TODO (6): nothing is saved. Replace with the real "complete order" request.
      completeBtn.addEventListener('click', function () { window.location.href = 'cashier_vieworders.php'; });
    })();
  </script>
</body>

</html>