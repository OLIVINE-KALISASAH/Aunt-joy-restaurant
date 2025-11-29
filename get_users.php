<?php
/**
 * Get All Users (Admin)
 * Aunt Joy's Restaurant Online Ordering System
 */

// Start session
session_start();

// Include required files
require_once '../../config/db.php';
requireRole('admin');

// Set JSON response header
header('Content-Type: application/json');

try {
    // Get database connection
    $conn = getDB();

    // Get filter parameters
    $role = isset($_GET['role']) ? sanitize($_GET['role']) : '';
    $search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
    $active_only = isset($_GET['active_only']) && $_GET['active_only'] === 'true';

    // Build query
    $sql = "SELECT user_id, full_name, email, phone, role, address, is_active, created_at 
            FROM users WHERE 1=1";
    $params = [];

    // Add role filter
    if (!empty($role) && $role !== 'all') {
        $sql .= " AND role = ?";
        $params[] = $role;
    }

    // Add search filter
    if (!empty($search)) {
        $sql .= " AND (full_name LIKE ? OR email LIKE ? OR phone LIKE ?)";
        $search_term = "%{$search}%";
        $params[] = $search_term;
        $params[] = $search_term;
        $params[] = $search_term;
    }

    // Add active filter
    if ($active_only) {
        $sql .= " AND is_active = TRUE";
    }

    // Add ordering
    $sql .= " ORDER BY created_at DESC";

    // Execute query
    $stmt = $conn->prepare($sql);
    if (!$stmt->execute($params)) {
        throw new Exception("Query execution failed: " . implode(", ", $stmt->errorInfo()));
    }
    
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if ($users === false) {
        throw new Exception("Failed to fetch user data");
    }

    // Format users data
    $formatted_users = array_map(function($user) {
        return [
            'id' => (int)$user['user_id'],
            'name' => $user['full_name'],
            'email' => $user['email'],
            'phone' => $user['phone'],
            'role' => $user['role'],
            'address' => $user['address'],
            'is_active' => (bool)$user['is_active'],
            'created_at' => $user['created_at']
        ];
    }, $users);

    echo json_encode([
        'success' => true,
        'data' => $formatted_users,
        'count' => count($formatted_users)
    ]);

} catch (PDOException $e) {
    error_log("Get Users Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to fetch users',
        'error' => $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log("General Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'An unexpected error occurred',
        'error' => $e->getMessage()
    ]);
}