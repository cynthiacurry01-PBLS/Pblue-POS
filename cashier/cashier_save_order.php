<?php
require_once __DIR__ . '/../bootstrap-4.0.0/_includes/auth.php';
require_once __DIR__ . '/../bootstrap-4.0.0/_includes/db.php';
require_once __DIR__ . '/cashier_common.php';

require_cashier_login();

header('Content-Type: application/json; charset=utf-8');

function save_order_response(bool $success, string $message, ?string $redirect = null): void
{
    echo json_encode([
        'success'  => $success,
        'message'  => $message,
        'redirect' => $redirect
    ]);
    exit;
}

// Only accept POST requests.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    save_order_response(false, 'Invalid request method.');
}

// Check CSRF token.
if (!csrf_valid($_POST['csrf'] ?? null)) {
    http_response_code(403);
    save_order_response(false, 'Your session expired. Please refresh the page.');
}

// Get the active order from the cashier's session.
$orderNumber = (string)($_SESSION['current_order']['order_number'] ?? '');
$tableNumber = (int)($_SESSION['current_order']['table_number'] ?? 0);
$cashierId   = (int)($_SESSION['cashier']['id'] ?? 0);

if ($orderNumber === '' || $tableNumber < 1 || $cashierId < 1) {
    save_order_response(false, 'No active order was found. Please select a table again.');
}

// Receive cart items as JSON.
$items = json_decode($_POST['items'] ?? '', true);

if (!is_array($items) || count($items) === 0) {
    save_order_response(false, 'Your cart is empty.');
}

// Validate product IDs and quantities.
$cartItems = [];

foreach ($items as $item) {
    if (!is_array($item)) {
        save_order_response(false, 'Invalid cart information.');
    }

    $productId = filter_var($item['id'] ?? null, FILTER_VALIDATE_INT);
    $quantity  = filter_var($item['qty'] ?? null, FILTER_VALIDATE_INT);

    if ($productId === false || $productId < 1 ||
        $quantity === false || $quantity < 1 || $quantity > 50) {
        save_order_response(false, 'Invalid product or quantity.');
    }

    // Do not allow duplicate product IDs in the submitted cart.
    if (isset($cartItems[$productId])) {
        save_order_response(false, 'Duplicate products were found in your cart.');
    }

    $cartItems[$productId] = $quantity;
}

