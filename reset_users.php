<?php
require_once __DIR__ . '/db_config.php';

$conn = get_db_connection();

$confirm = $_GET['confirm'] ?? '';

if ($confirm !== 'RESET') {
    header('Content-Type: text/html; charset=utf-8');
    echo "<h2>Reset Users (Safety Check)</h2>";
    echo "<p>This will clear <strong>users</strong> and related FK data (drivers, orders, order_items, invoices, deliveries) to avoid foreign key errors.</p>";
    echo "<p>To run it, open: <code>/isdn4/reset_users.php?confirm=RESET</code></p>";
    echo "<hr>";
    echo "<p><strong>New logins after reset</strong></p>";
    echo "<ul>";
    echo "<li>customer@isdn.lk / customer-123456</li>";
    echo "<li>rdc@isdn.lk / rdc-121212</li>";
    echo "<li>logistics@isdn.lk / logistic-131313</li>";
    echo "<li>ho@isdn.lk / ho-111111</li>";
    echo "</ul>";
    exit;
}

$conn->query('SET FOREIGN_KEY_CHECKS = 0');

// These tables depend (directly or indirectly) on users.
$tablesToTruncate = [
    'deliveries',
    'invoices',
    'order_items',
    'orders',
    'drivers',
    'users',
];

foreach ($tablesToTruncate as $table) {
    if (!$conn->query("TRUNCATE TABLE `$table`")) {
        $conn->query('SET FOREIGN_KEY_CHECKS = 1');
        http_response_code(500);
        die("Failed to truncate {$table}: " . $conn->error);
    }
}

$conn->query('SET FOREIGN_KEY_CHECKS = 1');

// Seed users with requested passwords.
$pwCustomer = password_hash('customer-123456', PASSWORD_DEFAULT);
$pwRdc = password_hash('rdc-121212', PASSWORD_DEFAULT);
$pwLogistics = password_hash('logistic-131313', PASSWORD_DEFAULT);
$pwHo = password_hash('ho-111111', PASSWORD_DEFAULT);

$users = [
    ['Example Customer', 'customer@isdn.lk', $pwCustomer, 'CUSTOMER', null],
    ['RDC Manager', 'rdc@isdn.lk', $pwRdc, 'RDC_STAFF', 'rdc-c'],
    ['Logistics Lead', 'logistics@isdn.lk', $pwLogistics, 'LOGISTICS', null],
    ['HO Executive', 'ho@isdn.lk', $pwHo, 'HEAD_OFFICE', null],
];

$stmt = $conn->prepare('INSERT INTO users (name, email, password, role, rdc_id) VALUES (?, ?, ?, ?, ?)');
if (!$stmt) {
    http_response_code(500);
    die('Prepare failed: ' . $conn->error);
}

foreach ($users as $u) {
    $stmt->bind_param('sssss', $u[0], $u[1], $u[2], $u[3], $u[4]);
    if (!$stmt->execute()) {
        http_response_code(500);
        die('Insert user failed: ' . $conn->error);
    }
}

// Re-seed drivers (they reference the LOGISTICS user, which will be user_id = 3 after TRUNCATE).
$drivers = [
    ['Saman Kumara', '0771234567', 'WP BC-1234', 3],
    ['Sunil Perera', '0772345678', 'CP BC-5678', 3],
    ['Kamal Silva', '0773456789', 'SP BC-9012', 3],
];

$stmtDrivers = $conn->prepare('INSERT INTO drivers (name, contact, vehicle_no, logistics_manager_id) VALUES (?, ?, ?, ?)');
if ($stmtDrivers) {
    foreach ($drivers as $d) {
        $stmtDrivers->bind_param('sssi', $d[0], $d[1], $d[2], $d[3]);
        $stmtDrivers->execute();
    }
}

header('Content-Type: text/html; charset=utf-8');
echo '<h2>Users reset complete</h2>';
echo '<p>Log in using:</p>';
echo '<ul>';
echo '<li>customer@isdn.lk / customer-123456</li>';
echo '<li>rdc@isdn.lk / rdc-121212</li>';
echo '<li>logistics@isdn.lk / logistic-131313</li>';
echo '<li>ho@isdn.lk / ho-111111</li>';
echo '</ul>';
