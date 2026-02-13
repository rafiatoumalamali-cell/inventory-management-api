<?php
/**
 * Delete Inventory Item
 * 
 * Endpoint: POST /actions/delete.php
 * Parameters: id (required)
 * Returns: JSON success/error response
 */

// Include required files
require_once '../config/database.php';
require_once '../includes/functions.php';

// Set CORS headers
setCorsHeaders();

// Set headers
header('Content-Type: application/json');

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, null, "Method not allowed. Received: " . $_SERVER['REQUEST_METHOD'] . ". Use POST.");
}

try {
    // Validate required parameter
    if (!isset($_POST['id']) || trim($_POST['id']) === '') {
        jsonResponse(false, null, "Missing required parameter: id");
    }
    
    $id = intval($_POST['id']);
    
    // Get database connection
    $pdo = getDbConnection();
    
    // Check if item exists
    $checkStmt = $pdo->prepare("SELECT id FROM inventory WHERE id = :id");
    $checkStmt->bindParam(':id', $id, PDO::PARAM_INT);
    $checkStmt->execute();
    
    if (!$checkStmt->fetch()) {
        jsonResponse(false, null, "Item not found or delete failed");
    }
    
    // Prepare and execute delete query
    $stmt = $pdo->prepare("DELETE FROM inventory WHERE id = :id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    
    if ($stmt->execute()) {
        jsonResponse(true);
    } else {
        jsonResponse(false, null, "Item not found or delete failed");
    }
    
} catch (PDOException $e) {
    // Log error and return error response
    error_log("Delete Error: " . $e->getMessage());
    jsonResponse(false, null, "Item not found or delete failed");
}
?>
