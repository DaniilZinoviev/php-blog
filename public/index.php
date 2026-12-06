<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controller\HomeController;
use Dotenv\Dotenv;

Dotenv::createImmutable(__DIR__ . '/..')->load();

$controller = new HomeController();
$controller->index();
