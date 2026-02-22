<?php
// Data from src/components/dashboard/StatsCard.tsx and src/pages/Dashboard.tsx
$stats = [
    [
        'title' => "Today's Sales",
        'value' => "₱24,580",
        'change' => "+12.5% from yesterday",
        'changeType' => "positive",
        'icon' => "dollar-sign"
    ],
    [
        'title' => "Pending Orders",
        'value' => "23",
        'change' => "5 require attention",
        'changeType' => "neutral",
        'icon' => "clock"
    ],
    [
        'title' => "Completed Orders",
        'value' => "156",
        'change' => "+8% this week",
        'changeType' => "positive",
        'icon' => "shopping-cart"
    ],
    [
        'title' => "Active Customers",
        'value' => "1,247",
        'change' => "+32 new this month",
        'changeType' => "positive",
        'icon' => "users"
    ]
];

// Data from src/components/dashboard/RecentOrders.tsx
$recentOrders = [
    ['id' => "ORD-001", 'customer' => "John Smith", 'product' => "Custom Jersey - Barcelona", 'amount' => "₱2,450", 'status' => "Processing"],
    ['id' => "ORD-002", 'customer' => "Maria Garcia", 'product' => "Team Uniform Set (12pcs)", 'amount' => "₱18,600", 'status' => "Completed"],
    ['id' => "ORD-003", 'customer' => "David Lee", 'product' => "Sublimation Shirt - Lakers", 'amount' => "₱850", 'status' => "Pending"],
    ['id' => "ORD-004", 'customer' => "Anna Cruz", 'product' => "Corporate Polo Shirt (50pcs)", 'amount' => "₱25,000", 'status' => "Ready"],
    ['id' => "ORD-005", 'customer' => "Mike Johnson", 'product' => "Custom Jersey - Bulls", 'amount' => "₱1,200", 'status' => "Processing"],
];

// Data from src/components/dashboard/BestSellers.tsx
$bestSellers = [
    ['name' => "NBA Lakers Jersey", 'sales' => 156, 'revenue' => "₱132,600", 'trend' => "+12%"],
    ['name' => "Barcelona Home Kit", 'sales' => 143, 'revenue' => "₱178,750", 'trend' => "+8%"],
    ['name' => "Custom Team Uniform", 'sales' => 89, 'revenue' => "₱267,000", 'trend' => "+23%"],
    ['name' => "Bulls Classic Jersey", 'sales' => 78, 'revenue' => "₱66,300", 'trend' => "+5%"],
];

// Helper for status classes
function getStatusClass($status) {
    $map = [
        'Pending' => "status-pending",
        'Processing' => "status-processing",
        'Completed' => "status-completed",
        'Ready' => "bg-accent/10 text-accent border-accent/20",
        'Cancelled' => "status-cancelled",
    ];
    return $map[$status] ?? "";
}

