<?php

declare(strict_types=1);

namespace App\Service;

use App\Repository\CategoryRepository;
use App\Repository\PostRepository;

class HomeService
{
  public function __construct(
    private CategoryRepository $categoryRepository = new CategoryRepository(),
    private PostRepository $postRepository = new PostRepository(),
  ) {}

  public function build(): array
  {
    $postsByCategory = [];
    $posts = $this->postRepository->latestPerCategory(3);
    foreach ($posts as $post) {
      $catId = (int) $post['category_id'];
      if (!isset($postsByCategory[$catId])) {
        $postsByCategory[$catId] = [];
      }
      $postsByCategory[$catId][] = $post;
    }

    $blocks = [];
    $categories = $this->categoryRepository->withPosts();
    foreach ($categories as $category) {
      $catId = (int) $category['category_id'];
      $blocks[] = [
        'category' => $category,
        'posts' => $postsByCategory[$catId] ?? [],
      ];
    }
    return $blocks;
  }
}
