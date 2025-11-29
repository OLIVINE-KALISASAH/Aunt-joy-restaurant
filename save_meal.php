<?php
/**
 * Save/Update Meal (Admin)
 * Aunt Joy's Restaurant Online Ordering System
 */

// Start session
session_start();

// Include required files
require_once '../../config/db.php';
requireRole('admin');

// Set JSON response header
header('Content-Type: application/json');

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Invalid request method');
}

try {
    // Get form data
    $meal_id = isset($_POST['meal_id']) ? intval($_POST['meal_id']) : 0;
    $meal_name = isset($_POST['meal_name']) ? sanitize($_POST['meal_name']) : '';
    $description = isset($_POST['description']) ? sanitize($_POST['description']) : '';
    $price = isset($_POST['price']) ? floatval($_POST['price']) : 0;
    $category = isset($_POST['category']) ? sanitize($_POST['category']) : '';
    $in_stock = isset($_POST['in_stock']) ? intval($_POST['in_stock']) : 1;

    // Validate required fields
    if (empty($meal_name)) {
        jsonResponse(false, 'Meal name is required');
    }

    if (empty($description)) {
        jsonResponse(false, 'Description is required');
    }

    if ($price <= 0) {
        jsonResponse(false, 'Price must be greater than zero');
    }

    if (empty($category)) {
        jsonResponse(false, 'Category is required');
    }

    // Handle image upload
    $image_path = '';
    if (isset($_FILES['meal_image']) && $_FILES['meal_image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = rtrim(UPLOAD_PATH, '/\\');
        
        // Create directory if it doesn't exist
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $file_extension = strtolower(pathinfo($_FILES['meal_image']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($file_extension, $allowed_extensions)) {
            jsonResponse(false, 'Invalid image format. Allowed: JPG, PNG, GIF');
        }

        // Generate unique filename
        $filename = uniqid('meal_') . '.' . $file_extension;
        $image_path = 'assets/images/meals/' . $filename;
        $full_path = $upload_dir . DIRECTORY_SEPARATOR . $filename;

        if (!move_uploaded_file($_FILES['meal_image']['tmp_name'], $full_path)) {
            jsonResponse(false, 'Failed to upload image');
        }
    }

    // Get database connection
    $conn = getDB();

    if ($meal_id > 0) {
        // Update existing meal
        if (!empty($image_path)) {
            // Update with new image
            $stmt = $conn->prepare("
                UPDATE meals 
                SET meal_name = ?, description = ?, price = ?, category = ?, 
                    image_path = ?, in_stock = ?, updated_at = CURRENT_TIMESTAMP
                WHERE meal_id = ?
            ");
            $stmt->execute([$meal_name, $description, $price, $category, $image_path, $in_stock, $meal_id]);
        } else {
            // Update without changing image
            $stmt = $conn->prepare("
                UPDATE meals 
                SET meal_name = ?, description = ?, price = ?, category = ?, 
                    in_stock = ?, updated_at = CURRENT_TIMESTAMP
                WHERE meal_id = ?
            ");
            $stmt->execute([$meal_name, $description, $price, $category, $in_stock, $meal_id]);
        }

        jsonResponse(true, 'Meal updated successfully', ['meal_id' => $meal_id]);

    } else {
        // Insert new meal
        if (empty($image_path)) {
            $image_path = 'assets/images/meals/default.jpg'; // Use default image placeholder
        }

        $stmt = $conn->prepare("
            INSERT INTO meals (meal_name, description, price, category, image_path, in_stock)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$meal_name, $description, $price, $category, $image_path, $in_stock]);

        $new_meal_id = $conn->lastInsertId();

        jsonResponse(true, 'Meal added successfully', ['meal_id' => $new_meal_id]);
    }

} catch (PDOException $e) {
    error_log("Save Meal Error: " . $e->getMessage());
    jsonResponse(false, 'Failed to save meal');
} catch (Exception $e) {
    error_log("General Error: " . $e->getMessage());
    jsonResponse(false, 'An unexpected error occurred');
}