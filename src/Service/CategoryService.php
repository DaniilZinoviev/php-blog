<?php

declare(strict_types=1);

namespace App\Service;

use App\Repository\CategoryRepository;
use App\Repository\PostRepository;

class CategoryService
{
  private const PER_PAGE = 6;

  public function __construct(
    private CategoryRepository $categoryRepository = new CategoryRepository(),
    private PostRepository $postRepository = new PostRepository(),
  ) {}

  public function build(string $slug, string $sort, int $page): array | null
  {
    $category = $this->categoryRepository->findBySlug($slug);
    if (!$category) {
      return null;
    }

    $categoryId = (int) $category['category_id'];
    $postsCount = $this->postRepository->countByCategory($categoryId);
    
    $limit = self::PER_PAGE;
    $pagesCount = (int) ceil($postsCount / $limit);
    $page = min(max(1, $page), $pagesCount);
    $offset = ($page - 1) * $limit;

    $sort = in_array($sort, ['views', 'date'], true) ? $sort : 'date';
    $orderBy = $sort === 'views' ? 'views' : 'published_at';
    $posts = $this->postRepository->findByCategory($categoryId, $orderBy, $limit, $offset);

    return [
      'category' => $category,
      'posts' => $posts,
      'pagesCount' => $pagesCount,
      'sort' => $sort,
      'page' => $page,
    ];
  }
}
