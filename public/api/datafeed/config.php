<?php
header('Content-Type: application/json; charset=utf-8');
echo json_encode([
  'supports_search'=>true,'supports_group_request'=>false,'supports_marks'=>false,
  'supports_timescale_marks'=>false,'supports_time'=>true,
  'exchanges'=>[],'symbols_types'=>[['name'=>'Forex','value'=>'forex']],
  'supported_resolutions'=>["1","3","5","15","30","60","120","240","1D","1W"]
], JSON_UNESCAPED_SLASHES);
