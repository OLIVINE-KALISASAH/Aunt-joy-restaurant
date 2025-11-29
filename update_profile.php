<?php
/**
 * Update User Profile
 * Aunt Joy's Restaurant Online Ordering System
 */

// Start session
session_start();

// Include required files
require_once '../../config/db.php';
requireLogin();

// Set JSON response header
header('Content-Type: application/json');

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Invalid request method');
}

try {
    $user_id = $_SESSION['user_id'];
    
    // Get form data
    $full_name = isset($_POST['name']) ? sanitize($_POST['name']) : '';
    $current_password = isset($_POST['current_password']) ? $_POST['current_password'] : '';
    $new_password = isset($_POST['new_password']) ? $_POST['new_password'] : '';
    $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

    // Validate required fields
    if (empty($full_name)) {
        jsonResponse(false, 'Full name is required');
    }

    // Get database connection
    $conn = getDB();

    // Update name
    $stmt = $conn->prepare("UPDATE users SET full_name = ?, updated_at = CURRENT_TIMESTAMP WHERE user_id = ?");
    $stmt->execute([$full_name, $user_id]);

    // Update password if provided
    if (!empty($new_password)) {
        if (empty($current_password)) {
            jsonResponse(false, 'Current password is required to change password');
        }

        if ($new_password !== $confirm_password) {
            jsonResponse(false, 'New passwords do not match');
        }

        if (strlen($new_password) < 6) {
            jsonResponse(false, 'Password must be at least 5 characters');
        }

        // Verify current password
        $stmt = $conn->prepare("SELECT password_hash FROM users WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();

        if (!$user || !verifyPassword($current_password, $user['password_hash'])) {
            jsonResponse(false, 'Current password is incorrect');
        }

        // Update password
        $hashed_password = hashPassword($new_password);
        $stmt = $conn->prepare("UPDATE users SET password_hash = ?, updated_at = CURRENT_TIMESTAMP WHERE user_id = ?");
        $stmt->execute([$hashed_password, $user_id]);

        // Update session
        $_SESSION['user_name'] = $full_name;
        
        jsonResponse(true, 'Profile and password updated successfully');
    } else {
        // Update session
        $_SESSION['user_name'] = $full_name;
        
        jsonResponse(true, 'Profile updated successfully');
    }

} catch (PDOException $e) {
    error_log("Update Profile Error: " . $e->getMessage());
    jsonResponse(false, 'Failed to update profile');
} catch (Exception $e) {
    error_log("General Error: " . $e->getMessage());
    jsonResponse(false, 'An unexpected error occurred');
}

