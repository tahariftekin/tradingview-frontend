<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/helpers.php';

$db = pg_conn();
if ($_SERVER['REQUEST_METHOD']==='GET') {
  $st=$db->query("SELECT id, type, amount, status, created_at, approved_at FROM transactions ORDER BY id DESC LIMIT 100");
  json_out(['s'=>'ok','rows'=>$st->fetchAll()]);
}
json_out(['error'=>'Method not allowed'],405);
