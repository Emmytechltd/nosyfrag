/**
 * Cart Management JavaScript
 */

// Cart API handling
document.addEventListener('DOMContentLoaded', function() {
    // Update cart count on page load
    updateCartCount();
});

// Cart API endpoint
const CART_API = 'assets/js/cart-api.php';

// Add item to cart
function addToCart(productId, quantity = 1) {
    const data = {
        action: 'add',
        product_id: productId,
        quantity: quantity
    };

    fetch(CART_API, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            showNotification('Product added to cart!', 'success');
            updateCartCount();
        } else {
            showNotification(result.message || 'Error adding to cart', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error adding to cart', 'error');
    });
}

// Remove item from cart
function removeFromCart(productId) {
    if (!confirm('Remove this item from cart?')) return;

    const data = {
        action: 'remove',
        product_id: productId
    };

    fetch(CART_API, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            location.reload();
        } else {
            showNotification('Error removing item', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error removing item', 'error');
    });
}

// Update item quantity
function updateQuantity(productId, newQuantity) {
    if (newQuantity < 1) {
        removeFromCart(productId);
        return;
    }

    const data = {
        action: 'update',
        product_id: productId,
        quantity: newQuantity
    };

    fetch(CART_API, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            location.reload();
        } else {
            showNotification('Error updating quantity', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error updating quantity', 'error');
    });
}

// Get cart count
function updateCartCount() {
    fetch(CART_API + '?action=count')
        .then(response => response.json())
        .then(data => {
            const cartCount = document.querySelector('.cart-count');
            if (cartCount) {
                cartCount.textContent = data.count || 0;
            }
        })
        .catch(error => console.error('Error updating cart count:', error));
}

// Clear entire cart
function clearCart() {
    if (!confirm('Clear all items from cart?')) return;

    const data = {
        action: 'clear'
    };

    fetch(CART_API, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            location.reload();
        } else {
            showNotification('Error clearing cart', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error clearing cart', 'error');
    });
}

// Apply promo code
function applyPromo(code) {
    const data = {
        action: 'promo',
        code: code
    };

    fetch(CART_API, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            showNotification('Promo code applied!', 'success');
            location.reload();
        } else {
            showNotification(result.message || 'Invalid promo code', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error applying promo code', 'error');
    });
}

// Watch for price updates in checkout
function calculateTotal() {
    const cartItems = document.querySelectorAll('.cart-item');
    let total = 0;

    cartItems.forEach(item => {
        const priceText = item.querySelector('.price-cell').textContent.replace(/[^0-9.]/g, '');
        const quantity = parseInt(item.querySelector('.quantity-input input').value);
        total += parseFloat(priceText) * quantity;
    });

    // Update subtotal
    const subtotal = total;
    const tax = subtotal * 0.075;
    const finalTotal = subtotal + tax;

    if (document.getElementById('subtotal')) {
        document.getElementById('subtotal').textContent = '₦' + subtotal.toFixed(2);
    }
    if (document.getElementById('tax')) {
        document.getElementById('tax').textContent = '₦' + tax.toFixed(2);
    }
    if (document.getElementById('total')) {
        document.getElementById('total').textContent = '₦' + finalTotal.toFixed(2);
    }

    return finalTotal;
}

// Monitor quantity changes for real-time updates
document.addEventListener('DOMContentLoaded', function() {
    const quantityInputs = document.querySelectorAll('.quantity-input input');
    quantityInputs.forEach(input => {
        input.addEventListener('change', calculateTotal);
    });
});
