<?php
// Styled admin sidebar using Tailwind utility classes and project variables
?>
<aside class="admin-sidebar fixed inset-y-0 left-0 w-64 bg-sidebar text-sidebar-foreground border-r border-sidebar-border flex flex-col">
    <div class="px-6 py-6 flex items-center gap-3 border-b border-sidebar-border">
        <div class="h-10 w-10 rounded-lg bg-accent/10 flex items-center justify-center text-accent font-bold">PS</div>
        <div>
            <div class="text-sm font-semibold">PrintShop</div>
            <div class="text-xs text-sidebar-muted">Management System</div>
        </div>
    </div>

    <nav class="flex-1 overflow-auto px-2 py-4">
        <ul class="space-y-1">
            <li>
                <a href="dashboard.php" class="nav-link flex items-center gap-3 px-3 py-2 rounded-md text-sm hover:bg-sidebar-accent hover:text-sidebar-accent-foreground">
                    <svg class="h-5 w-5 text-sidebar-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M3 13h8V3H3v10zM13 21h8V11h-8v10zM13 3v6h8V3h-8zM3 21h8v-6H3v6z"/></svg>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="orders.php" class="nav-link flex items-center gap-3 px-3 py-2 rounded-md text-sm hover:bg-sidebar-accent hover:text-sidebar-accent-foreground">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M3 7h18M3 12h18M3 17h18"/></svg>
                    <span>Orders</span>
                </a>
            </li>
            <li>
                <a href="products.php" class="nav-link flex items-center gap-3 px-3 py-2 rounded-md text-sm hover:bg-sidebar-accent hover:text-sidebar-accent-foreground">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></svg>
                    <span>Products</span>
                </a>
            </li>
            <li>
                <a href="setup_products.php" class="nav-link flex items-center gap-3 px-3 py-2 rounded-md text-sm hover:bg-sidebar-accent hover:text-sidebar-accent-foreground">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 8v4l3 3"/><circle cx="12" cy="12" r="10"/></svg>
                    <span>Setup Products</span>
                </a>
            </li>
        </ul>
    </nav>

    <div class="px-4 pb-6">
        <div class="border-t border-sidebar-border pt-4">
            <a href="settings.php" class="flex items-center gap-3 px-3 py-2 rounded-md text-sm hover:bg-sidebar-accent hover:text-sidebar-accent-foreground">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 8v4l3 3"/><circle cx="12" cy="12" r="10"/></svg>
                <span>Settings</span>
            </a>
            <a href="../logout.php" class="flex items-center gap-3 mt-2 px-3 py-2 rounded-md text-sm hover:bg-sidebar-accent hover:text-sidebar-accent-foreground">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M16 17l5-5-5-5M21 12H9"/><path d="M3 21V3"/></svg>
                <span>Sign Out</span>
            </a>
        </div>

        <div class="mt-4 bg-sidebar-accent/5 p-3 rounded-lg flex items-center gap-3">
            <div class="h-9 w-9 rounded-full bg-accent flex items-center justify-center text-white font-semibold">AD</div>
            <div class="text-sm">
                <div class="font-medium">Admin User</div>
                <div class="text-xs text-sidebar-muted">admin@printshop.com</div>
            </div>
        </div>
    </div>
</aside>
