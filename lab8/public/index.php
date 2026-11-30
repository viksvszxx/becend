<?php
if (PHP_SAPI === 'cli-server') {
    $file = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($file)) {
        return false;
    }
}

require __DIR__ . '/../bootstrap.php';

use App\Router;
use App\Controllers\CommandController;
use App\Controllers\CategoryController;
use App\Controllers\ExampleController;
use App\Controllers\AuthController;

$commandController = new CommandController();
$categoryController = new CategoryController();
$exampleController = new ExampleController();
$authController = new AuthController();

$router = new Router();

$router->add('GET', '/', [$commandController, 'index']);
$router->add('GET', '/commands', [$commandController, 'index']);
$router->add('POST', '/commands', [$commandController, 'store']);
$router->add('GET', '/commands/{id}/edit', [$commandController, 'edit']);
$router->add('POST', '/commands/{id}/update', [$commandController, 'update']);
$router->add('POST', '/commands/{id}/delete', [$commandController, 'delete']);

$router->add('GET', '/categories', [$categoryController, 'index']);
$router->add('POST', '/categories', [$categoryController, 'store']);
$router->add('GET', '/categories/{id}/edit', [$categoryController, 'edit']);
$router->add('POST', '/categories/{id}/update', [$categoryController, 'update']);
$router->add('POST', '/categories/{id}/delete', [$categoryController, 'delete']);

$router->add('GET', '/examples', [$exampleController, 'index']);
$router->add('POST', '/examples', [$exampleController, 'store']);
$router->add('GET', '/examples/{id}/edit', [$exampleController, 'edit']);
$router->add('POST', '/examples/{id}/update', [$exampleController, 'update']);
$router->add('POST', '/examples/{id}/delete', [$exampleController, 'delete']);

$router->add('GET', '/login', [$authController, 'showLogin']);
$router->add('POST', '/login', [$authController, 'login']);
$router->add('GET', '/register', [$authController, 'showRegister']);
$router->add('POST', '/register', [$authController, 'register']);
$router->add('POST', '/logout', [$authController, 'logout']);

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