try {
    $pdo->beginTransaction();

    // Confirm that this order belongs to the logged-in cashier.
    $ownerQuery = $pdo->prepare(
        'SELECT 1
         FROM customer_visit
         WHERE order_number = ?
           AND table_number = ?
           AND cashier_id = ?
         LIMIT 1'
    );

    $ownerQuery->execute([$orderNumber, $tableNumber, $cashierId]);

    if (!$ownerQuery->fetchColumn()) {
        $pdo->rollBack();
        save_order_response(false, 'You are not authorized to save this order.');
    }

    // Lock the order rows while saving to prevent duplicate submissions.
    $orderQuery = $pdo->prepare(
        'SELECT id, order_details, order_quantity, order_stat, order_option, date_ordered
         FROM orderlist
         WHERE order_number = ?
           AND table_number = ?
         FOR UPDATE'
    );

    $orderQuery->execute([$orderNumber, (string)$tableNumber]);
    $orderRows = $orderQuery->fetchAll(PDO::FETCH_ASSOC);

    $editing = !empty($_SESSION['current_order']['editing']);

    if ($editing) {
        // EDIT MODE: the order must exist and still be PENDING on every line.
        if (!$orderRows) {
            $pdo->rollBack();
            save_order_response(false, 'This order could not be found.');
        }
        foreach ($orderRows as $r) {
            if ((int)$r['order_stat'] !== CC_ORDER_PENDING) {
                $pdo->rollBack();
                save_order_response(false, 'Only pending orders can be edited.');
            }
        }
        $placeholder = [
            'date_ordered' => $orderRows[0]['date_ordered'],
            'order_option' => $orderRows[0]['order_option'],
        ];
    } else {
        // A newly created order should have exactly one empty placeholder row.
        if (count($orderRows) !== 1 ||
            $orderRows[0]['order_details'] !== '' ||
            (int)$orderRows[0]['order_quantity'] !== 0) {
            $pdo->rollBack();
            save_order_response(false, 'This order has already been saved or is not ready for checkout.');
        }
        $placeholder = $orderRows[0];
    }

    // Retrieve product names and prices from the database.
    $productQuery = $pdo->prepare(
        "SELECT id, product_name, product_price
         FROM product
         WHERE id = ?
           AND status = 'enabled'
         LIMIT 1"
    );

    $productsToSave = [];

    foreach ($cartItems as $productId => $quantity) {
        $productQuery->execute([$productId]);
        $product = $productQuery->fetch(PDO::FETCH_ASSOC);

        if (!$product) {
            $pdo->rollBack();
            save_order_response(false, 'A product in your cart is unavailable. Please refresh the menu.');
        }

        $price = (float)$product['product_price'];

        if (!is_finite($price) || $price < 0) {
            $pdo->rollBack();
            save_order_response(false, 'A product has an invalid price.');
        }

        $productsToSave[] = [
            'name'     => $product['product_name'],
            'quantity' => $quantity,
            'total'    => round($price * $quantity, 2)
        ];
    }

    if ($editing) {
        // Replace every line of the order with the edited cart.
        $pdo->prepare('DELETE FROM orderlist WHERE order_number = ?')->execute([$orderNumber]);

        $ins = $pdo->prepare(
            'INSERT INTO orderlist
             (table_number, order_number, order_details, order_quantity,
              total_price, order_stat, date_ordered, order_option)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        foreach ($productsToSave as $product) {
            $ins->execute([
                (string)$tableNumber, $orderNumber, $product['name'], $product['quantity'],
                $product['total'], CC_ORDER_PENDING, $placeholder['date_ordered'], $placeholder['order_option'],
            ]);
        }

        $pdo->commit();
        unset($_SESSION['current_order']);
        save_order_response(true, 'Order updated.', 'cashier_orderdetails.php?order=' . urlencode($orderNumber));
    }

    // Update the original empty row with the first cart product.
    $firstProduct = $productsToSave[0];

    $updateQuery = $pdo->prepare(
        'UPDATE orderlist
         SET order_details = ?,
             order_quantity = ?,
             total_price = ?
         WHERE id = ?'
    );

    $updateQuery->execute([
        $firstProduct['name'],
        $firstProduct['quantity'],
        $firstProduct['total'],
        $placeholder['id']
    ]);
    if ($updateQuery->rowCount() !== 1) {
        throw new RuntimeException('The initial order row was not updated.');
    }

    // Insert the remaining cart products under the same order number.
    $insertQuery = $pdo->prepare(
        'INSERT INTO orderlist
         (table_number, order_number, order_details, order_quantity,
          total_price, order_stat, date_ordered, order_option)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    );

    for ($i = 1; $i < count($productsToSave); $i++) {
        $product = $productsToSave[$i];

        $insertQuery->execute([
            (string)$tableNumber,
            $orderNumber,
            $product['name'],
            $product['quantity'],
            $product['total'],
            CC_ORDER_PENDING,
            $placeholder['date_ordered'],
            $placeholder['order_option']
        ]);
    }

    // Every line of the order becomes PENDING (the placeholder row was still 0 = open),
    // otherwise Order History hides the order.
    $pdo->prepare('UPDATE orderlist SET order_stat = ? WHERE order_number = ?')
        ->execute([CC_ORDER_PENDING, $orderNumber]);

    $pdo->commit();

    // This order is finished: let the cashier start a new one from the table page.
    unset($_SESSION['current_order']);

    save_order_response(
        true,
        'Order saved successfully.',
        'cashier_vieworders.php?new=' . urlencode($orderNumber)
    );

} catch (Throwable $ex) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log('cashier_save_order failed: ' . $ex->getMessage());

    http_response_code(500);
    save_order_response(false, 'Something went wrong while saving the order. Please try again.');
}
