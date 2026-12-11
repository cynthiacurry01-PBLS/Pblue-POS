<?php
declare(strict_types=1);

require_once __DIR__ . '/../bootstrap-4.0.0/_includes/db.php';
require_once __DIR__ . '/../bootstrap-4.0.0/_includes/auth.php';

// 1. SESSION GUARD
require_cashier_login();

// Never serve this page from the browser cache, so the Back button always shows live table status.
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

$cashier     = $_SESSION['cashier'];
$cashierName = trim((string)$cashier['name']) !== '' ? (string)$cashier['name'] : (string)$cashier['username'];
$initialCash = number_format((float)$cashier['initial_cash'], 2);
$flash       = flash_get();

// 2. DATA: every table, free or occupied, in floor-plan order
$tables    = [];
$loadError = '';
try {
    $tables = $pdo->query(
        'SELECT table_number, code, seats, seats_label, area, zone, icon, status
           FROM `tablenums`
          ORDER BY sort_order, table_number'
    )->fetchAll();
} catch (PDOException $ex) {
    error_log('Table list failed: ' . $ex->getMessage());
    $loadError = 'Could not load the tables. Please refresh.';
}

// Group: area -> zone -> tables (order follows sort_order)
$areas = [];
foreach ($tables as $t) {
    $areas[(string)$t['area']][(string)$t['zone']][] = $t;
}

// 3. RENDER helpers
function render_table_card(array $t): void
{
    $free  = ($t['status'] === 'available');
    $icon  = ($t['icon'] === 'ktv') ? 'icon-ktv' : 'icon-table';
    $seats = ($t['seats_label'] !== null && $t['seats_label'] !== '')
           ? (string)$t['seats_label']
           : 'Table for ' . (int)$t['seats'];

    $inner = '<svg class="cc-table__icon" aria-hidden="true" focusable="false"><use href="#' . $icon . '"></use></svg>'
           . '<span class="cc-table__text">'
           . '<span class="cc-table__name">' . e((string)$t['code']) . '</span>'
           . '<span class="cc-table__seats">' . e($seats) . '</span>'
           . '</span>'
           . '<span class="cc-table__status">' . ($free ? 'Free' : 'Occupied') . '</span>';

    if ($free) {
        // 4. Only FREE cards are links. tblnum = the real table number.
        echo '<li><a class="cc-table cc-table--free" href="step1.php?tblnum=' . (int)$t['table_number'] . '">'
           . $inner . '</a></li>' . "\n";
    } else {
        echo '<li><div class="cc-table cc-table--busy">' . $inner . '</div></li>' . "\n";
    }
}

