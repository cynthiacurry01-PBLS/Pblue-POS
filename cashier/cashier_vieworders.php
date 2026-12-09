<?php
/* TODO (BACKEND TEAM) - cashier/cashier_vieworders.php  (Order History)
   ---------------------------------------------------------------------
   This page is FRONTEND-ONLY for now: every row below is sample markup.
   "cashier_vieworders.php" is the name the side menu already links to.
   Rename it if you want, and update the link in cashier_tablepage.php too.

   1. SESSION GUARD: at the very top, session_start() and require a valid
      CASHIER session. If missing or wrong role, redirect to cashier_login.php
      and exit.
   2. DATA: query the orders and print one row per order, newest first. Each
      row needs: order id (for the link), table display code (e.g. "UP - T1"),
      and status. Decide with the owner:
        - only this cashier's orders, or every cashier's?
        - only today / this shift, or everything? (Limit the query or add
          pagination, because the list grows all day.)
   3. RENDER: replace the sample <li> rows with a loop. Copy the markup from
      the sample row. Escape every value with htmlspecialchars().
      Status class: pending -> oh-status--pending, completed ->
      oh-status--completed. Add a class for any other status the system has
      (cancelled, paid, ...). Print a visible empty message when there are
      no orders (reuse <p class="oh-empty">).
   4. HOW ORDERS GET HERE (flow):
        cashier_menu.php (picking items) -> Check Out button ->
        this page, with the new order already in the list.
      So the Check Out button on cashier_menu.php must (server side, not
      trusting browser prices): save the order lines, set the order status
      to "pending", then redirect to
        cashier_vieworders.php?new=ORDER_ID
      The script at the bottom of this page already highlights and scrolls
      to the row whose data-order-id matches ?new=. Output that attribute
      from the database id.
   5. STATUS RULES: who changes Pending -> Completed (kitchen, cashier after
      payment)? And when does the table become FREE again on the table page?
      Decide with the owner and make both pages follow the same rule.
   6. ROW LINK: each row links to cashier_orderdetails.php?order=ID, a
      PLACEHOLDER page name for the order details. Create it or change the link.
   7. SEARCH: it only filters the rows already on the page. If the list is
      paginated or limited, move the search to the server.
   8. LIVE STATUS: statuses change while the page is open. Decide whether
      the page auto-refreshes (polling) or only updates on reload.
   9. CASHIER NAME, INITIAL CASH, LOGOUT, DATE/TIME: the top bar and side
      menu are copied from cashier_tablepage.php, so the same TODOs apply
      (session name, initial cash, real logout handler, server time). Once
      connected, move the top bar + side menu + logout dialog into one shared
      include (e.g. cashier_header.php) so both pages stay identical.
*/
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Order History | Cynthia Curry</title>

  <link rel="shortcut icon" type="image/x-icon" href="../assets/imgs/theme/favicon.ico">
  <link rel="stylesheet" href="../assets/css/main.css">
  <link rel="stylesheet" href="../assets/css/cashier-tables.css">
  <link rel="stylesheet" href="../assets/css/cashier-orders.css">
</head>

