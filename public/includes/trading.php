<?php
require_once __DIR__.'/../config.php';
require_once __DIR__.'/db.php';
require_once __DIR__.'/helpers.php';

/** Son fiyatı döndür (varsayılan 1D son barın kapanışı) */
function last_price(PDO $db, string $symbol, string $res='1D'): ?float {
  $q = "SELECT close FROM candles
        WHERE symbol=:s AND resolution=:r
        ORDER BY ts DESC LIMIT 1";
  $st = $db->prepare($q);
  $st->execute([':s'=>$symbol, ':r'=>$res]);
  $row = $st->fetch();
  return $row ? (float)$row['close'] : null;
}

/** Hesap id doğrulama/oluşturma (demo: user_id=1 sabit) */
function ensure_account(PDO $db, int $user_id=1): int {
  $db->exec("LOCK TABLE accounts IN SHARE ROW EXCLUSIVE MODE"); // basit kilit
  $st = $db->prepare("SELECT id FROM accounts WHERE user_id=:u LIMIT 1");
  $st->execute([':u'=>$user_id]);
  $row = $st->fetch();
  if ($row) return (int)$row['id'];
  $st = $db->prepare("INSERT INTO accounts(user_id) VALUES(:u) RETURNING id");
  $st->execute([':u'=>$user_id]);
  return (int)$st->fetchColumn();
}

/** Pozisyonu getir (yoksa 0) */
function get_position(PDO $db, int $account_id, string $symbol): array {
  $st = $db->prepare("SELECT id, qty, avg_price FROM positions WHERE account_id=:a AND symbol=:s");
  $st->execute([':a'=>$account_id, ':s'=>$symbol]);
  $row = $st->fetch();
  if (!$row) return ['id'=>null,'qty'=>0.0,'avg_price'=>0.0];
  return ['id'=>(int)$row['id'],'qty'=>(float)$row['qty'],'avg_price'=>(float)$row['avg_price']];
}

/** Pozisyonu güncelle (weighted average) */
function upsert_position(PDO $db, int $account_id, string $symbol, float $delta_qty, float $price): void {
  $pos = get_position($db, $account_id, $symbol);
  $new_qty = $pos['qty'] + $delta_qty;
  if (abs($new_qty) < 1e-12) { // pozisyon kapandı
    if ($pos['id']) {
      $st = $db->prepare("UPDATE positions SET qty=0, avg_price=0, updated_at=now()
                          WHERE id=:id");
      $st->execute([':id'=>$pos['id']]);
    } else {
      $st = $db->prepare("INSERT INTO positions(account_id,symbol,qty,avg_price) VALUES(:a,:s,0,0)");
      $st->execute([':a'=>$account_id, ':s'=>$symbol]);
    }
    return;
  }
  // Yeni ortalama (aynı yön ise ağırlıklı, karşı yön ise realize PnL’i bu v1’de hesap dışı bırakıyoruz)
  if ($pos['qty']*$delta_qty >= 0) { // aynı yön
    $total_cost = $pos['qty']*$pos['avg_price'] + $delta_qty*$price;
    $avg = $total_cost / $new_qty;
  } else {
    // Karşı yön işlemler: basitleştirme -> avg_price koru, sadece qty değiştir
    $avg = $pos['avg_price'];
  }

  if ($pos['id']) {
    $st = $db->prepare("UPDATE positions SET qty=:q, avg_price=:p, updated_at=now()
                        WHERE id=:id");
    $st->execute([':q'=>$new_qty, ':p'=>$avg, ':id'=>$pos['id']]);
  } else {
    $st = $db->prepare("INSERT INTO positions(account_id,symbol,qty,avg_price)
                        VALUES(:a,:s,:q,:p)");
    $st->execute([':a'=>$account_id, ':s'=>$symbol, ':q'=>$new_qty, ':p'=>$avg]);
  }
}

/** MARKET/LIMIT emir oluştur & doldur (anında touch/market fill) */
function place_order(PDO $db, array $p): array {
  $symbol = $p['symbol'] ?? 'EURUSD';
  $side   = strtoupper($p['side'] ?? 'BUY');   // BUY/SELL
  $type   = strtoupper($p['type'] ?? 'MARKET'); // MARKET/LIMIT
  $qty    = (float)($p['qty'] ?? 0);
  $limit  = isset($p['price']) ? (float)$p['price'] : null;

  if ($qty <= 0) json_out(['error'=>'qty>0 olmalı'], 422);
  if (!in_array($side, ['BUY','SELL'], true)) json_out(['error'=>'side geçersiz'], 422);
  if (!in_array($type, ['MARKET','LIMIT'], true)) json_out(['error'=>'type geçersiz'], 422);

  $user_id = 1; // TODO: auth.php ile bağla
  $account_id = ensure_account($db, $user_id);

  $commission_bps = (float)env('COMMISSION_BPS', 10);
  $slippage_bps   = (float)env('SLIPPAGE_BPS', 5);

  $db->beginTransaction();
  try {
    // Fiyat belirleme
    $px = last_price($db, $symbol, '1D');
    if ($px === null) throw new RuntimeException('Fiyat bulunamadı');
    if ($type === 'LIMIT') {
      if ($limit === null) throw new RuntimeException('LIMIT için price gerekli');
      // Basit "touch" kuralı: piyasa fiyatı limit seviyesine eşit/iyiyse doldur.
      $is_buy  = $side==='BUY';
      $touch = $is_buy ? ($px <= $limit) : ($px >= $limit);
      if (!$touch) {
        // emri NEW olarak bırak
        $st = $db->prepare("INSERT INTO orders(account_id,symbol,side,type,qty,price,status,client_time)
                            VALUES(:a,:s,:side,:type,:q,:p,'NEW',now()) RETURNING id,created_at");
        $st->execute([':a'=>$account_id,':s'=>$symbol,':side'=>$side,':type'=>$type,':q'=>$qty,':p'=>$limit]);
        $o = $st->fetch();
        $db->commit();
        return ['id'=>(int)$o['id'],'status'=>'NEW','message'=>'Limit touch bekliyor'];
      }
      $px = $limit; // touch olduysa limitten dolduralım
    }

    // Slippage uygula (BID/ASK yönlü)
    $slip = $px * bps($slippage_bps);
    if ($side==='BUY') $px += $slip; else $px -= $slip;

    // Emir kaydı
    $st = $db->prepare("INSERT INTO orders(account_id,symbol,side,type,qty,price,status,client_time)
                        VALUES(:a,:s,:side,:type,:q,:p,'FILLED',now()) RETURNING id,created_at");
    $st->execute([':a'=>$account_id,':s'=>$symbol,':side'=>$side,':type'=>$type,':q'=>$qty,':p'=>$px]);
    $order_id = (int)$st->fetchColumn();

    // Fill (komisyon)
    $fee_bps = (float)$commission_bps;
    $st = $db->prepare("INSERT INTO fills(order_id,price,qty,fee_bps) VALUES(:o,:p,:q,:f)");
    $st->execute([':o'=>$order_id, ':p'=>$px, ':q'=>$qty, ':f'=>$fee_bps]);

    // Pozisyonu güncelle
    $delta = ($side==='BUY') ? $qty : -$qty;
    upsert_position($db, $account_id, $symbol, $delta, $px);

    $db->commit();
    return ['id'=>$order_id,'status'=>'FILLED','price'=>$px,'qty'=>$qty];
  } catch (Throwable $e) {
    if ($db->inTransaction()) $db->rollBack();
    json_out(['error'=>$e->getMessage()], 500);
  }
}