// Helper for initials
function getInitials($name) {
    $parts = explode(" ", $name);
    $initials = "";
    foreach ($parts as $part) {
        $initials .= $part[0];
    }
    return strtoupper($initials);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - PrintShop Pro</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="stylesheet" href="css/admin_dashboard.css">
    
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        border: "hsl(var(--border))",
                        input: "hsl(var(--input))",
                        ring: "hsl(var(--ring))",
                        background: "hsl(var(--background))",
                        foreground: "hsl(var(--foreground))",
                        primary: {
                            DEFAULT: "hsl(var(--primary))",
                            foreground: "hsl(var(--primary-foreground))",
                        },
                        secondary: {
                            DEFAULT: "hsl(var(--secondary))",
                            foreground: "hsl(var(--secondary-foreground))",
                        },
                        destructive: {
                            DEFAULT: "hsl(var(--destructive))",
                            foreground: "hsl(var(--destructive-foreground))",
                        },
                        muted: {
                            DEFAULT: "hsl(var(--muted))",
                            foreground: "hsl(var(--muted-foreground))",
                        },
                        accent: {
                            DEFAULT: "hsl(var(--accent))",
                            foreground: "hsl(var(--accent-foreground))",
                        },
                        card: {
                            DEFAULT: "hsl(var(--card))",
                            foreground: "hsl(var(--card-foreground))",
                        },
                        sidebar: {
                            DEFAULT: "hsl(var(--sidebar-background))",
                            foreground: "hsl(var(--sidebar-foreground))",
                            primary: "hsl(var(--sidebar-primary))",
                            'primary-foreground': "hsl(var(--sidebar-primary-foreground))",
                            accent: "hsl(var(--sidebar-accent))",
                            'accent-foreground': "hsl(var(--sidebar-accent-foreground))",
                            border: "hsl(var(--sidebar-border))",
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-background text-foreground antialiased min-h-screen flex">

    <aside class="fixed left-0 top-0 z-40 h-screen w-64 bg-sidebar border-r border-sidebar-border flex flex-col transition-transform lg:translate-x-0 -translate-x-full" id="sidebar">
        <div class="flex items-center gap-3 px-6 py-5 border-b border-sidebar-border">
            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-sidebar-primary">
                <i data-lucide="printer" class="h-5 w-5 text-sidebar-primary-foreground"></i>
            </div>
            <div>
                <h1 class="text-lg font-bold text-sidebar-accent-foreground">PrintShop</h1>
                <p class="text-xs text-sidebar-foreground">Management System</p>
            </div>
        </div>

        <nav class="flex-1 overflow-y-auto py-4 px-3">
            <ul class="space-y-1">
                <?php
                $menuItems = [
                    ['icon' => 'layout-dashboard', 'label' => 'Dashboard', 'active' => true, 'link' => 'admin_dashboard.php'],
                    ['icon' => 'shopping-cart', 'label' => 'Orders', 'active' => false, 'link' => 'app/orders.php'],
                    ['icon' => 'package', 'label' => 'Products', 'active' => false, 'link' => 'admin/products.php'],
                    ['icon' => 'calculator', 'label' => 'Pricing', 'active' => false, 'link' => 'admin/pricing.php'],
                    ['icon' => 'trending-up', 'label' => 'Sales Reports', 'active' => false, 'link' => 'admin/sales_reports.php'],
                    ['icon' => 'users', 'label' => 'Customers', 'active' => false, 'link' => 'admin/customers.php'],
                    ['icon' => 'message-square', 'label' => 'Messages', 'active' => false, 'link' => 'admin/messages.php'],
                    ['icon' => 'bell', 'label' => 'Notifications', 'active' => false, 'link' => 'admin/notifications.php'],
                ];
                
                foreach ($menuItems as $item): 
                    $activeClass = $item['active'] 
                        ? "bg-sidebar-primary text-sidebar-primary-foreground shadow-accent" 
                        : "text-sidebar-foreground hover:bg-sidebar-accent hover:text-sidebar-accent-foreground";
                ?>
                <li>
                    <a href="<?php echo $item['link']; ?>" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition-all duration-200 <?php echo $activeClass; ?>">
                        <i data-lucide="<?php echo $item['icon']; ?>" class="h-5 w-5 flex-shrink-0"></i>
                        <span><?php echo $item['label']; ?></span>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <div class="border-t border-sidebar-border p-3">
            <ul class="space-y-1 mb-4">
                <li>
                    <a href="#" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-sidebar-foreground hover:bg-sidebar-accent hover:text-sidebar-accent-foreground transition-all duration-200">
                        <i data-lucide="settings" class="h-5 w-5 flex-shrink-0"></i>
                        <span>Settings</span>
                    </a>
                </li>
                <li>
                    <button class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-sidebar-foreground hover:bg-sidebar-accent hover:text-sidebar-accent-foreground transition-all duration-200" id="signOutBtn">
                        <i data-lucide="log-out" class="h-5 w-5 flex-shrink-0"></i>
                        <span>Sign Out</span>
                    </button>
                </li>
            </ul>

            <div class="flex items-center gap-3 rounded-lg bg-sidebar-accent p-3">
                <div class="h-9 w-9 rounded-full bg-sidebar-primary flex items-center justify-center text-sm font-semibold text-sidebar-primary-foreground">
                    AD
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-sidebar-accent-foreground truncate">Admin User</p>
                    <p class="text-xs text-sidebar-foreground truncate">admin@printshop.com</p>
                </div>
            </div>
        </div>
    </aside>

    <div class="flex-1 lg:pl-64 flex flex-col min-w-0">
        <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-border bg-background/95 backdrop-blur px-6">
            <div class="flex items-center gap-4">
                <button id="mobile-menu-btn" class="lg:hidden p-2 -ml-2 rounded-lg hover:bg-secondary">
                    <i data-lucide="menu" class="h-5 w-5"></i>
                </button>
                <div>
                    <h1 class="text-xl font-semibold text-foreground">Dashboard</h1>
                    <p class="text-sm text-muted-foreground">Welcome back, Admin</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <div class="relative hidden md:block">
                    <i data-lucide="search" class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground"></i>
                    <input 
                        type="text" 
                        placeholder="Search orders, products..."
                        class="w-64 pl-9 h-9 rounded-md bg-secondary border-0 text-sm focus:ring-1 focus:ring-accent outline-none"
                    >
                </div>

                <button class="relative h-9 w-9 flex items-center justify-center rounded-md hover:bg-secondary">
                    <i data-lucide="bell" class="h-5 w-5"></i>
                    <span class="absolute top-1 right-1 h-3 w-3 rounded-full bg-accent"></span>
                </button>
            </div>
        </header>

        <main class="p-6 space-y-6">
            
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <?php foreach ($stats as $stat): 
                    $textColor = match($stat['changeType']) {
                        'positive' => 'text-success',
                        'negative' => 'text-destructive',
                        default => 'text-muted-foreground'
                    };
                ?>
                <div class="bg-card rounded-xl border border-border p-5 card-hover">
                    <div class="flex items-start justify-between">
                        <div class="space-y-3">
                            <p class="text-sm font-medium text-muted-foreground"><?php echo $stat['title']; ?></p>
                            <p class="text-2xl font-bold text-card-foreground"><?php echo $stat['value']; ?></p>
                            <?php if($stat['change']): ?>
                                <p class="text-sm font-medium <?php echo $textColor; ?>"><?php echo $stat['change']; ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-accent/10">
                            <i data-lucide="<?php echo $stat['icon']; ?>" class="h-5 w-5 text-accent"></i>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="grid lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 bg-card rounded-xl border border-border p-5">
                    <div class="mb-6">
                        <h3 class="font-semibold text-card-foreground">Weekly Sales</h3>
                        <p class="text-sm text-muted-foreground mt-1">Revenue performance this week</p>
                    </div>
                    <div class="h-[280px] w-full relative">
                        <canvas id="salesChart"></canvas>
                    </div>
                </div>

                <div class="bg-card rounded-xl border border-border overflow-hidden">
                    <div class="p-5 border-b border-border">
                        <div class="flex items-center gap-2">
                            <i data-lucide="trending-up" class="h-5 w-5 text-accent"></i>
                            <h3 class="font-semibold text-card-foreground">Best Sellers</h3>
                        </div>
                        <p class="text-sm text-muted-foreground mt-1">This month's top products</p>
                    </div>
                    <div class="p-4 space-y-4">
                        <?php foreach ($bestSellers as $index => $item): ?>
                        <div class="flex items-center gap-4">
                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-accent/10 text-sm font-bold text-accent">
                                <?php echo $index + 1; ?>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-medium text-card-foreground truncate"><?php echo $item['name']; ?></p>
                                <p class="text-sm text-muted-foreground"><?php echo $item['sales']; ?> sold</p>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold text-card-foreground"><?php echo $item['revenue']; ?></p>
                                <p class="text-sm text-[#22c55e]"><?php echo $item['trend']; ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="p-4 border-t border-border bg-secondary/30">
                        <div class="flex items-center gap-2 text-sm text-muted-foreground">
                            <i data-lucide="star" class="h-4 w-4 text-[#fbbf24]"></i>
                            <span>Customers also ordered: <span class="text-foreground font-medium">Matching Shorts</span></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-card rounded-xl border border-border overflow-hidden">
                <div class="p-5 border-b border-border">
                    <h3 class="font-semibold text-card-foreground">Recent Orders</h3>
                    <p class="text-sm text-muted-foreground mt-1">Latest customer orders</p>
                </div>
                <div class="divide-y divide-border">
                    <?php foreach ($recentOrders as $order): ?>
                    <div class="flex items-center justify-between p-4 hover:bg-secondary/50 transition-colors">
                        <div class="flex items-center gap-4">
                            <div class="h-10 w-10 rounded-lg bg-secondary flex items-center justify-center text-sm font-medium text-foreground">
                                <?php echo getInitials($order['customer']); ?>
                            </div>
                            <div>
                                <p class="font-medium text-card-foreground"><?php echo $order['customer']; ?></p>
                                <p class="text-sm text-muted-foreground"><?php echo $order['product']; ?></p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <p class="font-semibold text-card-foreground"><?php echo $order['amount']; ?></p>
                            <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent <?php echo getStatusClass($order['status']); ?>">
                                <?php echo $order['status']; ?>
                            </span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="p-4 border-t border-border">
                    <button class="text-sm font-medium text-accent hover:text-accent/80 transition-colors">
                        View all orders →
                    </button>
                </div>
            </div>

            <!-- Add link to products page from dashboard -->
            <div class="bg-card rounded-xl border border-border overflow-hidden">
                <div class="p-5 border-b border-border">
                    <div class="flex items-center gap-2">
                        <i data-lucide="package" class="h-5 w-5 text-accent"></i>
                        <h3 class="font-semibold text-card-foreground">Products</h3>
                        <a href="admin/products.php" class="ml-auto text-sm font-medium text-accent hover:text-accent/80 transition-colors">View All Products →</a>
                    </div>
                    <p class="text-sm text-muted-foreground mt-1">Current product stock</p>
                </div>
                <div class="divide-y divide-border">
                    <?php foreach ($adminProducts as $prod): ?>
                    <div class="flex items-center justify-between p-4 hover:bg-secondary/50 transition-colors">
                        <div class="flex items-center gap-3">
                            <span class="font-bold text-lg text-card-foreground"><?php echo htmlspecialchars($prod['name']); ?></span>
                        </div>
                        <div class="text-sm text-muted-foreground">
                            Stock: <span class="font-semibold text-primary"><?php echo $prod['stock']; ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
        </main>
    </div>

    <script src="js/script.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const signOutBtn = document.getElementById('signOutBtn');
        if (signOutBtn) {
            signOutBtn.addEventListener('click', function(e) {
                e.preventDefault();
                fetch('admin_logout.php', { method: 'POST' })
                    .then(() => window.location.href = 'admin_login.php')
                    .catch(() => window.location.href = 'admin_login.php');
            });
        }
    });
    </script>
</body>
</html>