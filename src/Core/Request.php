<?php

declare(strict_types=1);

namespace App\Core;

class Request
{
  public string $path;
  public string $method;

  public function __construct()
  {
    $this->path = parse_url($_SERVER['REQUEST_URI'] ?: '/', PHP_URL_PATH) ?: '/';
    $this->method = $_SERVER['REQUEST_METHOD'];
  }
}
