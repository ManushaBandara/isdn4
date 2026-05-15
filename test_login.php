<?php
require_once 'db_config.php';
$conn = get_db_connection();
$email = 'rdc@isdn.lk';
$pass = 'isdn-rdc';

$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user_data = $result->fetch_assoc();

if ($user_data) {
    if (password_verify($pass, $user_data['password'])) {
        echo "Login Successful for {$email}\n";
    } else {
        echo "Login Failed for {$email}: Password mismatch\n";
    }
} else {
    echo "User not found\n";
}
?>
