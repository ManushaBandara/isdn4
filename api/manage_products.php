<?php
// api/manage_products.php
session_start();
require_once '../db_config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'HEAD_OFFICE') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$conn = get_db_connection();
$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['action'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid data']);
    exit();
}

if ($data['action'] === 'update') {
    $p_id = $data['product_id'];
    $desc = $data['description'] ?? '';
    // Note: In a real app, 'image' might be a file upload, but here we update the URL string 
    // or handle file paths if passed. Assuming URL/path string for now.
    $image = $data['image'] ?? ''; 
    $price = $data['price'] ?? 0;

    // Check if product exists
    $check = $conn->prepare("SELECT product_id FROM products WHERE product_id = ?");
    $check->bind_param("i", $p_id);
    $check->execute();
    if ($check->get_result()->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Product not found']);
        exit();
    }

    // Prepare update query dynamically based on what's provided? 
    // Or just update all editable fields.
    // The requirement is "update images description like things".
    // Schema check: Does 'description' column exist? 
    // setup_database.php usually creates basic tables. Let's assume description column might NOT exist or needs adding.
    // Actually, looking at setup_database.php (from memory/previous view), products table has:
    // product_id, name, category_id, price, image_url, created_at.
    // It DOES NOT have 'description'. 
    
    // So, step 1 is to ALTER table if needed, OR I mistakenly recall. 
    // To be safe, I should check schema or just try to update known cols first.
    // Wait, the user specifically asked to "update description". I MUST ensure the column exists.
    // I will try to ALTER table via this script if it doesn't exist? No, better to do it in setup or a migration.
    // However, I can't easily run a migration script now without restarting/resetting DB or running a one-off.
    // I will add a check to add the column if missing, just for this dev environment convenience.
    
    // Check for description column
    $col_check = $conn->query("SHOW COLUMNS FROM products LIKE 'description'");
    if ($col_check->num_rows == 0) {
        $conn->query("ALTER TABLE products ADD COLUMN description TEXT AFTER image_url");
    }

    $stmt = $conn->prepare("UPDATE products SET description = ?, image_url = ?, price = ? WHERE product_id = ?");
    $stmt->bind_param("ssdi", $desc, $image, $price, $p_id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => "Database error: " . $conn->error]);
    }
}
?>
