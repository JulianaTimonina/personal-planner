<?php

declare(strict_types=1);

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

if (PHP_SAPI === 'cli-server' && is_string($path) && str_starts_with($path, '/assets/')) {
    $file = realpath(__DIR__ . rawurldecode($path));
    $assets = realpath(__DIR__ . '/assets');

    if ($assets !== false && $file !== false && str_starts_with($file, $assets . DIRECTORY_SEPARATOR) && is_file($file)) {
        return false;
    }
}

require dirname(__DIR__) . '/src/bootstrap.php';

$routes = require dirname(__DIR__) . '/src/routes.php';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$handler = $routes[$method === 'HEAD' ? 'GET' : $method][$path] ?? null;

header('Content-Type: text/html; charset=UTF-8');

if ($handler === null) {
    http_response_code(404);
    $view->render('errors/error', 'Страница не найдена', [
        'code' => 404,
        'message' => 'Страница по этому адресу не найдена.',
    ]);
    return;
}

$handler();
