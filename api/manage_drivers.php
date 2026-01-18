<?php
// api/manage_drivers.php
session_start();
require_once '../db_config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] !== 'LOGISTICS' && $_SESSION['user']['role'] !== 'HEAD_OFFICE')) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$conn = get_db_connection();
$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['action'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid data']);
    exit();
}

if ($data['action'] === 'add') {
    $name = $data['name'];
    $contact = $data['contact'];
    $vno = $data['vehicle_no'];
    $manager_id = $_SESSION['user']['id'];

    $stmt = $conn->prepare("INSERT INTO drivers (name, contact, vehicle_no, logistics_manager_id) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $name, $contact, $vno, $manager_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => "Database error: " . $conn->error]);
    }
} elseif ($data['action'] === 'delete') {
    $d_id = $data['driver_id'];
    $stmt = $conn->prepare("DELETE FROM drivers WHERE driver_id = ?");
    $stmt->bind_param("i", $d_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => "Could not delete driver (possibly assigned to deliveries)."]);
    }
} elseif ($data['action'] === 'assign') {
    $d_id = $data['driver_id'];
    $order_id = $data['order_id'];

    // Fetch driver name and vehicle for redundant storage in deliveries or just link
    $d_stmt = $conn->prepare("SELECT name FROM drivers WHERE driver_id = ?");
    $d_stmt->bind_param("i", $d_id);
    $d_stmt->execute();
    $d_name = $d_stmt->get_result()->fetch_assoc()['name'] ?? 'Unknown';

    $stmt = $conn->prepare("UPDATE deliveries SET driver_id = ?, driver_name = ? WHERE order_id = ?");
    $stmt->bind_param("isi", $d_id, $d_name, $order_id);
    
    if ($stmt->execute()) {
        // Also update driver status
        $conn->query("UPDATE drivers SET status = 'On Duty' WHERE driver_id = $d_id");
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => "Assignment failed."]);
    }
}
?>
