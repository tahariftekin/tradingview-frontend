<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/php_error.log');
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

try {
  require __DIR__.'/_db.php';

  $symbol = $_GET['symbol'] ?? 'EURUSD';
  $res    = $_GET['resolution'] ?? '1';
  $from   = isset($_GET['from']) ? (int)$_GET['from'] : time()-86400;
  $to     = isset($_GET['to'])   ? (int)$_GET['to']   : time();

  // saniye haritası
  $map = [
  '1'=>60,'3'=>180,'5'=>300,'15'=>900,'30'=>1800,
  '60'=>3600,'120'=>7200,'240'=>14400,
  '1D'=>86400,'D'=>86400,'1W'=>604800,'W'=>604800,
];

  $sec = $map[$res] ?? 60;

  // dönemleri seçilen resolution'a hizala
$from = intdiv($from, $sec) * $sec;
$to   = intdiv($to,   $sec) * $sec;

// hangi kaynaktan okuyalım?
$use_mv_60 = in_array($res, ['60','120','240'], true);
$use_mv_1d = in_array($res, ['1D','D','1W','W'], true);

if ($use_mv_1d) {
  $srcTable = 'mv_candles_1d';   // kolonlar: symbol, t, o,h,l,c,v
  $tsCol    = 't';
} elseif ($use_mv_60) {
  $srcTable = 'mv_candles_60';   // kolonlar: symbol, t, o,h,l,c,v
  $tsCol    = 't';
} else {
  $srcTable = 'candles';         // kolonlar: symbol, resolution, ts, o,h,l,c,volume
  $tsCol    = 'ts';
}
  if ($to <= $from) { echo json_encode(['s'=>'no_data']); exit; }

  // Gün/hafta hizası için epoch üretimi
  // (D/W için date_trunc kullan, diğerlerinde tam saniye kovası)
  $bucketExpr = "
CASE
  WHEN :is_day   = 1 THEN EXTRACT(EPOCH FROM date_trunc('day',   to_timestamp({$tsCol})))::BIGINT
  WHEN :is_week  = 1 THEN EXTRACT(EPOCH FROM date_trunc('week',  to_timestamp({$tsCol})))::BIGINT
  WHEN :is_month = 1 THEN EXTRACT(EPOCH FROM date_trunc('month', to_timestamp({$tsCol})))::BIGINT
  ELSE ({$tsCol} / :sec) * :sec
END
";

  $sql = "
  WITH base AS (
  SELECT
    {$tsCol} AS ts,
    open, high, low, close,
    GREATEST(volume,0)::numeric AS volume
  FROM {$srcTable}
  WHERE symbol = :symbol
    " . ($srcTable === 'candles' ? "AND resolution = '1' " : "") . "
    AND {$tsCol} BETWEEN :from AND :to
),
  src AS (
    SELECT
      {$bucketExpr} AS t_bucket,
      ts, open, high, low, close, volume
    FROM base
  ),
  agg AS (
    SELECT
      t_bucket AS t,
      (ARRAY_AGG(open  ORDER BY ts ASC))[1]  AS o,
      MAX(high)                              AS h,
      MIN(low)                               AS l,
      (ARRAY_AGG(close ORDER BY ts ASC))[CARDINALITY(ARRAY_AGG(close ORDER BY ts ASC))] AS c,
      COALESCE(SUM(volume),0)                AS v
    FROM src
    GROUP BY t_bucket
  )
  SELECT t, o, h, l, c, v
  FROM agg
  ORDER BY t;
  ";

  $stmt = $pdo->prepare($sql);
  $stmt->execute([
    ':symbol' => $symbol,
    ':from'   => $from,
    ':to'     => $to,
    ':sec'    => $sec,
':is_day'   => (int)in_array($res, ['1D','D','3D'], true),
':is_week'  => (int)in_array($res, ['1W','W','2W'], true),
':is_month' => (int)in_array($res, ['1M'], true),
  ]);

  $rows = $stmt->fetchAll();
  if (!$rows) { echo json_encode(['s'=>'no_data']); exit; }

  $t=$o=$h=$l=$c=$v=[];
  foreach ($rows as $row) {
    $t[] = (int)$row['t'];
    $o[] = (float)$row['o'];
    $h[] = (float)$row['h'];
    $l[] = (float)$row['l'];
    $c[] = (float)$row['c'];
    $v[] = (float)$row['v'];
  }

  echo json_encode(['s'=>'ok','t'=>$t,'o'=>$o,'h'=>$h,'l'=>$l,'c'=>$c,'v'=>$v], JSON_UNESCAPED_SLASHES);
} catch (Throwable $e) {
  http_response_code(200);
  error_log('[history] '.$e->getMessage().' @'.$e->getFile().':'.$e->getLine());
  echo json_encode(['s' => 'no_data']);
}
