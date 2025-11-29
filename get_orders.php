<?php
/**
 * Get Orders (Sales Personnel)
 * Aunt Joy's Restaurant Online Ordering System
 */

// Start session
session_start();

// Include required files
require_once '../../config/db.php';
requireRole(['sales', 'admin', 'manager']);

// Set JSON response header
header('Content-Type: application/json');

try {
    // Get database connection
    $conn = getDB();

    // Get filter parameters
    $status = isset($_GET['status']) ? sanitize($_GET['status']) : '';
    $date = isset($_GET['date']) ? sanitize($_GET['date']) : '';
    $search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

    // Build query
    $sql = "SELECT o.order_id, o.order_number, o.customer_name, o.customer_phone, 
                   o.delivery_address, o.delivery_notes, o.subtotal, o.delivery_fee, 
                   o.total_amount, o.status, o.order_date, o.updated_at
            FROM orders o
            WHERE 1=1";
    $params = [];

    // Add status filter
    if (!empty($status) && $status !== 'all') {
        $sql .= " AND o.status = ?";
        $params[] = $status;
    }

    // Add date filter
    if (!empty($date)) {
        $sql .= " AND DATE(o.order_date) = ?";
        $params[] = $date;
    } else {
        // Default to today's orders
        $sql .= " AND DATE(o.order_date) = CURDATE()";
    }

    // Add search filter
    if (!empty($search)) {
        $sql .= " AND (o.order_number LIKE ? OR o.customer_name LIKE ? OR o.customer_phone LIKE ?)";
        $search_term = "%{$search}%";
        $params[] = $search_term;
        $params[] = $search_term;
        $params[] = $search_term;
    }

    // Add ordering
    $sql .= " ORDER BY o.order_date DESC";

    // Execute query
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $orders = $stmt->fetchAll();

    // Get order items for each order
    $formatted_orders = [];
    foreach ($orders as $order) {
        // Get items for this order
        $stmt = $conn->prepare("
            SELECT meal_name, quantity, unit_price, subtotal
            FROM order_items
            WHERE order_id = ?
        ");
        $stmt->execute([$order['order_id']]);
        $items = $stmt->fetchAll();

        $formatted_orders[] = [
            'id' => (int)$order['order_id'],
            'orderNumber' => $order['order_number'],
            'customer' => $order['customer_name'],
            'phone' => $order['customer_phone'],
            'address' => $order['delivery_address'],
            'deliveryNotes' => $order['delivery_notes'],
            'items' => array_map(function($item) {
                return [
                    'name' => $item['meal_name'],
                    'quantity' => (int)$item['quantity'],
                    'price' => (float)$item['unit_price']
                ];
            }, $items),
            'subtotal' => (float)$order['subtotal'],
            'deliveryFee' => (float)$order['delivery_fee'],
            'total' => (float)$order['total_amount'],
            'status' => $order['status'],
            'orderTime' => $order['order_date'],
            'updatedAt' => $order['updated_at']
        ];
    }

    // Get statistics
    $stats = [
        'new' => 0,
        'preparing' => 0,
        'delivering' => 0,
        'delivered' => 0
    ];

    $stmt = $conn->prepare("
        SELECT status, COUNT(*) as count
        FROM orders
        WHERE DATE(order_date) = CURDATE()
        GROUP BY status
    ");
    $stmt->execute();
    $stat_results = $stmt->fetchAll();

    foreach ($stat_results as $stat) {
        if (isset($stats[$stat['status']])) {
            $stats[$stat['status']] = (int)$stat['count'];
        }
    }

    echo json_encode([
        'success' => true,
        'data' => $formatted_orders,
        'count' => count($formatted_orders),
        'stats' => $stats
    ]);

} catch (PDOException $e) {
    error_log("Get Orders Error: " . $e->getMessage());
    jsonResponse(false, 'Failed to fetch orders');
} catch (Exception $e) {
    error_log("General Error: " . $e->getMessage());
    jsonResponse(false, 'An unexpected error occurred');
}