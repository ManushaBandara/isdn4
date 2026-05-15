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
// Standardized passwords for demo ease: isdn-cust, isdn-rdc, isdn-log, isdn-ho
$pw_cust = password_hash('isdn-cust', PASSWORD_DEFAULT);
$pw_rdc = password_hash('isdn-rdc', PASSWORD_DEFAULT);
$pw_log = password_hash('isdn-log', PASSWORD_DEFAULT);
$pw_ho = password_hash('isdn-ho', PASSWORD_DEFAULT);

$users = [
    // Primary Demo Accounts
    ['Lanka Retailers (Auth)', 'customer@isdn.lk', $pw_cust, 'CUSTOMER', null],
    ['RDC Manager (Auth)', 'rdc@isdn.lk', $pw_rdc, 'RDC_STAFF', 'rdc-c'],
    ['Logistics Lead (Auth)', 'logistics@isdn.lk', $pw_log, 'LOGISTICS', null],
    ['HO Executive (Auth)', 'ho@isdn.lk', $pw_ho, 'HEAD_OFFICE', null],
    
    // Additional Sri Lankan Users
    ['Pathum Nissanka', 'pathum@isdn.lk', $pw_cust, 'CUSTOMER', null],
    ['Chamari Athapaththu', 'chamari@isdn.lk', $pw_cust, 'CUSTOMER', null],
    ['Wanindu Hasaranga', 'wanindu@isdn.lk', $pw_rdc, 'RDC_STAFF', 'rdc-w'],
    ['Dasun Shanaka', 'dasun@isdn.lk', $pw_rdc, 'RDC_STAFF', 'rdc-s'],
    ['Kumar Sangakkara', 'kumar@isdn.lk', $pw_ho, 'HEAD_OFFICE', null],
    ['Mahela Jayawardene', 'mahela@isdn.lk', $pw_log, 'LOGISTICS', null]
];

