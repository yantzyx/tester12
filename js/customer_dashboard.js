// Customer dashboard client-side logic: cart, checkout, SMS subscribe
(function(){
    const cartKey = 'zians_cart_v1';
    const cartButton = document.getElementById('cartButton');
    const cartCount = document.getElementById('cartCount');
    const cartModal = document.getElementById('cartModal');
    const cartItemsEl = document.getElementById('cartItems');
    const cartTotalEl = document.getElementById('cartTotal');
    const closeCart = document.getElementById('closeCart');
    const checkoutBtn = document.getElementById('checkoutBtn');
    const checkoutModal = document.getElementById('checkoutModal');
    const cancelCheckout = document.getElementById('cancelCheckout');
    const confirmPayment = document.getElementById('confirmPayment');
    const paymentDetails = document.getElementById('paymentDetails');
    const subscribeSms = document.getElementById('subscribeSms');
    const smsPhone = document.getElementById('smsPhone');

    function getCart(){
        try{ return JSON.parse(localStorage.getItem(cartKey)) || []; }catch(e){return []}
    }
    function saveCart(cart){ localStorage.setItem(cartKey, JSON.stringify(cart)); renderCartCount(); }
    function renderCartCount(){ const c = getCart().reduce((s,i)=>s+i.qty,0); cartCount.textContent = c; }

    function addToCart(item){
        const cart = getCart();
        const existing = cart.find(i=>i.id===item.id);
        if(existing){ existing.qty += 1; } else { cart.push(Object.assign({qty:1},item)); }
        saveCart(cart);
        showNotification('Added to cart');
    }

    function renderCart(){
        const cart = getCart();
        if(cart.length===0){ cartItemsEl.innerHTML = '<div style="padding:1rem;color:#999;">Your cart is empty</div>'; cartTotalEl.textContent = '₱0'; return; }
        cartItemsEl.innerHTML = '';
        let total = 0;
        cart.forEach(i=>{
            total += i.price * i.qty;
            const row = document.createElement('div');
            row.className = 'cart-item';
            row.innerHTML = `
                <div class="cart-item-info"><strong>${escapeHtml(i.name)}</strong><div style="font-size:0.9rem;color:#bbb;">₱${numberFormat(i.price)} x ${i.qty}</div></div>
                <div class="cart-item-actions">
                    <button class="qty-decrease">-</button>
                    <span class="qty">${i.qty}</span>
                    <button class="qty-increase">+</button>
                    <button class="remove-item" style="margin-left:0.5rem;">Remove</button>
                </div>
            `;
            cartItemsEl.appendChild(row);
            row.querySelector('.qty-decrease').addEventListener('click', ()=>{ changeQty(i.id, -1); });
            row.querySelector('.qty-increase').addEventListener('click', ()=>{ changeQty(i.id, 1); });
            row.querySelector('.remove-item').addEventListener('click', ()=>{ removeItem(i.id); });
        });
        cartTotalEl.textContent = '₱' + numberFormat(total);
    }

    function changeQty(id, delta){
        const cart = getCart();
        const it = cart.find(i=>i.id===id);
        if(!it) return;
        it.qty += delta;
        if(it.qty < 1) it.qty = 1;
        saveCart(cart);
        renderCart();
    }

    function removeItem(id){
        let cart = getCart();
        cart = cart.filter(i=>i.id!==id);
        saveCart(cart);
        renderCart();
    }

    function numberFormat(n){ return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); }
    function escapeHtml(s){ return String(s).replace(/[&<>"']/g, function(c){ return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":"&#39;"}[c]; }); }

    // Add to cart buttons
    document.querySelectorAll('.add-to-cart').forEach(btn=>{
        btn.addEventListener('click', function(){
            const id = this.dataset.id; const name = this.dataset.name; const price = parseFloat(this.dataset.price);
            addToCart({id,name,price});
        });
    });

    // Send AJAX request to add to orders
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.add-to-cart').forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                const price = parseFloat(this.getAttribute('data-price'));
                // Send AJAX request to add to orders
                fetch('customer/add_to_orders.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `product_id=${encodeURIComponent(id)}&product_name=${encodeURIComponent(name)}&quantity=1&price=${encodeURIComponent(price)}`
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        alert(`${name} added to orders!`);
                    } else {
                        alert('Failed to add to orders: ' + (data.message || 'Unknown error'));
                    }
                })
                .catch(() => alert('Error adding to orders.'));
            });
        });
    });

    // Cart button
    cartButton.addEventListener('click', function(){ cartModal.style.display='block'; renderCart(); cartModal.setAttribute('aria-hidden','false'); });
    closeCart.addEventListener('click', function(){ cartModal.style.display='none'; cartModal.setAttribute('aria-hidden','true'); });

    checkoutBtn.addEventListener('click', function(){ cartModal.style.display='none'; checkoutModal.style.display='block'; checkoutModal.setAttribute('aria-hidden','false'); renderPaymentDetails(); });
    cancelCheckout.addEventListener('click', function(){ checkoutModal.style.display='none'; checkoutModal.setAttribute('aria-hidden','true'); });

    function renderPaymentDetails(){
        const method = document.querySelector('input[name=paymentMethod]:checked').value;
        if(method==='gcash'){
            paymentDetails.innerHTML = '<label>GCash Number</label><input id="gcashNumber" placeholder="09XXXXXXXXX" style="width:100%;padding:0.5rem;margin-top:0.25rem;" />';
        } else if(method==='debit'){
            paymentDetails.innerHTML = '<label>Card Number</label><input id="cardNumber" placeholder="1234 5678 9012 3456" style="width:100%;padding:0.5rem;margin-top:0.25rem;" />\n<label style="margin-top:0.5rem;display:block;">Expiry</label><input id="cardExpiry" placeholder="MM/YY" style="width:48%;padding:0.5rem;margin-top:0.25rem;display:inline-block;" /> <input id="cardCvc" placeholder="CVC" style="width:48%;padding:0.5rem;margin-top:0.25rem;display:inline-block;float:right;" />';
        } else {
            paymentDetails.innerHTML = '<div>Cash on Delivery selected. Please prepare payment upon delivery.</div>';
        }
    }

    document.querySelectorAll('input[name=paymentMethod]').forEach(r=>r.addEventListener('change', renderPaymentDetails));

    confirmPayment.addEventListener('click', function(){
        const cart = getCart();
        if(cart.length===0){ showNotification('Cart is empty'); return; }
        const method = document.querySelector('input[name=paymentMethod]:checked').value;
        // Simulate processing
        showNotification('Processing payment...');
        setTimeout(()=>{
            // clear cart
            localStorage.removeItem(cartKey);
            renderCartCount();
            renderCart();
            checkoutModal.style.display='none';
            checkoutModal.setAttribute('aria-hidden','true');
            showNotification('Order placed! Payment method: ' + method.toUpperCase());
        }, 900);
    });

    // SMS subscribe (simulated)
    if(subscribeSms){
        subscribeSms.addEventListener('click', function(){
            const phone = smsPhone.value.trim();
            if(!phone){ showNotification('Enter phone number to subscribe', true); return; }
            showNotification('Subscribed to SMS notifications: ' + phone);
            smsPhone.value = '';
        });
    }

    // Notification helper
    function showNotification(msg, isError=false){
        const n = document.createElement('div');
        n.className = 'notification';
        n.textContent = msg;
        n.style.cssText = 'position:fixed;bottom:20px;right:20px;padding:0.75rem 1rem;background:' + (isError? '#dc2626' : '#16a34a') + ';color:#fff;border-radius:6px;z-index:9999;';
        document.body.appendChild(n);
        setTimeout(()=>{ n.remove(); }, 3000);
    }

    // initialize
    renderCartCount();
})();
