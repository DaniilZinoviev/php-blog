<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\CategoryService;
use App\View\View;

class CategoryController
{
  public function details(string $slug)
  {
    $service = new CategoryService();
    $sort = isset($_GET['sort']) ? $_GET['sort'] : 'date';
    $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
    $data = $service->build($slug, $sort, $page);

    $view = new View();

    if ($data === null) {
      http_response_code(404);
      $view->render('404.tpl', [
        'title' => 'Блог Васи Пупкина',
        'message' => 'Категория не найдена'
      ]);
      return;
    }

    $view->render('category.tpl', [
      'title' => 'Блог Васи Пупкина',
      'category' => $data['category'],
      'posts' => $data['posts'],
      'sort' => $sort,
      'page' => $page,
      'pagesCount' => $data['pagesCount']
    ]);
  }
}
