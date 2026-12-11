<?php
declare(strict_types=1);

/* Handles the INFORMATION popup on cashier_tablepage.php.
   Validates input, claims the table atomically, creates the empty order row,
   saves the customer info, then sends the cashier to cashier_menu.php. */

require_once __DIR__ . '/../bootstrap-4.0.0/_includes/db.php';
require_once __DIR__ . '/../bootstrap-4.0.0/_includes/auth.php';
require_cashier_login();
// Prevent accidentally creating another order while one is still being picked.
// If the remembered order was already checked out / cancelled, forget it and carry on.
if (!empty($_SESSION['current_order']['order_number'])) {
    $chk = $pdo->prepare(
        "SELECT COUNT(*) FROM `orderlist`
          WHERE order_number = ? AND (order_details <> '' OR order_stat <> 0)"
    );
    $chk->execute([(string)$_SESSION['current_order']['order_number']]);
    if ((int)$chk->fetchColumn() === 0) {
        header('Location: cashier_menu.php');
        exit;
    }
    unset($_SESSION['current_order']);
}

function back_to_tables(string $msg = ''): void
{
    if ($msg !== '') {
        flash_set($msg);
    }
    header('Location: cashier_tablepage.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    back_to_tables();
}
if (!csrf_valid($_POST['csrf'] ?? null)) {
    back_to_tables('Your session expired. Please try again.');
}

// ---- Validate ----
$tbl  = filter_var($_POST['tblnum'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$name = trim(preg_replace('/\s+/u', ' ', (string)($_POST['cust_name'] ?? '')));
$pax  = filter_var($_POST['pax'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 50]]);
$age  = (string)($_POST['age'] ?? '');
$sex  = (string)($_POST['sex'] ?? '');

if ($tbl === false || $pax === false
    || $name === '' || mb_strlen($name) > 60
    || !in_array($age, CUSTOMER_AGE_GROUPS, true)
    || !in_array($sex, CUSTOMER_SEX, true)) {
    back_to_tables('Please complete the customer information correctly.');
}

$cashierId = (int)$_SESSION['cashier']['id'];

try {
    $pdo->beginTransaction();

    $q = $pdo->prepare('SELECT code FROM `tablenums` WHERE table_number = ? LIMIT 1');
    $q->execute([$tbl]);
    $code = $q->fetchColumn();
    if ($code === false) {
        $pdo->rollBack();
        back_to_tables('That table does not exist.');
    }

    // Re-check + claim in ONE statement: only succeeds if the table is still free,
    // so two cashiers can never seat the same table.
    $claim = $pdo->prepare("UPDATE `tablenums` SET status = 'taken' WHERE table_number = ? AND status = 'available'");
    $claim->execute([$tbl]);
    if ($claim->rowCount() !== 1) {
        $pdo->rollBack();
        back_to_tables($code . ' was just taken by another cashier. Please pick another table.');
    }

    // Order number like "RIP102" (3 letters + 3 digits), unique in orderlist.
    $orderNo = '';
    $exists  = $pdo->prepare('SELECT 1 FROM `orderlist` WHERE order_number = ? LIMIT 1');
    for ($i = 0; $i < 20; $i++) {
        $try = '';
        for ($k = 0; $k < 3; $k++) {
            $try .= chr(random_int(65, 90));
        }
        $try .= (string)random_int(100, 999);
        $exists->execute([$try]);
        if (!$exists->fetchColumn()) {
            $orderNo = $try;
            break;
        }
    }
    if ($orderNo === '') {
        throw new RuntimeException('Could not generate an order number.');
    }

    // Empty order row (same shape the old flow created when a table was picked).
    $pdo->prepare(
        "INSERT INTO `orderlist`
           (table_number, order_number, order_details, order_quantity, total_price, order_stat, date_ordered, order_option)
         VALUES (?, ?, '', 0, 0, 0, ?, '')"
    )->execute([$tbl, $orderNo, date('Y-m-d')]);

    $pdo->prepare(
        'INSERT INTO `customer_visit` (order_number, table_number, cust_name, pax, age_group, sex, cashier_id)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    )->execute([$orderNo, $tbl, $name, $pax, $age, $sex, $cashierId]);

    $pdo->commit();
} catch (Throwable $ex) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('cashier_start_order failed: ' . $ex->getMessage());
    back_to_tables('Something went wrong. Please try again.');
}

// Hand the new order to the menu page.
$_SESSION['current_order'] = [
    'order_number' => $orderNo,
    'table_number' => $tbl,
    'table_code'   => (string)$code,
    'cust_name'    => $name,
    'pax'          => $pax,
];

header('Location: cashier_menu.php?tblnum=' . $tbl);
exit;
