<?php
/**
 * Place Order Controller
 * Aunt Joy's Restaurant
 */

require_once '../../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Invalid request method');
}

try {
    // Get JSON data
    $json_data = file_get_contents('php://input');
    $data = json_decode($json_data, true);

    if (!$data) {
        jsonResponse(false, 'Invalid JSON data');
    }

    // Extract order data
    $items = $data['items'] ?? [];
    $delivery_address = sanitize($data['deliveryAddress'] ?? '');
    $contact_number = sanitize($data['contactNumber'] ?? '');
    $delivery_notes = sanitize($data['deliveryNotes'] ?? '');
    $subtotal = floatval($data['subtotal'] ?? 0);
    $delivery_fee = floatval($data['deliveryFee'] ?? 2000);
    $total = floatval($data['total'] ?? 0);

    // Validate required fields
    if (empty($items)) {
        jsonResponse(false, 'Cart is empty');
    }

    if (empty($delivery_address)) {
        jsonResponse(false, 'Delivery address is required');
    }

    if (empty($contact_number)) {
        jsonResponse(false, 'Contact number is required');
    }

    if (!validatePhone($contact_number)) {
        jsonResponse(false, 'Invalid phone number format');
    }

    // Get customer info
    $customer_id = isLoggedIn() ? getCurrentUser()['id'] : null;
    $customer_name = isLoggedIn() ? getCurrentUser()['name'] : 'Guest';

    if (!$customer_id) {
        jsonResponse(false, 'Please login to place an order');
    }

    // Get database connection
    $db = getDB();
    $db->beginTransaction();

    try {
        // Generate unique order number
        $order_number = 'ORD' . date('Ymd') . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);

        // Insert order
        $stmt = $db->prepare("
            INSERT INTO orders (
                order_number, customer_id, customer_name, customer_phone, 
                delivery_address, delivery_notes, subtotal, delivery_fee, 
                total_amount, status
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'new')
        ");

        $stmt->execute([
            $order_number,
            $customer_id,
            $customer_name,
            $contact_number,
            $delivery_address,
            $delivery_notes,
            $subtotal,
            $delivery_fee,
            $total
        ]);

        $order_id = $db->lastInsertId();

        // Insert order items
        $stmt = $db->prepare("
            INSERT INTO order_items (order_id, meal_id, meal_name, quantity, unit_price, subtotal)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        foreach ($items as $item) {
            $item_subtotal = $item['price'] * $item['quantity'];
            $stmt->execute([
                $order_id,
                $item['id'],
                $item['name'],
                $item['quantity'],
                $item['price'],
                $item_subtotal
            ]);
        }

        // Commit transaction
        $db->commit();

        jsonResponse(true, 'Order placed successfully', [
            'order_id' => $order_id,
            'order_number' => $order_number,
            'total' => $total
        ]);

    } catch (Exception $e) {
        $db->rollBack();
        throw $e;
    }

} catch (PDOException $e) {
    error_log("Place Order Error: " . $e->getMessage());
    jsonResponse(false, 'Failed to place order');
} catch (Exception $e) {
    error_log("General Error: " . $e->getMessage());
    jsonResponse(false, 'An unexpected error occurred');
}