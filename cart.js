/**
 * Shopping Cart JavaScript
 * Aunt Joy's Restaurant
 */

class ShoppingCart {
    constructor() {
        this.cart = this.loadCart();
        this.deliveryFee = 2000;
    }

    // Load cart from localStorage
    loadCart() {
        const saved = localStorage.getItem('cart');
        return saved ? JSON.parse(saved) : [];
    }

    // Save cart to localStorage
    saveCart() {
        localStorage.setItem('cart', JSON.stringify(this.cart));
        this.updateCartBadge();
    }

    // Add item to cart
    addItem(item) {
        const existingItem = this.cart.find(i => i.id === item.id);
        
        if (existingItem) {
            existingItem.quantity += item.quantity || 1;
        } else {
            this.cart.push({
                ...item,
                quantity: item.quantity || 1
            });
        }
        
        this.saveCart();
        return true;
    }

    // Remove item from cart
    removeItem(itemId) {
        this.cart = this.cart.filter(item => item.id !== itemId);
        this.saveCart();
    }

    // Update item quantity
    updateQuantity(itemId, quantity) {
        const item = this.cart.find(i => i.id === itemId);
        
        if (item) {
            if (quantity <= 0) {
                this.removeItem(itemId);
            } else {
                item.quantity = quantity;
                this.saveCart();
            }
        }
    }

    // Get cart items
    getItems() {
        return this.cart;
    }

    // Get cart count
    getCount() {
        return this.cart.reduce((total, item) => total + item.quantity, 0);
    }

    // Calculate subtotal
    getSubtotal() {
        return this.cart.reduce((total, item) => {
            return total + (item.price * item.quantity);
        }, 0);
    }

    // Calculate total (with delivery)
    getTotal() {
        return this.getSubtotal() + this.deliveryFee;
    }

    // Clear cart
    clear() {
        this.cart = [];
        this.saveCart();
    }

    // Update cart badge in navigation
    updateCartBadge() {
        const badge = document.querySelector('.cart-count');
        if (badge) {
            const count = this.getCount();
            badge.textContent = count;
            badge.style.display = count > 0 ? 'flex' : 'none';
        }
    }

    // Format price
    formatPrice(amount) {
        return 'MWK ' + amount.toLocaleString();
    }
}

// Create global cart instance
const cart = new ShoppingCart();

// Initialize cart badge on page load
document.addEventListener('DOMContentLoaded', () => {
    cart.updateCartBadge();
});

// Quick add to cart function
function quickAddToCart(mealId, mealName, price, image, category) {
    const item = {
        id: mealId,
        name: mealName,
        price: price,
        image: image,
        category: category,
        quantity: 1
    };
    
    if (cart.addItem(item)) {
        showToast(`${mealName} added to cart!`, 'success');
        return true;
    }
    return false;
}

// Show cart summary
function showCartSummary() {
    const items = cart.getItems();
    const count = cart.getCount();
    const subtotal = cart.getSubtotal();
    const total = cart.getTotal();
    
    return {
        items: items,
        count: count,
        subtotal: subtotal,
        deliveryFee: cart.deliveryFee,
        total: total,
        isEmpty: items.length === 0
    };
}

// Render cart items (for cart page)
function renderCartItems(containerId) {
    const container = document.getElementById(containerId);
    const items = cart.getItems();
    
    if (items.length === 0) {
        container.innerHTML = `
            <div style="text-align: center; padding: 3rem;">
                <div style="font-size: 4rem; opacity: 0.3;">🛒</div>
                <h3>Your cart is empty</h3>
                <p>Add some delicious meals!</p>
                <a href="menu.php" class="btn btn-primary" style="margin-top: 1rem;">Browse Menu</a>
            </div>
        `;
        return;
    }
    
    container.innerHTML = items.map(item => `
        <div class="cart-item">
            <img src="${ASSETS_PATH}/images/meals/${item.image}" alt="${item.name}">
            <div class="cart-item-details">
                <h3>${item.name}</h3>
                <p class="price">${cart.formatPrice(item.price)}</p>
                <div class="quantity-controls">
                    <button class="qty-btn" onclick="updateCartQuantity(${item.id}, -1)">-</button>
                    <span class="qty-display">${item.quantity}</span>
                    <button class="qty-btn" onclick="updateCartQuantity(${item.id}, 1)">+</button>
                </div>
                <p style="margin-top: 0.5rem; font-weight: bold;">
                    Subtotal: ${cart.formatPrice(item.price * item.quantity)}
                </p>
            </div>
            <button class="btn-remove" onclick="removeCartItem(${item.id})">×</button>
        </div>
    `).join('');
}

// Update cart quantity
function updateCartQuantity(itemId, change) {
    const item = cart.getItems().find(i => i.id === itemId);
    if (item) {
        cart.updateQuantity(itemId, item.quantity + change);
        
        // Re-render if on cart page
        const cartContainer = document.getElementById('cartItemsContainer');
        if (cartContainer) {
            renderCartItems('cartItemsContainer');
            updateCartSummary();
        }
    }
}

// Remove item from cart
function removeCartItem(itemId) {
    if (confirm('Remove this item from cart?')) {
        cart.removeItem(itemId);
        
        // Re-render if on cart page
        const cartContainer = document.getElementById('cartItemsContainer');
        if (cartContainer) {
            renderCartItems('cartItemsContainer');
            updateCartSummary();
        }
    }
}

// Update cart summary (for cart page)
function updateCartSummary() {
    const subtotalEl = document.getElementById('subtotal');
    const totalEl = document.getElementById('total');
    const itemCountEl = document.getElementById('itemCount');
    
    if (subtotalEl) subtotalEl.textContent = cart.formatPrice(cart.getSubtotal());
    if (totalEl) totalEl.textContent = cart.formatPrice(cart.getTotal());
    if (itemCountEl) itemCountEl.textContent = cart.getItems().length;
}

// Clear cart
function clearCart() {
    if (confirm('Clear all items from cart?')) {
        cart.clear();
        
        const cartContainer = document.getElementById('cartItemsContainer');
        if (cartContainer) {
            renderCartItems('cartItemsContainer');
            updateCartSummary();
        }
    }
}

// Export for use in other files
if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
        cart,
        ShoppingCart,
        quickAddToCart,
        showCartSummary
    };
}