foreach ($users as $user) {
    $stmt = $conn->prepare("INSERT INTO users (name, email, password, role, rdc_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $user[0], $user[1], $user[2], $user[3], $user[4]);
    $stmt->execute();
}

// 3.5 Seed Categories
$categories = ['Packaged Foods', 'Beverages', 'Home Cleaning', 'Personal Care', 'Snacks & Biscuits'];
foreach ($categories as $cat) {
    $stmt = $conn->prepare("INSERT IGNORE INTO categories (name) VALUES (?)");
    $stmt->bind_param("s", $cat);
    $stmt->execute();
}

// 4. Seed Products
$products = [
    ['p1', 'Premium Basmati Rice 5kg', 1, 1200, 'https://picsum.photos/seed/rice/300/300'],
    ['p2', 'Organic Coconut Oil 500ml', 1, 850, 'https://picsum.photos/seed/oil/300/300'],
    ['p3', 'Ceylon Green Tea 100g', 2, 450, 'https://picsum.photos/seed/tea/300/300'],
    ['p4', 'Sparkling Mineral Water', 2, 120, 'https://picsum.photos/seed/water/300/300'],
    ['p5', 'Multi-Surface Cleaner', 3, 380, 'https://picsum.photos/seed/soap/300/300'],
    ['p6', 'Sensitive Toothpaste 75g', 4, 220, 'https://picsum.photos/seed/toothpaste/300/300'],
    ['p7', 'Assorted Biscuits 200g', 5, 250, 'https://picsum.photos/seed/biscuits/300/300'],
    ['p8', 'Milk Chocolate Bar 100g', 5, 180, 'https://picsum.photos/seed/chocolate/300/300'],
    ['p9', 'Laundry Detergent 1kg', 3, 650, 'https://picsum.photos/seed/detergent/300/300'],
    ['p10', 'Aloe Vera Shampoo 250ml', 4, 320, 'https://picsum.photos/seed/shampoo/300/300'],
    ['p11', 'Instant Coffee 100g', 2, 950, 'https://picsum.photos/seed/coffee/300/300'],
    ['p12', 'Whole Wheat Flour 1kg', 1, 150, 'https://picsum.photos/seed/flour/300/300']
];

foreach ($products as $p) {
    $stmt = $conn->prepare("INSERT IGNORE INTO products (product_id, name, category_id, price, image_url) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssids", $p[0], $p[1], $p[2], $p[3], $p[4]);
    $stmt->execute();
}

// 5. Seed Inventory Distribution
$rdc_ids = ['rdc-n', 'rdc-s', 'rdc-e', 'rdc-w', 'rdc-c'];
foreach ($products as $p) {
    foreach ($rdc_ids as $rdc) {
        $stock = rand(200, 1000);
        $alloc = 0;
        $stmt = $conn->prepare("INSERT IGNORE INTO inventory (product_id, rdc_id, stock_on_hand, stock_allocated) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssii", $p[0], $rdc, $stock, $alloc);
        $stmt->execute();
    }
}

// 6. Seed Drivers
$drivers = [
    ['Lasith Malinga', '0771112223', 'WP SL-9999', 10], // Linked to Mahela (id 10)
    ['Muttiah Muralidaran', '0773334445', 'WP SL-8888', 10],
    ['Rangana Herath', '0775556667', 'CP SL-7777', 10],
    ['Chaminda Vaas', '0777778889', 'SP SL-6666', 10]
];

foreach ($drivers as $d) {
    $stmt = $conn->prepare("INSERT INTO drivers (name, contact, vehicle_no, logistics_manager_id) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $d[0], $d[1], $d[2], $d[3]);
    $stmt->execute();
}

// 7. Seed Historical Activity (Orders, Invoices, Deliveries)
$statuses = ['Delivered', 'In Transit', 'Processing', 'Pending', 'Awaiting Payment'];
$customer_ids = [1, 5, 6]; // Primary and extra customers

for ($i = 0; $i < 40; $i++) {
    $cust_id = $customer_ids[array_rand($customer_ids)];
    $rdc_id = $rdc_ids[array_rand($rdc_ids)];
    $status = $statuses[array_rand($statuses)];
    $total = rand(5000, 50000);
    $days_ago = rand(0, 30);
    $date = date('Y-m-d H:i:s', strtotime("-$days_ago days"));
    
    // Order
    $stmt = $conn->prepare("INSERT INTO orders (customer_id, rdc_id, status, total_amount, order_date) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issds", $cust_id, $rdc_id, $status, $total, $date);
    $stmt->execute();
    $order_id = $conn->insert_id;
    
    // Order Items
    $prod = $products[array_rand($products)];
    $qty = rand(1, 10);
    $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isid", $order_id, $prod[0], $qty, $prod[3]);
    $stmt->execute();
    
    // Invoice
    $inv_status = ($status === 'Awaiting Payment') ? 'Unpaid' : 'Paid';
    $due = date('Y-m-d', strtotime($date . " +7 days"));
    $stmt = $conn->prepare("INSERT INTO invoices (order_id, amount, status, due_date, created_at) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("idsss", $order_id, $total, $inv_status, $due, $date);
    $stmt->execute();
    
    // Delivery (if Transit or Delivered)
    if ($status === 'In Transit' || $status === 'Delivered') {
        $driver = $drivers[array_rand($drivers)];
        $del_status = ($status === 'In Transit') ? 'On Route' : 'Delivered';
        $progress = ($status === 'Delivered') ? 100 : rand(10, 90);
        $lat = 6.9271 + (rand(-100, 100) / 1000);
        $lng = 79.8612 + (rand(-100, 100) / 1000);
        $driver_id = rand(1, 4); 
        $stmt = $conn->prepare("INSERT INTO deliveries (order_id, driver_id, driver_name, status, current_lat, current_lng, progress_pct) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iissddi", $order_id, $driver_id, $driver[0], $del_status, $lat, $lng, $progress);
        $stmt->execute();
    }
}

echo "Database reset complete. System populated with rich historical data and Sri Lankan names.";
?>
