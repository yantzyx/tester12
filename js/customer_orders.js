// customer_orders.js - Handles any future JS for the orders page
// Currently empty, but you can add AJAX or interactivity here if needed.

// Function to reload the orders table via AJAX
function reloadOrdersTable() {
    const container = document.getElementById('ordersTableContainer');
    if (!container) return;
    fetch('customer_orders.php')
        .then(response => response.text())
        .then(html => {
            // Extract only the orders table from the response
            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = html;
            const newTable = tempDiv.querySelector('#ordersTableContainer');
            if (newTable) {
                container.innerHTML = newTable.innerHTML;
            }
        });
}

// Example: Call reloadOrdersTable() after adding an item via AJAX in your add_to_orders.js or similar file.
// You can also expose this function globally if needed.
window.reloadOrdersTable = reloadOrdersTable;
