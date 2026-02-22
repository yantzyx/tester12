<?php
// add_to_orders.php - AJAX endpoint to add an item to the customer's orders
session_start();
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once '../db_conn.php';
    $customer_id = $_SESSION['user_id'];
    $product_id = $_POST['product_id'] ?? '';
    $product_name = $_POST['product_name'] ?? '';
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    $price = isset($_POST['price']) ? (float)$_POST['price'] : 0;
    $final_price = $price * $quantity;
    if ($product_id && $product_name && $quantity > 0 && $price >= 0) {
        $sql = "INSERT INTO customer_orders (customer_id, product_id, product_name, quantity, price, status) VALUES (?, ?, ?, ?, ?, 'In Cart')";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('issid', $customer_id, $product_id, $product_name, $quantity, $final_price);
        $stmt->execute();
        $stmt->close();
        // Decrease stock in product table
        $updateStockSql = "UPDATE product SET stock = stock - ? WHERE product_id = ? AND stock >= ?";
        $updateStockStmt = $conn->prepare($updateStockSql);
        $updateStockStmt->bind_param('isi', $quantity, $product_id, $quantity);
        $updateStockStmt->execute();
        $updateStockStmt->close();
        // Check if AJAX request
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            echo json_encode(['success' => true]);
        } else {
            // Not AJAX, redirect to orders page
            header('Location: customer_orders.php');
            exit;
        }
    } else {
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            echo json_encode(['success' => false, 'message' => 'Invalid data']);
        } else {
            header('Location: customer_orders.php?error=invalid');
            exit;
        }
    }
    exit;
}
echo json_encode(['success' => false, 'message' => 'Invalid request']);
