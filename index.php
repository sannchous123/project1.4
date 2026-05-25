<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

spl_autoload_register(function ($class) {
    $paths = ['core/', 'controllers/'];
    foreach ($paths as $path) {
        $file = __DIR__ . '/' . $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

if ($uri === '/8/index.php' && isset($_GET['url']) && $_GET['url'] === '/api/application' && $method === 'POST') {
    header('Content-Type: application/json; charset=utf-8');
    try {
        $controller = new ApiController();
        $controller->create();
    } catch (Throwable $e) {
        echo json_encode(['error' => $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine()]);
    }
    exit();
}

$router = new Router();
$router->dispatch($method, $uri);