<?php
require_once 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Delete the most recent profile
        $stmt = $conn->prepare("DELETE FROM user_profiles ORDER BY created_at DESC LIMIT 1");
        $stmt->execute();
        
        // Return success with redirect to header.php
        echo json_encode([
            'success' => true,
            'redirect' => 'header.php',
            'message' => 'Profile deleted successfully'
        ]);
        
    } catch (PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    }
    exit;
}