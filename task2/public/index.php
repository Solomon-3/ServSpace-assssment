<?php
/**
 * Front Controller - Entry point for all requests
 */

// Define application path
$appPath = dirname(__DIR__);

// Autoload classes
spl_autoload_register(function ($class) {
    $file = dirname(__DIR__) . '/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

// Load configuration
require $appPath . '/app/config/Config.php';

// Load helper functions
require $appPath . '/app/helpers.php';

// Start the session
session_start();

// Create a new Router instance
$router = new App\Core\Router();

// Load routes
require $appPath . '/app/routes.php';

// Get the request URI and method
$uri = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$method = $_SERVER['REQUEST_METHOD'];

try {
    // Dispatch the request
    $router->direct($uri, $method);
} catch (Exception $e) {
    // Handle 404 Not Found
    header("HTTP/1.0 404 Not Found");
    echo '<h1>404 Page Not Found</h1>';
    echo '<p>The page you are looking for could not be found.</p>';
    // Uncomment for debugging
    // echo '<pre>' . $e->getMessage() . '</pre>';
}
