<?php
session_start();
require_once '../db_config.php';
header('Content-Type: application/json');

$conn = get_db_connection();
$data = json_decode(file_get_contents('php://input'), true);
$code = strtoupper($data['code'] ?? '');

if (!$code) {
    echo json_encode(['success' => false, 'message' => 'No code provided']);
    exit();
}

$stmt = $conn->prepare("SELECT * FROM promotions WHERE code = ? AND status = 'Active' AND expiry_date >= CURDATE()");
$stmt->bind_param("s", $code);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows > 0) {
    $promo = $res->fetch_assoc();
    echo json_encode([
        'success' => true, 
        'discount_pct' => $promo['discount_pct'],
        'message' => 'Promo applied: ' . $promo['discount_pct'] . '% discount!'
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid or expired promo code']);
}
?>
