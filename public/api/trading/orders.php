<?php
// Minimal orders.php — v0 (MARKET/LIMIT kayıt + basit fill)
// Güçlü hata logu:
error_reporting(E_ALL); ini_set('display_errors',0);
ini_set('log_errors',1); ini_set('error_log','/tmp/php-birikim.log');
header('Content-Type: application/json; charset=utf-8');

function jerr($msg,$code=500){ http_response_code($code); echo json_encode(['s'=>'error','msg'=>$msg]); exit; }

require __DIR__ . '/../../config.php';
require __DIR__ . '/../../includes/db.php';

// JSON body al
$raw = file_get_contents('php://input');
$body = json_decode($raw, true);
if (!is_array($body)) jerr('Invalid JSON', 400);

$symbol = $body['symbol'] ?? null;
$side   = $body['side']   ?? null;     // BUY/SELL
$type   = $body['type']   ?? null;     // MARKET/LIMIT
$qty    = isset($body['qty']) ? (float)$body['qty'] : 0.0;
$price  = isset($body['price']) ? (float)$body['price'] : null;

if (!$symbol || !in_array($side,['BUY','SELL'],true) || !in_array($type,['MARKET','LIMIT'],true) || $qty <= 0) {
  jerr('Missing/invalid fields', 400);
}

try {
  $pdo = pg_conn();
  $pdo->beginTransaction();

  // referans fiyat (son barın close'u)
  $stmt = $pdo->prepare("SELECT close FROM candles WHERE symbol=:s AND resolution='1D' ORDER BY ts DESC LIMIT 1");
  $stmt->execute([':s'=>$symbol]);
  $last = $stmt->fetchColumn();
  if (!$last) jerr('No price found for symbol', 400);

  // sipariş yaz
  $stmt = $pdo->prepare("
    INSERT INTO orders(account_id,symbol,side,type,qty,price,stop_price,status,client_time,created_at)
    VALUES(:acc,:sym,:side,:type,:qty,:price,NULL,'NEW',now(),now())
    RETURNING id
  ");
  // demo: tek hesap (id=1) varsayıyoruz. İleride session/JWT'den alınacak.
  $stmt->execute([
    ':acc'=>1, ':sym'=>$symbol, ':side'=>$side, ':type'=>$type,
    ':qty'=>$qty, ':price'=>$price
  ]);
  $order_id = (int)$stmt->fetchColumn();

  $fill_rows = [];
  $exec_price = null;

  if ($type === 'MARKET') {
    $exec_price = (float)$last; // çok basit: slippage yok
    // fill
    $stmt = $pdo->prepare("INSERT INTO fills(order_id,price,qty,fee_bps,created_at) VALUES(:oid,:p,:q,0,now()) RETURNING id");
    $stmt->execute([':oid'=>$order_id, ':p'=>$exec_price, ':q'=>$qty]);
    $fill_id = (int)$stmt->fetchColumn();
    $fill_rows[] = ['id'=>$fill_id,'price'=>$exec_price,'qty'=>$qty];

    // order status -> FILLED
    $pdo->prepare("UPDATE orders SET status='FILLED', updated_at=now() WHERE id=:id")->execute([':id'=>$order_id]);

    // position güncelle (ortalama fiyat mantığı basit)
    // Mevcut pozisyonu al
    $row = $pdo->prepare("SELECT id, qty, avg_price FROM positions WHERE account_id=1 AND symbol=:s FOR UPDATE");
    $row->execute([':s'=>$symbol]);
    $pos = $row->fetch();

    if (!$pos) {
      // yeni kayıt
      $new_qty = ($side === 'BUY') ? $qty : -$qty;
      $pdo->prepare("INSERT INTO positions(account_id,symbol,qty,avg_price,updated_at) VALUES(1,:s,:q,:p,now())")
          ->execute([':s'=>$symbol, ':q'=>$new_qty, ':p'=>$exec_price]);
    } else {
      $cur_qty = (float)$pos['qty'];
      $cur_avg = (float)$pos['avg_price'];
      $delta   = ($side === 'BUY') ? $qty : -$qty;
      $new_qty = $cur_qty + $delta;

      if (($cur_qty >= 0 && $delta > 0) || ($cur_qty <= 0 && $delta < 0)) {
        // aynı yön — weighted avg
        $new_avg = ($cur_avg*$cur_qty + $exec_price*$delta) / ($new_qty ?: 1);
      } else {
        // karşı yön — avg aynı kalsın; tam kapama durumunda qty 0
        $new_avg = ($new_qty == 0) ? 0.0 : $cur_avg;
      }

      $pdo->prepare("UPDATE positions SET qty=:q, avg_price=:p, updated_at=now() WHERE id=:id")
          ->execute([':q'=>$new_qty, ':p'=>$new_avg, ':id'=>$pos['id']]);
    }
  } else {
    // LIMIT — sadece kayıt (MATCH/trigger ileride)
    // Status NEW kalsın
  }

  $pdo->commit();

  echo json_encode([
    's'=>'ok',
    'order'=>[
      'id'=>$order_id, 'symbol'=>$symbol, 'side'=>$side, 'type'=>$type, 'qty'=>$qty,
      'executed_price'=>$exec_price, 'fills'=>$fill_rows
    ]
  ]);
} catch (Throwable $e) {
  if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
  error_log('orders.php fatal: '.$e->getMessage());
  jerr('internal_error', 500);
}
