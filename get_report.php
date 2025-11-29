<?php
/**
 * Generate Sales Report (Manager)
 * Aunt Joy's Restaurant Online Ordering System
 */

// Start session
session_start();

// Include required files
require_once '../../config/db.php';
requireRole(['manager', 'admin']);

// Set JSON response header
header('Content-Type: application/json');

try {
    // Get report parameters
    $month = isset($_GET['month']) ? intval($_GET['month']) : date('n');
    $year = isset($_GET['year']) ? intval($_GET['year']) : date('Y');

    // Validate month and year
    if ($month < 1 || $month > 12) {
        jsonResponse(false, 'Invalid month');
    }

    if ($year < 2000 || $year > 2100) {
        jsonResponse(false, 'Invalid year');
    }

    // Format month for SQL
    $month_str = str_pad($month, 2, '0', STR_PAD_LEFT);
    $date_filter = "{$year}-{$month_str}";

    // Get database connection
    $conn = getDB();

    // Get overall statistics
    $stmt = $conn->prepare("
        SELECT 
            COUNT(DISTINCT order_id) as total_orders,
            COUNT(DISTINCT customer_id) as unique_customers,
            SUM(total_amount) as total_revenue,
            AVG(total_amount) as avg_order_value
        FROM orders
        WHERE DATE_FORMAT(order_date, '%Y-%m') = ?
        AND status = 'delivered'
    ");
    $stmt->execute([$date_filter]);
    $stats = $stmt->fetch();

    // Get total items sold
    $stmt = $conn->prepare("
        SELECT SUM(oi.quantity) as total_items_sold
        FROM order_items oi
        JOIN orders o ON oi.order_id = o.order_id
        WHERE DATE_FORMAT(o.order_date, '%Y-%m') = ?
        AND o.status = 'delivered'
    ");
    $stmt->execute([$date_filter]);
    $items_result = $stmt->fetch();
    $total_items_sold = $items_result['total_items_sold'] ?? 0;

    // Get best-selling items
    $stmt = $conn->prepare("
        SELECT 
            m.meal_id,
            m.meal_name,
            m.category,
            SUM(oi.quantity) as total_quantity,
            SUM(oi.subtotal) as total_revenue
        FROM order_items oi
        JOIN orders o ON oi.order_id = o.order_id
        JOIN meals m ON oi.meal_id = m.meal_id
        WHERE DATE_FORMAT(o.order_date, '%Y-%m') = ?
        AND o.status = 'delivered'
        GROUP BY m.meal_id, m.meal_name, m.category
        ORDER BY total_quantity DESC
        LIMIT 10
    ");
    $stmt->execute([$date_filter]);
    $best_selling = $stmt->fetchAll();

    // Get recent orders
    $stmt = $conn->prepare("
        SELECT 
            o.order_id,
            o.order_number,
            o.customer_name,
            o.total_amount,
            o.status,
            o.order_date,
            COUNT(oi.order_item_id) as item_count
        FROM orders o
        LEFT JOIN order_items oi ON o.order_id = oi.order_id
        WHERE DATE_FORMAT(o.order_date, '%Y-%m') = ?
        GROUP BY o.order_id
        ORDER BY o.order_date DESC
        LIMIT 50
    ");
    $stmt->execute([$date_filter]);
    $recent_orders = $stmt->fetchAll();

    // Get daily revenue breakdown
    $stmt = $conn->prepare("
        SELECT 
            DATE(order_date) as date,
            COUNT(*) as orders_count,
            SUM(total_amount) as daily_revenue
        FROM orders
        WHERE DATE_FORMAT(order_date, '%Y-%m') = ?
        AND status = 'delivered'
        GROUP BY DATE(order_date)
        ORDER BY date ASC
    ");
    $stmt->execute([$date_filter]);
    $daily_breakdown = $stmt->fetchAll();

    // Format response
    $response = [
        'success' => true,
        'period' => [
            'month' => (int)$month,
            'year' => (int)$year,
            'month_name' => date('F', mktime(0, 0, 0, $month, 1)),
            'formatted' => date('F Y', mktime(0, 0, 0, $month, 1, $year))
        ],
        'summary' => [
            'total_revenue' => (float)($stats['total_revenue'] ?? 0),
            'total_orders' => (int)($stats['total_orders'] ?? 0),
            'unique_customers' => (int)($stats['unique_customers'] ?? 0),
            'avg_order_value' => (float)($stats['avg_order_value'] ?? 0),
            'total_items_sold' => (int)$total_items_sold
        ],
        'best_selling' => array_map(function($item, $index) {
            return [
                'rank' => $index + 1,
                'meal_id' => (int)$item['meal_id'],
                'name' => $item['meal_name'],
                'category' => $item['category'],
                'quantity' => (int)$item['total_quantity'],
                'revenue' => (float)$item['total_revenue']
            ];
        }, $best_selling, array_keys($best_selling)),
        'recent_orders' => array_map(function($order) {
            return [
                'order_id' => (int)$order['order_id'],
                'order_number' => $order['order_number'],
                'customer_name' => $order['customer_name'],
                'item_count' => (int)$order['item_count'],
                'total_amount' => (float)$order['total_amount'],
                'status' => $order['status'],
                'order_date' => $order['order_date']
            ];
        }, $recent_orders),
        'daily_breakdown' => array_map(function($day) {
            return [
                'date' => $day['date'],
                'orders_count' => (int)$day['orders_count'],
                'revenue' => (float)$day['daily_revenue']
            ];
        }, $daily_breakdown)
    ];

    echo json_encode($response);

} catch (PDOException $e) {
    error_log("Get Report Error: " . $e->getMessage());
    jsonResponse(false, 'Failed to generate report');
} catch (Exception $e) {
    error_log("General Error: " . $e->getMessage());
    jsonResponse(false, 'An unexpected error occurred');
}