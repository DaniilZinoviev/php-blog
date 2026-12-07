<?php

declare(strict_types=1);

namespace App\View;

use Smarty\Smarty;

class View
{
  private Smarty $smarty;

  public function __construct()
  {
    $smarty = new Smarty();
    $smarty->setTemplateDir('../templates');
    $smarty->setConfigDir('../config');
    $smarty->setCompileDir('../templates_c');
    $smarty->setCacheDir('../cache');
    $smarty->setEscapeHtml(true);
    $this->smarty = $smarty;

    // Название блога по умолчанию
    $this->smarty->assign('blogName', $_ENV['APP_BLOG_NAME']);
  }

  public function render(string $templateFile, array $templateVars)
  {
    foreach ($templateVars as $key => $value) {
      $this->smarty->assign($key, $value);
    }
    $this->smarty->display($templateFile);
  }
}
