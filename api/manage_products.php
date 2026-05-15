<?php
require_once '../db_config.php';

header('Content-Type: application/json');
session_start();

$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;

// 1. Authenticate (Head Office Only)
if (!$user || $user['role'] !== 'HEAD_OFFICE') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Access Denied']);
    exit;
}

$conn = get_db_connection();

function ensure_column_exists($conn, $table, $column, $definition) {
    $check = $conn->query("SHOW COLUMNS FROM $table LIKE '$column'");
    if ($check->num_rows == 0) {
        $conn->query("ALTER TABLE $table ADD COLUMN $column $definition");
    }
}

// 2. Lazy Migration: Ensure new columns exist
// We assume 'product_id' is the primary key. 'sku' will be a display field or secondary identifier.
ensure_column_exists($conn, 'products', 'sku', 'VARCHAR(50)');
ensure_column_exists($conn, 'products', 'brand', 'VARCHAR(100)');
ensure_column_exists($conn, 'products', 'carton_qty', 'INT DEFAULT 1');
ensure_column_exists($conn, 'products', 'description', 'TEXT');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update') {
        $id = $_POST['product_id'];
        $name = $_POST['name'];
        $sku = $_POST['sku'];
        $category = $_POST['category']; // Need to resolve ID ideally, but assuming text for now or simple update
        $brand = $_POST['brand'];
        $price = floatval($_POST['price']);
        $carton_qty = intval($_POST['carton_qty']);
        
        $image_url = $_POST['image_url'];

        // Handle File Upload
        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../assets/images/products/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            
            $fileExt = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            
            if (in_array($fileExt, $allowed)) {
                $fileName = "prod_" . time() . "_" . uniqid() . "." . $fileExt;
                $destPath = $uploadDir . $fileName;
                
                if (move_uploaded_file($_FILES['image_file']['tmp_name'], $destPath)) {
                    // Update image path to be relative for frontend
                    $image_url = 'assets/images/products/' . $fileName;
                }
            }
        }

        // Handle Category ID mapping (Simple implementation: Update name directly or assuming logic)
        // Since original schema uses category_id, we might need to find it. 
        // For this demo, let's assume we update the 'Category' if we can, or just focus on price/image.
        // Actually, if we change category text, we should find the ID.
        // Let's create the category if strict mode, or just ignore for now if too complex to create categories on fly.
        // We will TRY to update category_id.
        $stmt_cat = $conn->prepare("SELECT category_id FROM categories WHERE name = ?");
        $stmt_cat->bind_param("s", $category);
        $stmt_cat->execute();
        $res_cat = $stmt_cat->get_result();
        $cat_id = null;
        if ($row = $res_cat->fetch_assoc()) {
            $cat_id = $row['category_id'];
        } else {
             // Create category?
             $stmt_new = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
             $stmt_new->bind_param("s", $category);
             $stmt_new->execute();
             $cat_id = $conn->insert_id;
        }

        // Update Product Query
        // Note: Using prepared statements for security
        $sql = "UPDATE products SET 
                name = ?, 
                sku = ?, 
                category_id = ?, 
                brand = ?, 
                price = ?, 
                carton_qty = ?, 
                image_url = ? 
                WHERE product_id = ?";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssisdiss", $name, $sku, $cat_id, $brand, $price, $carton_qty, $image_url, $id);

        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => $stmt->error]);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
}
?>
