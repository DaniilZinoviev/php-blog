<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controller\{HomeController, CategoryController, ErrorController};
use Dotenv\Dotenv;

Dotenv::createImmutable(__DIR__ . '/..')->load();

$path = parse_url($_SERVER['REQUEST_URI'] ?: '/', PHP_URL_PATH) ?: '/';

if (preg_match('#^/$#', $path, $matches)) {
  $controller = new HomeController();
  $controller->index();
} else if (preg_match('#^/category/(\w+)$#', $path, $matches)) {
  $slug = (string) $matches[1];
  $controller = new CategoryController();
  $controller->details($slug);
} else {
  $controller = new ErrorController();
  $controller->index();
}
