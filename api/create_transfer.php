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

$from_rdc = $data['from_rdc'] ?? '';
$to_rdc = $data['to_rdc'] ?? '';
$product_id = $data['product_id'] ?? '';
$quantity = intval($data['quantity'] ?? 0);

if (!$from_rdc || !$to_rdc || !$product_id || $quantity <= 0) {
    echo json_encode(['success' => false, 'message' => 'Missing or invalid parameters']);
    exit();
}

if ($from_rdc === $to_rdc) {
    echo json_encode(['success' => false, 'message' => 'Source and destination RDCs must be different']);
    exit();
}

// 1. Check if source RDC has enough stock
$stmt = $conn->prepare("SELECT stock_on_hand, stock_allocated FROM inventory WHERE rdc_id = ? AND product_id = ?");
$stmt->bind_param("ss", $from_rdc, $product_id);
$stmt->execute();
$res = $stmt->get_result();
$inv = $res->fetch_assoc();

if (!$inv || ($inv['stock_on_hand'] - $inv['stock_allocated']) < $quantity) {
    echo json_encode(['success' => false, 'message' => 'Insufficient available stock at source RDC']);
    exit();
}

// 2. Create Transfer request
$stmt = $conn->prepare("INSERT INTO stock_transfers (from_rdc_id, to_rdc_id, product_id, quantity, status) VALUES (?, ?, ?, ?, 'Requested')");
$stmt->bind_param("sssi", $from_rdc, $to_rdc, $product_id, $quantity);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
?>
