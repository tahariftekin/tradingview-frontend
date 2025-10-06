<?php
error_reporting(E_ALL); ini_set('display_errors',1);
header('Content-Type: application/json; charset=utf-8');
echo json_encode([
  'method' => $_SERVER['REQUEST_METHOD'] ?? null,
  'content_type' => $_SERVER['CONTENT_TYPE'] ?? null,
  'raw' => file_get_contents('php://input'),
  'post' => $_POST,
], JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
