<?php

declare(strict_types=1);

require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Http/View.php';

$view = new View(dirname(__DIR__) . '/templates');

$database = static function (): PDO {
    static $connection;
    return $connection ??= Database::connect();
};
