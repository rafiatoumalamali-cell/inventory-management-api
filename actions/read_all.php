<?php
/**
 * Read All Inventory Items
 * 
 * Endpoint: GET /actions/read_all.php
 * Returns: JSON array of all inventory items
 */

// Include required files
require_once '../config/database.php';
require_once '../includes/functions.php';

// Set CORS headers
setCorsHeaders();

// Set headers
header('Content-Type: application/json');

try {
    // Get database connection
    $pdo = getDbConnection();
    
    // Prepare and execute query
    $stmt = $pdo->prepare("SELECT id, name, category, quantity, price, supplier, created_at FROM inventory ORDER BY id ASC");
    $stmt->execute();
    
    // Fetch all results
    $items = $stmt->fetchAll();
    
    // Return success response with data
    jsonResponse(true, $items);
    
} catch (PDOException $e) {
    // Log error and return error response
    error_log("Read All Error: " . $e->getMessage());
    jsonResponse(false, null, "Failed to retrieve inventory items");
}
?>
