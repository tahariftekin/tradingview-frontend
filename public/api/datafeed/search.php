<?php
header('Content-Type: application/json; charset=utf-8');
$q = strtolower($_GET['query'] ?? '');
$limit = (int)($_GET['limit'] ?? 50);
$symbols = [
  ['symbol'=>'EURUSD','full_name'=>'EUR/USD','description'=>'Euro vs US Dollar','type'=>'forex','exchange'=>'FX'],
  ['symbol'=>'GBPUSD','full_name'=>'GBP/USD','description'=>'British Pound vs US Dollar','type'=>'forex','exchange'=>'FX'],
  // buraya istediğin kadar ekle
];
$out = [];
foreach ($symbols as $s) {
  if ($q==='' || str_contains(strtolower($s['symbol'].$s['full_name'].$s['description']), $q)) {
    $out[] = [
      'symbol'      => $s['symbol'],
      'full_name'   => $s['full_name'],
      'description' => $s['description'],
      'exchange'    => $s['exchange'],
      'type'        => $s['type'],
    ];
    if (count($out) >= $limit) break;
  }
}
echo json_encode($out, JSON_UNESCAPED_SLASHES);
