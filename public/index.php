<?php
// Define base path and application paths
define('BASE_PATH', '/doc-pro-ai-portal');
define('APP_ROOT', dirname(__DIR__));
define('PUBLIC_ROOT', __DIR__);

// Load environment variables
require_once APP_ROOT . '/vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(APP_ROOT);
$dotenv->load();

// Error reporting (adjust for development/production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Autoloader
spl_autoload_register(function($className) {
    // PSR-4 style autoloading
    if (strncmp('App\\', $className, 4) === 0) {
        $baseDir = APP_ROOT . '/app/';
        $prefix = 'App\\';
        $len = 4;
    } elseif (strncmp('Core\\', $className, 5) === 0) {
        $baseDir = APP_ROOT . '/core/';
        $prefix = 'Core\\';
        $len = 5;
    } else {
        return;
    }
    
    // Remove the prefix and convert namespace to file path
    $relativeClass = substr($className, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

// Core Router and application initialization
require_once APP_ROOT . '/core/Router.php';

// Start the application
use Core\Router;

try {
    $router = new Router(BASE_PATH);
} catch (Exception $e) {
    // Basic error handling
    die('Application Error: ' . $e->getMessage());
}