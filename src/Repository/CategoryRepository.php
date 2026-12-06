<?php

declare(strict_types=1);

namespace App\Repository;

use App\Database\Database;

class CategoryRepository
{
  /**
   * Возвращает категории, у которых есть хотя бы 1 пост
   */
  public function withPosts()
  {
    $pdo = Database::pdo();
    $categoriesStmt = $pdo->prepare("SELECT DISTINCT c.*
      FROM categories c
      JOIN post_category pc ON c.category_id = pc.category_id
      ORDER BY c.name
    ");
    $categoriesStmt->execute();
    $categories = $categoriesStmt->fetchAll();
    return $categories;
  }
}
