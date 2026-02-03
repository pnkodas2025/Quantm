<?php
require_once '../vendor/autoload.php';

use App\Services\AuthService;
use App\Services\LoggingService;

// Initialize application
session_start();

// Load configuration
$config = require '../config/app.php';

// Set up logging
$logger = new LoggingService($config['logging']);

// Handle request
$requestUri = $_SERVER['REQUEST_URI'];
$requestMethod = $_SERVER['REQUEST_METHOD'];

// Route the request
switch ($requestUri) {
    case '/login':
        (new AuthService())->login();
        break;
    case '/register':
        (new AuthService())->register();
        break;
    case '/dashboard':
        // Logic to display dashboard
        break;
    default:
        http_response_code(404);
        echo "404 Not Found";
        break;
}

// Log the request
$logger->log("Request: $requestMethod $requestUri");
?>