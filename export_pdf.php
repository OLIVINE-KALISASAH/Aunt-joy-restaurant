<?php
/**
 * Export Sales Report to PDF (Manager)
 * Aunt Joy's Restaurant Online Ordering System
 * 
 * NOTE: This is a simple HTML-to-PDF export using browser print functionality
 * For production, consider using libraries like TCPDF or FPDF
 */

// Start session
session_start();

// Include required files
require_once '../../config/db.php';
requireRole(['manager', 'admin']);

try {
    // Get report parameters
    $month = isset($_GET['month']) ? intval($_GET['month']) : date('n');
    $year = isset($_GET['year']) ? intval($_GET['year']) : date('Y');

    // Validate parameters
    if ($month < 1 || $month > 12 || $year < 2000 || $year > 2100) {
        die('Invalid parameters');
    }

    // Format month for SQL
    $month_str = str_pad($month, 2, '0', STR_PAD_LEFT);
    $date_filter = "{$year}-{$month_str}";
    $month_name = date('F', mktime(0, 0, 0, $month, 1));

    // Get database connection
    $conn = getDB();

    // Fetch report data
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

    // Get items sold
    $stmt = $conn->prepare("
        SELECT SUM(oi.quantity) as total_items_sold
        FROM order_items oi
        JOIN orders o ON oi.order_id = o.order_id
        WHERE DATE_FORMAT(o.order_date, '%Y-%m') = ?
        AND o.status = 'delivered'
    ");
    $stmt->execute([$date_filter]);
    $items_result = $stmt->fetch();

    // Get best-selling items
    $stmt = $conn->prepare("
        SELECT 
            m.meal_name,
            m.category,
            SUM(oi.quantity) as total_quantity,
            SUM(oi.subtotal) as total_revenue
        FROM order_items oi
        JOIN orders o ON oi.order_id = o.order_id
        JOIN meals m ON oi.meal_id = m.meal_id
        WHERE DATE_FORMAT(o.order_date, '%Y-%m') = ?
        AND o.status = 'delivered'
        GROUP BY m.meal_id
        ORDER BY total_quantity DESC
        LIMIT 10
    ");
    $stmt->execute([$date_filter]);
    $best_selling = $stmt->fetchAll();

    // Get all orders
    $stmt = $conn->prepare("
        SELECT 
            o.order_number,
            o.order_date,
            o.customer_name,
            o.customer_phone,
            o.total_amount,
            o.status
        FROM orders o
        WHERE DATE_FORMAT(o.order_date, '%Y-%m') = ?
        ORDER BY o.order_date DESC
    ");
    $stmt->execute([$date_filter]);
    $all_orders = $stmt->fetchAll();

    // Output HTML for PDF (using browser print)
    header('Content-Type: text/html; charset=utf-8');
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Sales Report - <?php echo $month_name . ' ' . $year; ?></title>
        <style>
            @media print {
                @page {
                    margin: 1cm;
                }
                body {
                    margin: 0;
                    padding: 20px;
                }
            }
            body {
                font-family: Arial, sans-serif;
                line-height: 1.6;
                color: #333;
                max-width: 800px;
                margin: 0 auto;
                padding: 20px;
            }
            h1 {
                color: #e67e22;
                text-align: center;
                border-bottom: 3px solid #e67e22;
                padding-bottom: 10px;
            }
            h2 {
                color: #2c3e50;
                margin-top: 30px;
                border-bottom: 2px solid #eee;
                padding-bottom: 5px;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                margin: 20px 0;
            }
            th, td {
                border: 1px solid #ddd;
                padding: 8px;
                text-align: left;
            }
            th {
                background-color: #e67e22;
                color: white;
            }
            tr:nth-child(even) {
                background-color: #f9f9f9;
            }
            .summary {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
                margin: 20px 0;
            }
            .summary-item {
                background: #f5f5f5;
                padding: 15px;
                border-radius: 5px;
                border-left: 4px solid #e67e22;
            }
            .summary-label {
                font-size: 0.9em;
                color: #666;
            }
            .summary-value {
                font-size: 1.5em;
                font-weight: bold;
                color: #2c3e50;
            }
            .footer {
                text-align: center;
                margin-top: 40px;
                padding-top: 20px;
                border-top: 2px solid #eee;
                color: #666;
                font-size: 0.9em;
            }
        </style>
    </head>
    <body>
        <h1>Aunt Joy's Restaurant</h1>
        <h2 style="text-align: center; color: #666;">Sales Report - <?php echo $month_name . ' ' . $year; ?></h2>
        <p style="text-align: center; color: #999;">Generated: <?php echo date('Y-m-d H:i:s'); ?></p>

        <h2>Summary</h2>
        <div class="summary">
            <div class="summary-item">
                <div class="summary-label">Total Revenue</div>
                <div class="summary-value"><?php echo formatPrice($stats['total_revenue'] ?? 0); ?></div>
            </div>
            <div class="summary-item">
                <div class="summary-label">Total Orders</div>
                <div class="summary-value"><?php echo $stats['total_orders'] ?? 0; ?></div>
            </div>
            <div class="summary-item">
                <div class="summary-label">Unique Customers</div>
                <div class="summary-value"><?php echo $stats['unique_customers'] ?? 0; ?></div>
            </div>
            <div class="summary-item">
                <div class="summary-label">Average Order Value</div>
                <div class="summary-value"><?php echo formatPrice($stats['avg_order_value'] ?? 0); ?></div>
            </div>
            <div class="summary-item">
                <div class="summary-label">Total Items Sold</div>
                <div class="summary-value"><?php echo $items_result['total_items_sold'] ?? 0; ?></div>
            </div>
        </div>

        <h2>Best-Selling Items</h2>
        <?php if (count($best_selling) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Rank</th>
                    <th>Item Name</th>
                    <th>Category</th>
                    <th>Quantity Sold</th>
                    <th>Revenue</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($best_selling as $index => $item): ?>
                <tr>
                    <td><?php echo $index + 1; ?></td>
                    <td><?php echo htmlspecialchars($item['meal_name']); ?></td>
                    <td><?php echo ucfirst($item['category']); ?></td>
                    <td><?php echo $item['total_quantity']; ?></td>
                    <td><?php echo formatPrice($item['total_revenue']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <p>No items sold in this period.</p>
        <?php endif; ?>

        <h2>All Orders</h2>
        <?php if (count($all_orders) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Order Number</th>
                    <th>Date</th>
                    <th>Customer</th>
                    <th>Phone</th>
                    <th>Total Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($all_orders as $order): ?>
                <tr>
                    <td><?php echo htmlspecialchars($order['order_number']); ?></td>
                    <td><?php echo date('Y-m-d H:i', strtotime($order['order_date'])); ?></td>
                    <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                    <td><?php echo htmlspecialchars($order['customer_phone']); ?></td>
                    <td><?php echo formatPrice($order['total_amount']); ?></td>
                    <td><?php echo ucfirst($order['status']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <p>No orders found in this period.</p>
        <?php endif; ?>

        <div class="footer">
            <p>© <?php echo date('Y'); ?> Aunt Joy's Restaurant. All rights reserved.</p>
            <p>Mzuzu, Malawi</p>
        </div>

        <script>
            // Auto-print when page loads
            window.onload = function() {
                window.print();
            };
        </script>
    </body>
    </html>
    <?php

} catch (PDOException $e) {
    error_log("Export PDF Error: " . $e->getMessage());
    die('Failed to generate PDF report');
} catch (Exception $e) {
    error_log("General Error: " . $e->getMessage());
    die('An unexpected error occurred');
}

