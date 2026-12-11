<?php
declare(strict_types=1);

/* Cancels a PENDING order of the logged-in cashier.
   Marks it cancelled (kept for history), removes it from the kitchen queue (cook),
   and frees the table. */

require_once __DIR__ . '/../bootstrap-4.0.0/_includes/db.php';
require_once __DIR__ . '/../bootstrap-4.0.0/_includes/auth.php';
require_once __DIR__ . '/cashier_common.php';
require_cashier_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid($_POST['csrf'] ?? null)) {
    flash_set('Your session expired. Please try again.');
    header('Location: cashier_vieworders.php');
    exit;
}

$cashierId = (int)$_SESSION['cashier']['id'];
$orderNo   = strtoupper(trim((string)($_POST['order'] ?? '')));

if (!preg_match('/^[A-Z]{3}[0-9]{3}$/', $orderNo) || !cc_order_belongs_to($pdo, $orderNo, $cashierId)) {
    header('Location: cashier_vieworders.php');
    exit;
}

try {
    $pdo->beginTransaction();

    // Only a PENDING order can be cancelled (checked in the same statement).
    $cancel = $pdo->prepare('UPDATE `orderlist` SET order_stat = ? WHERE order_number = ? AND order_stat = ?');
    $cancel->execute([CC_ORDER_CANCELLED, $orderNo, CC_ORDER_PENDING]);

    if ($cancel->rowCount() === 0) {
        $pdo->rollBack();
        flash_set('Only pending orders can be cancelled.');
        header('Location: cashier_orderdetails.php?order=' . rawurlencode($orderNo));
        exit;
    }

    // `cook` (old kitchen table) may not exist in this database.
    if ($pdo->query("SHOW TABLES LIKE 'cook'")->fetchColumn()) {
        $pdo->prepare('DELETE FROM `cook` WHERE order_number = ?')->execute([$orderNo]);
    }

    $pdo->prepare(
        "UPDATE `tablenums` SET status = 'available'
          WHERE table_number = (SELECT table_number FROM `customer_visit` WHERE order_number = ? LIMIT 1)"
    )->execute([$orderNo]);

    $pdo->commit();
} catch (Throwable $ex) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('cashier_cancel_order failed: ' . $ex->getMessage());
    flash_set('Something went wrong. The order was not cancelled.');
    header('Location: cashier_orderdetails.php?order=' . rawurlencode($orderNo));
    exit;
}

header('Location: cashier_vieworders.php');
exit;
