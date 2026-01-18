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

$transfer_id = $data['transfer_id'] ?? 0;
$new_status = $data['status'] ?? '';

if (!$transfer_id || !$new_status) {
    echo json_encode(['success' => false, 'message' => 'Missing parameters']);
    exit();
}

// Fetch current transfer details
$stmt = $conn->prepare("SELECT * FROM stock_transfers WHERE transfer_id = ?");
$stmt->bind_param("i", $transfer_id);
$stmt->execute();
$transfer = $stmt->get_result()->fetch_assoc();

if (!$transfer) {
    echo json_encode(['success' => false, 'message' => 'Transfer not found']);
    exit();
}

$from_rdc = $transfer['from_rdc_id'];
$to_rdc = $transfer['to_rdc_id'];
$product_id = $transfer['product_id'];
$qty = $transfer['quantity'];

$conn->begin_transaction();

try {
    // 1. Update status
    $stmt = $conn->prepare("UPDATE stock_transfers SET status = ? WHERE transfer_id = ?");
    $stmt->bind_param("si", $new_status, $transfer_id);
    $stmt->execute();

    // 2. Logic based on status
    if ($new_status === 'Approved') {
        // Deduct from source RDC
        $stmt = $conn->prepare("UPDATE inventory SET stock_on_hand = stock_on_hand - ? WHERE rdc_id = ? AND product_id = ?");
        $stmt->bind_param("iss", $qty, $from_rdc, $product_id);
        $stmt->execute();
    } elseif ($new_status === 'Completed') {
        // Add to destination RDC (upsert)
        $stmt = $conn->prepare("INSERT INTO inventory (rdc_id, product_id, stock_on_hand) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE stock_on_hand = stock_on_hand + ?");
        $stmt->bind_param("ssii", $to_rdc, $product_id, $qty, $qty);
        $stmt->execute();
    }

    $conn->commit();
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
