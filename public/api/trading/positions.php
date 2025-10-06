<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/helpers.php';

$db = pg_conn();
$account_id = 1; // demo
$st = $db->prepare("SELECT symbol, qty, avg_price, updated_at FROM positions WHERE account_id=:a ORDER BY symbol");
$st->execute([':a'=>$account_id]);
json_out(['s'=>'ok','rows'=>$st->fetchAll()]);
