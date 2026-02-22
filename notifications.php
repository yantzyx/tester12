<?php
include '../db_conn.php';

$sql = "SELECT * FROM notification ORDER BY created_at DESC";
$result = $conn->query($sql);
$notifications = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $notifications[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Notifications</title>
    <link rel="stylesheet" href="../css/admin_dashboard.css">
</head>
<body>
    <div class="container mx-auto p-6">
        <h1 class="text-2xl font-bold mb-4">Notifications</h1>
        <div class="bg-white rounded shadow p-4">
            <?php if (count($notifications) > 0): ?>
                <ul class="divide-y divide-gray-200">
                    <?php foreach ($notifications as $notif): ?>
                        <li class="py-3 flex justify-between items-center">
                            <div>
                                <span class="font-semibold">Notification #<?php echo $notif['notification_id']; ?></span>
                                <p class="text-sm text-gray-700 mt-1"><?php echo htmlspecialchars($notif['message']); ?></p>
                                <span class="text-xs text-gray-400"><?php echo $notif['created_at']; ?></span>
                            </div>
                            <span class="px-2 py-1 rounded text-xs <?php echo $notif['is_read'] ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700'; ?>">
                                <?php echo $notif['is_read'] ? 'Read' : 'Unread'; ?>
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="text-gray-500">No notifications found.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>