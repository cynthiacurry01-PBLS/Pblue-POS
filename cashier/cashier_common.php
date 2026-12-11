<?php
declare(strict_types=1);

/* Shared helpers for the cashier pages (view orders, order details, menu).
   Include AFTER db.php and auth.php.

   orderlist.order_stat values used by the cashier pages:
     0 = open       (table seated, items still being picked; not in history yet)
     1 = pending    (checked out, waiting for the kitchen / payment)
     2 = completed
     3 = cancelled
   If your old system already uses other numbers for order_stat, change them here only. */

const CC_ORDER_OPEN      = 0;
const CC_ORDER_PENDING   = 1;
const CC_ORDER_COMPLETED = 2;
const CC_ORDER_CANCELLED = 3;

// TEMPORARY: while true, save errors show the real database message on screen.
// Set to false once everything works (it can expose table/column names).
const CC_DEBUG = true;

const CC_MAX_QTY = 50;
const CC_VAT_RATE = 0.12;

/** [css key, label] for an order_stat value. */
function cc_status_info(int $stat): array
{
    switch ($stat) {
        case CC_ORDER_PENDING:   return ['pending', 'Pending'];
        case CC_ORDER_COMPLETED: return ['completed', 'Completed'];
        case CC_ORDER_CANCELLED: return ['cancelled', 'Cancelled'];
        default:                 return ['open', 'Open'];
    }
}

/** Name to show in the top bar / side menu for the logged-in cashier. */
function cc_cashier_name(array $cashier): string
{
    $name = trim((string)($cashier['name'] ?? ''));
    return $name !== '' ? $name : (string)($cashier['username'] ?? '');
}

/** Does this order belong to the logged-in cashier? (via customer_visit.cashier_id) */
function cc_order_belongs_to(PDO $pdo, string $orderNo, int $cashierId): bool
{
    $q = $pdo->prepare('SELECT 1 FROM `customer_visit` WHERE order_number = ? AND cashier_id = ? LIMIT 1');
    $q->execute([$orderNo, $cashierId]);
    return (bool)$q->fetchColumn();
}

/** Total of an order, always from the saved lines in the database. */
function cc_order_total(PDO $pdo, string $orderNo): float
{
    $q = $pdo->prepare("SELECT COALESCE(SUM(total_price), 0) FROM `orderlist` WHERE order_number = ? AND order_details <> ''");
    $q->execute([$orderNo]);
    return round((float)$q->fetchColumn(), 2);
}
