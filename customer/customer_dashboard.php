<?php
/**
 * Customer Dashboard - Products, Cart, Categories, SMS notifications
 */
require_once 'check_customer.php';
$customer_id = $_SESSION['user_id'];
$customer_username = $_SESSION['username'];

// Load products from DB; fall back to hardcoded list if table doesn't exist or query fails
require_once '../db_conn.php';
$products = [];
$sql = "SELECT product_id, product_name, description, unit, is_active, stock, price, img FROM product ORDER BY product_id ASC";
$res = false;
try {
    $res = mysqli_query($conn, $sql);
} catch (Exception $e) {
    $res = false;
}
if ($res && mysqli_num_rows($res) > 0) {
    while ($row = mysqli_fetch_assoc($res)) {
        $products[] = [
            'id' => $row['product_id'],
            'name' => $row['product_name'],
            'price' => isset($row['price']) ? (float)$row['price'] : 0,
            'category' => $row['unit'],
            'img' => $row['img'] ? $row['img'] : '../img/placeholder.png',
            'stock' => isset($row['stock']) ? (int)$row['stock'] : 0
        ];
    }
} else {
    // fallback hardcoded products based on the image
    $products = [
        ['id'=>'1','name'=>'FULL SUB 2026','price'=>0,'category'=>'Full Sublimation','img'=>'../img/fullsub2026.jpg','stock'=>10],
        ['id'=>'2','name'=>'Full subli 2','price'=>0,'category'=>'Full Sublimation','img'=>'../img/fullsubli2.jpg','stock'=>36],
        ['id'=>'3','name'=>'Sash 25','price'=>0,'category'=>'Sash','img'=>'../img/sash25.jpg','stock'=>2],
        ['id'=>'4','name'=>'Cap 25','price'=>0,'category'=>'Cap','img'=>'../img/cap25.jpg','stock'=>1],
        ['id'=>'5','name'=>'Sintra 2','price'=>0,'category'=>'Sintra','img'=>'../img/sintra2.jpg','stock'=>2],
        ['id'=>'6','name'=>'Mug 2','price'=>0,'category'=>'Mug','img'=>'../img/mug2.jpg','stock'=>3],
        ['id'=>'7','name'=>'Sticker (Logo)','price'=>0,'category'=>'Sticker','img'=>'../img/sticker_logo.jpg','stock'=>56],
        ['id'=>'8','name'=>'C-Tarp25','price'=>0,'category'=>'Tarpaulin','img'=>'../img/c_tarp25.jpg','stock'=>25],
        ['id'=>'9','name'=>'Trophy / Plaque','price'=>0,'category'=>'Trophy','img'=>'../img/trophy_plaque.jpg','stock'=>95],
        ['id'=>'10','name'=>'Sintra','price'=>0,'category'=>'Sintra','img'=>'../img/sintra.jpg','stock'=>201],
        ['id'=>'11','name'=>'FPRRD','price'=>0,'category'=>'FPRRD','img'=>'../img/fprrd.jpg','stock'=>6],
        ['id'=>'12','name'=>'FullSubli','price'=>0,'category'=>'Full Sublimation','img'=>'../img/fullsubli.jpg','stock'=>154],
        ['id'=>'13','name'=>'Sticker','price'=>0,'category'=>'Sticker','img'=>'../img/sticker.jpg','stock'=>84],
        ['id'=>'14','name'=>'Tarpaulin','price'=>0,'category'=>'Tarpaulin','img'=>'../img/tarpaulin.jpg','stock'=>177],
        ['id'=>'15','name'=>'Campaignsticker','price'=>0,'category'=>'Sticker','img'=>'../img/campaignsticker.jpg','stock'=>3],
        ['id'=>'16','name'=>'Keychain','price'=>0,'category'=>'Keychain','img'=>'../img/keychain.jpg','stock'=>23],
        ['id'=>'17','name'=>'Tshirt Printing','price'=>0,'category'=>'Tshirt Printing','img'=>'../img/tshirt_printing.jpg','stock'=>576],
        ['id'=>'18','name'=>'Handy Fan','price'=>0,'category'=>'Handy Fan','img'=>'../img/handyfan.jpg','stock'=>12],
    ];
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Customer Dashboard - Zian's Advertisment</title>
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
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-background text-foreground antialiased min-h-screen flex">
    <aside class="fixed left-0 top-0 z-40 h-screen w-64 bg-sidebar border-r border-sidebar-border flex flex-col transition-transform lg:translate-x-0 -translate-x-full" id="sidebar">
        <div class="flex items-center gap-3 px-6 py-5 border-b border-sidebar-border">
            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-sidebar-primary">
                <i data-lucide="user" class="h-5 w-5 text-sidebar-primary-foreground"></i>
            </div>
            <div>
                <h1 class="text-lg font-bold text-sidebar-accent-foreground">Zian's Shop</h1>
                <p class="text-xs text-sidebar-foreground">Customer Panel</p>
            </div>
        </div>
        <nav class="flex-1 overflow-y-auto py-4 px-3">
            <ul class="space-y-1">
                <li>
                    <a href="customer_dashboard.php" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium bg-sidebar-primary text-sidebar-primary-foreground shadow-accent">
                        <i data-lucide="layout-dashboard" class="h-5 w-5"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="customer_orders.php" id="ordersSidebarLink" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-sidebar-foreground hover:bg-sidebar-accent hover:text-sidebar-accent-foreground">
                        <i data-lucide="shopping-cart" class="h-5 w-5"></i>
                        <span>Orders</span>
                    </a>
                </li>
                <li>
                    <a href="customer_messaging.php" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-sidebar-foreground hover:bg-sidebar-accent hover:text-sidebar-accent-foreground">
                        <i data-lucide="message-circle" class="h-5 w-5"></i>
                        <span>Messaging</span>
                    </a>
                </li>
                <li>
                    <a href="customer_payment.php" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-sidebar-foreground hover:bg-sidebar-accent hover:text-sidebar-accent-foreground">
                        <i data-lucide="credit-card" class="h-5 w-5"></i>
                        <span>Payment</span>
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
                    <?php echo strtoupper(substr($customer_username, 0, 1)); ?>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-sidebar-accent-foreground truncate"><?php echo htmlspecialchars(ucfirst($customer_username)); ?></p>
                    <p class="text-xs text-sidebar-foreground truncate">Customer</p>
                </div>
            </div>
        </div>
    </aside>
    <div class="flex-1 lg:pl-64 flex flex-col min-w-0">
        <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-border bg-background/95 backdrop-blur px-6">
            <div class="flex items-center gap-4">
                <h1 class="text-xl font-semibold text-foreground">Dashboard</h1>
                <p class="text-sm text-muted-foreground">Welcome, <?php echo htmlspecialchars(ucfirst($customer_username)); ?></p>
            </div>
            <div class="flex items-center gap-3">
                <button class="relative h-9 w-9 flex items-center justify-center rounded-md hover:bg-secondary" onclick="logout()">
                    <i data-lucide="log-out" class="h-5 w-5"></i>
                </button>
            </div>
        </header>
        <main class="p-6 space-y-6">
            <div id="dashboardContent">
                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    <?php foreach ($products as $p): ?>
                    <div class="bg-white dark:bg-[#23272f] rounded-2xl border border-gray-200 dark:border-gray-700 shadow-lg p-6 flex flex-col items-center transition-transform hover:scale-105 hover:shadow-2xl cursor-pointer group" data-product-id="<?php echo $p['id']; ?>" onclick="window.location.href='product_details.php?id=<?php echo $p['id']; ?>'">
                        <div class="relative w-32 h-32 mb-4 flex items-center justify-center">
                            <img src="<?php echo $p['img']; ?>" alt="<?php echo htmlspecialchars($p['name']); ?>" class="object-cover rounded-xl w-full h-full border-2 border-primary group-hover:border-accent transition-all" />
                        </div>
                        <h3 class="font-bold text-lg text-gray-900 dark:text-white mb-1 text-center group-hover:text-accent transition-colors"><?php echo htmlspecialchars($p['name']); ?></h3>
                        <div class="text-xs font-medium text-gray-500 dark:text-gray-400 mb-2 text-center"><?php echo ucfirst($p['category']); ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </main>
        <style>
        body { background: linear-gradient(135deg, #f8fafc 0%, #e0e7ef 100%); }
        .dark body { background: linear-gradient(135deg, #181c24 0%, #23272f 100%); }
        .bg-card { background: #fff; }
        .dark .bg-card { background: #23272f; }
        </style>
    </div>
    <script src="../js/customer_dashboard.js"></script>
    <script>
    // Cart logic
    let cart = [];
    let productStocks = {};
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize productStocks from DOM
        document.querySelectorAll('.add-to-cart').forEach(btn => {
            const id = btn.getAttribute('data-id');
            const stock = parseInt(btn.getAttribute('data-stock')) || 0;
            productStocks[id] = stock;
        });
        document.querySelectorAll('.add-to-cart').forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                const price = parseFloat(this.getAttribute('data-price'));
                const qtyInput = document.getElementById('qty_' + id);
                let qty = 1;
                if (qtyInput) {
                    qty = parseInt(qtyInput.value) || 1;
                }
                if (qty > productStocks[id]) {
                    alert('Not enough stock available!');
                    return;
                }
                addToCart({ id, name, price, qty });
                // Decrease stock in UI
                productStocks[id] -= qty;
                // Update stock text
                const card = document.querySelector('[data-product-id="' + id + '"]');
                if (card) {
                    const stockText = card.querySelector('.stock-text');
                    const qtyInputEl = card.querySelector('.qty-input');
                    const addBtn = card.querySelector('.add-to-cart');
                    if (stockText) stockText.textContent = 'Stock: ' + productStocks[id];
                    if (qtyInputEl) {
                        qtyInputEl.max = productStocks[id];
                        if (productStocks[id] <= 0) {
                            qtyInputEl.disabled = true;
                        }
                    }
                    if (productStocks[id] <= 0) {
                        // Show out of stock
                        let stockLabel = card.querySelector('.stock-label');
                        if (!stockLabel) {
                            stockLabel = document.createElement('div');
                            stockLabel.className = 'text-xs text-red-500 font-semibold mb-2 stock-label';
                            addBtn.insertAdjacentElement('beforebegin', stockLabel);
                        }
                        stockLabel.textContent = 'Out of stock';
                        addBtn.disabled = true;
                        addBtn.classList.add('opacity-50', 'cursor-not-allowed');
                    }
                }
            });
        });
    });
    function addToCart(product) {
        const existing = cart.find(item => item.id === product.id);
        if (existing) {
            existing.qty += product.qty;
        } else {
            cart.push({ ...product });
        }
        renderCart();
    }
    function renderCart() {
        if (!cart.length) return;
        let html = '<h3 class="text-lg font-semibold mb-2">Cart</h3><ul class="mb-4">';
        cart.forEach(item => {
            html += `<li class="flex justify-between items-center mb-2">
                <span>${item.name} x${item.qty}</span>
                <span class="font-bold text-primary">₱${(item.price * item.qty).toLocaleString()}</span>
            </li>`;
        });
        html += '</ul>';
        html += `<button id="proceedToOrders" class="bg-primary text-primary-foreground px-4 py-2 rounded w-full">Proceed to Orders</button>`;
        showModal(html);
        document.getElementById('proceedToOrders').onclick = async function() {
            // Send each cart item to add_to_orders.php
            for (const item of cart) {
                await fetch('add_to_orders.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `product_id=${encodeURIComponent(item.id)}&product_name=${encodeURIComponent(item.name)}&quantity=${item.qty}&price=${item.price}`
                });
            }
            closeModal();
            window.location.href = 'customer_orders.php';
        };
    }
    function showModal(content) {
        let modal = document.getElementById('cartModal');
        if (!modal) {
            modal = document.createElement('div');
            modal.id = 'cartModal';
            modal.className = 'fixed inset-0 bg-black/40 flex items-center justify-center z-50';
            modal.innerHTML = `<div class='bg-white rounded-lg p-6 min-w-[300px] relative'>
                <button onclick='closeModal()' class='absolute top-2 right-2 text-gray-400 hover:text-gray-700'>&times;</button>
                <div id='cartModalContent'></div>
            </div>`;
            document.body.appendChild(modal);
        }
        document.getElementById('cartModalContent').innerHTML = content;
        modal.style.display = 'flex';
    }
    function closeModal() {
        const modal = document.getElementById('cartModal');
        if (modal) modal.style.display = 'none';
    }
    function logout(){
        if(confirm('Are you sure you want to logout?')){
            fetch('../logout.php',{method:'POST'})
                .then(()=>location.href='/tester/customer_login.php')
                .catch(()=>location.href='/tester/customer_login.php');
        }
    }
    lucide.createIcons();
    </script>
</body>
</html>
