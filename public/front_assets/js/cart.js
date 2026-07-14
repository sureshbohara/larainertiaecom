document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const addToCartUrl = window.APP_URLS.addToCart;
    

    document.querySelectorAll('.add_to_cart').forEach(button => {
        button.addEventListener('click', function (e) {
            if (this.classList.contains('btn-select-variant')) {
                return;
            }
            
            e.preventDefault();
            if (this.disabled) return;

            const productId = this.dataset.productId;
            const variantId = this.dataset.variantId || null; 
            const buttonElement = this;
            const originalText = buttonElement.innerText;
            
            buttonElement.disabled = true;
            buttonElement.innerText = 'Adding...';

            fetch(addToCartUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ 
                    product_id: productId,
                    variant_id: variantId 
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const desktopCount = document.getElementById('cart-count-desktop');
                    if (desktopCount) desktopCount.innerText = data.count;
                    const mobileCount = document.getElementById('cart-count-mobile');
                    if (mobileCount) mobileCount.innerText = data.count;

                    showToast('success', data.message || 'Product added to cart!', 'Success');

                    buttonElement.innerText = 'Added!';
                    buttonElement.classList.add('btn-success'); 
                    setTimeout(() => {
                        buttonElement.innerText = originalText;
                        buttonElement.disabled = false;
                        buttonElement.classList.remove('btn-success');
                    }, 1500);
                } else {
                    showToast('error', data.message || 'Failed to add to cart', 'Error');
                    buttonElement.innerText = originalText;
                    buttonElement.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('error', 'An error occurred. Please try again.', 'Error');
                buttonElement.innerText = originalText;
                buttonElement.disabled = false;
            });
        });
    });

    // ==========================================
    // CART PAGE FUNCTIONALITY
    // ==========================================
    if (document.querySelector('.cart-section')) {
        const updateUrl = window.APP_URLS.updateCart;
        const removeUrl = window.APP_URLS.removeCart;

        // Helper: Update header cart counts
        function updateHeaderCounts(count) {
            const desktopCount = document.getElementById('cart-count-desktop');
            if (desktopCount) desktopCount.innerText = count;
            const mobileCount = document.getElementById('cart-count-mobile');
            if (mobileCount) mobileCount.innerText = count;
        }

     
        function updateSummaryTotals(subtotal, total) {
            const subtotalEl = document.getElementById('cart-subtotal');
            const totalEl = document.getElementById('cart-total');
            if (subtotalEl) subtotalEl.innerText = '$' + parseFloat(subtotal).toFixed(2);
            if (totalEl) totalEl.innerText = '$' + parseFloat(total).toFixed(2);
        }

      
        function checkEmptyCart() {
            const items = document.querySelectorAll('.cart-item');
            if (items.length === 0) {
                const grid = document.querySelector('.cart-grid');
                if (grid) grid.style.display = 'none';
                
                const container = document.querySelector('.cart-section .container');
                if (container && !document.querySelector('.empty-cart')) {
                    const emptyState = document.createElement('div');
                    emptyState.className = 'empty-cart text-center py-5';
                    emptyState.innerHTML = `
                        <i class="bi bi-cart-x" style="font-size: 4rem; color: #ccc;"></i>
                        <h2 class="mt-3">Your Cart is Empty</h2>
                        <p class="text-muted">Looks like you have removed all items.</p>
                        <a href="/" class="btn-checkout mt-3 d-inline-block"><i class="bi bi-arrow-left"></i> Continue Shopping</a>
                    `;
                    container.appendChild(emptyState);
                }
            }
        }

   
        function handleQuantityChange(itemKey, newQuantity, rowElement, originalQty) {
            fetch(updateUrl, {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json', 
                    'X-CSRF-TOKEN': csrfToken, 
                    'Accept': 'application/json' 
                },
                body: JSON.stringify({ item_key: itemKey, quantity: newQuantity }) 
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    updateHeaderCounts(data.count);
                    updateSummaryTotals(data.subtotal, data.total);
                    
                    const priceEl = rowElement.querySelector('.cart-item-price');
                    if (priceEl) priceEl.innerText = '$' + parseFloat(data.item_total).toFixed(2);
                    
                    if (newQuantity <= 0) {
                        rowElement.remove();
                        checkEmptyCart();
                    } else {
                        showToast('success', 'Cart updated!', 'Success');
                    }
                } else {
                    // Revert input value if server rejects the change
                    const input = rowElement.querySelector('.qty-input');
                    if (input) input.value = originalQty;
                    showToast('error', data.message || 'Cannot update quantity.', 'Error');
                }
            })
            .catch(err => {
                console.error(err);
                const input = rowElement.querySelector('.qty-input');
                if (input) input.value = originalQty;
                showToast('error', 'Failed to update cart.', 'Error');
            });
        }

        // ==========================================
        // QUANTITY INCREASE BUTTON
        // ==========================================
        document.querySelectorAll('.qty-btn.increase').forEach(btn => {
            btn.addEventListener('click', function() {
                const row = this.closest('.cart-item');
                const input = row.querySelector('.qty-input');
                const itemKey = this.dataset.id;
                
                let newQty = parseInt(input.value) + 1;
                const maxQty = parseInt(input.max) || 999;
                
                // Check max stock limit before updating UI
                if (newQty > maxQty) {
                    showToast('warning', `Only ${maxQty} items available in stock.`, 'Limit Reached');
                    return;
                }
                
                const originalQty = input.value;
                input.value = newQty;
                handleQuantityChange(itemKey, newQty, row, originalQty);
            });
        });

        // ==========================================
        // QUANTITY DECREASE BUTTON
        // ==========================================
        document.querySelectorAll('.qty-btn.decrease').forEach(btn => {
            btn.addEventListener('click', function() {
                const row = this.closest('.cart-item');
                const input = row.querySelector('.qty-input');
                const itemKey = this.dataset.id;
                
                let newQty = parseInt(input.value) - 1;
                if (newQty < 1) newQty = 1; 
                
                const originalQty = input.value;
                input.value = newQty;
                handleQuantityChange(itemKey, newQty, row, originalQty);
            });
        });

    
        document.querySelectorAll('.qty-input').forEach(input => {
            input.addEventListener('change', function() {
                const row = this.closest('.cart-item');
                const itemKey = this.dataset.id;
                let newQty = parseInt(this.value);
                const maxQty = parseInt(this.max) || 999;
                
                if (isNaN(newQty) || newQty < 1) {
                    newQty = 1;
                }
                
         
                if (newQty > maxQty) {
                    newQty = maxQty;
                    showToast('warning', `Maximum ${maxQty} items allowed.`, 'Limit Reached');
                }
                
                const originalQty = this.value;
                this.value = newQty;
                handleQuantityChange(itemKey, newQty, row, originalQty);
            });
        });

        // ==========================================
        // REMOVE ITEM BUTTON
        // ==========================================
        document.querySelectorAll('.remove-item').forEach(btn => {
            btn.addEventListener('click', function() {
                const row = this.closest('.cart-item');
                const itemKey = this.dataset.id;
                
                if (!confirm('Are you sure you want to remove this item?')) return;

                fetch(removeUrl, {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json', 
                        'X-CSRF-TOKEN': csrfToken, 
                        'Accept': 'application/json' 
                    },
                    body: JSON.stringify({ item_key: itemKey }) 
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        updateHeaderCounts(data.count);
                        updateSummaryTotals(data.subtotal, data.total);
                        row.remove(); 
                        checkEmptyCart(); 
                        
                        showToast('warning', 'Item removed from cart.', 'Removed');
                    }
                })
                .catch(err => {
                    console.error(err);
                    showToast('error', 'Failed to remove item.', 'Error');
                });
            });
        });
    }
});