<body class="cc-body">

  <!-- Icons (drawn once, reused with <use>) -->
  <svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
    <symbol id="icon-menu" viewBox="0 0 24 24">
      <rect x="2" y="5" width="20" height="2.2" rx="1.1"></rect>
      <rect x="2" y="10.9" width="20" height="2.2" rx="1.1"></rect>
      <rect x="2" y="16.8" width="20" height="2.2" rx="1.1"></rect>
    </symbol>
    <symbol id="icon-cart" viewBox="0 0 24 24">
      <path d="M1.5 2.5H5L5.8 5H22L19.7 13.1Q19.3 14.6 17.8 14.6H8.6Q7.2 14.6 6.8 13.2L4.3 4.2H1.5Z"></path>
      <circle cx="9" cy="19.6" r="1.9"></circle>
      <circle cx="17.5" cy="19.6" r="1.9"></circle>
    </symbol>
    <symbol id="icon-close" viewBox="0 0 24 24">
      <rect x="2" y="10.9" width="20" height="2.2" rx="1.1" transform="rotate(45 12 12)"></rect>
      <rect x="2" y="10.9" width="20" height="2.2" rx="1.1" transform="rotate(-45 12 12)"></rect>
    </symbol>
    <symbol id="icon-person" viewBox="0 0 24 24">
      <circle cx="12" cy="8" r="4.5"></circle>
      <path d="M3.5 21Q3.5 14 12 14Q20.5 14 20.5 21Z"></path>
    </symbol>
    <!-- Line icons: drawn with stroke (set on the <svg> that uses them) -->
    <symbol id="icon-chevron" viewBox="0 0 24 24">
      <path d="M9 4l8 8-8 8"></path>
    </symbol>
    <symbol id="icon-search" viewBox="0 0 24 24">
      <circle cx="11" cy="11" r="7"></circle>
      <path d="M20 20l-4-4"></path>
    </symbol>
  </svg>

  <div class="cc-tables">

    <!-- Fixed top bar (same as cashier_tablepage.php): cashier, logo, date/time -->
    <header class="cc-bar">
      <!-- Tap the cashier to open the side menu (script at the bottom) -->
      <button type="button" class="cc-bar__user" id="cc-menu-btn"
              aria-haspopup="dialog" aria-expanded="false" aria-controls="cc-drawer">
        <span class="cc-bar__avatar" aria-hidden="true">
          <svg focusable="false"><use href="#icon-person"></use></svg>
        </span>
        <span class="cc-bar__who">
          <span class="cc-bar__role">Current Cashier</span>
          <!-- BACKEND TODO: print the logged-in cashier's name from the session (escaped) -->
          <span class="cc-bar__name">Poks Perez</span>
        </span>
        <span class="cc-visually-hidden">(open menu)</span>
      </button>

      <img class="cc-bar__logo" src="../assets/00_Branding_extra/Cynthia_Curry_Logo.png" alt="Cynthia Curry Japanese Cuisine">

      <!-- BACKEND TODO (optional): this uses the device clock via the script at the bottom -->
      <div class="cc-bar__clock">
        <p>Date: <span id="cc-date">11/12/2029</span></p>
        <p id="cc-time">1:45:00 PM</p>
      </div>
    </header>

    <main class="cc-main oh-main">

      <div class="oh-head">
        <h1 class="oh-title">Order History</h1>

        <form class="oh-search" id="oh-search" role="search" action="#" autocomplete="off">
          <label class="cc-visually-hidden" for="oh-search-input">Search orders by table or status</label>
          <input class="oh-search__input" id="oh-search-input" type="search">
          <button class="oh-search__btn" type="submit" aria-label="Search">
            <svg aria-hidden="true" focusable="false"><use href="#icon-search"></use></svg>
          </button>
        </form>
      </div>

      <section class="oh-card" aria-label="Orders">
        <div class="oh-cols" aria-hidden="true">
          <span>Table ID</span>
          <span>Status</span>
          <span></span>
        </div>

        <!-- BACKEND TODO (2, 3, 4): everything inside this <ul> is SAMPLE DATA.
             Generate one <li> per order, newest first.

             ROW TEMPLATE (copy this in your loop):
               <li><a class="oh-row" href="cashier_orderdetails.php?order=ORDER_ID" data-order-id="ORDER_ID">
                 <span class="oh-row__table">TABLE CODE</span>
                 <span class="oh-status oh-status--pending">Pending</span>
                 <svg class="oh-row__go" aria-hidden="true" focusable="false"><use href="#icon-chevron"></use></svg>
               </a></li>
             Completed rows use: oh-status oh-status--completed + the text Completed.

             Test the "just checked out" highlight by opening this page with
             ?new=1008 (one of the sample ids below). -->
        <ul class="oh-list" id="oh-list" role="list">
          <li>
            <a class="oh-row" href="cashier_orderdetails.php?order=1008" data-order-id="1008">
              <span class="oh-row__table">UP - T1</span>
              <span class="oh-status oh-status--pending">Pending</span>
              <svg class="oh-row__go" aria-hidden="true" focusable="false"><use href="#icon-chevron"></use></svg>
            </a>
          </li>
          <li>
            <a class="oh-row" href="cashier_orderdetails.php?order=1007" data-order-id="1007">
              <span class="oh-row__table">DN - T5</span>
              <span class="oh-status oh-status--completed">Completed</span>
              <svg class="oh-row__go" aria-hidden="true" focusable="false"><use href="#icon-chevron"></use></svg>
            </a>
          </li>
          <li>
            <a class="oh-row" href="cashier_orderdetails.php?order=1006" data-order-id="1006">
              <span class="oh-row__table">IN - T1</span>
              <span class="oh-status oh-status--pending">Pending</span>
              <svg class="oh-row__go" aria-hidden="true" focusable="false"><use href="#icon-chevron"></use></svg>
            </a>
          </li>
          <li>
            <a class="oh-row" href="cashier_orderdetails.php?order=1005" data-order-id="1005">
              <span class="oh-row__table">VIP - T3</span>
              <span class="oh-status oh-status--completed">Completed</span>
              <svg class="oh-row__go" aria-hidden="true" focusable="false"><use href="#icon-chevron"></use></svg>
            </a>
          </li>
          <li>
            <a class="oh-row" href="cashier_orderdetails.php?order=1004" data-order-id="1004">
              <span class="oh-row__table">UP - T2</span>
              <span class="oh-status oh-status--pending">Pending</span>
              <svg class="oh-row__go" aria-hidden="true" focusable="false"><use href="#icon-chevron"></use></svg>
            </a>
          </li>
          <li>
            <a class="oh-row" href="cashier_orderdetails.php?order=1003" data-order-id="1003">
              <span class="oh-row__table">DN - T5</span>
              <span class="oh-status oh-status--completed">Completed</span>
              <svg class="oh-row__go" aria-hidden="true" focusable="false"><use href="#icon-chevron"></use></svg>
            </a>
          </li>
          <li>
            <a class="oh-row" href="cashier_orderdetails.php?order=1002" data-order-id="1002">
              <span class="oh-row__table">R5 - T2</span>
              <span class="oh-status oh-status--completed">Completed</span>
              <svg class="oh-row__go" aria-hidden="true" focusable="false"><use href="#icon-chevron"></use></svg>
            </a>
          </li>
          <li>
            <a class="oh-row" href="cashier_orderdetails.php?order=1001" data-order-id="1001">
              <span class="oh-row__table">IN - T10</span>
              <span class="oh-status oh-status--completed">Completed</span>
              <svg class="oh-row__go" aria-hidden="true" focusable="false"><use href="#icon-chevron"></use></svg>
            </a>
          </li>
        </ul>

        <p class="oh-empty" id="oh-empty" hidden>No orders match your search.</p>
      </section>
    </main>

    <!-- ================= SIDE MENU (same as cashier_tablepage.php) ================= -->
    <dialog class="cc-drawer" id="cc-drawer" aria-label="Cashier menu">
      <div class="cc-drawer__inner">
        <button type="button" class="cc-drawer__close" id="cc-drawer-close" aria-label="Close menu">
          <svg class="cc-icon" aria-hidden="true" focusable="false"><use href="#icon-close"></use></svg>
        </button>

        <div class="cc-drawer__user">
          <span class="cc-bar__avatar cc-bar__avatar--lg" aria-hidden="true">
            <svg focusable="false"><use href="#icon-person"></use></svg>
          </span>
          <div class="cc-bar__who">
            <span class="cc-bar__role">Current Cashier</span>
            <!-- BACKEND TODO: same cashier name from the session -->
            <span class="cc-drawer__name">Poks Perez</span>
          </div>
        </div>

        <!-- BACKEND TODO: real initial cash from the session (escaped, number_format) -->
        <p class="cc-drawer__cash">Initial Cash: &#8369;123,456.00</p>

        <nav class="cc-drawer__nav" aria-label="Cashier pages">
          <a href="cashier_tablepage.php">
            <svg class="cc-icon" aria-hidden="true" focusable="false"><use href="#icon-menu"></use></svg>
            Tables
          </a>
          <!-- This is the current page -->
          <a href="cashier_vieworders.php" aria-current="page">
            <svg class="cc-icon" aria-hidden="true" focusable="false"><use href="#icon-cart"></use></svg>
            View Orders
          </a>
        </nav>

        <button type="button" class="cc-btn-danger cc-drawer__logout" id="cc-logout-btn"
                aria-haspopup="dialog">Logout</button>
      </div>
    </dialog>

    <!-- ================= LOGOUT CONFIRMATION ================= -->
    <dialog class="cc-confirm" id="cc-confirm" role="alertdialog"
            aria-labelledby="cc-confirm-title" aria-describedby="cc-confirm-text">
      <div class="cc-confirm__inner">
        <h2 class="cc-confirm__title" id="cc-confirm-title">Log out?</h2>
        <p class="cc-confirm__text" id="cc-confirm-text">You will be returned to the login screen.</p>
        <div class="cc-confirm__actions">
          <button type="button" class="cc-btn-ghost" id="cc-confirm-cancel" autofocus>Cancel</button>
          <!-- BACKEND TODO: change this href to the real logout handler that
               destroys the session, then redirects to cashier_login.php.
               For now it only navigates (nobody is really logged out). -->
          <a class="cc-btn-danger" href="cashier_login.php">Yes, log out</a>
        </div>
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

    // Side menu + logout confirmation (native <dialog>: focus trap and Esc built in)
    (function () {
      var drawer = document.getElementById('cc-drawer');
      var openBtn = document.getElementById('cc-menu-btn');
      var confirmBox = document.getElementById('cc-confirm');

      openBtn.addEventListener('click', function () {
        drawer.showModal();
        openBtn.setAttribute('aria-expanded', 'true');
      });
      drawer.addEventListener('close', function () {
        openBtn.setAttribute('aria-expanded', 'false');
      });
      document.getElementById('cc-drawer-close').addEventListener('click', function () {
        drawer.close();
      });
      // A click on the dim/blurred area lands on the dialog itself
      drawer.addEventListener('click', function (e) { if (e.target === drawer) drawer.close(); });

      document.getElementById('cc-logout-btn').addEventListener('click', function () {
        confirmBox.showModal();
      });
      document.getElementById('cc-confirm-cancel').addEventListener('click', function () {
        confirmBox.close();
      });
      confirmBox.addEventListener('click', function (e) { if (e.target === confirmBox) confirmBox.close(); });
    })();

    // Search (filters the rows already on the page). BACKEND TODO (7).
    (function () {
      var form = document.getElementById('oh-search');
      var input = document.getElementById('oh-search-input');
      var rows = Array.prototype.slice.call(document.querySelectorAll('#oh-list > li'));
      var emptyMsg = document.getElementById('oh-empty');

      function apply() {
        var q = input.value.trim().toLowerCase();
        var shown = 0;
        rows.forEach(function (li) {
          var match = li.textContent.toLowerCase().replace(/\s+/g, ' ').indexOf(q) !== -1;
          li.hidden = !match;
          if (match) shown++;
        });
        emptyMsg.hidden = shown !== 0;
      }
      input.addEventListener('input', apply);
      form.addEventListener('submit', function (e) { e.preventDefault(); apply(); });
    })();

    // Highlight the order that was just added by Check Out (?new=ORDER_ID).
    // BACKEND TODO (4): redirect here with ?new=ID after saving the order.
    (function () {
      var id = new URLSearchParams(window.location.search).get('new');
      if (!id) return;
      var row = document.querySelector('.oh-row[data-order-id="' + CSS.escape(id) + '"]');
      if (!row) return;
      row.classList.add('oh-row--new');
      row.scrollIntoView({ block: 'nearest' });
      // Drop ?new= so a refresh does not flash the row again
      history.replaceState(null, '', window.location.pathname);
    })();
  </script>
</body>

</html>