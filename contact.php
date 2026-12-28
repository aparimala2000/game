<?php
// contact.php - saves the phone number of one finished game
header('Content-Type: application/json; charset=utf-8');
require __DIR__ . '/db.php';

function reply($ok, $why = '', $code = 200) { http_response_code($code); echo json_encode(['ok' => $ok, 'why' => $why]); exit; }

$in    = json_decode(file_get_contents('php://input'), true) ?: [];
$id    = (int)($in['play_id'] ?? 0);
$token = (string)($in['token'] ?? '');
$phone = preg_replace('/\D/', '', (string)($in['phone'] ?? ''));
if (strlen($phone) > 10 && strpos($phone, '91') === 0) $phone = substr($phone, 2);
if (strlen($phone) === 11 && $phone[0] === '0')        $phone = substr($phone, 1);
if (!$id || !preg_match('/^[6-9]\d{9}$/', $phone)) reply(false, 'bad_input', 400);

try {
  $pdo = db();
  $st  = $pdo->prepare('SELECT * FROM plays WHERE id = ?');
  $st->execute([$id]);
  $row = $st->fetch(PDO::FETCH_ASSOC);
  if (!$row)                 reply(false, 'no_play', 404);
  if (!$row['finished_at'])  reply(false, 'not_finished', 409);
  if (array_key_exists('token', $row) && !hash_equals((string)$row['token'], $token)) reply(false, 'bad_token', 403);
  if (!array_key_exists('phone', $row)) reply(false, 'no_phone_column', 500);   // ALTER TABLE not run yet
  if (!empty($row['phone'])) reply(true);                                       // already saved

  $up = $pdo->prepare('UPDATE plays SET phone = ?, phone_at = NOW() WHERE id = ? AND phone IS NULL');
  $up->execute([$phone, $id]);
  reply(true);
} catch (Throwable $ex) {
  error_log('contact.php: ' . $ex->getMessage());
  reply(false, 'db_error', 500);
}