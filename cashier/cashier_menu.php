<?php
/* TODO (BACKEND TEAM) - cashier/cashier_menu.php
   ---------------------------------------------------------------------
   The DESIGN is finished. The product list below still reads the real
   `product` / `category` tables (same query logic as the old page). The
   ORDER CARD on the right is frontend-only for now: items live in
   JavaScript memory and are lost on refresh.


   REMOVED from the old page. These all ran every time the page loaded:
     - UPDATE tablenums SET status = 'taken'
     - INSERT INTO orderlist / cook with a random order number
     - the Google Translate text-to-speech greeting
   Running them on page load means a refresh creates a duplicate order, and
   the old queries put $_GET['tblnum'] straight into SQL (SQL injection).
   Move them to the Confirm step of the Information popup (see 3).

   1. SESSION GUARD: at the very top, session_start() and require a valid
      CASHIER session. If missing or wrong role, redirect to
      cashier_login.php and exit.
   2. DB INCLUDE: __DIR__ . '/../connection/conn.php' assumes this file is
      in cashier/ and connection/ is in the project root. Fix if different.
   3. START OF ORDER: the Information popup on cashier_tablepage currently
      sends these GET fields straight here:
        tblnum, label, cust_name, pax, age, sex
      Replace that with a POST to a handler (e.g. cashier_start_order.php):
        a. validate everything (cust_name, pax >= 1, age and sex in the
           allowed lists) and the CSRF token;
        b. re-check on the server that the table is still FREE, then mark it
           taken and create the orderlist (+ cook) rows with PREPARED
           STATEMENTS, saving the customer info with the order;
        c. redirect here with the real order id/number.
      Here: if there is no valid open order for this cashier + table,
      redirect to cashier_tablepage.php and exit.
   4. TABLE LABEL: "label" is only passed for display ("UP - T1"). Look the
      display code up from the database by table id instead of trusting the URL.
   5. ORDER CARD: save items to the database (qty and price from the DB, NOT
      from the browser) and rebuild the card from the saved order on load.
      The old page posted each item to step1a.php; that page and its D/T
      option were left out of the new design. Confirm with the owner whether
      D/T is still needed.
   6. CHECK OUT: the button is wired in the script at the bottom but only
      logs the order to the console. On click it must send the order to the
      server (POST + CSRF token), which saves the order lines with status
      "pending" (prices from the DB, not the browser), then redirects to
        cashier_vieworders.php?new=ORDER_ID
      so the Order History page shows the new order at the top, highlighted.
   7. BACK: goes to the table page without cancelling anything. Decide
      whether leaving should cancel the order and free the table.
   8. IMAGES: paths use ../admin/img/ and ../img/admin.png (the old page
      used admin/img/ and img/admin.png from the project root). Verify.
   9. CATEGORIES: the old category tabs are not in the new design. Each card
      still carries data-category, so a filter can be added later.
*/

require_once __DIR__ . '/../bootstrap-4.0.0/_includes/auth.php';
require_once __DIR__ . '/../bootstrap-4.0.0/_includes/db.php';
require_once __DIR__ . '/cashier_common.php';

require_cashier_login();

// EDIT MODE: cashier_orderdetails.php opens this page with ?order=ORDER_NUMBER.
// Only this cashier's PENDING orders can be edited.
$editing = false;
if (isset($_GET['order'])) {
    $editNo = strtoupper(trim((string)$_GET['order']));
    $editTable = 0;
    if (preg_match('/^[A-Z]{3}[0-9]{3}$/', $editNo)
        && cc_order_belongs_to($pdo, $editNo, (int)$_SESSION['cashier']['id'])) {
        $q = $pdo->prepare('SELECT MIN(table_number) AS t, MAX(order_stat) AS s, MIN(order_stat) AS s2 FROM `orderlist` WHERE order_number = ?');
        $q->execute([$editNo]);
        $r = $q->fetch();
        if ($r && (int)$r['s'] === CC_ORDER_PENDING && (int)$r['s2'] === CC_ORDER_PENDING) {
            $editTable = (int)$r['t'];
        }
    }
    if ($editTable < 1) {
        header('Location: cashier_vieworders.php');
        exit;
    }
    $_SESSION['current_order'] = [
        'order_number' => $editNo,
        'table_number' => $editTable,
        'editing'      => true,
    ];
    $editing = true;
} elseif (!empty($_SESSION['current_order']['editing'])) {
    // Left edit mode without saving: forget it.
    unset($_SESSION['current_order']);
}

