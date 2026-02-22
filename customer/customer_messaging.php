<?php
// customer_messaging.php
require_once 'check_customer.php';
$customer_id = $_SESSION['user_id'];
require_once '../db_conn.php';

// Handle new message post
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message'])) {
    $msg = trim($_POST['message']);
    if ($msg !== '') {
        $stmt = $conn->prepare("INSERT INTO customer_messages (customer_id, message, sent_at) VALUES (?, ?, NOW())");
        $stmt->bind_param('is', $customer_id, $msg);
        $stmt->execute();
        $stmt->close();
    }
    header('Location: customer_messaging.php');
    exit;
}
// Fetch messages
$sql = "SELECT * FROM customer_messages WHERE customer_id = ? ORDER BY sent_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $customer_id);
$stmt->execute();
$res = $stmt->get_result();
$messages = [];
while ($row = $res->fetch_assoc()) {
    $messages[] = $row;
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Messages - Zian's Advertisment</title>
    <link rel="stylesheet" href="../css/customer_dashboard.css">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-background text-foreground min-h-screen">
    <div class="max-w-xl mx-auto mt-10 bg-white rounded shadow p-6">
        <h2 class="text-xl font-bold mb-4">Messages</h2>
        <form method="post" class="mb-6 flex gap-2">
            <input type="text" name="message" class="flex-1 border rounded px-3 py-2" placeholder="Type your message..." required />
            <button type="submit" class="bg-primary text-white px-4 py-2 rounded">Send</button>
        </form>
        <div class="space-y-3">
            <?php foreach ($messages as $msg): ?>
                <div class="p-3 rounded bg-gray-100">
                    <div class="text-sm text-gray-700"><?php echo htmlspecialchars($msg['message']); ?></div>
                    <div class="text-xs text-gray-400 mt-1"><?php echo htmlspecialchars($msg['sent_at']); ?></div>
                </div>
            <?php endforeach; ?>
            <?php if (empty($messages)): ?>
                <div class="text-gray-400 text-sm">No messages yet.</div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
