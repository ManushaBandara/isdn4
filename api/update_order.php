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

$order_id = $data['order_id'] ?? 0;
$new_status = $data['status'] ?? '';
$user_role = $_SESSION['user']['role'];

if (!$order_id || !$new_status) {
    echo json_encode(['success' => false, 'message' => 'Missing parameters']);
    exit();
}

// Basic validation of transitions based on role
$allowed = false;
if ($user_role === 'RDC_STAFF' && in_array($new_status, ['Processing', 'Dispatched'])) {
    $allowed = true;
} elseif ($user_role === 'LOGISTICS' && in_array($new_status, ['In Transit', 'Delivered'])) {
    $allowed = true;
} elseif ($user_role === 'HEAD_OFFICE') {
    $allowed = true;
}

if (!$allowed) {
    echo json_encode(['success' => false, 'message' => 'You do not have permission for this status transition']);
    exit();
}

$conn->begin_transaction();

try {
    // 1. Update order status
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
    $stmt->bind_param("si", $new_status, $order_id);
    $stmt->execute();

    // 2. Automate Logistics Trigger
    // If status is 'Dispatched', create an empty delivery record if not exists
    if ($new_status === 'Dispatched') {
        $check_del = $conn->prepare("SELECT delivery_id FROM deliveries WHERE order_id = ?");
        $check_del->bind_param("i", $order_id);
        $check_del->execute();
        if ($check_del->get_result()->num_rows === 0) {
            $lat = 6.9271 + (rand(-10, 10) / 100); 
            $lng = 79.8612 + (rand(-10, 10) / 100);
            $del_stmt = $conn->prepare("INSERT INTO deliveries (order_id, driver_name, status, current_lat, current_lng, progress_pct) VALUES (?, 'Unassigned', 'Pending Assignment', ?, ?, 0)");
            $del_stmt->bind_param("idd", $order_id, $lat, $lng);
            $del_stmt->execute();
        }
    }

    // 3. Validation and Status Resets for Logistics
    if (in_array($new_status, ['In Transit', 'Delivered', 'Cancelled'])) {
        // Check if driver is assigned
        $check_driver = $conn->prepare("SELECT driver_id FROM deliveries WHERE order_id = ?");
        $check_driver->bind_param("i", $order_id);
        $check_driver->execute();
        $del_data = $check_driver->get_result()->fetch_assoc();
        
        $driver_id = $del_data['driver_id'] ?? null;

        // Block 'In Transit' or 'Delivered' if no driver assigned
        if (in_array($new_status, ['In Transit', 'Delivered']) && !$driver_id) {
            $conn->rollback();
            echo json_encode(['success' => false, 'message' => 'Cannot proceed: No driver has been assigned to this delivery yet.']);
            exit();
        }

        if ($driver_id) {
            $del_status = ($new_status === 'Delivered') ? 'Delivered' : (($new_status === 'Cancelled') ? 'Cancelled' : 'Moving');
            $prog = ($new_status === 'Delivered') ? 100 : (($new_status === 'Cancelled') ? 0 : 25);
            
            $del_upd = $conn->prepare("UPDATE deliveries SET status = ?, progress_pct = ? WHERE order_id = ?");
            $del_upd->bind_param("sii", $del_status, $prog, $order_id);
            $del_upd->execute();

            // 4. Reset Driver Status to 'Available' if Delivered or Cancelled
            if ($new_status === 'Delivered' || $new_status === 'Cancelled') {
                $reset_driver = $conn->prepare("UPDATE drivers SET status = 'Available' WHERE driver_id = ?");
                $reset_driver->bind_param("i", $driver_id);
                $reset_driver->execute();
            }
        }
    }

    $conn->commit();
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
