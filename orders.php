<?php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders - PrintShop Admin</title>
    <link rel="stylesheet" href="../css/admin_dashboard.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="css/app.css">
</head>
<body class="bg-background text-foreground antialiased">
    <div class="flex h-screen bg-background">
        <!-- Sidebar -->
        <aside id="sidebar" class="fixed left-0 top-0 z-40 h-screen w-64 bg-sidebar border-r border-sidebar-border flex flex-col transition-transform duration-300 lg:translate-x-0 -translate-x-full">
            <div class="flex items-center gap-3 px-6 py-5 border-b border-sidebar-border">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-sidebar-primary">
                    <i data-lucide="printer" class="h-5 w-5 text-sidebar-primary-foreground"></i>
                </div>
                <div>
                    <h1 class="text-lg font-bold text-sidebar-accent-foreground">PrintShop</h1>
                    <p class="text-xs text-sidebar-foreground">Admin Panel</p>
                </div>
            </div>

            <nav class="flex-1 overflow-y-auto py-4 px-3">
                <ul class="space-y-1">
                    <li><a href="index.php" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-sidebar-foreground hover:bg-sidebar-accent hover:text-sidebar-accent-foreground transition-all"><i data-lucide="layout-dashboard" class="h-5 w-5"></i><span>Dashboard</span></a></li>
                    <li><a href="orders.php" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium bg-sidebar-primary text-sidebar-primary-foreground transition-all"><i data-lucide="shopping-cart" class="h-5 w-5"></i><span>Orders</span></a></li>
                    <li><a href="products.php" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-sidebar-foreground hover:bg-sidebar-accent hover:text-sidebar-accent-foreground transition-all"><i data-lucide="package" class="h-5 w-5"></i><span>Products</span></a></li>
                    <li><a href="sales-reports.php" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-sidebar-foreground hover:bg-sidebar-accent hover:text-sidebar-accent-foreground transition-all"><i data-lucide="trending-up" class="h-5 w-5"></i><span>Sales Reports</span></a></li>
                    <li><a href="customers.php" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-sidebar-foreground hover:bg-sidebar-accent hover:text-sidebar-accent-foreground transition-all"><i data-lucide="users" class="h-5 w-5"></i><span>Customers</span></a></li>
                    <li><a href="messages.php" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-sidebar-foreground hover:bg-sidebar-accent hover:text-sidebar-accent-foreground transition-all"><i data-lucide="message-square" class="h-5 w-5"></i><span>Messages</span></a></li>
                    <li><a href="notifications.php" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-sidebar-foreground hover:bg-sidebar-accent hover:text-sidebar-accent-foreground transition-all"><i data-lucide="bell" class="h-5 w-5"></i><span>Notifications</span><span class="ml-auto bg-accent text-accent-foreground text-xs rounded-full px-2 py-0.5">3</span></a></li>
                </ul>
            </nav>

            <div class="border-t border-sidebar-border p-3 space-y-2">
                <a href="settings.php" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-sidebar-foreground hover:bg-sidebar-accent hover:text-sidebar-accent-foreground transition-all"><i data-lucide="settings" class="h-5 w-5"></i><span>Settings</span></a>
                <a href="../logout.php" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-sidebar-foreground hover:bg-sidebar-accent hover:text-sidebar-accent-foreground transition-all"><i data-lucide="log-out" class="h-5 w-5"></i><span>Sign Out</span></a>
                <div class="mt-4 border-t border-sidebar-border pt-4 flex items-center gap-3 rounded-lg bg-sidebar-accent p-3">
                    <div class="h-9 w-9 rounded-full bg-sidebar-primary flex items-center justify-center text-sm font-semibold text-sidebar-primary-foreground">AD</div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-sidebar-accent-foreground truncate">Admin User</p>
                        <p class="text-xs text-sidebar-foreground truncate">admin@printshop.com</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 lg:pl-64 flex flex-col min-w-0">
            <!-- Header -->
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-border bg-background/95 backdrop-blur px-6">
                <div class="flex items-center gap-4">
                    <button id="mobile-menu-btn" class="lg:hidden p-2 -ml-2 rounded-lg hover:bg-secondary"><i data-lucide="menu" class="h-5 w-5"></i></button>
                    <div>
                        <h1 class="text-xl font-semibold text-foreground">Orders</h1>
                        <p class="text-sm text-muted-foreground">Manage customer orders</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="relative hidden md:block">
                        <i data-lucide="search" class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground"></i>
                        <input type="text" placeholder="Search orders..." class="w-64 pl-9 h-9 rounded-md bg-secondary border-0 text-sm focus:ring-1 focus:ring-accent outline-none" id="searchInput">
                    </div>
                    <button id="addOrderBtn" class="flex items-center gap-2 rounded-lg bg-accent text-accent-foreground px-4 py-2 text-sm font-medium hover:opacity-90 transition-opacity">
                        <i data-lucide="plus" class="h-4 w-4"></i> New Order
                    </button>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="flex-1 overflow-auto p-6">
                <!-- Filters -->
                <div class="mb-6 flex gap-2 flex-wrap">
                    <select id="statusFilter" class="rounded-lg border border-border bg-card px-3 py-2 text-sm focus:ring-1 focus:ring-accent outline-none">
                        <option value="">All Status</option>
                        <option value="pending">Pending</option>
                        <option value="processing">Processing</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                    <select id="paymentFilter" class="rounded-lg border border-border bg-card px-3 py-2 text-sm focus:ring-1 focus:ring-accent outline-none">
                        <option value="">All Payment Status</option>
                        <option value="paid">Paid</option>
                        <option value="unpaid">Unpaid</option>
                    </select>
                </div>

                <!-- Orders Table -->
                <div class="bg-card rounded-xl border border-border overflow-hidden shadow-sm">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="border-b border-border bg-secondary/30">
                                <tr>
                                    <th class="px-6 py-4 text-left font-semibold text-foreground">Order ID</th>
                                    <th class="px-6 py-4 text-left font-semibold text-foreground">Customer</th>
                                    <th class="px-6 py-4 text-left font-semibold text-foreground">Product</th>
                                    <th class="px-6 py-4 text-left font-semibold text-foreground">Amount</th>
                                    <th class="px-6 py-4 text-left font-semibold text-foreground">Status</th>
                                    <th class="px-6 py-4 text-left font-semibold text-foreground">Payment</th>
                                    <th class="px-6 py-4 text-left font-semibold text-foreground">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border" id="ordersTable"></tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Modal for Order Details -->
    <div id="orderModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm">
        <div class="bg-card rounded-xl border border-border max-w-2xl w-full mx-4 max-h-screen overflow-y-auto">
            <div class="flex items-center justify-between border-b border-border p-6">
                <h2 class="text-xl font-semibold text-foreground" id="modalTitle">Order Details</h2>
                <button onclick="closeOrderModal()" class="p-2 hover:bg-secondary rounded-lg transition-colors">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>
            <div class="p-6 space-y-6" id="modalContent"></div>
        </div>
    </div>

    <script src="js/orders.js"></script>
</body>
</html>