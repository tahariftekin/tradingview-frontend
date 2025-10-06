<?php
function json_out($arr, int $code=200) {
  http_response_code($code);
  header('Content-Type: application/json; charset=utf-8');
  echo json_encode($arr, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
  exit;
}
function num($v){ return is_null($v)?null: (float)$v; }
function bps($v){ return ((float)$v)/10000.0; } // 10 bps = 0.001