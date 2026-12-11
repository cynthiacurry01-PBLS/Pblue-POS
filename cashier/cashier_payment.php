<?php
/* TODO (BACKEND TEAM) - cashier/cashier_payment.php  (Payment + receipt preview)
   ---------------------------------------------------------------------
   Opened from the "Process Payment" button on cashier_vieworder.php.
   This page is FRONTEND-ONLY for now: the receipt content is SAMPLE data and
   the Discounts / Confirm Amount / Print / Complete Order behavior is a
   browser preview.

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
      <tr> per order line, Total Amount, Discount, VAT, Total Price. Escape
      every value with htmlspecialchars(). The same order lines are printed
      twice: once in the "Discounted Items" card (left, with the tick circle)
      and once in the receipt (right). The receipt list scrolls inside the
      card when an order has many lines, so print ALL lines, never cut them.
   4. TOTALS: calculate on the SERVER from the prices in the database. The
      preview uses this rule (confirm it with the owner/accountant):
          Total Amount = sum of the order lines
          Discount     = discount % x the lines the cashier ticked
          VAT (12%)    = added ON TOP of (Total Amount - Discount)
          Total Price  = (Total Amount - Discount) + VAT
      Sample: 1,230.00 - 0.00 + 147.60 = 1,377.60.
      The preview reads each line's price from data-price="" on the rows of
      the Discounted Items table (the price of the whole line, not per piece;
      decide which one the database stores). Never trust a price or total sent
      by the browser. Work in whole centavos to avoid rounding errors.
   5. CASH + CHANGE: "Confirm Amount" only checks, in the browser, that cash is
      at least the Total Price and shows the change on the receipt. When the
      order is completed the SERVER must check again that cash >= total,
      calculate the change itself, and save cash, change and payment time with
      the order. Decide: cash only, or also card / e-wallet? partial payments?
   6. COMPLETE ORDER: it only navigates to cashier_vieworders.php, so NOTHING
      is saved yet. Replace it with a real POST + CSRF token that marks the
      order Completed/Paid, frees the table, and saves the payment. Block
      double-clicks and page refreshes so a customer can never be charged
      twice.
   7. PRINT: uses the browser print dialog and prints ONLY the receipt (print
      styles). Replace with the receipt/thermal printer flow if you use one.
      Decide whether a receipt may be reprinted later.
   8. BACK: goes to cashier_vieworder.php (add ?order=ID).
   9. DISCOUNTS: the radios (PWD 20%, Senior 20%, Student 12%) and the tick
      circles are a BROWSER PREVIEW. One discount type at a time; it applies
      only to the ticked lines; nothing ticked = no discount. On Complete
      Order the SERVER must accept only an allowed discount type (never a
      percent from the browser), work out the eligible lines itself, and save
      the discount type and amount with the order. Ask the owner/accountant:
      is an ID number required for PWD / Senior / Student, and are PWD and
      Senior purchases also VAT-exempt (commonly the case in the Philippines)?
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

      <!-- Left, top: discount type (one at a time) -->
      <!-- BACKEND TODO (9): BROWSER PREVIEW only. The server decides the real discount. -->
      <section class="pay-disc" aria-labelledby="pay-disc-title">
        <h2 class="pay-disc__title" id="pay-disc-title">Discounts</h2>
        <div class="pay-disc__group" role="radiogroup" aria-labelledby="pay-disc-title">
          <label class="pay-check">
            <input class="pay-check__input" type="radio" name="discount_type" value="pwd" data-rate="20" data-label="PWD 20%">
            <span class="pay-check__text">PWD - 20%</span>
            <span class="pay-dot pay-dot--radio" aria-hidden="true"></span>
          </label>
          <label class="pay-check">
            <input class="pay-check__input" type="radio" name="discount_type" value="senior" data-rate="20" data-label="Senior 20%">
            <span class="pay-check__text">Senior - 20%</span>
            <span class="pay-dot pay-dot--radio" aria-hidden="true"></span>
          </label>
          <label class="pay-check">
            <input class="pay-check__input" type="radio" name="discount_type" value="student" data-rate="12" data-label="Student 12%">
            <span class="pay-check__text">Student - 12%</span>
            <span class="pay-dot pay-dot--radio" aria-hidden="true"></span>
          </label>
          <button type="button" class="pay-disc__clear" id="pay-disc-clear" hidden>Remove discount</button>
        </div>
      </section>

      <!-- Left, middle: which lines get the discount -->
      <section class="pay-items" aria-labelledby="pay-items-title">
        <div class="pay-items__head">
          <h2 class="pay-items__title" id="pay-items-title">Discounted Items</h2>
          <p class="pay-items__hint">Tick the items that get the discount</p>
        </div>
        <div class="pay-card">
          <div class="pay-card__scroll" tabindex="0" role="region" aria-label="Order items, scrollable">
            <!-- BACKEND TODO (3, 4): sample lines. data-price = price of the whole line. -->
            <table class="pay-table" id="pay-table">
              <thead>
                <tr>
                  <th scope="col">Items</th>
                  <th scope="col" class="c-qty">Qty</th>
                  <th scope="col" class="c-price">Price</th>
                  <th scope="col" class="c-tick">
                    <label class="pay-check pay-check--head">
                      <input class="pay-check__input" type="checkbox" id="pay-tick-all">
                      <span class="pay-check__text">Discount</span>
                      <span class="pay-dot pay-dot--check" aria-hidden="true"></span>
                      <span class="pay-vh">Select all items</span>
                    </label>
                  </th>
                </tr>
              </thead>
              <tbody>
                <tr data-price="220.00">
                  <td>Longganisa Curry</td>
                  <td class="c-qty">1</td>
                  <td class="c-price">&#8369;220.00</td>
                  <td class="c-tick">
                    <label class="pay-check pay-check--cell">
                      <input class="pay-check__input pay-tick" type="checkbox" name="discount_items[]" value="1">
                      <span class="pay-dot pay-dot--check" aria-hidden="true"></span>
                      <span class="pay-vh">Discount for Longganisa Curry</span>
                    </label>
                  </td>
                </tr>
                <tr data-price="280.00">
                  <td>Liempo Curry</td>
                  <td class="c-qty">1</td>
                  <td class="c-price">&#8369;280.00</td>
                  <td class="c-tick">
                    <label class="pay-check pay-check--cell">
                      <input class="pay-check__input pay-tick" type="checkbox" name="discount_items[]" value="2">
                      <span class="pay-dot pay-dot--check" aria-hidden="true"></span>
                      <span class="pay-vh">Discount for Liempo Curry</span>
                    </label>
                  </td>
                </tr>
                <tr data-price="380.00">
                  <td>Salmon Nabe</td>
                  <td class="c-qty">1</td>
                  <td class="c-price">&#8369;380.00</td>
                  <td class="c-tick">
                    <label class="pay-check pay-check--cell">
                      <input class="pay-check__input pay-tick" type="checkbox" name="discount_items[]" value="3">
                      <span class="pay-dot pay-dot--check" aria-hidden="true"></span>
                      <span class="pay-vh">Discount for Salmon Nabe</span>
                    </label>
                  </td>
                </tr>
                <tr data-price="350.00">
                  <td>Miduzaki</td>
                  <td class="c-qty">1</td>
                  <td class="c-price">&#8369;350.00</td>
                  <td class="c-tick">
                    <label class="pay-check pay-check--cell">
                      <input class="pay-check__input pay-tick" type="checkbox" name="discount_items[]" value="4">
                      <span class="pay-dot pay-dot--check" aria-hidden="true"></span>
                      <span class="pay-vh">Discount for Miduzaki</span>
                    </label>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- Left, lower: amount received -->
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
        <button type="submit" class="pay-btn pay-confirm">Confirm Amount</button>
        <p class="pay-error" id="pay-error" role="alert" hidden></p>
        <p class="pay-vh" id="pay-status" role="status"></p>
      </form>

      <!-- Right: receipt preview (fixed-size card; the whole receipt scrolls inside it) -->
      <div class="pay-receipt-wrap">
        <!-- BACKEND TODO (3, 4): every value in this receipt is SAMPLE data.
             The totals are recalculated by the preview script from the
             data-price values in the Discounted Items table. -->
        <article class="rcpt" id="rcpt" aria-label="Receipt preview, scrollable" role="region" tabindex="0">
          <div class="rcpt__top">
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
          </div>

          <div class="rcpt__scroll">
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
          </div>

          <div class="rcpt__foot">
            <dl class="rcpt__sum">
              <div><dt>Total Amount:</dt><dd id="rcpt-subtotal">&#8369;1,230.00</dd></div>
              <div><dt>Tax (12% VAT):</dt><dd id="rcpt-vat">&#8369;147.60</dd></div>
              <div class="is-total"><dt>Total Price:</dt><dd id="rcpt-total">&#8369;1,377.60</dd></div>
              <!-- Total Price is the amount due AFTER the discount. This line shows how much was taken off. -->
              <div class="is-discount"><dt id="rcpt-disc-label">Discount:</dt><dd id="rcpt-disc">&#8369;0.00</dd></div>
            </dl>

            <!-- Filled in by the Confirm Amount preview -->
            <dl class="rcpt__pay">
              <div><dt>Cash:</dt><dd id="rcpt-cash">&#8369;0.00</dd></div>
              <div><dt>Change:</dt><dd id="rcpt-change">&#8369;0.00</dd></div>
            </dl>

            <div class="rcpt__thanks"><p>THANK YOU!</p></div>
          </div>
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
      var cashEl = document.getElementById('rcpt-cash');
      var changeEl = document.getElementById('rcpt-change');
      var printBtn = document.getElementById('pay-print');
      var completeBtn = document.getElementById('pay-complete');

      var rows = document.querySelectorAll('#pay-table tbody tr');
      var ticks = document.querySelectorAll('.pay-tick');
      var tickAll = document.getElementById('pay-tick-all');
      var radios = document.querySelectorAll('input[name="discount_type"]');
      var clearBtn = document.getElementById('pay-disc-clear');
      var subtotalEl = document.getElementById('rcpt-subtotal');
      var discLabel = document.getElementById('rcpt-disc-label');
      var discEl = document.getElementById('rcpt-disc');
      var vatEl = document.getElementById('rcpt-vat');
      var totalEl = document.getElementById('rcpt-total');

      var VAT_RATE = 12;      // BACKEND TODO (4): confirm the VAT rule
      var totalCents = 0;     // Total Price, set by recalc()
      var lastRadio = null;

      // Work in whole centavos to avoid rounding errors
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

      function selectedType() {
        for (var i = 0; i < radios.length; i++) { if (radios[i].checked) return radios[i]; }
        return null;
      }

      // BACKEND TODO (4, 9): the server does this math. This is the preview.
      // Total Amount = all lines; Discount = % of the ticked lines;
      // VAT = 12% of (Total Amount - Discount); Total Price = that + VAT.
      function recalc() {
        var subtotal = 0, eligible = 0, ticked = 0;
        for (var i = 0; i < rows.length; i++) {
          var cents = Math.round(parseFloat(rows[i].getAttribute('data-price')) * 100);
          subtotal += cents;
          if (ticks[i].checked) { eligible += cents; ticked++; }
        }
        var type = selectedType();
        var rate = type ? parseFloat(type.getAttribute('data-rate')) : 0;
        var discount = Math.round(eligible * rate / 100);
        var base = subtotal - discount;
        var vat = Math.round(base * VAT_RATE / 100);
        totalCents = base + vat;

        subtotalEl.textContent = peso(subtotal);
        discLabel.textContent = type ? 'Discount (' + type.getAttribute('data-label') + '):' : 'Discount:';
        discEl.textContent = discount > 0 ? '\u2212' + peso(discount) : peso(0);
        vatEl.textContent = peso(vat);
        totalEl.textContent = peso(totalCents);

        clearBtn.hidden = !type;
        tickAll.checked = ticked === rows.length;
        tickAll.indeterminate = ticked > 0 && ticked < rows.length;

        // The amount due changed, so a confirmed payment is no longer valid.
        clearError();
        status.textContent = '';
        resetReceipt();
      }

      // Receipt date/time (device clock for the preview)
      var now = new Date();
      document.getElementById('rcpt-when').textContent =
        now.toLocaleDateString('en-US') + '\u00A0\u00A0' + now.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' });

      // Radios: one type at a time. Clicking the chosen one again turns it off.
      Array.prototype.forEach.call(radios, function (r) {
        r.addEventListener('click', function () {
          if (lastRadio === r) { r.checked = false; lastRadio = null; }
          else { lastRadio = r; }
          recalc();
        });
      });
      clearBtn.addEventListener('click', function () {
        Array.prototype.forEach.call(radios, function (r) { r.checked = false; });
        lastRadio = null;
        recalc();
      });
      Array.prototype.forEach.call(ticks, function (t) { t.addEventListener('change', recalc); });
      tickAll.addEventListener('change', function () {
        Array.prototype.forEach.call(ticks, function (t) { t.checked = tickAll.checked; });
        recalc();
      });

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

      recalc();
    })();
  </script>
</body>

</html>