// Make sure there is an active order.
if (
    empty($_SESSION['current_order']['order_number']) ||
    empty($_SESSION['current_order']['table_number'])
) {
    header('Location: cashier_tablepage.php');
    exit;
}

$orderNumber = $_SESSION['current_order']['order_number'];
$tableNumber = $_SESSION['current_order']['table_number'];

// If this order was already checked out or cancelled, it is no longer "active":
// forget it and send the cashier back to the tables.
$chk = $pdo->prepare(
    "SELECT COUNT(*) FROM `orderlist`
      WHERE order_number = ? AND (order_details <> '' OR order_stat <> 0)"
);
$chk->execute([(string)$orderNumber]);
if (!$editing && (int)$chk->fetchColumn() > 0) {
    unset($_SESSION['current_order']);
    header('Location: cashier_tablepage.php');
    exit;
}

// Keep MySQLi for displaying menu products.
include_once __DIR__ . '/../connection/conn.php';
$conn = connection();

function cm_e($value)
{
  return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function cm_product_image(string $storedPic): string
{
    $storedPic = str_replace('\\', '/', trim($storedPic));
    $storedPic = ltrim($storedPic, '/');

    if ($storedPic === '' || str_contains($storedPic, '..')) {
        return '../admin/img/admin.png';
    }

    $projectRoot = realpath(__DIR__ . '/..');
    if ($projectRoot === false) {
        return '../admin/img/admin.png';
    }

    $candidates = [];

    if (str_starts_with($storedPic, 'assets/')) {
        $candidates[] = [$projectRoot . '/' . $storedPic, $storedPic];
    } elseif (str_starts_with($storedPic, 'admin/img/')) {
        $candidates[] = [$projectRoot . '/' . $storedPic, $storedPic];
    } else {
        $candidates[] = [$projectRoot . '/admin/img/' . $storedPic, 'admin/img/' . $storedPic];
        $candidates[] = [$projectRoot . '/assets/' . $storedPic, 'assets/' . $storedPic];
    }

    foreach ($candidates as [$filePath, $urlPath]) {
        $realFile = realpath($filePath);
        if ($realFile !== false && is_file($realFile)) {
            $url = implode('/', array_map(
                'rawurlencode',
                explode('/', $urlPath)
            ));
            return '../' . $url;
        }
    }

    return '../admin/img/admin.png';
}

// TODO (BACKEND): replace with the validated order from the database (see 3 and 4).
// Table label comes from the database (not from the URL).
$q = $pdo->prepare('SELECT code FROM `tablenums` WHERE table_number = ? LIMIT 1');
$q->execute([(int)$tableNumber]);
$label = (string)($q->fetchColumn() ?: '');

// In edit mode, start with the items already saved on the order.
$initialCart = [];
if ($editing) {
    $lines = $pdo->prepare("SELECT order_details, order_quantity FROM `orderlist` WHERE order_number = ? AND order_details <> '' ORDER BY id");
    $lines->execute([(string)$orderNumber]);
    $prod = $pdo->prepare("SELECT id, product_name, product_price FROM `product` WHERE product_name = ? AND status = 'enabled' LIMIT 1");
    foreach ($lines->fetchAll() as $l) {
        $prod->execute([(string)$l['order_details']]);
        $pr = $prod->fetch();
        if ($pr) {
            $initialCart[] = [
                'id'    => (string)$pr['id'],
                'name'  => (string)$pr['product_name'],
                'price' => (float)$pr['product_price'],
                'qty'   => max(1, min(50, (int)$l['order_quantity'])),
            ];
        }
    }
}

// Same rules as the old page: enabled products whose type matches a category,
// grouped in category order.
$sql = "SELECT p.id, p.product_name, p.product_price, p.product_pic, p.product_type
        FROM category c
        INNER JOIN product p ON p.product_type LIKE c.category_name
        WHERE p.status = 'enabled'
        ORDER BY c.id, p.id";
$products = $conn->query($sql) or die($conn->error);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Menu | Cynthia Curry</title>

  <link rel="shortcut icon" type="image/x-icon" href="../assets/imgs/theme/favicon.ico">
  <link rel="stylesheet" href="../assets/css/main.css">
  <link rel="stylesheet" href="../assets/css/cashier-menu.css">
</head>

<body class="cm-body">

<input type="hidden"
       id="cm-csrf"
       value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">

  <div class="cm">

    <!-- Top bar: white background, does not scroll -->
    <header class="cm-bar">
      <!-- BACKEND TODO: see 7 (does leaving cancel the order?) -->
      <a class="cm-back" href="<?= $editing ? 'cashier_orderdetails.php?order=' . rawurlencode((string)$orderNumber) : 'cashier_tablepage.php' ?>">
        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M15 4L7 12l8 8"></path></svg>
        Back
      </a>

      <form class="cm-search" id="cm-search" role="search" action="#" autocomplete="off">
        <label class="cm-visually-hidden" for="cm-search-input">Search the menu</label>
        <input class="cm-search__input" id="cm-search-input" type="search">
        <button class="cm-search__btn" type="submit">
          Search
          <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="7"></circle><path d="M20 20l-4-4"></path></svg>
        </button>
      </form>
    </header>

    <!-- Menu: the ONLY part of the page that scrolls -->
    <main class="cm-menu" id="cm-menu">
      <h1 class="cm-visually-hidden">Menu</h1>

      <?php if ($products->num_rows === 0): ?>
        <p class="cm-menu__empty">No menu items are available yet.</p>
      <?php else: ?>
        <ul class="cm-grid" role="list">
          <?php while ($p = $products->fetch_assoc()): ?>
            <?php
        $pic = cm_product_image((string)($p['product_pic'] ?? ''));
    ?>
            <li class="cm-item"
                data-id="<?php echo cm_e($p['id']); ?>"
                data-title="<?php echo cm_e($p['product_name']); ?>"
                data-search="<?php echo cm_e(strtolower($p['product_name'])); ?>"
                data-price="<?php echo cm_e($p['product_price']); ?>"
                data-category="<?php echo cm_e($p['product_type']); ?>">
              <img class="cm-item__img" src="<?php echo cm_e($pic); ?>" alt="" loading="lazy">
              <h2 class="cm-item__name"><?php echo cm_e($p['product_name']); ?></h2>
              <p class="cm-item__price">&#8369;<?php echo number_format((float) $p['product_price'], 2); ?></p>
              <button type="button" class="cm-item__add">Add Item</button>
            </li>
          <?php endwhile; ?>
        </ul>
        <p class="cm-menu__empty" id="cm-menu-empty" hidden>No items match your search.</p>
      <?php endif; ?>
    </main>

    <!-- Order card: fixed on the right, does not scroll with the menu -->
    <aside class="cm-order" aria-label="Current order">
      <!-- BACKEND TODO: see 4 (table label from the database) -->
      <h2 class="cm-order__table"><?php echo $label !== '' ? cm_e($label) : '&mdash;'; ?></h2>

      <h3 class="cm-order__title">Orders</h3>
      <!-- BACKEND TODO: see 5. Frontend-only for now: the script at the bottom
           fills this list. Render the saved order lines here instead. -->
      <ul class="cm-orders" id="cm-orders" aria-live="polite"></ul>

      <div class="cm-order__foot">
        <p class="cm-due">
          <span class="cm-due__label">CURRENT DUE:</span>
          <span class="cm-due__amount" id="cm-total">&#8369;0.00</span>
        </p>
        <!-- BACKEND TODO: see 6 -->
        <button
    type="button"
    class="cm-checkout"
    id="cm-checkout"
    disabled>
    Check Out
  </button>
      </div>
    </aside>

  </div>

  <script>
    (function () {
      var money = new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP' });
      var MAX_QTY = 50; // same limit as the old page

      var menu = document.getElementById('cm-menu');
      var items = Array.prototype.slice.call(menu.querySelectorAll('.cm-item'));
      var noResults = document.getElementById('cm-menu-empty');
      var list = document.getElementById('cm-orders');
      var totalEl = document.getElementById('cm-total');
      var checkoutBtn = document.getElementById('cm-checkout');
      var cart = <?= json_encode($initialCart, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>; // [{ id, name, price, qty }]

      function findLine(id) {
        for (var i = 0; i < cart.length; i++) {
          if (cart[i].id === id) return i;
        }
        return -1;
      }

      function makeQtyButton(label, action, aria) {
        var b = document.createElement('button');
        b.type = 'button';
        b.className = 'cm-qty__btn';
        b.dataset.act = action;
        b.setAttribute('aria-label', aria);
        b.textContent = label;
        return b;
      }

      function render() {
        var total = 0;
        list.textContent = '';

        if (!cart.length) {
          var empty = document.createElement('li');
          empty.className = 'cm-orders__empty';
          empty.textContent = 'No items yet. Tap Add Item to start the order.';
          list.appendChild(empty);
        }

        cart.forEach(function (line) {
          total += line.price * line.qty;

          var li = document.createElement('li');
          li.className = 'cm-line';
          li.dataset.id = line.id;

          var name = document.createElement('span');
          name.className = 'cm-line__name';
          name.textContent = line.name;

          var qty = document.createElement('span');
          qty.className = 'cm-qty';
          var n = document.createElement('span');
          n.className = 'cm-qty__n';
          n.textContent = line.qty;
          qty.appendChild(makeQtyButton('\u2212', 'dec', 'Remove one ' + line.name));
          qty.appendChild(n);
          qty.appendChild(makeQtyButton('+', 'inc', 'Add one ' + line.name));

          li.appendChild(name);
          li.appendChild(qty);
          list.appendChild(li);
        });

        totalEl.textContent = money.format(total);
        checkoutBtn.disabled = !cart.length;
      }

      // Add Item
      menu.addEventListener('click', function (e) {
        var btn = e.target.closest('.cm-item__add');
        if (!btn) return;
        var item = btn.closest('.cm-item');
        var id = item.dataset.id;
        var i = findLine(id);
        if (i === -1) {
          cart.push({
            id: id,
            name: item.dataset.title,
            price: parseFloat(item.dataset.price) || 0,
            qty: 1
          });
        } else if (cart[i].qty < MAX_QTY) {
          cart[i].qty++;
        }
        render();
        // BACKEND TODO (5): also save this change to the order on the server.
      });

      // - / + on an order line (going below 1 removes the line)
      list.addEventListener('click', function (e) {
        var btn = e.target.closest('button[data-act]');
        if (!btn) return;
        var i = findLine(btn.closest('.cm-line').dataset.id);
        if (i === -1) return;
        if (btn.dataset.act === 'inc' && cart[i].qty < MAX_QTY) {
          cart[i].qty++;
        } else if (btn.dataset.act === 'dec') {
          cart[i].qty--;
          if (cart[i].qty < 1) cart.splice(i, 1);
        }
        render();
        // BACKEND TODO (5): also save this change to the order on the server.
      });

      // Search (filters the cards already on the page)
      var searchForm = document.getElementById('cm-search');
      var searchInput = document.getElementById('cm-search-input');
      function applySearch() {
        var q = searchInput.value.trim().toLowerCase();
        var shown = 0;
        items.forEach(function (item) {
          var match = item.dataset.search.indexOf(q) !== -1;
          item.hidden = !match;
          if (match) shown++;
        });
        if (noResults) noResults.hidden = shown !== 0;
        menu.scrollTop = 0;
      }
      searchInput.addEventListener('input', applySearch);
      searchForm.addEventListener('submit', function (e) {
        e.preventDefault();
        applySearch();
      });

      // Check Out. BACKEND TODO (6): replace with the real checkout.
     
checkoutBtn.addEventListener('click', async function () {

if (cart.length === 0) {
    alert('Your cart is empty.');
    return;
}

const csrf = document.getElementById('cm-csrf').value;

// Send only product IDs and quantities.
// The PHP handler will retrieve the actual prices.
const items = cart.map(function (item) {
    return {
        id: Number(item.id),
        qty: Number(item.qty)
    };
});

const formData = new URLSearchParams();
formData.append('csrf', csrf);
formData.append('items', JSON.stringify(items));

checkoutBtn.disabled = true;
checkoutBtn.textContent = 'Saving...';

try {
    const response = await fetch('cashier_save_order.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: formData.toString()
    });

    const result = await response.json();

    if (result.success) {
        window.location.href = result.redirect;
        return;
    }

    alert(result.message);

} catch (error) {
    console.error('Checkout error:', error);
    alert('Unable to save your order. Please try again.');

} finally {
    checkoutBtn.disabled = false;
    checkoutBtn.textContent = 'Check Out';
}
});


      render();
    })();
  </script>
</body>

</html>