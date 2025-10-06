<?php
// /var/www/birikimglobal.nl/public/api/datafeed/_db.php

// --- .env oku ---
$try = [
  dirname(__DIR__, 3) . '/.env',  // /var/www/birikimglobal.nl/.env   (asıl)
  dirname(__DIR__, 2) . '/.env',  // /var/www/birikimglobal.nl/public/.env (yedek)
];
$env = [];
foreach ($try as $envFile) {
  if (is_readable($envFile)) {
    $env = parse_ini_file($envFile, false, INI_SCANNER_RAW) ?: [];
    break;
  }
}
$val = function($k, $default = null) use ($env) {
  if (array_key_exists($k, $env) && $env[$k] !== '') return $env[$k];
  $g = getenv($k);
  return ($g !== false && $g !== '') ? $g : $default;
};

$PG_HOST = $val('PG_HOST', '127.0.0.1');
$PG_PORT = (int)$val('PG_PORT', 5432);
$PG_DB   = $val('PG_DB',   'trading');
$PG_USER = $val('PG_USER', 'trader');
$PG_PASS = $val('PG_PASS', '');   // .env’den gelecek

$dsn = "pgsql:host={$PG_HOST};port={$PG_PORT};dbname={$PG_DB}";
$pdo = new PDO($dsn, $PG_USER, $PG_PASS, [
  PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
