<?php
class Router {
    public function dispatch($method, $uri) {
        $uri = parse_url($uri, PHP_URL_PATH);
        $uri = rtrim($uri, '/');

        $basePath = '/8';
        if (strpos($uri, $basePath) === 0) {
            $uri = substr($uri, strlen($basePath));
        }
        $uri = $uri ?: '/';

        if ($uri === '/' || $uri === '/index.php') {
            $controller = new FormController();
            $controller->index();
            return;
        }

        if ($uri === '/api/application' && $method === 'POST') {
            $controller = new ApiController();
            $controller->create();
            return;
        }

        http_response_code(404);
        echo '404 Not Found';
    }
}