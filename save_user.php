<?php
/**
 * Save/Update User (Admin)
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
    $user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
    $full_name = isset($_POST['full_name']) ? sanitize($_POST['full_name']) : '';
    $email = isset($_POST['email']) ? sanitize($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? sanitize($_POST['phone']) : '';
    $role = isset($_POST['role']) ? sanitize($_POST['role']) : '';
    $address = isset($_POST['address']) ? sanitize($_POST['address']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    // Validate required fields
    if (empty($full_name)) {
        jsonResponse(false, 'Full name is required');
    }

    if (empty($email)) {
        jsonResponse(false, 'Email is required');
    }

    if (!validateEmail($email)) {
        jsonResponse(false, 'Invalid email format');
    }

    if (empty($phone)) {
        jsonResponse(false, 'Phone number is required');
    }

    if (!validatePhone($phone)) {
        jsonResponse(false, 'Invalid phone number format');
    }

    if (empty($role)) {
        jsonResponse(false, 'Role is required');
    }

    $valid_roles = ['customer', 'admin', 'sales', 'manager'];
    if (!in_array($role, $valid_roles)) {
        jsonResponse(false, 'Invalid role');
    }

    // Get database connection
    $conn = getDB();

    if ($user_id > 0) {
        // Update existing user
        // Check if email already exists for another user
        $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ? AND user_id != ?");
        $stmt->execute([$email, $user_id]);
        if ($stmt->fetch()) {
            jsonResponse(false, 'Email already exists');
        }

        // Build update query
        if (!empty($password)) {
            if (strlen($password) < 6) {
                jsonResponse(false, 'Password must be at least 6 characters');
            }
            $hashed_password = hashPassword($password);
            $stmt = $conn->prepare("
                UPDATE users 
                SET full_name = ?, email = ?, phone = ?, role = ?, address = ?, 
                    password_hash = ?, updated_at = CURRENT_TIMESTAMP
                WHERE user_id = ?
            ");
            $stmt->execute([$full_name, $email, $phone, $role, $address, $hashed_password, $user_id]);
        } else {
            $stmt = $conn->prepare("
                UPDATE users 
                SET full_name = ?, email = ?, phone = ?, role = ?, address = ?, 
                    updated_at = CURRENT_TIMESTAMP
                WHERE user_id = ?
            ");
            $stmt->execute([$full_name, $email, $phone, $role, $address, $user_id]);
        }

        jsonResponse(true, 'User updated successfully', ['user_id' => $user_id]);

    } else {
        // Insert new user
        if (empty($password)) {
            jsonResponse(false, 'Password is required for new users');
        }

        if (strlen($password) < 6) {
            jsonResponse(false, 'Password must be at least 6 characters');
        }

        // Check if email already exists
        $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            jsonResponse(false, 'Email already exists');
        }

        $hashed_password = hashPassword($password);
        $stmt = $conn->prepare("
            INSERT INTO users (full_name, email, phone, role, address, password_hash)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$full_name, $email, $phone, $role, $address, $hashed_password]);

        $new_user_id = $conn->lastInsertId();

        jsonResponse(true, 'User added successfully', ['user_id' => $new_user_id]);
    }

} catch (PDOException $e) {
    error_log("Save User Error: " . $e->getMessage());
    jsonResponse(false, 'Failed to save user');
} catch (Exception $e) {
    error_log("General Error: " . $e->getMessage());
    jsonResponse(false, 'An unexpected error occurred');
}

