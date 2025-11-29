<?php
/**
 * Get Meals Controller
 * Aunt Joy's Restaurant
 */

require_once '../../config/db.php';

header('Content-Type: application/json');

try {
    $db = getDB();

    // Get filter parameters
    $category = sanitize($_GET['category'] ?? '');
    $search = sanitize($_GET['search'] ?? '');
    $in_stock_only = isset($_GET['in_stock_only']) && $_GET['in_stock_only'] === 'true';
    $featured = isset($_GET['featured']) && $_GET['featured'] === 'true';

    // Build query
    $sql = "SELECT meal_id, meal_name, description, price, category, image_path, in_stock 
            FROM meals WHERE 1=1";
    $params = [];

    // Add category filter
    if (!empty($category) && $category !== 'all') {
        $sql .= " AND category = ?";
        $params[] = $category;
    }

    // Add search filter
    if (!empty($search)) {
        $sql .= " AND (meal_name LIKE ? OR description LIKE ?)";
        $search_term = "%{$search}%";
        $params[] = $search_term;
        $params[] = $search_term;
    }

    // Add stock filter
    if ($in_stock_only) {
        $sql .= " AND in_stock = TRUE";
    }

    // Add featured filter (for homepage)
    if ($featured) {
        $sql .= " LIMIT 6";
    }

    // Add ordering
    $sql .= " ORDER BY meal_name ASC";

    // Execute query
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $meals = $stmt->fetchAll();

    // Format meals data
    $formatted_meals = array_map(function($meal) {
        // Extract just the filename from path
        $image_name = basename($meal['image_path']);
        
        return [
            'id' => (int)$meal['meal_id'],
            'name' => $meal['meal_name'],
            'description' => $meal['description'],
            'price' => (float)$meal['price'],
            'category' => $meal['category'],
            'image' => $image_name,
            'inStock' => (bool)$meal['in_stock']
        ];
    }, $meals);

    echo json_encode([
        'success' => true,
        'data' => $formatted_meals,
        'count' => count($formatted_meals)
    ]);

} catch (PDOException $e) {
    error_log("Get Meals Error: " . $e->getMessage());
    jsonResponse(false, 'Failed to fetch meals');
} catch (Exception $e) {
    error_log("General Error: " . $e->getMessage());
    jsonResponse(false, 'An unexpected error occurred');
}