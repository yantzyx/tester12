<?php
// customer_payment.php
require_once 'check_customer.php';
$customer_id = $_SESSION['user_id'];
require_once '../db_conn.php';

// Fetch unpaid orders for this customer
$sql = "SELECT * FROM `order` WHERE customer_id = ? AND status = 'Pending'";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $customer_id);
$stmt->execute();
$res = $stmt->get_result();
$orders = [];
while ($row = $res->fetch_assoc()) {
    $orders[] = $row;
}
$stmt->close();

// Handle payment submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['payment_method'])) {
    $order_id = intval($_POST['order_id']);
    $method = $_POST['payment_method'];
    $ref = trim($_POST['reference'] ?? '');
    // Update order status to Paid (in `order` table)
    $stmt = $conn->prepare("UPDATE `order` SET status = 'Paid' WHERE order_id = ? AND customer_id = ?");
    $stmt->bind_param('ii', $order_id, $customer_id);
    $stmt->execute();
    $stmt->close();
    // Insert payment record (optional, if payment table exists)
    $stmt = $conn->prepare("INSERT INTO payment (order_id, payment_method, amount, payment_date, status) VALUES (?, ?, ?, NOW(), 'Completed')");
    $amount = 0;
    foreach ($orders as $o) { if ($o['order_id'] == $order_id) { $amount = $o['total_price'] ?? 0; break; } }
    $stmt->bind_param('isd', $order_id, $method, $amount);
    $stmt->execute();
    $stmt->close();
    header('Location: customer_payment.php?paid=1');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Payment - Zian's Advertisment</title>
    <link rel="stylesheet" href="../css/customer_dashboard.css">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-background text-foreground min-h-screen">
    <div class="max-w-xl mx-auto mt-10 bg-white rounded shadow p-6">
        <h2 class="text-xl font-bold mb-4">Pay for Your Orders</h2>
        <?php if (isset($_GET['paid'])): ?>
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">Payment successful!</div>
        <?php endif; ?>
        <?php if (empty($orders)): ?>
            <div class="text-gray-500">No unpaid orders found.</div>
        <?php else: ?>
            <form method="post" class="space-y-4">
                <label class="block">
                    <span class="font-semibold">Select Order:</span>
                    <select name="order_id" class="border rounded px-3 py-2 w-full" required>
                        <?php foreach ($orders as $order): ?>
                            <option value="<?php echo $order['order_id']; ?>">
                                Order #<?php echo $order['order_id']; ?> - ₱<?php echo number_format($order['total_price']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label class="block">
                    <span class="font-semibold">Payment Method:</span>
                    <select name="payment_method" class="border rounded px-3 py-2 w-full" required>
                        <option value="GCash">GCash</option>
                        <option value="Bank Transfer">Bank Transfer</option>
                        <option value="Cash">Cash</option>
                    </select>
                </label>
                <label class="block">
                    <span class="font-semibold">Reference Number (if applicable):</span>
                    <input type="text" name="reference" class="border rounded px-3 py-2 w-full" placeholder="GCash/Bank Ref # (optional for Cash)" />
                </label>
                <button type="submit" class="bg-primary text-white px-4 py-2 rounded">Submit Payment</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
