<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controller\{HomeController, CategoryController, PostController};
use App\Core\Request;
use App\Core\Router;
use Dotenv\Dotenv;

Dotenv::createImmutable(__DIR__ . '/..')->load();

$router = new Router();
$router->add('GET', '/', [HomeController::class, 'index']);
$router->add('GET', '/category/{slug}', [CategoryController::class, 'details']);
$router->add('GET', '/post/{slug}', [PostController::class, 'details']);

$router->run(new Request());
