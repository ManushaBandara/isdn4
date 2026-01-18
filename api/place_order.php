<?php
session_start();
require_once '../db_config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$conn = get_db_connection();
$data = json_decode(file_get_contents('php://input'), true);

if (!$data || empty($data['items'])) {
    echo json_encode(['success' => false, 'message' => 'Cart is empty']);
    exit();
}

$user_id = $_SESSION['user']['id'];
$rdc_id = $_SESSION['user']['rdc'] ?? 'rdc-c'; // Default to HQ if not assigned
$total_amount = $data['total'];
$items = $data['items'];

// Start transaction
$conn->begin_transaction();

try {
    // 1. Credit Limit Check
    $limit = 200000.00;
    $balance_query = $conn->prepare("SELECT SUM(amount) as balance FROM invoices i JOIN orders o ON i.order_id = o.order_id WHERE o.customer_id = ? AND i.status = 'Unpaid'");
    $balance_query->bind_param("i", $user_id);
    $balance_query->execute();
    $balance_res = $balance_query->get_result()->fetch_assoc();
    $current_balance = (float)($balance_res['balance'] ?? 0);

    if ($current_balance + $total_amount > $limit) {
        $needed = ($current_balance + $total_amount) - $limit;
        echo json_encode(['success' => false, 'message' => "Credit limit exceeded. Current unpaid: LKR " . number_format($current_balance) . ". You need to settle LKR " . number_format($needed) . " before placing this order."]);
        $conn->rollback();
        exit();
    }

    // 2. Insert into orders table (Awaiting Payment status)
    $stmt = $conn->prepare("INSERT INTO orders (customer_id, rdc_id, total_amount, status) VALUES (?, ?, ?, 'Awaiting Payment')");
    $stmt->bind_param("isd", $user_id, $rdc_id, $total_amount);
    $stmt->execute();
    $order_id = $conn->insert_id;

    // 2.5 Create Invoice
    $due_date = date('Y-m-d', strtotime('+7 days'));
    $inv_stmt = $conn->prepare("INSERT INTO invoices (order_id, amount, due_date, status) VALUES (?, ?, ?, 'Unpaid')");
    $inv_stmt->bind_param("ids", $order_id, $total_amount, $due_date);
    $inv_stmt->execute();

    // 2. Insert into order_items and update stock
    $item_stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)");
    $stock_stmt = $conn->prepare("UPDATE inventory SET stock_on_hand = stock_on_hand - ?, stock_allocated = stock_allocated + ? WHERE product_id = ? AND rdc_id = ?");

    foreach ($items as $item) {
        $p_id = $item['id'];
        $qty = $item['quantity'];
        $price = $item['price'];

        // Item insertion
        $item_stmt->bind_param("isid", $order_id, $p_id, $qty, $price);
        $item_stmt->execute();

        // Stock allocation (Deduct from on-hand, add to allocated)
        $stock_stmt->bind_param("iiss", $qty, $qty, $p_id, $rdc_id);
        $stock_stmt->execute();
    }

    $conn->commit();
    echo json_encode(['success' => true, 'order_id' => $order_id]);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
