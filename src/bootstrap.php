<?php

declare(strict_types=1);

require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Http/View.php';
require_once __DIR__ . '/Http/Session.php';
require_once __DIR__ . '/Http/Csrf.php';
require_once __DIR__ . '/Repository/UserRepository.php';
require_once __DIR__ . '/Service/AuthService.php';
require_once __DIR__ . '/Controller/AuthController.php';
require_once __DIR__ . '/Controller/HomeController.php';
require_once __DIR__ . '/Repository/PlanRepository.php';
require_once __DIR__ . '/Service/PlanProgress.php';
require_once __DIR__ . '/Service/PlanService.php';
require_once __DIR__ . '/Controller/PlanController.php';
require_once __DIR__ . '/Repository/TaskRepository.php';
require_once __DIR__ . '/Service/TaskService.php';
require_once __DIR__ . '/Controller/TaskController.php';

Session::start();

$view = new View(dirname(__DIR__) . '/templates');
$database = static function (): PDO {
    static $connection;
    return $connection ??= Database::connect();
};

$auth = new AuthController($view, new AuthService($database));
$planService = new PlanService($database);
$taskService = new TaskService($database);
$home = new HomeController($view, $planService, $taskService);
$plans = new PlanController($view, $planService, $taskService);
$tasks = new TaskController($view, $taskService, $planService);
