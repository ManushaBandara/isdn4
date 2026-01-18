<?php
// Mock Data Central Repository

$PRODUCTS = [
    ['id' => 'p1', 'name' => 'Premium Basmati Rice', 'category' => 'Packaged Foods', 'price' => 1200, 'stock' => 450, 'image' => 'https://picsum.photos/seed/rice/300/300'],
    ['id' => 'p2', 'name' => 'Organic Coconut Oil', 'category' => 'Packaged Foods', 'price' => 850, 'stock' => 120, 'image' => 'https://picsum.photos/seed/oil/300/300'],
    ['id' => 'p3', 'name' => 'Ceylon Black Tea', 'category' => 'Beverages', 'price' => 450, 'stock' => 890, 'image' => 'https://picsum.photos/seed/tea/300/300'],
    ['id' => 'p4', 'name' => 'Natural Mineral Water', 'category' => 'Beverages', 'price' => 120, 'stock' => 2400, 'image' => 'https://picsum.photos/seed/water/300/300'],
    ['id' => 'p5', 'name' => 'Eco Dishwash Liquid', 'category' => 'Home Cleaning', 'price' => 380, 'stock' => 560, 'image' => 'https://picsum.photos/seed/soap/300/300'],
    ['id' => 'p6', 'name' => 'Herbal Toothpaste', 'category' => 'Personal Care', 'price' => 220, 'stock' => 1100, 'image' => 'https://picsum.photos/seed/toothpaste/300/300'],
];

$RECENT_ORDERS = [
    ['id' => '#ORD-4829', 'date' => 'Oct 12, 2024', 'status' => 'Delivered', 'total' => 'LKR 45,200', 'color' => 'bg-celadon-100 text-celadon-700'],
    ['id' => '#ORD-4931', 'date' => 'Oct 14, 2024', 'status' => 'Processing', 'total' => 'LKR 12,800', 'color' => 'bg-blue-100 text-blue-700'],
    ['id' => '#ORD-4955', 'date' => 'Oct 15, 2024', 'status' => 'In Transit', 'total' => 'LKR 31,500', 'color' => 'bg-purple-100 text-purple-700'],
];

$ALL_ORDERS = [
    ['id' => '#4912', 'date' => 'Oct 15', 'customer' => 'Keells Super', 'rdc' => 'Northern', 'status' => 'Processing', 'total' => 85000, 'color' => 'text-blue-600 bg-blue-50'],
    ['id' => '#4910', 'date' => 'Oct 14', 'customer' => 'Arpico Central', 'rdc' => 'Central', 'status' => 'Delivered', 'total' => 124000, 'color' => 'text-celadon-600 bg-celadon-50'],
    ['id' => '#4908', 'date' => 'Oct 14', 'customer' => 'Small Reseller A', 'rdc' => 'Western', 'status' => 'Dispatched', 'total' => 12000, 'color' => 'text-purple-600 bg-purple-50'],
    ['id' => '#4905', 'date' => 'Oct 12', 'customer' => 'Cargills Food', 'rdc' => 'Southern', 'status' => 'Pending', 'total' => 450000, 'color' => 'text-amber-600 bg-amber-50'],
];

$CATEGORIES = ['Packaged Foods', 'Beverages', 'Home Cleaning', 'Personal Care'];

$RDCS = [
    ['id' => 'rdc-n', 'name' => 'Northern RDC', 'region' => 'North'],
    ['id' => 'rdc-s', 'name' => 'Southern RDC', 'region' => 'South'],
    ['id' => 'rdc-e', 'name' => 'Eastern RDC', 'region' => 'East'],
    ['id' => 'rdc-w', 'name' => 'Western RDC', 'region' => 'West'],
    ['id' => 'rdc-c', 'name' => 'Central RDC (HQ)', 'region' => 'Central'],
];
?>
