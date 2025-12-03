<?php
/**
 * API Entry Point
 * 
 * Handles all API requests for TaskFlow.
 */

// Load environment variables if .env file exists
$envFile = __DIR__ . '/../../config/.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        list($key, $value) = explode('=', $line, 2);
        putenv(trim($key) . '=' . trim($value));
    }
}

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Include autoloader
require_once __DIR__ . '/../../src/controllers/ApiController.php';

try {
    $controller = new ApiController();
    $controller->route();
} catch (Exception $e) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => 'Internal server error',
        'error' => getenv('APP_DEBUG') === 'true' ? $e->getMessage() : 'An error occurred'
    ], JSON_PRETTY_PRINT);
}

