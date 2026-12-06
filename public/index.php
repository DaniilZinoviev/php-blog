<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Database\Database;
use Smarty\Smarty;
use Dotenv\Dotenv;

Dotenv::createImmutable(__DIR__ . '/..')->load();

$smarty = new Smarty();
$smarty->setTemplateDir('../templates');
$smarty->setConfigDir('../config');
$smarty->setCompileDir('../templates_c');
$smarty->setCacheDir('../cache');
$smarty->setEscapeHtml(true);

$pdo = Database::pdo();
$postsStmt = $pdo->prepare("SELECT t.*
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
  WHERE t.rn <= 3
  ORDER BY t.category_id, t.published_at DESC
");
$postsStmt->execute();
$posts = $postsStmt->fetchAll();

$postsByCategory = [];
foreach ($posts as $post) {
  $catId = (int) $post['category_id'];
  if (!isset($postsByCategory[$catId])) {
    $postsByCategory[$catId] = [];
  }
  $postsByCategory[$catId][] = $post;
}

isset($postsByCategory[1]);

$categoriesStmt = $pdo->prepare("SELECT DISTINCT c.*
  FROM categories c
  JOIN post_category pc ON c.category_id = pc.category_id
  ORDER BY c.name
");
$categoriesStmt->execute();
$categories = $categoriesStmt->fetchAll();

$blocks = [];
foreach ($categories as $category) {
  $catId = (int) $category['category_id'];
  $blocks[] = [
    'category' => $category,
    'posts' => $postsByCategory[$catId] ?? [],
  ];
}

$smarty->assign('title', 'Блог Васи Пупкина');
$smarty->assign(
  'blocks',
  $blocks
);
$smarty->display('index.tpl');
