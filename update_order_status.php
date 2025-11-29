<?php
/**
 * Update Order Status (Sales Personnel)
 * Aunt Joy's Restaurant Online Ordering System
 */

// Start session
session_start();

// Include required files
require_once '../../config/db.php';
requireRole(['sales', 'admin']);

// Set JSON response header
header('Content-Type: application/json');

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Invalid request method');
}

try {
    // Get POST data
    $json_data = file_get_contents('php://input');
    $data = json_decode($json_data, true);

    if (!$data) {
        // Try regular POST if JSON fails
        $order_id = isset($_POST['order_id']) ? intval($_POST['order_id']) : 0;
        $status = isset($_POST['status']) ? sanitize($_POST['status']) : '';
    } else {
        $order_id = isset($data['orderId']) ? intval($data['orderId']) : 0;
        $status = isset($data['status']) ? sanitize($data['status']) : '';
    }

    if ($order_id <= 0) {
        jsonResponse(false, 'Invalid order ID');
    }

    // Validate status
    $valid_statuses = ['new', 'preparing', 'delivering', 'delivered', 'cancelled'];
    if (!in_array($status, $valid_statuses)) {
        jsonResponse(false, 'Invalid status');
    }

    // Get database connection
    $conn = getDB();

    // Check if order exists
    $stmt = $conn->prepare("SELECT order_id, status FROM orders WHERE order_id = ?");
    $stmt->execute([$order_id]);
    $order = $stmt->fetch();

    if (!$order) {
        jsonResponse(false, 'Order not found');
    }

    // Update order status
    $stmt = $conn->prepare("
        UPDATE orders 
        SET status = ?, updated_at = CURRENT_TIMESTAMP
        WHERE order_id = ?
    ");
    $result = $stmt->execute([$status, $order_id]);

    if ($result) {
        // Log the status change (optional - you can create an order_history table)
        // For now, we'll just return success
        
        $currentUser = getCurrentUser();
        $updatedBy = $currentUser['name'] ?? 'System';

        jsonResponse(true, 'Order status updated successfully', [
            'order_id' => $order_id,
            'new_status' => $status,
            'updated_by' => $updatedBy
        ]);
    } else {
        jsonResponse(false, 'Failed to update order status');
    }

} catch (PDOException $e) {
    error_log("Update Order Status Error: " . $e->getMessage());
    jsonResponse(false, 'Failed to update order status');
} catch (Exception $e) {
    error_log("General Error: " . $e->getMessage());
    jsonResponse(false, 'An unexpected error occurred');
}