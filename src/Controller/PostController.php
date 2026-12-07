<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\PostService;
use App\View\View;

class PostController
{
  public function details(string $slug)
  {
    $service = new PostService();
    $data = $service->build($slug);

    $view = new View();

    if ($data === null) {
      http_response_code(404);
      $view->render('404.tpl', [
        'title' => 'Блог Васи Пупкина',
        'message' => 'Статья не найдена'
      ]);
      return;
    }

    $view->render('post.tpl', [
      'title' => 'Блог Васи Пупкина',
      'post' => $data['post'],
      'related' => $data['related'],
    ]);
  }
}
