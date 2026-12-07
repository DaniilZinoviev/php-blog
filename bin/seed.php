<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';
$categories = require_once __DIR__ . '/../database/categories.php';
$posts      = require_once __DIR__ . '/../database/posts.php';

use App\Database\Database;
use Dotenv\Dotenv;

Dotenv::createImmutable(__DIR__ . '/..')->load();

try {
  $pdo = Database::pdo();
} catch (PDOException $e) {
  echo "[seed.php] Ошибка подключения: " . $e->getMessage() . "\n";
  exit();
}

try {
  $pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
  $pdo->exec('TRUNCATE post_category');
  $pdo->exec('TRUNCATE posts');
  $pdo->exec('TRUNCATE categories');
  $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');

  $pdo->beginTransaction();
  $map = insertCategories($pdo, $categories);
  insertPosts($pdo, $posts, $map);

  $pdo->commit();

  echo "Данные для предпросмотра успешно загружены!\n";
} catch (PDOException $e) {
  if ($pdo->inTransaction()) {
    $pdo->rollBack();
  }
  echo "[seed.php] Ошибка вставки данных: " . $e->getMessage() . "\n";
  exit();
}

/**
 * Вставка категорий в БД
 */
function insertCategories(PDO $pdo, array $categories)
{
  $stmt = $pdo->prepare('INSERT INTO categories (name, slug, description) VALUES (?, ?, ?)');
  $map = [];

  foreach ($categories as $cat) {
    $stmt->execute([
      $cat['name'],
      $cat['slug'],
      $cat['description'] ?? null
    ]);

    $slug = $cat['slug'];
    $map[$slug] = (int)$pdo->lastInsertId();
  }

  return $map;
}


/**
 * Вставка постов в БД и связей с категориями
 */
function insertPosts(PDO $pdo, array $posts, array $catSlugToId)
{
  $stmt = $pdo->prepare(
    'INSERT INTO posts (name, slug, image, description, content, views, published_at) VALUES (?, ?, ?, ?, ?, ?, ?)'
  );
  $relationsStmt = $pdo->prepare(
    'INSERT INTO post_category (post_id, category_id) VALUES (?, ?)'
  );

  foreach ($posts as $post) {
    $views = random_int(0, 100);
    $publishedAt = date('Y-m-d H:i:s', time() - random_int(0, 60) * 3600 * 24);

    $stmt->execute([
      $post['name'],
      $post['slug'],
      $post['image'] ?? null,
      $post['description'],
      $post['content'],
      $views,
      $publishedAt
    ]);
    $postId = (int)$pdo->lastInsertId();

    foreach ($post['categories'] as $slug) {
      $categoryId = $catSlugToId[$slug];
      $relationsStmt->execute([$postId, $categoryId]);
    }
  }
}
