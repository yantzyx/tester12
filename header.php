<?php
// Rich header with search and actions
?>
<header class="bg-card border-b border-border p-4 flex items-center justify-between sticky top-0 z-20">
    <div class="flex items-center gap-4">
        <button id="sidebarToggle" class="lg:hidden p-2 rounded-md hover:bg-secondary/50">☰</button>
        <h1 class="text-lg font-semibold">Dashboard</h1>
    </div>

    <div class="flex items-center gap-4 w-full max-w-2xl">
        <div class="flex-1">
            <div class="relative">
                <input type="search" placeholder="Search orders, products..." class="w-full rounded-lg border px-4 py-2 text-sm bg-secondary text-muted-foreground focus:outline-none focus:ring-2 focus:ring-accent" />
                <button class="absolute right-2 top-1/2 -translate-y-1/2 text-sm text-muted-foreground">🔍</button>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <button class="p-2 rounded-md hover:bg-secondary/50">🔔</button>
            <button class="p-2 rounded-md hover:bg-secondary/50">⚙️</button>
            <div class="flex items-center gap-2">
                <div class="h-8 w-8 rounded-full bg-accent text-white flex items-center justify-center">AD</div>
            </div>
        </div>
    </div>
</header>
