<?php

declare(strict_types=1);

namespace App\Repository;

use App\Database\Database;
use PDO;

class CategoryRepository
{
  /**
   * Возвращает категории, у которых есть хотя бы 1 пост
   */
  public function withPosts()
  {
    $pdo = Database::pdo();
    $stmt = $pdo->prepare("SELECT DISTINCT c.*
      FROM categories c
      JOIN post_category pc ON c.category_id = pc.category_id
      ORDER BY c.name
    ");
    $stmt->execute();
    $categories = $stmt->fetchAll();
    return $categories;
  }

  /**
   * Возвращает категорию по slug
   */
  public function findBySlug(string $slug)
  {
    $pdo = Database::pdo();
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE slug = :slug LIMIT 1");
    $stmt->execute([':slug' => $slug]);
    $category = $stmt->fetch();
    return $category ?? null;
  }
}
