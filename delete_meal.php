<?php
/**
 * Delete Meal (Admin)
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
    // Get POST data
    $meal_id = isset($_POST['meal_id']) ? intval($_POST['meal_id']) : 0;

    if ($meal_id <= 0) {
        jsonResponse(false, 'Invalid meal ID');
    }

    // Get database connection
    $conn = getDB();

    // Check if meal exists
    $stmt = $conn->prepare("SELECT meal_id, image_path FROM meals WHERE meal_id = ?");
    $stmt->execute([$meal_id]);
    $meal = $stmt->fetch();

    if (!$meal) {
        jsonResponse(false, 'Meal not found');
    }

    // Delete meal image if exists
    if (!empty($meal['image_path']) && $meal['image_path'] !== 'assets/images/meals/default.jpg') {
        $image_path = ROOT_PATH . '/' . $meal['image_path'];
        if (file_exists($image_path)) {
            unlink($image_path);
        }
    }

    // Delete meal from database
    $stmt = $conn->prepare("DELETE FROM meals WHERE meal_id = ?");
    $result = $stmt->execute([$meal_id]);

    if ($result) {
        jsonResponse(true, 'Meal deleted successfully');
    } else {
        jsonResponse(false, 'Failed to delete meal');
    }

} catch (PDOException $e) {
    error_log("Delete Meal Error: " . $e->getMessage());
    jsonResponse(false, 'Failed to delete meal');
} catch (Exception $e) {
    error_log("General Error: " . $e->getMessage());
    jsonResponse(false, 'An unexpected error occurred');
}

