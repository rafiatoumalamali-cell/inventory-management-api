<?php
/**
 * Read One Inventory Item
 * 
 * Endpoint: GET /actions/read_one.php?id=1
 * Parameters: id (required)
 * Returns: JSON object with single inventory item or error
 */

// Include required files
require_once '../config/database.php';
require_once '../includes/functions.php';

// Set CORS headers
setCorsHeaders();

// Set headers
header('Content-Type: application/json');

try {
    // Validate required parameter
    if (!isset($_GET['id']) || trim($_GET['id']) === '') {
        jsonResponse(false, null, "Missing required parameter: id");
    }
    
    $id = intval($_GET['id']);
    
    // Get database connection
    $pdo = getDbConnection();
    
    // Prepare and execute query
    $stmt = $pdo->prepare("SELECT id, name, category, quantity, price, supplier, created_at FROM inventory WHERE id = :id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    
    // Fetch result
    $item = $stmt->fetch();
    
    // Check if item exists
    if ($item) {
        jsonResponse(true, $item);
    } else {
        jsonResponse(false, null, "not found");
    }
    
} catch (PDOException $e) {
    // Log error and return error response
    error_log("Read One Error: " . $e->getMessage());
    jsonResponse(false, null, "Failed to retrieve inventory item");
}
?>
