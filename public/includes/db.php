<?php
function envv($k, $d=null) {
  return $_ENV[$k] ?? getenv($k) ?? $d;
}

/** PDO ile PG bağlantısı döndürür (singleton) */
function pg_conn(): PDO {
  static $pdo = null;
  if ($pdo) return $pdo;

  $host = envv('PG_HOST', '127.0.0.1');
  $port = (int)envv('PG_PORT', 5432);
  $db   = envv('PG_DB',   'trading');
  $user = envv('PG_USER', 'trader');
  $pass = envv('PG_PASS', '');

  $dsn = "pgsql:host=$host;port=$port;dbname=$db;options='-c client_encoding=UTF8'";
  $pdo = new PDO($dsn, $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ]);
  return $pdo;
}
