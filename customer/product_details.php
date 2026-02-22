<?php
// product_details.php - Show product details for customer
require_once '../db_conn.php';

// Get product ID from query string
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo '<h2>Product not found.</h2>';
    exit;
}
$product_id = (int)$_GET['id'];

// Fetch product from DB (only columns that exist)
$stmt = $conn->prepare('SELECT product_id, product_name, description, unit FROM product WHERE product_id = ? LIMIT 1');
$stmt->bind_param('i', $product_id);
$stmt->execute();
$result = $stmt->get_result();
if (!$result || $result->num_rows === 0) {
    echo '<h2>Product not found.</h2>';
    exit;
}
$p = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?php echo htmlspecialchars($p['product_name']); ?> - Product Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../css/customer_dashboard.css">
</head>
<body class="bg-background text-foreground antialiased min-h-screen flex flex-col items-center justify-center p-8">
    <div class="max-w-xl w-full bg-white dark:bg-[#23272f] rounded-2xl shadow-xl p-8 flex flex-col items-center">
        <img src="../img/placeholder.png" alt="<?php echo htmlspecialchars($p['product_name']); ?>" class="h-48 w-48 object-cover rounded-xl border-2 border-primary mb-6" />
        <h1 class="text-2xl font-bold mb-2 text-center text-gray-900 dark:text-white"><?php echo htmlspecialchars($p['product_name']); ?></h1>
        <div class="text-sm text-gray-500 dark:text-gray-400 mb-2">Category: <?php echo htmlspecialchars($p['unit']); ?></div>
        <div class="text-base text-gray-700 dark:text-gray-200 mb-4 text-center"><?php echo nl2br(htmlspecialchars($p['description'])); ?></div>
        <a href="customer_dashboard.php" class="mt-4 inline-block bg-accent text-accent-foreground px-6 py-2 rounded-lg font-semibold shadow hover:bg-accent/80 transition-colors text-sm">Back to Products</a>
    </div>
</body>
</html>
