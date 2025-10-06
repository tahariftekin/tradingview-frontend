<?php
error_reporting(E_ALL); ini_set('display_errors', 1);
$endpoint = basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
switch ($endpoint) {
  case 'time':    require __DIR__.'/time.php';    break;
  case 'config':  require __DIR__.'/config.php';  break;
  case 'symbols': require __DIR__.'/symbols.php'; break;
  case 'history': require __DIR__.'/history.php'; break;
  default:
    http_response_code(404);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['s'=>'error','message'=>'Unknown endpoint']);
}
