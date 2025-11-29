<?php
require_once '../../config/db.php';
requireLogin();

$page_title = 'My Orders';
$extra_css = ['customer.css'];
include '../templates/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1>My Orders</h1>
        <p>Track your order history and status</p>
    </div>
</div>

<div class="container" style="margin-bottom: 3rem;">
    <div id="ordersContainer" style="max-width: 900px; margin: 0 auto;">
        <!-- Orders will be loaded here -->
    </div>

    <div id="loadingOrders" style="text-align: center; padding: 3rem;">
        <p>Loading your orders...</p>
    </div>

    <div id="noOrders" style="display: none; text-align: center; padding: 4rem 2rem;">
        <div style="font-size: 5rem; opacity: 0.3;">📦</div>
        <h3>No orders yet</h3>
        <p>Start ordering delicious meals from our menu!</p>
        <a href="menu.php" class="btn btn-primary" style="margin-top: 1rem;">Browse Menu</a>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    loadOrders();
});

async function loadOrders() {
    try {
        const response = await fetch(`${SITE_URL}/controllers/customer/get_orders.php`);
        const data = await response.json();
        
        document.getElementById('loadingOrders').style.display = 'none';
        
        if (data.success && data.data.length > 0) {
            renderOrders(data.data);
        } else {
            document.getElementById('noOrders').style.display = 'block';
        }
    } catch (error) {
        console.error('Error loading orders:', error);
        document.getElementById('loadingOrders').innerHTML = '<p style="color: var(--danger);">Error loading orders</p>';
    }
}

function renderOrders(orders) {
    const container = document.getElementById('ordersContainer');
    
    container.innerHTML = orders.map(order => `
        <div class="order-card" style="margin-bottom: 2rem;">
            <div class="order-header">
                <div>
                    <div class="order-id">Order #${order.orderNumber}</div>
                    <div class="order-time">${new Date(order.orderDate).toLocaleString()}</div>
                </div>
                <span class="badge ${getStatusClass(order.status)}">${getStatusDisplay(order.status)}</span>
            </div>
            
            <div style="background: white; padding: 1rem; border-radius: 8px; margin: 1rem 0;">
                <p><strong>📍 Delivery Address:</strong> ${order.deliveryAddress}</p>
                <p><strong>📞 Contact:</strong> ${order.customerPhone}</p>
            </div>
            
            <div class="order-items">
                <strong>Order Items:</strong>
                ${order.items.map(item => `
                    <div class="order-item">
                        <span>${item.mealName} × ${item.quantity}</span>
                        <span>${formatPrice(item.subtotal)}</span>
                    </div>
                `).join('')}
            </div>
            
            <div class="order-footer">
                <div class="order-total">Total: ${formatPrice(order.totalAmount)}</div>
                <div>${new Date(order.orderDate).toLocaleDateString()}</div>
            </div>
        </div>
    `).join('');
}

function getStatusDisplay(status) {
    const displays = {
        'new': 'New Order',
        'preparing': 'Preparing',
        'delivering': 'Out for Delivery',
        'delivered': 'Delivered'
    };
    return displays[status] || status;
}

function getStatusClass(status) {
    const classes = {
        'new': 'warning',
        'preparing': 'info',
        'delivering': 'info',
        'delivered': 'success'
    };
    return classes[status] || 'info';
}

function formatPrice(price) {
    return 'MWK ' + price.toLocaleString();
}
</script>

<?php include '../templates/footer.php'; ?>