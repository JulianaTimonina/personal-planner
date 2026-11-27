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
$methodRoutes = $routes[$method === 'HEAD' ? 'GET' : $method] ?? [];
$handler = is_string($path) ? ($methodRoutes[$path] ?? null) : null;
$arguments = [];

if ($handler === null && is_string($path)) {
    foreach ($methodRoutes as $route => $candidate) {
        if (!str_contains($route, '{id}')) {
            continue;
        }

        $pattern = str_replace('\{id\}', '([1-9][0-9]{0,9})', preg_quote($route, '~'));
        if (preg_match('~\A' . $pattern . '\z~', $path, $matches) && (float) $matches[1] <= 2147483647) {
            $handler = $candidate;
            $arguments = [(int) $matches[1]];
            break;
        }
    }
}

header('Content-Type: text/html; charset=UTF-8');

if ($handler === null) {
    http_response_code(404);
    $view->render('errors/error', 'Страница не найдена', [
        'code' => 404,
        'message' => 'Страница по этому адресу не найдена.',
    ]);
    return;
}

$handler(...$arguments);
