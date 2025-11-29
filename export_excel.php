<?php
/**
 * Export Sales Report to Excel (Manager)
 * Aunt Joy's Restaurant Online Ordering System
 * 
 * NOTE: This requires PhpSpreadsheet library
 * Install via: composer require phpoffice/phpspreadsheet
 * Or download from: https://phpspreadsheet.readthedocs.io/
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
            m.price,
            SUM(oi.quantity) as total_quantity,
            SUM(oi.subtotal) as total_revenue
        FROM order_items oi
        JOIN orders o ON oi.order_id = o.order_id
        JOIN meals m ON oi.meal_id = m.meal_id
        WHERE DATE_FORMAT(o.order_date, '%Y-%m') = ?
        AND o.status = 'delivered'
        GROUP BY m.meal_id
        ORDER BY total_quantity DESC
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
            o.delivery_address,
            o.total_amount,
            o.status
        FROM orders o
        WHERE DATE_FORMAT(o.order_date, '%Y-%m') = ?
        ORDER BY o.order_date DESC
    ");
    $stmt->execute([$date_filter]);
    $all_orders = $stmt->fetchAll();

    // SIMPLE CSV EXPORT (Alternative to Excel)
    // For production, use PhpSpreadsheet for proper Excel format
    
    $filename = 'sales_report_' . $month_name . '_' . $year . '.csv';
    
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    
    $output = fopen('php://output', 'w');
    
    // BOM for UTF-8
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
    
    // Title
    fputcsv($output, ['Aunt Joy\'s Restaurant - Sales Report']);
    fputcsv($output, ['Period: ' . $month_name . ' ' . $year]);
    fputcsv($output, ['Generated: ' . date('Y-m-d H:i:s')]);
    fputcsv($output, []);
    
    // Summary Section
    fputcsv($output, ['SUMMARY']);
    fputcsv($output, ['Total Revenue', formatPrice($stats['total_revenue'] ?? 0)]);
    fputcsv($output, ['Total Orders', $stats['total_orders'] ?? 0]);
    fputcsv($output, ['Unique Customers', $stats['unique_customers'] ?? 0]);
    fputcsv($output, ['Average Order Value', formatPrice($stats['avg_order_value'] ?? 0)]);
    fputcsv($output, ['Total Items Sold', $items_result['total_items_sold'] ?? 0]);
    fputcsv($output, []);
    
    // Best-Selling Items Section
    fputcsv($output, ['BEST-SELLING ITEMS']);
    fputcsv($output, ['Rank', 'Item Name', 'Category', 'Unit Price', 'Quantity Sold', 'Total Revenue']);
    
    foreach ($best_selling as $index => $item) {
        fputcsv($output, [
            $index + 1,
            $item['meal_name'],
            $item['category'],
            $item['price'],
            $item['total_quantity'],
            $item['total_revenue']
        ]);
    }
    
    fputcsv($output, []);
    
    // Orders Section
    fputcsv($output, ['ALL ORDERS']);
    fputcsv($output, ['Order Number', 'Date', 'Customer Name', 'Phone', 'Delivery Address', 'Total Amount', 'Status']);
    
    foreach ($all_orders as $order) {
        fputcsv($output, [
            $order['order_number'],
            $order['order_date'],
            $order['customer_name'],
            $order['customer_phone'],
            $order['delivery_address'],
            $order['total_amount'],
            strtoupper($order['status'])
        ]);
    }
    
    fclose($output);

    /* 
    // OPTION: Use PhpSpreadsheet for proper Excel format
    // Uncomment this section if PhpSpreadsheet is installed
    
    require '../vendor/autoload.php';
    use PhpOffice\PhpSpreadsheet\Spreadsheet;
    use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
    use PhpOffice\PhpSpreadsheet\Style\Fill;
    use PhpOffice\PhpSpreadsheet\Style\Alignment;
    
    $spreadsheet = new Spreadsheet();
    
    // Summary Sheet
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Summary');
    
    $sheet->setCellValue('A1', 'Aunt Joy\'s Restaurant');
    $sheet->setCellValue('A2', 'Sales Report - ' . $month_name . ' ' . $year);
    $sheet->getStyle('A1:A2')->getFont()->setBold(true)->setSize(14);
    
    $sheet->setCellValue('A4', 'Total Revenue');
    $sheet->setCellValue('B4', formatPrice($stats['total_revenue'] ?? 0));
    $sheet->setCellValue('A5', 'Total Orders');
    $sheet->setCellValue('B5', $stats['total_orders'] ?? 0);
    $sheet->setCellValue('A6', 'Unique Customers');
    $sheet->setCellValue('B6', $stats['unique_customers'] ?? 0);
    $sheet->setCellValue('A7', 'Average Order Value');
    $sheet->setCellValue('B7', formatPrice($stats['avg_order_value'] ?? 0));
    
    // Best-Selling Sheet
    $sheet2 = $spreadsheet->createSheet();
    $sheet2->setTitle('Best-Selling Items');
    
    $sheet2->setCellValue('A1', 'Rank');
    $sheet2->setCellValue('B1', 'Item Name');
    $sheet2->setCellValue('C1', 'Category');
    $sheet2->setCellValue('D1', 'Quantity');
    $sheet2->setCellValue('E1', 'Revenue');
    
    $row = 2;
    foreach ($best_selling as $index => $item) {
        $sheet2->setCellValue('A' . $row, $index + 1);
        $sheet2->setCellValue('B' . $row, $item['meal_name']);
        $sheet2->setCellValue('C' . $row, $item['category']);
        $sheet2->setCellValue('D' . $row, $item['total_quantity']);
        $sheet2->setCellValue('E' . $row, $item['total_revenue']);
        $row++;
    }
    
    // Orders Sheet
    $sheet3 = $spreadsheet->createSheet();
    $sheet3->setTitle('Orders');
    
    $sheet3->setCellValue('A1', 'Order Number');
    $sheet3->setCellValue('B1', 'Date');
    $sheet3->setCellValue('C1', 'Customer');
    $sheet3->setCellValue('D1', 'Phone');
    $sheet3->setCellValue('E1', 'Total');
    $sheet3->setCellValue('F1', 'Status');
    
    $row = 2;
    foreach ($all_orders as $order) {
        $sheet3->setCellValue('A' . $row, $order['order_number']);
        $sheet3->setCellValue('B' . $row, $order['order_date']);
        $sheet3->setCellValue('C' . $row, $order['customer_name']);
        $sheet3->setCellValue('D' . $row, $order['customer_phone']);
        $sheet3->setCellValue('E' . $row, $order['total_amount']);
        $sheet3->setCellValue('F' . $row, $order['status']);
        $row++;
    }
    
    // Output
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="sales_report_' . $month_name . '_' . $year . '.xlsx"');
    
    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');
    */

} catch (PDOException $e) {
    error_log("Export Excel Error: " . $e->getMessage());
    die('Failed to generate Excel report');
} catch (Exception $e) {
    error_log("General Error: " . $e->getMessage());
    die('An unexpected error occurred');
}