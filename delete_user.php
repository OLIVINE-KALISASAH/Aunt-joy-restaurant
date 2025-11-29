<?php
/**
 * Delete User (Admin)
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
    $user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;

    if ($user_id <= 0) {
        jsonResponse(false, 'Invalid user ID');
    }

    // Prevent deleting own account
    if ($user_id == $_SESSION['user_id']) {
        jsonResponse(false, 'You cannot delete your own account');
    }

    // Get database connection
    $conn = getDB();

    // Check if user exists
    $stmt = $conn->prepare("SELECT user_id, role FROM users WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();

    if (!$user) {
        jsonResponse(false, 'User not found');
    }

    // Prevent deleting the last admin
    if ($user['role'] === 'admin') {
        $stmt = $conn->prepare("SELECT COUNT(*) as count FROM users WHERE role = 'admin'");
        $stmt->execute();
        $admin_count = $stmt->fetch()['count'];
        
        if ($admin_count <= 1) {
            jsonResponse(false, 'Cannot delete the last admin user');
        }
    }

    // Delete user (soft delete by setting is_active = FALSE, or hard delete)
    // Using soft delete to preserve order history
    $stmt = $conn->prepare("UPDATE users SET is_active = FALSE, updated_at = CURRENT_TIMESTAMP WHERE user_id = ?");
    $result = $stmt->execute([$user_id]);

    if ($result) {
        jsonResponse(true, 'User deleted successfully');
    } else {
        jsonResponse(false, 'Failed to delete user');
    }

} catch (PDOException $e) {
    error_log("Delete User Error: " . $e->getMessage());
    jsonResponse(false, 'Failed to delete user');
} catch (Exception $e) {
    error_log("General Error: " . $e->getMessage());
    jsonResponse(false, 'An unexpected error occurred');
}

