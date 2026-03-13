<?php
// Entry point của ứng dụng
session_start();

// Cấu hình
define('BASE_PATH', __DIR__);
define('APP_PATH', BASE_PATH . '/app');
define('PUBLIC_PATH', BASE_PATH . '/public');

// Autoload
require_once APP_PATH . '/core/Autoloader.php';
Autoloader::register();

// Load core classes manually
require_once APP_PATH . '/core/Router.php';
require_once APP_PATH . '/core/Controller.php';
require_once APP_PATH . '/core/Database.php';

// Router
$router = new Router();
$router->dispatch();
?>
