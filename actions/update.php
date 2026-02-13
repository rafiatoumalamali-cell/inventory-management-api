<?php
/**
 * Update Inventory Item
 * 
 * Endpoint: POST /actions/update.php
 * Parameters: id, name, category, quantity, price, supplier (all required)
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
    // Validate required parameters
    $required = ['id', 'name', 'category', 'quantity', 'price', 'supplier'];
    if (!validatePostParams($required)) {
        jsonResponse(false, null, "Missing required fields");
    }
    
    // Sanitize and validate inputs
    $id = intval($_POST['id']);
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
    
    // Check if item exists
    $checkStmt = $pdo->prepare("SELECT id FROM inventory WHERE id = :id");
    $checkStmt->bindParam(':id', $id, PDO::PARAM_INT);
    $checkStmt->execute();
    
    if (!$checkStmt->fetch()) {
        jsonResponse(false, null, "Item not found or update failed");
    }
    
    // Prepare and execute update query
    $stmt = $pdo->prepare("UPDATE inventory SET name = :name, category = :category, quantity = :quantity, price = :price, supplier = :supplier WHERE id = :id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':category', $category);
    $stmt->bindParam(':quantity', $quantity, PDO::PARAM_INT);
    $stmt->bindParam(':price', $price);
    $stmt->bindParam(':supplier', $supplier);
    
    if ($stmt->execute()) {
        jsonResponse(true);
    } else {
        jsonResponse(false, null, "Item not found or update failed");
    }
    
} catch (PDOException $e) {
    // Log error and return error response
    error_log("Update Error: " . $e->getMessage());
    jsonResponse(false, null, "Item not found or update failed");
}
?>