function render_grid(array $rows): void
{
    echo '<ul class="cc-grid" role="list">' . "\n";
    foreach ($rows as $t) {
        render_table_card($t);
    }
    echo '</ul>' . "\n";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Select a Table | Cynthia Curry</title>

  <link rel="shortcut icon" type="image/x-icon" href="../assets/imgs/theme/favicon.ico">
  <link rel="stylesheet" href="../assets/css/main.css">
  <link rel="stylesheet" href="../assets/css/cashier-tables.css">
  <link rel="stylesheet" href="../assets/css/cashier-info.css">
</head>

<body class="cc-body">

  <!-- Icons used by the cards (drawn once, reused with <use>) -->
  <svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
    <symbol id="icon-table" viewBox="0 0 64 56">
      <rect x="2" y="3" width="60" height="6" rx="3"></rect>
      <path d="M12 15H52L58 50Q58.4 52 56.4 52H46.6Q45.2 52 45 50.6L43.6 25H20.4L19 50.6Q18.8 52 17.4 52H7.6Q5.6 52 6 50Z"></path>
    </symbol>
    <symbol id="icon-ktv" viewBox="0 0 72 64">
      <path fill-rule="evenodd" d="M14 4H64A4 4 0 0 1 68 8V38A4 4 0 0 1 64 42H14A4 4 0 0 1 10 38V8A4 4 0 0 1 14 4ZM16 12V18H28V12ZM16 22V28H28V22ZM16 32V36H28V32ZM48 13A6 6 0 1 0 48 25A6 6 0 0 0 48 13ZM38 36Q38 29 48 29Q58 29 58 36Z"></path>
      <rect x="22" y="46" width="42" height="4" rx="2"></rect>
      <circle cx="13" cy="50" r="6"></circle>
      <path d="M9 55L3 61" stroke="currentColor" stroke-width="5" stroke-linecap="round" fill="none"></path>
    </symbol>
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
  </svg>

  <div class="cc-tables">

    <!-- Fixed top bar: cashier (left), logo (center), date/time (right) -->
    <header class="cc-bar">
      <!-- Tap the cashier to open the side menu (script at the bottom) -->
      <button type="button" class="cc-bar__user" id="cc-menu-btn"
              aria-haspopup="dialog" aria-expanded="false" aria-controls="cc-drawer">
        <span class="cc-bar__avatar" aria-hidden="true">
          <svg focusable="false"><use href="#icon-person"></use></svg>
        </span>
        <span class="cc-bar__who">
          <span class="cc-bar__role">Current Cashier</span>
          <span class="cc-bar__name"><?= e($cashierName) ?></span>
        </span>
        <span class="cc-visually-hidden">(open menu)</span>
      </button>

      <img class="cc-bar__logo" src="../assets/00_Branding_extra/Cynthia_Curry_Logo.png" alt="Cynthia Curry Japanese Cuisine">

      <!-- Server time (the script at the bottom keeps it ticking) -->
      <div class="cc-bar__clock">
        <p>Date: <span id="cc-date"><?= e(date('n/j/Y')) ?></span></p>
        <p id="cc-time"><?= e(date('g:i:s A')) ?></p>
      </div>
    </header>

    <main class="cc-main">
      <h1 class="cc-visually-hidden">Choose a table</h1>

      <?php if ($flash !== '' || $loadError !== ''): ?>
        <p class="cc-flash" role="alert"
           style="margin:0 0 16px;padding:12px 16px;border-radius:8px;background:#fdecea;color:#8a1c14;font-weight:600;">
          <?= e($flash !== '' ? $flash : $loadError) ?>
        </p>
      <?php endif; ?>

      <?php if (!$areas && $loadError === ''): ?>
        <p>No tables have been set up yet.</p>
      <?php endif; ?>

      <?php $ai = 0; foreach ($areas as $areaName => $zones): $ai++; $aid = 'area-' . $ai; ?>
      <section class="cc-area" aria-labelledby="<?= $aid ?>">
        <h2 class="cc-area__title" id="<?= $aid ?>"><?= e((string)$areaName) ?></h2>

        <?php $zi = 0; foreach ($zones as $zoneName => $rows): ?>
          <?php if ((string)$zoneName !== ''): $zi++; $zid = 'zone-' . $ai . '-' . $zi; ?>
            <div class="cc-zone">
              <h3 class="cc-zone__title" id="<?= $zid ?>"><?= e((string)$zoneName) ?></h3>
              <?php render_grid($rows); ?>
            </div>
          <?php else: ?>
            <?php render_grid($rows); ?>
          <?php endif; ?>
        <?php endforeach; ?>
      </section>
      <?php endforeach; ?>
    </main>

    <!-- ================= SIDE MENU (slides in from the left) =================
         Tap outside it, press Esc, or use the X to close. -->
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
            <span class="cc-drawer__name"><?= e($cashierName) ?></span>
          </div>
        </div>

        <p class="cc-drawer__cash">Initial Cash: &#8369;<?= e($initialCash) ?></p>

        <nav class="cc-drawer__nav" aria-label="Cashier pages">
          <a href="cashier_tablepage.php" aria-current="page">
            <svg class="cc-icon" aria-hidden="true" focusable="false"><use href="#icon-menu"></use></svg>
            Tables
          </a>
          <!-- cashier_vieworders.php is a PLACEHOLDER page name: create it or change this link -->
          <a href="cashier_vieworders.php">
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
          <!-- Real logout: POST + CSRF token (display:contents keeps the button layout unchanged) -->
          <form method="post" action="logout.php" style="display:contents">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <button type="submit" class="cc-btn-danger">Yes, log out</button>
          </form>
        </div>
      </div>
    </dialog>

    <!-- ================= CUSTOMER INFORMATION (opens when a FREE table card is tapped) ================= -->
<dialog class="cc-info" id="cc-info" aria-labelledby="cc-info-title">
  <form class="cc-info__form" id="cc-info-form" method="post" action="cashier_start_order.php" autocomplete="off">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

    <div class="cc-info__head">
      <h2 class="cc-info__title" id="cc-info-title">INFORMATION</h2>
      <button type="button" class="cc-info__close" id="cc-info-close" aria-label="Close">
        <svg aria-hidden="true" focusable="false"><use href="#icon-close"></use></svg>
      </button>
    </div>

    <p class="cc-info__table">Table: <span id="cc-info-table"></span></p>
    <input type="hidden" name="tblnum" id="cc-info-tblnum">

    <div class="cc-info__field">
      <label for="cc-info-name">Customer Name:</label>
      <input class="cc-info__input" id="cc-info-name" name="cust_name" type="text" maxlength="60" required autofocus>
    </div>

    <div class="cc-info__field">
      <label for="cc-info-pax">No. Of Customer:</label>
      <input class="cc-info__input" id="cc-info-pax" name="pax" type="number" inputmode="numeric" min="1" max="50" required>
    </div>

    <div class="cc-info__row">
      <div class="cc-info__field">
        <label for="cc-info-age">Age:</label>
        <select class="cc-info__select" id="cc-info-age" name="age" required>
          <option value="" selected disabled></option>
          <?php foreach (CUSTOMER_AGE_GROUPS as $g): ?>
            <option><?= e($g) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="cc-info__field">
        <label for="cc-info-sex">Sex:</label>
        <select class="cc-info__select" id="cc-info-sex" name="sex" required>
          <option value="" selected disabled></option>
          <?php foreach (CUSTOMER_SEX as $s): ?>
            <option><?= e($s) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <button type="submit" class="cc-info__confirm" id="cc-info-confirm">Confirm</button>
  </form>
</dialog>

  </div>

  <script>
    // Live clock, based on SERVER time (so a wrong tablet clock doesn't matter).
    (function () {
      var d = document.getElementById('cc-date');
      var t = document.getElementById('cc-time');
      var offset = <?= (int)round(microtime(true) * 1000) ?> - Date.now();
      var tz = <?= json_encode(date_default_timezone_get()) ?>;
      function tick() {
        var now = new Date(Date.now() + offset);
        d.textContent = now.toLocaleDateString('en-US', { timeZone: tz });
        t.textContent = now.toLocaleTimeString('en-US', { timeZone: tz });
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
  </script>

  <script>
  // Customer information popup. Free cards open it instead of navigating.
    (function () {
      var dlg = document.getElementById('cc-info');
      var form = document.getElementById('cc-info-form');
      var confirmBtn = document.getElementById('cc-info-confirm');

      document.addEventListener('click', function (e) {
        var card = e.target.closest('a.cc-table--free');
        if (!card) return;
        e.preventDefault();

        var tblnum = new URL(card.href, window.location.href).searchParams.get('tblnum') || '';
        var nameEl = card.querySelector('.cc-table__name');
        var label = nameEl ? nameEl.textContent.trim() : tblnum;

        form.reset();
        confirmBtn.disabled = false;
        document.getElementById('cc-info-tblnum').value = tblnum;
        document.getElementById('cc-info-table').textContent = label;
        dlg.showModal();
      });

      document.getElementById('cc-info-close').addEventListener('click', function () { dlg.close(); });
      // A click on the dim area lands on the dialog itself
      dlg.addEventListener('click', function (e) { if (e.target === dlg) dlg.close(); });
      dlg.addEventListener('close', function () { form.reset(); });
      // Stop double taps from creating two orders
      form.addEventListener('submit', function () { confirmBtn.disabled = true; });
    })();
  </script>

  <script>
    // Live status: re-load the table grid every 10 s so tables taken by other
    // cashiers show up. Paused while a popup is open or the tab is hidden.
    (function () {
      var main = document.querySelector('.cc-main');

      function refresh() {
        if (document.hidden || document.querySelector('dialog[open]')) return;
        fetch(window.location.pathname + window.location.search, { credentials: 'same-origin', cache: 'no-store' })
          .then(function (r) {
            if (r.redirected && r.url.indexOf('cashier_login.php') !== -1) { window.location.href = r.url; return null; }
            return r.ok ? r.text() : null;
          })
          .then(function (html) {
            if (!html) return;
            var fresh = new DOMParser().parseFromString(html, 'text/html').querySelector('.cc-main');
            if (fresh && !document.querySelector('dialog[open]')) main.innerHTML = fresh.innerHTML;
          })
          .catch(function () { /* offline: try again next tick */ });
      }
      setInterval(refresh, 10000);
      // Coming back with the browser's Back button restores an old copy of the page: reload it.
      window.addEventListener('pageshow', function (e) {
        if (e.persisted) { window.location.reload(); }
      });
    })();
  </script>
</body>

</html>