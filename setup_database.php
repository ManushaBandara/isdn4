<?php
require_once 'db_config.php';
$conn = get_db_connection();

// 1. Drop Tables (Reverse order for FKs)
$conn->query("SET FOREIGN_KEY_CHECKS = 0");
$drop_tables = ['deliveries', 'order_items', 'orders', 'inventory', 'users', 'products', 'categories', 'rdcs', 'invoices', 'stock_transfers', 'promotions', 'vendors', 'drivers'];
foreach ($drop_tables as $t) { $conn->query("DROP TABLE IF EXISTS $t"); }
$conn->query("SET FOREIGN_KEY_CHECKS = 1");

// 2. Create Tables
$tables = [
    "CREATE TABLE rdcs (
        rdc_id VARCHAR(10) PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        region VARCHAR(50),
        address TEXT
    )",
    "CREATE TABLE users (
        user_id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        role ENUM('CUSTOMER', 'RDC_STAFF', 'LOGISTICS', 'HEAD_OFFICE') NOT NULL,
        rdc_id VARCHAR(10) NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (rdc_id) REFERENCES rdcs(rdc_id)
    )",
    "CREATE TABLE drivers (
        driver_id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        contact VARCHAR(20),
        vehicle_no VARCHAR(20),
        logistics_manager_id INT,
        status ENUM('Available', 'On Duty', 'Offline') DEFAULT 'Available',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (logistics_manager_id) REFERENCES users(user_id)
    )",
    "CREATE TABLE categories (
        category_id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(50) NOT NULL
    )",
    "CREATE TABLE products (
        product_id VARCHAR(10) PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        category_id INT,
        price DECIMAL(10, 2) NOT NULL,
        image_url TEXT,
        FOREIGN KEY (category_id) REFERENCES categories(category_id)
    )",
    "CREATE TABLE inventory (
        id INT AUTO_INCREMENT PRIMARY KEY,
        product_id VARCHAR(10),
        rdc_id VARCHAR(10),
        stock_on_hand INT DEFAULT 0,
        stock_allocated INT DEFAULT 0,
        UNIQUE KEY (product_id, rdc_id),
        FOREIGN KEY (product_id) REFERENCES products(product_id),
        FOREIGN KEY (rdc_id) REFERENCES rdcs(rdc_id)
    )",
    "CREATE TABLE orders (
        order_id INT AUTO_INCREMENT PRIMARY KEY,
        customer_id INT,
        rdc_id VARCHAR(10),
        status ENUM('Awaiting Payment', 'Pending', 'Processing', 'Dispatched', 'In Transit', 'Delivered', 'Cancelled') DEFAULT 'Awaiting Payment',
        total_amount DECIMAL(12, 2) NOT NULL,
        order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        estimated_delivery DATE,
        FOREIGN KEY (customer_id) REFERENCES users(user_id),
        FOREIGN KEY (rdc_id) REFERENCES rdcs(rdc_id)
    )",
    "CREATE TABLE order_items (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_id INT,
        product_id VARCHAR(10),
        quantity INT NOT NULL,
        unit_price DECIMAL(10, 2) NOT NULL,
        FOREIGN KEY (order_id) REFERENCES orders(order_id),
        FOREIGN KEY (product_id) REFERENCES products(product_id)
    )",
    "CREATE TABLE deliveries (
        delivery_id INT AUTO_INCREMENT PRIMARY KEY,
        order_id INT,
        driver_id INT NULL,
        driver_name VARCHAR(100),
        status VARCHAR(50),
        current_lat DECIMAL(10, 8),
        current_lng DECIMAL(11, 8),
        progress_pct INT DEFAULT 0,
        FOREIGN KEY (order_id) REFERENCES orders(order_id),
        FOREIGN KEY (driver_id) REFERENCES drivers(driver_id)
    )",
    "CREATE TABLE invoices (
        invoice_id INT AUTO_INCREMENT PRIMARY KEY,
        order_id INT,
        amount DECIMAL(12, 2) NOT NULL,
        status ENUM('Unpaid', 'Paid', 'Overdue') DEFAULT 'Unpaid',
        due_date DATE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (order_id) REFERENCES orders(order_id)
    )",
    "CREATE TABLE stock_transfers (
        transfer_id INT AUTO_INCREMENT PRIMARY KEY,
        from_rdc_id VARCHAR(10),
        to_rdc_id VARCHAR(10),
        product_id VARCHAR(10),
        quantity INT NOT NULL,
        status ENUM('Requested', 'Approved', 'In Transit', 'Completed', 'Cancelled') DEFAULT 'Requested',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (from_rdc_id) REFERENCES rdcs(rdc_id),
        FOREIGN KEY (to_rdc_id) REFERENCES rdcs(rdc_id),
        FOREIGN KEY (product_id) REFERENCES products(product_id)
    )",
    "CREATE TABLE promotions (
        promo_id INT AUTO_INCREMENT PRIMARY KEY,
        code VARCHAR(20) UNIQUE NOT NULL,
        discount_pct INT NOT NULL,
        description TEXT,
        expiry_date DATE,
        status ENUM('Active', 'Expired', 'Disabled') DEFAULT 'Active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    "CREATE TABLE vendors (
        vendor_id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        category VARCHAR(50),
        contact_person VARCHAR(100),
        email VARCHAR(100),
        rating DECIMAL(2,1)
    )"
];

