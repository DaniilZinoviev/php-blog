<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Smarty\Smarty;

$smarty = new Smarty();
$smarty->setTemplateDir('../templates');
$smarty->setConfigDir('../config');
$smarty->setCompileDir('../templates_c');
$smarty->setCacheDir('../cache');
$smarty->setEscapeHtml(true);

$smarty->assign('title', 'Блог Васи Пупкина');
$smarty->assign(
  'categories',
  [
    [
      "name" => "Автомобили",
      "description" => "Статьи на тему автомобилей"
    ],
    [
      "name" => "Книги",
      "description" => "Мои прочитанные книги"
    ],
    [
      "name" => "Путешествия",
      "description" => "Интересные места"
    ],
  ]
);
$smarty->assign('posts', [
  [
    'name' => 'Пост 1',
    'description' => 'Тестовое описание для поста',
  ],
  [
    'name' => 'Пост 2',
    'description' => 'Небольшое описание для поста',
  ],
  [
    'name' => 'Пост 3',
    'description' => 'Небольшое описание для поста'
  ]
]);
$smarty->display('index.tpl');
