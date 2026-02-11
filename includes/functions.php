<?php
/**
 * Helper Functions for Inventory Management API
 * 
 * Provides utility functions for consistent JSON responses and input validation
 */

/**
 * Send JSON response and exit
 * 
 * @param bool $success Whether the operation was successful
 * @param mixed $data Data to return (optional)
 * @param string $error Error message (optional)
 */
function jsonResponse($success, $data = null, $error = null) {
    header('Content-Type: application/json');
    
    $response = ['success' => $success];
    
    if ($data !== null) {
        $response['data'] = $data;
    }
    
    if ($error !== null) {
        $response['error'] = $error;
    }
    
    echo json_encode($response);
    exit;
}

/**
 * Validate required POST parameters
 * 
 * @param array $required Array of required parameter names
 * @return bool True if all required parameters are present and not empty
 */
function validatePostParams($required) {
    foreach ($required as $param) {
        if (!isset($_POST[$param]) || trim($_POST[$param]) === '') {
            return false;
        }
    }
    return true;
}

/**
 * Validate required GET parameters
 * 
 * @param array $required Array of required parameter names
 * @return bool True if all required parameters are present and not empty
 */
function validateGetParams($required) {
    foreach ($required as $param) {
        if (!isset($_GET[$param]) || trim($_GET[$param]) === '') {
            return false;
        }
    }
    return true;
}

/**
 * Sanitize input string
 * 
 * @param string $input Input string to sanitize
 * @return string Sanitized string
 */
function sanitizeInput($input) {
    return htmlspecialchars(strip_tags(trim($input)));
}

/**
 * Set CORS headers (if needed for cross-origin requests)
 */
function setCorsHeaders() {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    
    // Handle preflight requests
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit;
    }
}
?>
