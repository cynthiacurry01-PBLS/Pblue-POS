<?php
declare(strict_types=1);

/* Check Out from cashier_menu.php.
   Trusts only product ids and quantities from the browser. Names, prices and totals are
   read from the `product` table, the order lines are saved as PENDING, and the cashier is
   sent to the Order History page with the new order highlighted. */

require_once __DIR__ . '/../bootstrap-4.0.0/_includes/db.php';
require_once __DIR__ . '/../bootstrap-4.0.0/_includes/auth.php';
require_once __DIR__ . '/cashier_common.php';
require_cashier_login();

function checkout_fail(string $msg, string $orderNo = ''): void
{
    flash_set($msg);
    header('Location: ' . ($orderNo !== '' ? 'cashier_menu.php?order=' . rawurlencode($orderNo) : 'cashier_tablepage.php'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cashier_tablepage.php');
    exit;
}
if (!csrf_valid($_POST['csrf'] ?? null)) {
    checkout_fail('Your session expired. Please try again.');
}

$cashierId = (int)$_SESSION['cashier']['id'];
$orderNo   = strtoupper(trim((string)($_POST['order'] ?? '')));

if (!preg_match('/^[A-Z]{3}[0-9]{3}$/', $orderNo) || !cc_order_belongs_to($pdo, $orderNo, $cashierId)) {
    checkout_fail('That order could not be found.');
}

// ---- Validate the items: [{id, qty}, ...] ----
$raw = json_decode((string)($_POST['items'] ?? ''), true);
if (!is_array($raw) || !$raw || count($raw) > 100) {
    checkout_fail('Please add at least one item.', $orderNo);
}
$wanted = []; // product id => qty (duplicates are merged)
foreach ($raw as $r) {
    $id  = filter_var($r['id']  ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $qty = filter_var($r['qty'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => CC_MAX_QTY]]);
    if ($id === false || $qty === false) {
        checkout_fail('Some items were invalid. Please review the order.', $orderNo);
    }
    $wanted[$id] = min(CC_MAX_QTY, ($wanted[$id] ?? 0) + $qty);
}

try {
    $pdo->beginTransaction();

    // The order must still be open or pending, and we need its table + dine in/take out flag.
    $q = $pdo->prepare(
        'SELECT MIN(table_number) AS table_number, MAX(order_stat) AS stat, MAX(order_option) AS opt
           FROM `orderlist` WHERE order_number = ? FOR UPDATE'
    );
    $q->execute([$orderNo]);
    $o = $q->fetch();
    if (!$o || !in_array((int)$o['stat'], [CC_ORDER_OPEN, CC_ORDER_PENDING], true)) {
        $pdo->rollBack();
        checkout_fail('This order can no longer be changed.');
    }
    $tbl = (int)$o['table_number'];
    $opt = (string)$o['opt'];

    // Real names and prices from the database (enabled products only).
    $ph = implode(',', array_fill(0, count($wanted), '?'));
    $p  = $pdo->prepare(
        "SELECT id, product_name, product_price, product_pic, product_type
           FROM `product` WHERE status = 'enabled' AND id IN ($ph)"
    );
    $p->execute(array_keys($wanted));
    $products = [];
    foreach ($p->fetchAll() as $row) {
        $products[(int)$row['id']] = $row;
    }
    if (count($products) !== count($wanted)) {
        $pdo->rollBack();
        checkout_fail('An item is no longer available. Please review the order.', $orderNo);
    }

    // Replace the old lines (keeps the empty header row), for both orderlist and the kitchen's cook table.
    $pdo->prepare("DELETE FROM `orderlist` WHERE order_number = ? AND order_details <> ''")->execute([$orderNo]);
    // The old kitchen table `cook` may not exist in this database; only use it if it does.
    $hasCook = (bool)$pdo->query("SHOW TABLES LIKE 'cook'")->fetchColumn();
    if ($hasCook) {
        $pdo->prepare('DELETE FROM `cook` WHERE order_number = ?')->execute([$orderNo]);
    }

    // Save only the columns this database really has (older/newer schemas differ).
    $existing = [];
    foreach ($pdo->query('SHOW COLUMNS FROM `orderlist`')->fetchAll() as $c) {
        $existing[strtolower((string)$c['Field'])] = true;
    }
    $cookExisting = [];
    if ($hasCook) {
        foreach ($pdo->query('SHOW COLUMNS FROM `cook`')->fetchAll() as $c) {
            $cookExisting[strtolower((string)$c['Field'])] = true;
        }
    }
    $insertRow = static function (PDO $pdo, string $table, array $known, array $values): void {
        $cols = array_values(array_filter(array_keys($values), static fn($c) => isset($known[strtolower($c)])));
        if (!$cols) {
            return;
        }
        $sql = 'INSERT INTO `' . $table . '` (' . implode(',', array_map(static fn($c) => '`' . $c . '`', $cols)) . ')'
             . ' VALUES (' . implode(',', array_fill(0, count($cols), '?')) . ')';
        $pdo->prepare($sql)->execute(array_map(static fn($c) => $values[$c], $cols));
    };

    $today = date('Y-m-d');
    foreach ($wanted as $id => $qty) {
        $row  = $products[$id];
        $line = round((float)$row['product_price'] * $qty, 2);
        $values = [
            'table_number'   => $tbl,
            'order_number'   => $orderNo,
            'order_details'  => $row['product_name'],
            'order_quantity' => $qty,
            'total_price'    => $line,
            'option'         => 'D',
            'product_pic'    => (string)$row['product_pic'],
            'product_type'   => $row['product_type'],
            'order_stat'     => CC_ORDER_PENDING,
            'date_ordered'   => $today,
            'order_option'   => $opt,
        ];
        $insertRow($pdo, 'orderlist', $existing, $values);
        if ($hasCook) {
            $insertRow($pdo, 'cook', $cookExisting, $values);
        }
    }

    // Header row + all lines become PENDING.
    $pdo->prepare('UPDATE `orderlist` SET order_stat = ? WHERE order_number = ?')
        ->execute([CC_ORDER_PENDING, $orderNo]);

    $pdo->commit();
} catch (Throwable $ex) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('cashier_checkout failed: ' . $ex->getMessage());
    checkout_fail(
        'Something went wrong. The order was not saved.' . ((defined('CC_DEBUG') ? CC_DEBUG : true) ? ' [DEBUG: ' . $ex->getMessage() . ']' : ''),
        $orderNo
    );
}

unset($_SESSION['current_order']);
header('Location: cashier_vieworders.php?new=' . rawurlencode($orderNo));
exit;
