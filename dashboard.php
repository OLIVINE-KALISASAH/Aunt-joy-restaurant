<?php
require_once '../../config/db.php';
requireRole(['sales', 'admin']);

$page_title = 'Sales Dashboard';
$extra_css = ['dashboard.css'];
include '../templates/header.php';
?>

<div class="dashboard-container">
    <!-- Sidebar -->
    <!--<aside class="sidebar">
        <div class="sidebar-title">Sales Panel</div>
        <ul class="sidebar-menu">
            <li><a href="dashboard.php" class="active"><span class="menu-icon">📋</span> Orders</a></li>
            <li><a href="../customer/menu.php"><span class="menu-icon">🍽️</span> View Menu</a></li>
        </ul>
    </aside> -->

    <!-- Main Content -->
    <main class="dashboard-main">
        <div class="page-title-bar">
            <h1>Order Management</h1>
            <button class="btn-add-new" onclick="loadOrders()" style="background: #3498db;">
                🔄 Refresh
            </button>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon" style="background: #fff3cd;">📬</div>
                <div class="stat-details">
                    <div class="stat-value" id="newOrders">0</div>
                    <div class="stat-label">New Orders</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: #d1ecf1;">👨‍🍳</div>
                <div class="stat-details">
                    <div class="stat-value" id="preparingOrders">0</div>
                    <div class="stat-label">Preparing</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: #d4edda;">🚚</div>
                <div class="stat-details">
                    <div class="stat-value" id="deliveringOrders">0</div>
                    <div class="stat-label">Out for Delivery</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: #e2e3e5;">✅</div>
                <div class="stat-details">
                    <div class="stat-value" id="deliveredOrders">0</div>
                    <div class="stat-label">Delivered Today</div>
                </div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="content-card" style="margin-bottom: 1rem;">
            <div class="action-bar">
                <select id="statusFilter" onchange="loadOrders()" style="padding: 0.9rem; border: 2px solid var(--border); border-radius: 10px;">
                    <option value="all">All Orders</option>
                    <option value="new">New Orders</option>
                    <option value="preparing">Preparing</option>
                    <option value="delivering">Out for Delivery</option>
                    <option value="delivered">Delivered</option>
                </select>
                
                <div class="search-bar">
                    <span class="search-icon">🔍</span>
                    <input type="text" id="orderSearch" placeholder="Search by order number or customer..." onkeyup="searchOrders()">
                </div>
            </div>
        </div>

        <!-- Orders Container -->
        <div id="ordersContainer">
            <!-- Orders will be loaded here -->
        </div>

        <div id="loadingOrders" style="text-align: center; padding: 3rem;">
            <p>Loading orders...</p>
        </div>

        <div id="noOrders" style="display: none; text-align: center; padding: 3rem;">
            <div style="font-size: 4rem; opacity: 0.3;">📦</div>
            <h3>No orders found</h3>
            <p>Try adjusting your filters</p>
        </div>
    </main>
</div>

<!-- Order Details Modal -->
<div id="orderModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Order Details</h2>
            <button class="close-modal" onclick="closeOrderModal()">×</button>
        </div>
        <div class="modal-body" id="orderModalBody">
            <!-- Order details will be loaded here -->
        </div>
    </div>
</div>

<script>
let allOrders = [];

document.addEventListener('DOMContentLoaded', () => {
    loadOrders();
    // Auto-refresh every 30 seconds
    setInterval(loadOrders, 30000);
});

async function loadOrders() {
    const statusFilter = document.getElementById('statusFilter').value;
    let url = `${SITE_URL}/controllers/sales/get_orders.php`;
    
    if (statusFilter !== 'all') {
        url += `?status=${statusFilter}`;
    }
    
    try {
        const response = await fetch(url);
        const data = await response.json();
        
        if (data.success) {
            allOrders = data.data;
            updateStats(data.stats);
            renderOrders(allOrders);
        }
    } catch (error) {
        console.error('Error loading orders:', error);
    }
}

function updateStats(stats) {
    document.getElementById('newOrders').textContent = stats.new || 0;
    document.getElementById('preparingOrders').textContent = stats.preparing || 0;
    document.getElementById('deliveringOrders').textContent = stats.delivering || 0;
    document.getElementById('deliveredOrders').textContent = stats.delivered || 0;
}

