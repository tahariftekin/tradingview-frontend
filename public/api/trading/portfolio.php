<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/trading.php';

$db = pg_conn();
$account_id = 1;
$acc = $db->prepare("SELECT balance, currency FROM accounts WHERE id=:a");
$acc->execute([':a'=>$account_id]);
$acc_row = $acc->fetch() ?: ['balance'=>env('DEFAULT_DEMO_BALANCE',10000),'currency'=>'USD'];

$pos = $db->prepare("SELECT symbol, qty, avg_price FROM positions WHERE account_id=:a");
$pos->execute([':a'=>$account_id]);

$positions = [];
$equity = (float)$acc_row['balance'];
foreach ($pos as $r) {
  $px = last_price($db, $r['symbol'], '1D') ?? (float)$r['avg_price'];
  $unreal = ((float)$r['qty']) * ($px - (float)$r['avg_price']);
  $equity += $unreal;
  $positions[] = [
    'symbol'=>$r['symbol'],
    'qty'=>num($r['qty']),
    'avg_price'=>num($r['avg_price']),
    'mark'=>num($px),
    'unrealized_pnl'=>num($unreal),
  ];
}
json_out([
  's'=>'ok',
  'balance'=>num($acc_row['balance']),
  'currency'=>$acc_row['currency'],
  'equity'=>num($equity),
  'positions'=>$positions
]);