foreach ($tables as $sql) {
    if (!$conn->query($sql)) {
        die("Fatal Error creating table: " . $conn->error);
    }
}

// 2. Seed RDCs
$rdcs = [
    ['rdc-n', 'Northern RDC', 'North', '123 Northern St, Jaffna'],
    ['rdc-s', 'Southern RDC', 'South', '456 Southern Rd, Galle'],
    ['rdc-e', 'Eastern RDC', 'East', '789 Eastern Ave, Trincomalee'],
    ['rdc-w', 'Western RDC', 'West', '101 Western Blvd, Colombo'],
    ['rdc-c', 'Central RDC (HQ)', 'Central', 'HQ Towers, Kandy']
];

foreach ($rdcs as $rdc) {
    $stmt = $conn->prepare("INSERT INTO rdcs (rdc_id, name, region, address) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $rdc[0], $rdc[1], $rdc[2], $rdc[3]);
    $stmt->execute();
}

// 3. Seed Users
$pw_default = password_hash('password123', PASSWORD_DEFAULT);
$pw_user = password_hash('121212', PASSWORD_DEFAULT); // Matching user's preference

$users = [
    ['Example Customer', 'customer@example.com', $pw_default, 'CUSTOMER', null],
    ['RDC Manager', 'rdc@example.com', $pw_user, 'RDC_STAFF', 'rdc-c'],
    ['Logistics Lead', 'logistics@isdn.lk', $pw_default, 'LOGISTICS', null],
    ['HO Executive', 'ho@isdn.lk', $pw_default, 'HEAD_OFFICE', null]
];

foreach ($users as $user) {
    $stmt = $conn->prepare("INSERT INTO users (name, email, password, role, rdc_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $user[0], $user[1], $user[2], $user[3], $user[4]);
    $stmt->execute();
}

// 3.5 Seed Categories
$categories = [
    'Packaged Foods',
    'Beverages',
    'Home Cleaning',
    'Personal Care'
];

foreach ($categories as $cat) {
    $stmt = $conn->prepare("INSERT IGNORE INTO categories (name) VALUES (?)");
    $stmt->bind_param("s", $cat);
    $stmt->execute();
}

// 4. Seed Products
$products = [
    ['p1', 'Premium Basmati Rice', 1, 1200, 'https://picsum.photos/seed/rice/300/300'],
    ['p2', 'Organic Coconut Oil', 1, 850, 'https://picsum.photos/seed/oil/300/300'],
    ['p3', 'Ceylon Black Tea', 2, 450, 'https://picsum.photos/seed/tea/300/300'],
    ['p4', 'Natural Mineral Water', 2, 120, 'https://picsum.photos/seed/water/300/300'],
    ['p5', 'Eco Dishwash Liquid', 3, 380, 'https://picsum.photos/seed/soap/300/300'],
    ['p6', 'Herbal Toothpaste', 4, 220, 'https://picsum.photos/seed/toothpaste/300/300'],
];

foreach ($products as $p) {
    $stmt = $conn->prepare("INSERT IGNORE INTO products (product_id, name, category_id, price, image_url) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssids", $p[0], $p[1], $p[2], $p[3], $p[4]);
    $stmt->execute();
}

// 5. Seed Inventory Distribution (Initial random fill)
$rdc_ids = ['rdc-n', 'rdc-s', 'rdc-e', 'rdc-w', 'rdc-c'];
foreach ($products as $p) {
    foreach ($rdc_ids as $rdc) {
        $stock = rand(50, 500);
        $alloc = rand(0, 50);
        $stmt = $conn->prepare("INSERT IGNORE INTO inventory (product_id, rdc_id, stock_on_hand, stock_allocated) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssii", $p[0], $rdc, $stock, $alloc);
        $stmt->execute();
    }
}

// 6. Seed Vendors
$vendors = [
    ['Ceylon Foods Ltd', 'Packaged Foods', 'Bandara', 'info@ceylonfoods.lk', 4.8],
    ['Pure Sip Beverages', 'Beverages', 'Jayasinghe', 'pure@sip.lk', 4.5],
    ['EcoClean Industries', 'Home Cleaning', 'Fernando', 'contact@ecoclean.lk', 4.2],
];

foreach ($vendors as $v) {
    $stmt = $conn->prepare("INSERT INTO vendors (name, category, contact_person, email, rating) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssd", $v[0], $v[1], $v[2], $v[3], $v[4]);
    $stmt->execute();
}

// 7. Seed Drivers
$drivers = [
    ['Saman Kumara', '0771234567', 'WP BC-1234', 3], // 3 is usually the logistics manager ID in seed
    ['Sunil Perera', '0772345678', 'CP BC-5678', 3],
    ['Kamal Silva', '0773456789', 'SP BC-9012', 3]
];

foreach ($drivers as $d) {
    $stmt = $conn->prepare("INSERT INTO drivers (name, contact, vehicle_no, logistics_manager_id) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $d[0], $d[1], $d[2], $d[3]);
    $stmt->execute();
}

echo "Database tables created and schema ready!";
?>
