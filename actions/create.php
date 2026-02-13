<?php
/**
 * Create New Inventory Item
 * 
 * Endpoint: POST /actions/create.php
 * Parameters: name, category, quantity, price, supplier (all required)
 * Returns: JSON object with new item ID or error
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
    // Validate required parameters
    $required = ['name', 'category', 'quantity', 'price', 'supplier'];
    if (!validatePostParams($required)) {
        jsonResponse(false, null, "Missing required fields");
    }
    
    // Sanitize and validate inputs
    $name = sanitizeInput($_POST['name']);
    $category = sanitizeInput($_POST['category']);
    $quantity = intval($_POST['quantity']);
    $price = floatval($_POST['price']);
    $supplier = sanitizeInput($_POST['supplier']);
    
    // Validate numeric values
    if ($quantity < 0) {
        jsonResponse(false, null, "Quantity must be a positive number");
    }
    
    if ($price < 0) {
        jsonResponse(false, null, "Price must be a positive number");
    }
    
    // Get database connection
    $pdo = getDbConnection();
    
    // Prepare and execute insert query
    $stmt = $pdo->prepare("INSERT INTO inventory (name, category, quantity, price, supplier) VALUES (:name, :category, :quantity, :price, :supplier)");
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':category', $category);
    $stmt->bindParam(':quantity', $quantity, PDO::PARAM_INT);
    $stmt->bindParam(':price', $price);
    $stmt->bindParam(':supplier', $supplier);
    
    if ($stmt->execute()) {
        $newId = $pdo->lastInsertId();
        jsonResponse(true, ['id' => intval($newId)]);
    } else {
        jsonResponse(false, null, "Failed to create inventory item");
    }
    
} catch (PDOException $e) {
    // Log error and return error response
    error_log("Create Error: " . $e->getMessage());
    jsonResponse(false, null, "Failed to create inventory item");
}
?>
