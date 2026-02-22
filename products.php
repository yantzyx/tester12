<?php
require_once 'check_admin.php';
require_once '../db_conn.php';

$res = mysqli_query($conn, "SELECT product_id, sku, product_name, category, price, image_path, stock, created_at FROM product ORDER BY product_id ASC");
$products = [];
if ($res) {
    while ($r = mysqli_fetch_assoc($res)) $products[] = $r;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Manage Products - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>table{width:100%;border-collapse:collapse}th,td{padding:8px;border:1px solid #ddd;text-align:left}input[type=number]{width:6rem}</style>
    <script>
    async function updateStock(id){
        const input = document.getElementById('stock-'+id);
        const val = parseInt(input.value,10);
        if (isNaN(val) || val < 0) { alert('Stock must be 0 or more'); return; }
        const form = new FormData(); form.append('id', id); form.append('stock', val);
        const res = await fetch('update_stock.php', { method: 'POST', body: form });
        const data = await res.json();
        if (data.success) {
            alert('Stock updated');
            document.getElementById('stock-display-'+id).innerText = val;
        } else {
            alert('Update failed: ' + (data.message||'unknown'));
        }
    }
    </script>
</head>
<body>
    <div style="max-width:1000px;margin:2rem auto;padding:1rem">
        <h1>Products</h1>
        <p><a href="setup_products.php">Run setup / re-seed products</a></p>
        <table>
            <thead>
                <tr><th>ID</th><th>SKU</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Image</th><th>Updated</th></tr>
            </thead>
            <tbody>
            <?php if (empty($products)): ?>
                <tr><td colspan="8">No products found.</td></tr>
            <?php else: foreach ($products as $p): ?>
                <tr>
                    <td><?php echo $p['product_id']; ?></td>
                    <td><?php echo htmlspecialchars($p['sku']); ?></td>
                    <td><?php echo htmlspecialchars($p['product_name']); ?></td>
                    <td><?php echo htmlspecialchars($p['category']); ?></td>
                    <td>₱<?php echo number_format($p['price'],2); ?></td>
                    <td>
                        <span id="stock-display-<?php echo $p['product_id']; ?>"><?php echo (int)$p['stock']; ?></span>
                        <input id="stock-<?php echo $p['product_id']; ?>" type="number" min="0" value="<?php echo (int)$p['stock']; ?>">
                        <button onclick="updateStock(<?php echo $p['product_id']; ?>)">Save</button>
                    </td>
                    <td><?php if ($p['image_path']): ?><img src="<?php echo htmlspecialchars($p['image_path']); ?>" style="height:40px"><?php else: ?>-<?php endif; ?></td>
                    <td><?php echo $p['created_at']; ?></td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
