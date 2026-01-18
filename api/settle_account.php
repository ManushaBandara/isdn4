<?php
session_start();
require_once '../db_config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'CUSTOMER') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$user_id = $_SESSION['user']['id'];
$conn = get_db_connection();

$conn->begin_transaction();

try {
    // 1. Mark all unpaid invoices as Paid
    $stmt = $conn->prepare("
        UPDATE invoices i
        JOIN orders o ON i.order_id = o.order_id
        SET i.status = 'Paid'
        WHERE o.customer_id = ? AND i.status = 'Unpaid'
    ");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    // 2. Release orders to Pending status
    $release_stmt = $conn->prepare("
        UPDATE orders 
        SET status = 'Pending' 
        WHERE customer_id = ? AND status = 'Awaiting Payment'
    ");
    $release_stmt->bind_param("i", $user_id);
    $release_stmt->execute();

    $conn->commit();
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => 'Settlement failed: ' . $e->getMessage()]);
}
?>
