<?php

declare(strict_types=1);

namespace App\Repository;

use App\Database\Database;

class PostRepository
{
  /**
   * Возвращает последние посты для каждой категории
   */
  public function latestPerCategory(int $limit = 3): array
  {
    $pdo = Database::pdo();
    $stmt = $pdo->prepare("SELECT t.*
      FROM (
        SELECT
        p.post_id, p.name, p.slug, p.description, p.published_at, p.views, pc.category_id, 
        ROW_NUMBER() OVER (
          PARTITION BY pc.category_id
          ORDER BY p.published_at
        ) as rn
        FROM posts p
        JOIN post_category pc ON p.post_id = pc.post_id
      ) t
      WHERE t.rn <= :lim
      ORDER BY t.category_id, t.published_at DESC
    ");
    $stmt->execute([':lim' => $limit]);
    $posts = $stmt->fetchAll();
    return $posts;
  }

  /**
   * Возвращает посты для данной категории
   * 
   * Поддерживает пагинацию
   */
  public function findByCategory(int $categoryId, string $orderBy, int $limit, int $offset)
  {
    $pdo = Database::pdo();
    $validColumnNames = ['post_id', 'name', 'slug', 'image', 'description', 'views', 'published_at'];
    $orderBy = in_array($orderBy, $validColumnNames) ? $orderBy : 'post_id';
    $stmt = $pdo->prepare("SELECT p.post_id, p.name, p.slug, p.image, p.description, p.views, p.published_at
      FROM post_category pc
      INNER JOIN posts p ON p.post_id = pc.post_id
      WHERE pc.category_id = :categoryId
      ORDER BY {$orderBy} DESC
      LIMIT :lim
      OFFSET :offset
    ");
    $stmt->execute([
      ':lim' => $limit,
      ':offset' => $offset,
      ':categoryId' => $categoryId
    ]);
    $posts = $stmt->fetchAll();
    return $posts;
  }

  /**
   * Возвращает количество постов по заданной категории
   */
  public function countByCategory(int $categoryId): int
  {
    $pdo = Database::pdo();
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM post_category WHERE category_id = ?");
    $stmt->execute([$categoryId]);
    $count = $stmt->fetchColumn();
    return (int) $count;
  }
}
