<?php
$pageCss   = '../assets/css/admin-dashboard.css';
$bodyClass = 'ad-page';
include_once("header.php");

// TODO(Backend): Reuse connection() from ../connection/conn.php instead of a second hard-coded PDO login,
//                and move the DB credentials into one shared config file.
$pdo = new PDO('mysql:host=localhost;dbname=post', 'root', '');

// Same COUNT(*) queries as the old dashboard (table names are hard-coded, never user input).
function adCount(PDO $pdo, $table) {
  return (int)$pdo->query("SELECT COUNT(*) FROM `$table`")->fetchColumn();
}

function adDelta($v) {
  $n = rtrim(rtrim(number_format(abs($v), 1), '0'), '.');
  return ($v >= 0 ? '+ ' : '- ') . $n . '%';
}

$overview = [
  ['label' => 'Users',      'icon' => 'fa-users',         'href' => 'user.php',     'count' => adCount($pdo, 'user')],
  ['label' => 'Products',   'icon' => 'fa-list-ul',       'href' => 'products.php', 'count' => adCount($pdo, 'product')],
  ['label' => 'Categories', 'icon' => 'fa-th-list',       'href' => 'category.php', 'count' => adCount($pdo, 'category')],
  ['label' => 'Orders',     'icon' => 'fa-shopping-cart', 'href' => 'orders.php',   'count' => adCount($pdo, 'orderlist')],
  ['label' => 'Tables',     'icon' => 'fa-bookmark',      'href' => 'table.php',    'count' => adCount($pdo, 'tablenums')],
  ['label' => 'Reports',    'icon' => 'fa-chart-bar',     'href' => 'report.php',   'count' => null],
];

/* TODO(Backend): SAMPLE DATA copied from the Figma. Replace this with real per-branch queries:
     - sales / orders: totals for TODAY per branch (needs a branch column or branch-specific tables)
     - sales_delta / orders_delta: % change vs YESTERDAY (positive or negative number)
     - products: [name, qty] sold today per branch. Any number of rows works: the card is a fixed
       size and scrolls after 5 rows. Choose the order (e.g. highest qty first).
   The HTML below only reads these arrays, so no markup changes are needed. */
  $sampleProducts = [
    ['LONGGANISA CURRY', 2],   ['LIEMPO CURRY', 2],
    ['PORK KATSU CURRY', 4],   ['CHICKEN KATSU CURRY', 3],
    ['BEEF CURRY', 6],         ['EBI TEMPURA CURRY', 1],
    ['SPICY BEEF CURRY', 5],   ['HAMBURG CURRY', 2],
    ['VEGETABLE CURRY', 3],    ['SAUSAGE CURRY', 1],
  ];

  $branches = [
    [
      'name' => 'Cynthia Curry',
      'logo' => '../assets/00_Branding_Extra/Logo_nobg.png',
      'logo_class' => '',
      'sales' => 12345.00, 'sales_delta' => 2.7,
      'orders' => 20,      'orders_delta' => -2,
      'products' => $sampleProducts,
    ],
    [
      'name' => 'LCC Cynthia Curry',
      'logo' => '../assets/00_Branding_Extra/lcc_logo_nobg.png',
      'logo_class' => 'ad-branch__logo--padded',
      'sales' => 67890.00, 'sales_delta' => 2.7,
      'orders' => 46,      'orders_delta' => 6.7,
      'products' => $sampleProducts,
    ],
  ];
?>
<div class="content-wrapper">
  <section class="content">
    <div class="container-fluid ad-dash">
      <h1 class="sr-only">Dashboard</h1>

      <!-- Overview: the preserved counts -->
      <nav class="ad-overview" aria-label="System overview">
        <?php foreach ($overview as $item) { ?>
          <a class="ad-stat" href="<?php echo $item['href']; ?>">
            <i class="fas <?php echo $item['icon']; ?>"></i>
            <span class="ad-stat__value">
              <?php echo $item['count'] === null ? '<i class="fas fa-arrow-right"></i>' : $item['count']; ?>
            </span>
            <span class="ad-stat__label"><?php echo $item['label']; ?></span>
          </a>
        <?php } ?>
      </nav>

      <!-- Branch panels -->
      <div class="ad-branches">
        <?php foreach ($branches as $b) { ?>
          <article class="ad-branch">
            <header class="ad-branch__head">
              <span class="ad-branch__logo <?php echo $b['logo_class']; ?>">
                <img src="<?php echo htmlspecialchars($b['logo'], ENT_QUOTES, 'UTF-8'); ?>" alt="">
              </span>
              <h2 class="ad-branch__name"><?php echo htmlspecialchars($b['name'], ENT_QUOTES, 'UTF-8'); ?></h2>
            </header>

            <div class="ad-card">
              <p class="ad-card__label">Sales Today</p>
              <p class="ad-card__value">&#8369; <?php echo number_format($b['sales'], 2); ?></p>
              <p class="ad-delta <?php echo $b['sales_delta'] >= 0 ? 'ad-delta--up' : 'ad-delta--down'; ?>">
                <?php echo adDelta($b['sales_delta']); ?> than yesterday
              </p>
            </div>

            <div class="ad-card">
              <p class="ad-card__label">Orders Today</p>
              <p class="ad-card__value"><?php echo (int)$b['orders']; ?></p>
              <p class="ad-delta <?php echo $b['orders_delta'] >= 0 ? 'ad-delta--up' : 'ad-delta--down'; ?>">
                <?php echo adDelta($b['orders_delta']); ?> than yesterday
              </p>
            </div>

            <div class="ad-card">
              <h3 class="ad-card__title">Products Sold Today</h3>
              <div class="ad-table-wrap">
                <table class="ad-table">
                  <thead>
                    <tr><th scope="col">Product</th><th scope="col" class="ad-num">Qty</th></tr>
                  </thead>
                  <tbody>
                    <?php if (empty($b['products'])) { ?>
                      <tr><td colspan="2" class="ad-empty">No sales yet today</td></tr>
                    <?php } else { foreach ($b['products'] as $p) { ?>
                      <tr>
                        <td><?php echo htmlspecialchars($p[0], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td class="ad-num"><?php echo (int)$p[1]; ?></td>
                      </tr>
                    <?php } } ?>
                  </tbody>
                </table>
              </div>
            </div>
          </article>
        <?php } ?>
      </div>

    </div>
  </section>
</div>

<footer class="main-footer">
  <strong>&copy; <?php echo date('Y'); ?> Cynthia Curry.</strong> All rights reserved.
</footer>
</div>
<!-- ./wrapper -->

<!-- Only what the shell needs (sidebar, menus). Demo/chart scripts were removed. -->
<script src="../template/plugins/jquery/jquery.min.js"></script>
<script src="../template/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../template/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<script src="../template/dist/js/adminlte.js"></script>
</body>
</html>