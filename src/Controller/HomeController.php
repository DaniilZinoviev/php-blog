<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\HomeService;
use App\View\View;

class HomeController
{
  public function index()
  {
    $homeService = new HomeService();
    $blocks = $homeService->build();

    $view = new View();
    $view->render('index.tpl', [
      'title' => 'Блог Васи Пупкина',
      'blocks' => $blocks
    ]);
  }
}
