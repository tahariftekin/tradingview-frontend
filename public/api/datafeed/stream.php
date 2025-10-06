<?php
// /api/datafeed/stream.php
// Basit SSE yayını: son barı 5 sn'de bir gönderir
declare(strict_types=1);

header('Content-Type: text/event-stream');
header('Cache-Control: no-cache');
header('Connection: keep-alive');
header('X-Accel-Buffering: no'); // nginx varsa buffering kapatma

require __DIR__ . '/_db.php';

$symbol = $_GET['symbol'] ?? 'EURUSD';
$res    = $_GET['resolution'] ?? '60'; // "1","5","60","1D" gibi

// resolution'u saniyeye çevir
$map = ['1'=>60,'3'=>180,'5'=>300,'15'=>900,'30'=>1800,'60'=>3600,'120'=>7200,'240'=>14400,'1D'=>86400,'D'=>86400,'1W'=>604800,'W'=>604800];
$sec = $map[$res] ?? 60;

while (true) {
  // En güncel bar
  $stmt = $pdo->prepare("
    SELECT ts, open, high, low, close, volume
    FROM candles
    WHERE symbol=:s AND resolution=:r
    ORDER BY ts DESC
    LIMIT 1
  ");
  $stmt->execute([':s'=>$symbol, ':r'=>$res]);
  $row = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($row) {
    $payload = [
      't' => (int)$row['ts'],                 // epoch (saniye)
      'o' => (float)$row['open'],
      'h' => (float)$row['high'],
      'l' => (float)$row['low'],
      'c' => (float)$row['close'],
      'v' => (float)$row['volume'],
    ];
    echo "data: " . json_encode($payload, JSON_UNESCAPED_SLASHES) . "\n\n";
    @ob_flush(); @flush();
  }

  sleep(5); // 5 sn’de bir yayın
}
