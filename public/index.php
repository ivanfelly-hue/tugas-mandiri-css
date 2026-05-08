<?php

declare(strict_types=1);

define('APP_ROOT', dirname(__DIR__) . DIRECTORY_SEPARATOR);

$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
$baseUrl = rtrim($scriptDir === '/' ? '' : $scriptDir, '/');
define('BASE_URL', $baseUrl);

require_once APP_ROOT . 'app/core/Controller.php';
require_once APP_ROOT . 'app/core/Router.php';
require_once APP_ROOT . 'app/controllers/HomeController.php';

$router = new Router();
$router->dispatch();

