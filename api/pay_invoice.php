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

$invoice_id = $data['invoice_id'] ?? 0;

if (!$invoice_id) {
    echo json_encode(['success' => false, 'message' => 'Missing Invoice ID']);
    exit();
}

// Check if invoice belongs to user (if role is CUSTOMER)
if ($_SESSION['user']['role'] === 'CUSTOMER') {
    $stmt = $conn->prepare("
        SELECT i.invoice_id 
        FROM invoices i
        JOIN orders o ON i.order_id = o.order_id
        WHERE i.invoice_id = ? AND o.customer_id = ?
    ");
    $stmt->bind_param("ii", $invoice_id, $_SESSION['user']['id']);
    $stmt->execute();
    if ($stmt->get_result()->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Invoice not found or access denied']);
        exit();
    }
}

// Execute payment
$conn->begin_transaction();
try {
    $stmt = $conn->prepare("UPDATE invoices SET status = 'Paid' WHERE invoice_id = ?");
    $stmt->bind_param("i", $invoice_id);
    $stmt->execute();

    // Release corresponding order to Pending
    $release_stmt = $conn->prepare("
        UPDATE orders o
        JOIN invoices i ON o.order_id = i.order_id
        SET o.status = 'Pending'
        WHERE i.invoice_id = ? AND o.status = 'Awaiting Payment'
    ");
    $release_stmt->bind_param("i", $invoice_id);
    $release_stmt->execute();

    $conn->commit();
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
