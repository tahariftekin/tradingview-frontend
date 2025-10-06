<?php
error_reporting(E_ALL); ini_set('display_errors',1);
ini_set('log_errors',1); ini_set('error_log','/tmp/php-birikim.log');
require __DIR__ . '/../../config.php';
require __DIR__ . '/../../includes/db.php';
require __DIR__ . '/../../includes/helpers.php';
require __DIR__ . '/../../includes/trading.php';

$db = pg_conn();
$res = place_order($db, [
  'symbol'=>'EURUSD',
  'side'=>'BUY',
  'type'=>'MARKET',
  'qty'=>10000
]);
header('Content-Type: application/json'); echo json_encode(['s'=>'ok','order'=>$res]);
