<?php
/**
 * One-time setup script to create `products` table and seed initial products.
 * Protected by admin auth — include this file and visit from admin account to run.
 */
require_once 'check_admin.php';
require_once '../db_conn.php';

// Create products table
$ddl = "CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sku VARCHAR(50) UNIQUE,
    name VARCHAR(150) NOT NULL,
    category VARCHAR(100),
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    image_path VARCHAR(255),
    stock INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)
ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if (!mysqli_query($conn, $ddl)) {
    die('Failed to create products table: ' . mysqli_error($conn));
}

// Seed products (use INSERT ... ON DUPLICATE KEY UPDATE to be idempotent)
$products = [
    ['sku'=>'P001','name'=>'Tarp','category'=>'tarp','price'=>750,'image'=>'../img/tarp.jpg','stock'=>5],
    ['sku'=>'P002','name'=>'Sticker','category'=>'sticker','price'=>15,'image'=>'../img/sticker.jpg','stock'=>50],
    ['sku'=>'P003','name'=>'Clear Sticker','category'=>'sticker','price'=>20,'image'=>'../img/clear_sticker.jpg','stock'=>30],
    ['sku'=>'P004','name'=>'Sublimation','category'=>'sublimation','price'=>250,'image'=>'../img/sublimation.jpg','stock'=>10],
    ['sku'=>'P005','name'=>'DTF Print','category'=>'dtf','price'=>180,'image'=>'../img/dtf.jpg','stock'=>8],
    ['sku'=>'P006','name'=>'Mugs','category'=>'mugs','price'=>220,'image'=>'../img/mugs.jpg','stock'=>12],
    ['sku'=>'P007','name'=>'Cut Outs','category'=>'cutouts','price'=>95,'image'=>'../img/cutouts.jpg','stock'=>20],
    ['sku'=>'P008','name'=>'Sintra','category'=>'sintra','price'=>1200,'image'=>'../img/sintra.jpg','stock'=>2],
];

foreach ($products as $p) {
    $sku = mysqli_real_escape_string($conn, $p['sku']);
    $name = mysqli_real_escape_string($conn, $p['name']);
    $cat = mysqli_real_escape_string($conn, $p['category']);
    $price = (float)$p['price'];
    $img = mysqli_real_escape_string($conn, $p['image']);
    $stock = (int)$p['stock'];
    $sql = "INSERT INTO products (sku,name,category,price,image_path,stock) VALUES ('$sku','$name','$cat',$price,'$img',$stock)
            ON DUPLICATE KEY UPDATE name=VALUES(name), category=VALUES(category), price=VALUES(price), image_path=VALUES(image_path), stock=VALUES(stock)";
    if (!mysqli_query($conn, $sql)) {
        echo "Failed to insert $sku: " . mysqli_error($conn) . "<br>";
    }
}

echo "Products table created and seeded successfully. <a href=\"products.php\">Manage Products</a>";

?>
