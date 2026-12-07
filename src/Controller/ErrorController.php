<?php

declare(strict_types=1);

namespace App\Controller;

use App\View\View;

class ErrorController
{
  public function index()
  {
    $view = new View();
    $view->render('404.tpl', [
      'title' => 'Блог Васи Пупкина',
    ]);
  }
}
