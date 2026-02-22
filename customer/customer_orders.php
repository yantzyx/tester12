<?php
// customer_orders.php
// This file displays the current cart/orders for the customer dashboard (JS will update this via AJAX or include)

session_start();
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo '<div class="p-8 text-center text-muted-foreground">You must be logged in to view orders.</div>';
    exit;
}

require_once '../db_conn.php';

// Add this function to handle adding an order to the database
function addOrder($customer_id, $product_id, $product_name, $quantity, $price) {
    require dirname(__DIR__) . '/db_conn.php';
    $sql = "INSERT INTO customer_orders (customer_id, product_id, product_name, quantity, price, status) VALUES (?, ?, ?, ?, ?, 'In Cart')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('issid', $customer_id, $product_id, $product_name, $quantity, $price);
    $stmt->execute();
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Orders - Zian's Advertisment</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        border: "hsl(var(--border))",
                        input: "hsl(var(--input))",
                        ring: "hsl(var(--ring))",
                        background: "#f8fafc",
                        foreground: "#1e293b",
                        primary: {
                            DEFAULT: "#2563eb",
                            foreground: "#fff",
                        },
                        secondary: {
                            DEFAULT: "#f1f5f9",
                            foreground: "#64748b",
                        },
                        accent: {
                            DEFAULT: "#22d3ee",
                            foreground: "#0e7490",
                        },
                        card: {
                            DEFAULT: "#fff",
                            foreground: "#1e293b",
                        },
                        sidebar: {
                            DEFAULT: "#1e293b",
                            foreground: "#f1f5f9",
                            primary: "#2563eb",
                            'primary-foreground': "#fff",
                            accent: "#22d3ee",
                            'accent-foreground': "#0e7490",
                            border: "#334155",
                        }
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="../css/customer_dashboard.css">
    <link rel="stylesheet" href="../css/customer_orders.css">
</head>
<body class="bg-background text-foreground antialiased min-h-screen flex">
    <aside class="fixed left-0 top-0 z-40 h-screen w-64 bg-sidebar border-r border-sidebar-border flex flex-col transition-transform lg:translate-x-0 -translate-x-full" id="sidebar">
        <div class="flex items-center gap-3 px-6 py-5 border-b border-sidebar-border">
            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-sidebar-primary">
                <i data-lucide="shopping-cart" class="h-5 w-5 text-sidebar-primary-foreground"></i>
            </div>
            <div>
                <h1 class="text-lg font-bold text-sidebar-accent-foreground">Zian's Shop</h1>
                <p class="text-xs text-sidebar-foreground">Customer Panel</p>
            </div>
        </div>
        <nav class="flex-1 overflow-y-auto py-4 px-3">
            <ul class="space-y-1">
                <li>
                    <a href="customer_dashboard.php" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-sidebar-foreground hover:bg-sidebar-accent hover:text-sidebar-accent-foreground">
                        <i data-lucide="layout-dashboard" class="h-5 w-5"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="customer_orders.php" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium bg-sidebar-primary text-sidebar-primary-foreground shadow-accent">
                        <i data-lucide="shopping-cart" class="h-5 w-5"></i>
                        <span>Orders</span>
                    </a>
                </li>
                <li>
                    <a href="#settings" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-sidebar-foreground hover:bg-sidebar-accent hover:text-sidebar-accent-foreground">
                        <i data-lucide="settings" class="h-5 w-5"></i>
                        <span>Settings</span>
                    </a>
                </li>
            </ul>
        </nav>
        <div class="border-t border-sidebar-border p-3">
            <div class="flex items-center gap-3 rounded-lg bg-sidebar-accent p-3">
                <div class="h-9 w-9 rounded-full bg-sidebar-primary flex items-center justify-center text-sm font-semibold text-sidebar-primary-foreground">
                    <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-sidebar-accent-foreground truncate"><?php echo htmlspecialchars(ucfirst($_SESSION['username'])); ?></p>
                    <p class="text-xs text-sidebar-foreground truncate">Customer</p>
                </div>
            </div>
        </div>
    </aside>
    <div class="flex-1 lg:pl-64 flex flex-col min-w-0">
        <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-border bg-background/95 backdrop-blur px-6">
            <div class="flex items-center gap-4">
                <h1 class="text-xl font-semibold text-foreground">My Orders</h1>
            </div>
        </header>
        <main class="p-6 space-y-6">
            <div id="ordersContent">
                <?php
                $user_id = $_SESSION['user_id'];
                $sql = "SELECT * FROM customer_orders WHERE customer_id = ? ORDER BY created_at DESC";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param('i', $user_id);
                $stmt->execute();
                $result = $stmt->get_result();
                $orders = [];
                while ($row = $result->fetch_assoc()) {
                    $orders[$row['status']][] = $row;
                }
                $statuses = [
                    'In Cart' => ['label' => 'In Cart', 'icon' => '🛒', 'color' => 'bg-blue-100 text-blue-700'],
                    'Processing' => ['label' => 'Processing', 'icon' => '🔄', 'color' => 'bg-yellow-100 text-yellow-700'],
                    'Completed' => ['label' => 'Completed', 'icon' => '✅', 'color' => 'bg-green-100 text-green-700'],
                    'Cancelled' => ['label' => 'Cancelled', 'icon' => '❌', 'color' => 'bg-red-100 text-red-700'],
                ];
                $hasOrders = false;
                foreach ($statuses as $status => $info) {
                    if (!empty($orders[$status])) {
                        $hasOrders = true;
                        echo '<h2 class="text-lg font-bold mb-3 flex items-center gap-2">' . $info['icon'] . '<span>' . $info['label'] . '</span></h2>';
                        echo '<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">';
                        foreach ($orders[$status] as $row) {
                            echo '<div class="bg-card rounded-xl border border-border p-5 flex flex-col shadow-sm">';
                            echo '<div class="flex items-center justify-between mb-2">';
                            echo '<span class="text-xs font-semibold px-2 py-1 rounded ' . $info['color'] . '">' . $info['icon'] . ' ' . $info['label'] . '</span>';
                            echo '<span class="text-xs text-gray-400">' . htmlspecialchars($row['created_at']) . '</span>';
                            echo '</div>';
                            echo '<div class="font-bold text-lg text-primary mb-1">' . htmlspecialchars($row['product_name']) . '</div>';
                            echo '<div class="text-sm text-muted-foreground mb-2">Order ID: <span class="font-semibold">' . htmlspecialchars($row['id']) . '</span></div>';
                            echo '<div class="flex justify-between items-center mb-2">';
                            echo '<span class="text-sm">Qty: <span class="font-semibold">' . htmlspecialchars($row['quantity']) . '</span></span>';
                            echo '<span class="text-sm font-semibold text-blue-700">₱' . number_format($row['price'], 2) . '</span>';
                            echo '</div>';
                            echo '</div>';
                        }
                        echo '</div>';
                    }
                }
                if (!$hasOrders) {
                    echo '<div class="bg-white rounded-xl border border-gray-200 shadow-md overflow-x-auto p-4 mt-4 text-center text-gray-400">No orders yet</div>';
                }
                echo '<script src="../js/customer_orders.js"></script>';
                ?>
            </div>
        </main>
    </div>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>lucide.createIcons();</script>
</body>
</html>
