<?php
function loadEnv($path) {
  if (!is_readable($path)) return;
  $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
  foreach ($lines as $line) {
    $line = trim($line);
    if ($line === '' || $line[0] === '#') continue;
    [$k,$v] = array_map('trim', explode('=', $line, 2));
    if (!isset($_SERVER[$k]) && getenv($k) === false) {
      putenv("$k=$v");
      $_ENV[$k] = $v;
      $_SERVER[$k] = $v;
    }
  }
}
loadEnv(dirname(__DIR__, 2).'/.env'); // /var/www/birikimglobal.nl/.env
