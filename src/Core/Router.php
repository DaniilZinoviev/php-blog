<?php

declare(strict_types=1);

namespace App\Core;

use App\Controller\ErrorController;

class Router
{
  private array $routes = [];

  public function add(string $method, string $path, array $handler)
  {
    // Преобразуем строку вроде /category/{slug} во то, что понимает preg_match
    $regex = preg_replace_callback('#\{(\w+)\}#', function () {
      return '(.+)';
    }, $path);

    $this->routes[] = [
      'method' => $method,
      'regex' => '#^' . $regex . '$#',
      'handler' => $handler
    ];
  }

  public function run(Request $req)
  {
    foreach ($this->routes as $route) {
      if ($route['method'] !== $req->method) {
        continue;
      }

      if (preg_match($route['regex'], $req->path, $matches)) {
        array_shift($matches);  // убираем полное совпадение $matches[0]
        [$class, $action] = $route['handler'];
        (new $class())->$action(...$matches);
        return;
      }
    }

    // Не нашёлся нужный роут
    $controller = new ErrorController();
    $controller->index();
  }
}
