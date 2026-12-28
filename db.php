<?php
require __DIR__ . '/config.php';
date_default_timezone_set('Asia/Kolkata');

function db(): PDO {
  static $pdo = null;
  if (!$pdo) {
    $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec("SET time_zone = '+05:30'");
  }
  return $pdo;
}
function body(): array {
  $j = json_decode(file_get_contents('php://input'), true);
  return is_array($j) ? $j : [];
}
function out($data, int $code = 200): void {
  http_response_code($code);
  header('Content-Type: application/json');
  echo json_encode($data);
  exit;
}
function vid($s): string {
  $s = preg_replace('/[^a-zA-Z0-9-]/', '', substr((string)$s, 0, 40));
  return $s !== '' ? $s : 'unknown';
}
