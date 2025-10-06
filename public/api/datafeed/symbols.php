<?php
header('Content-Type: application/json; charset=utf-8');
$symbol = $_GET['symbol'] ?? 'EURUSD';
if ($symbol !== 'EURUSD') { http_response_code(404); echo json_encode(['s'=>'error']); exit; }
echo json_encode([
  'symbol'=>'EURUSD','name'=>'EUR/USD','ticker'=>'EURUSD','type'=>'forex','exchange'=>'FX',
  'session'=>'24x7','timezone'=>'Etc/UTC','minmov'=>1,'pricescale'=>100000,'has_intraday'=>true
], JSON_UNESCAPED_SLASHES);
