<?php
require_once '../../config/db.php';

$page_title = 'Shopping Cart';
$extra_css = ['customer.css'];
include '../templates/header.php';
?>

<style>
.cart-page-wrapper {
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    min-height: 100vh;
    padding: 2rem 0;
}

.cart-page-header {
    background: white;
    padding: 2.5rem 0;
    margin-bottom: 2rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.cart-page-header h1 {
    color: var(--secondary);
    margin: 0 0 0.5rem 0;
    font-size: 2.5rem;
    font-weight: 700;
}

.cart-page-header p {
    color: #666;
    margin: 0;
    font-size: 1.1rem;
}

.cart-layout {
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 2rem;
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 2rem;
}

.cart-section {
    background: white;
    border-radius: 16px;
    padding: 2rem;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
}

.cart-section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid #f0f0f0;
}

.cart-section-header h2 {
    margin: 0;
    color: var(--secondary);
    font-size: 1.8rem;
    font-weight: 700;
}

.item-counter {
    background: var(--primary);
    color: white;
    padding: 0.4rem 1rem;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.9rem;
}

.clear-cart-btn {
    background: #e74c3c;
    color: white;
    border: none;
    padding: 0.7rem 1.5rem;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.clear-cart-btn:hover {
    background: #c0392b;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(231, 76, 60, 0.3);
}

.cart-item-card {
    display: flex;
    gap: 1.5rem;
    padding: 1.5rem;
    background: #f8f9fa;
    border-radius: 12px;
    margin-bottom: 1rem;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.cart-item-card:hover {
    border-color: var(--primary);
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

.cart-item-image {
    width: 120px;
    height: 120px;
    border-radius: 12px;
    object-fit: cover;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.cart-item-info {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.cart-item-name {
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--secondary);
    margin: 0 0 0.5rem 0;
}

.cart-item-price {
    color: var(--primary);
    font-size: 1.2rem;
    font-weight: 700;
    margin: 0.3rem 0;
}

.quantity-control-wrapper {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-top: 1rem;
}

.quantity-control {
    display: flex;
    align-items: center;
    background: white;
    border-radius: 10px;
    padding: 0.3rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.qty-button {
    width: 35px;
    height: 35px;
    border: none;
    background: var(--primary);
    color: white;
    font-size: 1.3rem;
    font-weight: bold;
    cursor: pointer;
    border-radius: 8px;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.qty-button:hover {
    background: var(--secondary);
    transform: scale(1.05);
}

.qty-value {
    min-width: 50px;
    text-align: center;
    font-weight: 700;
    font-size: 1.1rem;
    color: var(--secondary);
}

.item-subtotal {
    color: var(--secondary);
    font-weight: 700;
    font-size: 1.1rem;
}

.remove-item-btn {
    width: 40px;
    height: 40px;
    border: none;
    background: #e74c3c;
    color: white;
    font-size: 1.8rem;
    cursor: pointer;
    border-radius: 10px;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.remove-item-btn:hover {
    background: #c0392b;
    transform: rotate(90deg);
}

.empty-cart-state {
    text-align: center;
    padding: 4rem 2rem;
}

.empty-cart-icon {
    font-size: 6rem;
    margin-bottom: 1rem;
    opacity: 0.3;
}

.empty-cart-state h3 {
    color: var(--secondary);
    font-size: 1.8rem;
    margin-bottom: 0.5rem;
}

.empty-cart-state p {
    color: #666;
    margin-bottom: 2rem;
}

.browse-menu-btn {
    display: inline-block;
    background: var(--primary);
    color: white;
    padding: 1rem 2.5rem;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.browse-menu-btn:hover {
    background: var(--secondary);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
}

.checkout-section {
    position: sticky;
    top: 2rem;
}

.checkout-card {
    background: white;
    border-radius: 16px;
    padding: 2rem;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
}

.checkout-card h2 {
    margin: 0 0 1.5rem 0;
    color: var(--secondary);
    font-size: 1.8rem;
    font-weight: 700;
    text-align: center;
}

.delivery-form {
    margin-bottom: 1.5rem;
}

.form-field {
    margin-bottom: 1.2rem;
}

.form-field label {
    display: block;
    color: var(--secondary);
    font-weight: 600;
    margin-bottom: 0.5rem;
    font-size: 0.95rem;
}

.form-field input,
.form-field textarea {
    width: 100%;
    padding: 0.9rem;
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    font-size: 1rem;
    transition: all 0.3s ease;
    font-family: inherit;
}

.form-field input:focus,
.form-field textarea:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(255, 127, 50, 0.1);
}

.form-field textarea {
    resize: vertical;
    min-height: 80px;
}

.login-alert {
    background: linear-gradient(135deg, #fff3cd 0%, #ffe69c 100%);
    padding: 1.2rem;
    border-radius: 12px;
    margin-bottom: 1.5rem;
    text-align: center;
    border: 2px solid #ffc107;
}

.login-alert p {
    margin: 0;
    color: #856404;
    font-weight: 600;
}

.login-alert a {
    color: var(--primary);
    font-weight: 700;
    text-decoration: underline;
}

.summary-divider {
    height: 2px;
    background: linear-gradient(to right, transparent, #e0e0e0, transparent);
    margin: 1.5rem 0;
}

.summary-line {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.8rem 0;
    color: #666;
    font-size: 1.05rem;
}

.summary-line .label {
    font-weight: 500;
}

.summary-line .value {
    font-weight: 700;
    color: var(--secondary);
}

.summary-total {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.2rem;
    background: linear-gradient(135deg, #fff5f0 0%, #ffe8dc 100%);
    border-radius: 12px;
    margin: 1.5rem 0;
    border: 2px solid var(--primary);
}

.summary-total .label {
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--secondary);
}

.summary-total .value {
    font-size: 1.6rem;
    font-weight: 700;
    color: var(--primary);
}

.checkout-button {
    width: 100%;
    background: linear-gradient(135deg, var(--primary) 0%, #ff6b35 100%);
    color: white;
    border: none;
    padding: 1.2rem;
    border-radius: 12px;
    font-size: 1.2rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(255, 127, 50, 0.3);
}

.checkout-button:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 6px 25px rgba(255, 127, 50, 0.4);
}

.checkout-button:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.continue-shopping {
    display: block;
    text-align: center;
    margin-top: 1.2rem;
    color: var(--primary);
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.continue-shopping:hover {
    color: var(--secondary);
}

@media (max-width: 1024px) {
    .cart-layout {
        grid-template-columns: 1fr;
    }
    
    .checkout-section {
        position: relative;
        top: 0;
    }
}

@media (max-width: 768px) {
    .cart-layout {
        padding: 0 1rem;
    }
    
    .cart-item-card {
        flex-direction: column;
    }
    
    .cart-item-image {
        width: 100%;
        height: 200px;
    }
    
    .cart-section-header {
        flex-direction: column;
        gap: 1rem;
        align-items: flex-start;
    }
}
</style>

<div class="cart-page-wrapper">
    <div class="cart-page-header">
        <div class="container">
            <h1>🛒 Shopping Cart</h1>
            <p>Review your order before checkout</p>
        </div>
    </div>

    <div class="cart-layout">
        <!-- Cart Items Section -->
        <div class="cart-section">
            <div class="cart-section-header">
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <h2>Your Items</h2>
                    <span class="item-counter" id="itemCounter">0 items</span>
                </div>
                <button class="clear-cart-btn" onclick="clearCart()">
                    <span>🗑️</span>
                    <span>Clear All</span>
                </button>
            </div>
            <div id="cartItemsContainer"></div>
        </div>

        <!-- Checkout Section -->
        <div class="checkout-section">
            <div class="checkout-card">
                <h2>Order Summary</h2>
                
                <?php if (isLoggedIn()): ?>
                    <form class="delivery-form" id="deliveryForm">
                        <div class="form-field">
                            <label>📍 Delivery Address *</label>
                            <textarea id="deliveryAddress" placeholder="Enter your delivery address" required></textarea>
                        </div>
                        <div class="form-field">
                            <label>📞 Contact Number *</label>
                            <input type="tel" id="contactNumber" placeholder="0991708596" required>
                        </div>
                        <div class="form-field">
                            <label>📝 Delivery Notes (Optional)</label>
                            <textarea id="deliveryNotes" placeholder="Any special instructions?"></textarea>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="login-alert">
                        <p>Please <a href="../auth/login.php">login</a> to complete your order</p>
                    </div>
                <?php endif; ?>

                <div class="summary-divider"></div>

                <div class="summary-line">
                    <span class="label">Subtotal:</span>
                    <span class="value" id="subtotal">MWK 0</span>
                </div>
                <div class="summary-line">
                    <span class="label">Delivery Fee:</span>
                    <span class="value">MWK 2,000</span>
                </div>

                <div class="summary-total">
                    <span class="label">Total:</span>
                    <span class="value" id="total">MWK 0</span>
                </div>

                <?php if (isLoggedIn()): ?>
                    <button class="checkout-button" onclick="checkout()" id="checkoutBtn">
                        🎉 Place Order Now
                    </button>
                <?php else: ?>
                    <a href="../auth/login.php" class="checkout-button" style="text-decoration: none; display: block; text-align: center;">
                        Login to Checkout
                    </a>
                <?php endif; ?>
                
                <a href="menu.php" class="continue-shopping">
                    ← Continue Shopping
                </a>
            </div>
        </div>
    </div>
</div>

<script>
const DELIVERY_FEE = 2000;
let cart = [];

// Load cart on page load
document.addEventListener('DOMContentLoaded', () => {
    loadCart();
});

function loadCart() {
    cart = JSON.parse(localStorage.getItem('cart')) || [];
    renderCart();
}

function renderCart() {
    const container = document.getElementById('cartItemsContainer');
    const itemCounter = document.getElementById('itemCounter');
    
    if (cart.length === 0) {
        container.innerHTML = `
            <div class="empty-cart-state">
                <div class="empty-cart-icon">🛒</div>
                <h3>Your cart is empty</h3>
                <p>Add some delicious meals to get started!</p>
                <a href="menu.php" class="browse-menu-btn">Browse Menu</a>
            </div>
        `;
        itemCounter.textContent = '0 items';
        updateSummary();
        return;
    }
    
    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    itemCounter.textContent = `${totalItems} item${totalItems !== 1 ? 's' : ''}`;
    
    container.innerHTML = cart.map(item => `
        <div class="cart-item-card">
            <img src="<?php echo ASSETS_PATH; ?>/images/meals/${item.image}" alt="${item.name}" class="cart-item-image">
            <div class="cart-item-info">
                <h3 class="cart-item-name">${item.name}</h3>
                <p class="cart-item-price">${formatPrice(item.price)} each</p>
                <div class="quantity-control-wrapper">
                    <div class="quantity-control">
                        <button class="qty-button" onclick="updateQuantity(${item.id}, -1)">−</button>
                        <span class="qty-value">${item.quantity}</span>
                        <button class="qty-button" onclick="updateQuantity(${item.id}, 1)">+</button>
                    </div>
                    <span class="item-subtotal">Subtotal: ${formatPrice(item.price * item.quantity)}</span>
                </div>
            </div>
            <button class="remove-item-btn" onclick="removeItem(${item.id})" title="Remove">×</button>
        </div>
    `).join('');
    
    updateSummary();
}

function updateQuantity(itemId, change) {
    const item = cart.find(i => i.id === itemId);
    if (item) {
        item.quantity += change;
        if (item.quantity <= 0) {
            removeItem(itemId);
        } else {
            saveCart();
            renderCart();
        }
    }
}

function removeItem(itemId) {
    if (confirm('Remove this item from cart?')) {
        cart = cart.filter(item => item.id !== itemId);
        saveCart();
        renderCart();
    }
}

function clearCart() {
    if (cart.length === 0) return;
    if (confirm('Clear all items from cart?')) {
        cart = [];
        saveCart();
        renderCart();
    }
}

function saveCart() {
    localStorage.setItem('cart', JSON.stringify(cart));
}

function updateSummary() {
    const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    const total = subtotal + (cart.length > 0 ? DELIVERY_FEE : 0);
    
    document.getElementById('subtotal').textContent = formatPrice(subtotal);
    document.getElementById('total').textContent = formatPrice(total);
}

async function checkout() {
    if (cart.length === 0) {
        alert('Your cart is empty!');
        return;
    }
    
    const address = document.getElementById('deliveryAddress').value.trim();
    const phone = document.getElementById('contactNumber').value.trim();
    const notes = document.getElementById('deliveryNotes').value.trim();
    
    if (!address || !phone) {
        alert('Please fill in delivery address and contact number');
        return;
    }
    
    const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    const total = subtotal + DELIVERY_FEE;
    
    const orderData = {
        items: cart,
        deliveryAddress: address,
        contactNumber: phone,
        deliveryNotes: notes,
        subtotal: subtotal,
        deliveryFee: DELIVERY_FEE,
        total: total
    };
    
    const checkoutBtn = document.getElementById('checkoutBtn');
    checkoutBtn.disabled = true;
    checkoutBtn.textContent = '⏳ Processing...';
    
    try {
        const response = await fetch('<?php echo SITE_URL; ?>/controllers/customer/place_order.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(orderData)
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert('🎉 Order placed successfully! Order #' + data.data.order_number);
            cart = [];
            saveCart();
            window.location.href = 'orders.php';
        } else {
            alert(data.message);
            checkoutBtn.disabled = false;
            checkoutBtn.textContent = '🎉 Place Order Now';
        }
    } catch (error) {
        console.error('Error:', error);
        alert('An error occurred. Please try again.');
        checkoutBtn.disabled = false;
        checkoutBtn.textContent = '🎉 Place Order Now';
    }
}

function formatPrice(price) {
    return 'MWK ' + price.toLocaleString();
}
</script>

<?php include '../templates/footer.php'; ?>