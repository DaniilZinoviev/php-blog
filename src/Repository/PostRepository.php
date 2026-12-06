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
}