function renderOrders(orders) {
    const container = document.getElementById('ordersContainer');
    const loading = document.getElementById('loadingOrders');
    const noOrders = document.getElementById('noOrders');
    
    loading.style.display = 'none';
    
    if (orders.length === 0) {
        container.style.display = 'none';
        noOrders.style.display = 'block';
        return;
    }
    
    container.style.display = 'block';
    noOrders.style.display = 'none';
    
    container.innerHTML = orders.map(order => `
        <div class="order-card">
            <div class="order-header">
                <div>
                    <div class="order-id">Order #${order.orderNumber}</div>
                    <div class="order-time">${new Date(order.orderTime).toLocaleString()}</div>
                </div>
                <span class="badge ${getStatusBadgeClass(order.status)}">${getStatusDisplay(order.status)}</span>
            </div>
            
            <div style="background: white; padding: 1rem; border-radius: 8px; margin: 1rem 0;">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 0.5rem;">
                    <div><strong>👤</strong> ${order.customer}</div>
                    <div><strong>📞</strong> ${order.phone}</div>
                    <div><strong>📍</strong> ${order.address}</div>
                </div>
            </div>
            
            <div class="order-items">
                <strong>Order Items:</strong>
                ${order.items.map(item => `
                    <div class="order-item">
                        <span>${item.name} × ${item.quantity}</span>
                        <span>${formatPrice(item.price * item.quantity)}</span>
                    </div>
                `).join('')}
            </div>
            
            <div class="order-footer">
                <div class="order-total">Total: ${formatPrice(order.total)}</div>
                <div class="action-buttons" style="gap: 1rem;">
                    <button class="btn-icon btn-view" onclick="viewOrderDetails(${order.id})" title="View Details">👁️</button>
                    <select id="status-${order.id}" style="padding: 0.7rem; border: 2px solid var(--primary); border-radius: 8px;">
                        <option value="new" ${order.status === 'new' ? 'selected' : ''}>New</option>
                        <option value="preparing" ${order.status === 'preparing' ? 'selected' : ''}>Preparing</option>
                        <option value="delivering" ${order.status === 'delivering' ? 'selected' : ''}>Delivering</option>
                        <option value="delivered" ${order.status === 'delivered' ? 'selected' : ''}>Delivered</option>
                    </select>
                    <button class="btn-add-new" onclick="updateOrderStatus(${order.id})" style="padding: 0.7rem 1.5rem;">Update</button>
                </div>
            </div>
        </div>
    `).join('');
}

function searchOrders() {
    const searchTerm = document.getElementById('orderSearch').value.toLowerCase();
    const filtered = allOrders.filter(order => 
        order.orderNumber.toLowerCase().includes(searchTerm) ||
        order.customer.toLowerCase().includes(searchTerm) ||
        order.phone.includes(searchTerm)
    );
    renderOrders(filtered);
}

async function updateOrderStatus(orderId) {
    const newStatus = document.getElementById(`status-${orderId}`).value;
    
    if (!confirm(`Update order status to: ${getStatusDisplay(newStatus)}?`)) {
        return;
    }
    
    try {
        const response = await fetch(`${SITE_URL}/controllers/sales/update_order_status.php`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                orderId: orderId,
                status: newStatus
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert('Order status updated successfully!');
            loadOrders();
        } else {
            alert(data.message);
        }
    } catch (error) {
        console.error('Error updating status:', error);
        alert('An error occurred. Please try again.');
    }
}

function viewOrderDetails(orderId) {
    const order = allOrders.find(o => o.id === orderId);
    const modalBody = document.getElementById('orderModalBody');
    
    modalBody.innerHTML = `
        <div style="margin-bottom: 1.5rem;">
            <h3>Order Information</h3>
            <div style="background: var(--light); padding: 1rem; border-radius: 8px; margin-top: 0.5rem;">
                <p><strong>Order Number:</strong> #${order.orderNumber}</p>
                <p><strong>Order Time:</strong> ${new Date(order.orderTime).toLocaleString()}</p>
                <p><strong>Status:</strong> <span class="badge ${getStatusBadgeClass(order.status)}">${getStatusDisplay(order.status)}</span></p>
            </div>
        </div>
        
        <div style="margin-bottom: 1.5rem;">
            <h3>Customer Information</h3>
            <div style="background: var(--light); padding: 1rem; border-radius: 8px; margin-top: 0.5rem;">
                <p><strong>Name:</strong> ${order.customer}</p>
                <p><strong>Phone:</strong> ${order.phone}</p>
                <p><strong>Address:</strong> ${order.address}</p>
                ${order.deliveryNotes ? `<p><strong>Notes:</strong> ${order.deliveryNotes}</p>` : ''}
            </div>
        </div>
        
        <div>
            <h3>Order Items</h3>
            <div class="order-items" style="margin-top: 0.5rem;">
                ${order.items.map(item => `
                    <div class="order-item">
                        <span><strong>${item.name}</strong> × ${item.quantity}</span>
                        <span>${formatPrice(item.price * item.quantity)}</span>
                    </div>
                `).join('')}
                <div class="order-item" style="border-top: 2px solid var(--secondary); margin-top: 0.5rem; padding-top: 0.5rem;">
                    <span><strong>Total Amount</strong></span>
                    <span style="font-size: 1.3rem; color: var(--primary);"><strong>${formatPrice(order.total)}</strong></span>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('orderModal').classList.add('show');
}

function closeOrderModal() {
    document.getElementById('orderModal').classList.remove('show');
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

function getStatusBadgeClass(status) {
    const classes = {
        'new': 'warning',
        'preparing': 'info',
        'delivering': 'success',
        'delivered': 'success'
    };
    return classes[status] || 'info';
}

function formatPrice(price) {
    return 'MWK ' + price.toLocaleString();
}

// Close modal when clicking outside
window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.classList.remove('show');
    }
}
</script>

<?php include '../templates/footer.php'; ?>