<?php
/* admin/report_sample.php
   PLACEHOLDER DATA shared by report.php (day list) and report_details.php (one day).
   Delete this file once the backend queries exist.

   TODO(Backend): replace these functions with real queries.
     reportlist.date_ordered is an INT holding only a YEAR today, so first change it to DATE/DATETIME. Then:
       - months list : SELECT DISTINCT DATE_FORMAT(date_ordered, '%Y-%m') AS ym FROM reportlist
                       WHERE order_stat = 0 ORDER BY ym DESC             (default = the newest month)
       - day cards   : SELECT DATE(date_ordered) AS day, COUNT(DISTINCT order_number) AS orders,
                              SUM(total_price) AS revenue
                       FROM reportlist WHERE order_stat = 0 AND date_ordered >= ? AND date_ordered < ?
                       GROUP BY DATE(date_ordered) ORDER BY day DESC
       - day details : SELECT order_details, SUM(order_quantity) AS qty, SUM(total_price) AS total
                       FROM reportlist WHERE order_stat = 0 AND DATE(date_ordered) = ? GROUP BY order_details
                       Then look up each product's price and picture. reportlist stores only the product NAME,
                       so add a product_id column to reportlist (names can be edited or duplicated).
       All with prepared statements. Confirm what order_stat = 0 means (completed orders?).
*/

// Months that have placeholder data: this month + the 3 before it, newest first.
function arAvailableMonths() {
  $first = new DateTime('first day of this month 00:00');
  $out = [];
  for ($i = 0; $i < 4; $i++) {
    $out[$first->format('Y-m')] = $first->format('F Y');
    $first->modify('-1 month');
  }
  return $out;                       // ['2026-12' => 'December 2026', ...]
}

// Products used to build the fake orders: the newest real products (so names, prices and pictures
// look real), or a built-in curry list when the product table is empty. Each entry: [name, price, picture].
function arSampleMenu($conn) {
  $menu = [];
  if ($conn && ($r = $conn->query("SELECT product_name, product_price, product_pic FROM product ORDER BY id DESC LIMIT 20"))) {
    while ($p = $r->fetch_assoc()) {
      if (is_numeric($p['product_price']) && $p['product_price'] > 0) {
        $menu[] = [$p['product_name'], (float)$p['product_price'], $p['product_pic']];
      }
      if (count($menu) >= 10) { break; }
    }
  }
  return $menu ?: [['Liempo Curry', 180, ''], ['Longganisa Curry', 160, ''], ['Bicol Express Curry', 190, ''],
                   ['Laing Curry', 170, ''], ['Egg Plant Roll Curry', 150, ''], ['Lumpia Curry', 140, ''],
                   ['Chicken Curry', 200, ''], ['Pork Katsu Curry', 220, ''], ['Beef Curry', 240, '']];
}

// Fake order lines for one day. Same day = same numbers on every reload.
function arSampleDay(DateTime $day, array $menu) {
  mt_srand(crc32($day->format('Y-m-d')));
  $count = mt_rand(8, 40);
  $lines = [];
  for ($i = 0; $i < $count; $i++) {
    $m = $menu[mt_rand(0, count($menu) - 1)];
    $qty = mt_rand(1, 3);
    $lines[] = [
      'order_number'  => chr(65 + mt_rand(0, 25)) . chr(65 + mt_rand(0, 25)) . chr(65 + mt_rand(0, 25)) . mt_rand(100, 999),
      'product'       => $m[0],
      'unit_price'    => $m[1],
      'pic'           => $m[2],
      'qty'           => $qty,
      'total'         => $m[1] * $qty,
    ];
  }
  return $lines;
}

// Day cards for one month ('YYYY-MM'), newest day first. Months outside the placeholder range are empty.
function arSampleMonth($ym, array $available, array $menu) {
  if (!isset($available[$ym])) { return []; }
  $today = new DateTime('today');
  $first = new DateTime($ym . '-01');
  $last  = (clone $first)->modify('last day of this month');
  if ($last > $today) { $last = $today; }           // current month: only days up to today
  $days = [];
  for ($d = clone $last; $d >= $first; $d->modify('-1 day')) {
    $lines = arSampleDay($d, $menu);
    $days[] = [
      'date'    => $d->format('Y-m-d'),
      'orders'  => count(array_unique(array_column($lines, 'order_number'))),
      'revenue' => array_sum(array_column($lines, 'total')),
    ];
  }
  return $days;
}

// One day's product rows (grouped by product), biggest total first. Returns null if the date has no data.
function arSampleDetails($date, array $available, array $menu) {
  $d = DateTime::createFromFormat('!Y-m-d', (string)$date);
  if (!$d || $d->format('Y-m-d') !== $date) { return null; }
  if (!isset($available[$d->format('Y-m')]) || $d > new DateTime('today')) { return null; }
  $rows = [];
  foreach (arSampleDay($d, $menu) as $l) {
    $k = $l['product'];
    if (!isset($rows[$k])) { $rows[$k] = ['product' => $k, 'unit_price' => $l['unit_price'], 'pic' => $l['pic'], 'qty' => 0, 'total' => 0]; }
    $rows[$k]['qty']   += $l['qty'];
    $rows[$k]['total'] += $l['total'];
  }
  usort($rows, function ($a, $b) { return $b['total'] <=> $a['total']; });
  return $rows;
}