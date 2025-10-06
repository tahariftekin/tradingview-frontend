<?php
require __DIR__ . '/../../config.php';
$g = fn($k)=>($_ENV[$k] ?? getenv($k) ?? '(null)');
header('Content-Type: text/plain; charset=utf-8');
printf("PG_HOST=%s\nPG_PORT=%s\nPG_DB=%s\nPG_USER=%s\nPG_PASS=%s\n",
  $g('PG_HOST'), $g('PG_PORT'), $g('PG_DB'), $g('PG_USER'), $g('PG_PASS') ? '***' : '(null)'
);
