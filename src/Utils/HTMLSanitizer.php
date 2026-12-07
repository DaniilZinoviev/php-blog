<?php

declare(strict_types=1);

namespace App\Utils;

use HTMLPurifier;
use HTMLPurifier_Config;

class HTMLSanitizer
{
  private static ?HTMLPurifier $purifier = null;

  public static function sanitize(string $input)
  {
    if (self::$purifier === null) {
      $config = HTMLPurifier_Config::createDefault();
      $config->set('Cache.SerializerPath', __DIR__ . '/../../cache');
      $config->set('HTML.Allowed', 'p,br,strong,em,u,ul,ol,li,h2,h3,h4,blockquote,a[href],img[src|alt|width|height]');
      $config->set('URI.AllowedSchemes', [
        'http' => true,
        'https' => true,
        'mailto' => true
      ]);

      // // Указываем путь к доступной для записи директории кэша

      self::$purifier = new HTMLPurifier($config);
    }

    return self::$purifier->purify($input);
  }
}
