<?php
require_once 'db_config.php';
$conn = get_db_connection();
$result = $conn->query("SELECT user_id, name, email, role, rdc_id FROM users");
while ($row = $result->fetch_assoc()) {
    echo "ID: {$row['user_id']} | Name: {$row['name']} | Email: {$row['email']} | Role: {$row['role']} | RDC: {$row['rdc_id']}\n";
}
?>
