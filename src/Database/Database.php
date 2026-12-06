<?php

declare(strict_types=1);

namespace App\Database;

use PDO;

final class Database
{
  private static ?PDO $pdo = null;

  public static function pdo(): PDO
  {
    if (self::$pdo === null) {
      $db       = $_ENV['DB_NAME'];
      $username = $_ENV['DB_USER'];
      $password = $_ENV['DB_PASS'];
      $host     = 'mysql';
      $dsn      = "mysql:host=$host;dbname=$db;charset=utf8mb4";

      self::$pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
      ]);
    }

    return self::$pdo;
  }
}
