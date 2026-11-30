<?php
// ←←← ADD THESE TWO LINES AT THE VERY TOP ←←←
error_reporting(E_ALL);
ini_set('display_errors', 1);

date_default_timezone_set('Asia/Kolkata');

session_start();
require_once __DIR__ . '/config/auth-config.php';

define('BASE_PATH', __DIR__);
define('BASE_URL', 'https://test.altmod.in');

require_once __DIR__ . '/vendor/autoload.php';
// Autoloader
spl_autoload_register(function ($class) {
    $file = BASE_PATH . '/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) {
        require_once $file;
    } else {
        echo "Autoloader could not find: $file<br>";
    }
});

// Load config & helpers
require_once 'config/database.php';
require_once 'helpers/functions.php';
require_once 'helpers/email_helper.php';
require_once 'helpers/OffersCalculator.php';

// Create router FIRST
$router = new Core\Router();

// Load routes (now $router exists)
require_once 'routes/web.php';

// Dispatch
$router->dispatch();