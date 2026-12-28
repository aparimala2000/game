<?php
// called when a player presses Start / Play again
require __DIR__ . '/db.php';
$b    = body();
$name = mb_substr(trim(strip_tags((string)($b['name'] ?? ''))), 0, 20);
if ($name === '') $name = 'Friend';
$token = bin2hex(random_bytes(16));
$pdo   = db();
$pdo->prepare('INSERT INTO plays (visitor_id, player_name, token) VALUES (?,?,?)')
    ->execute([vid($b['vid'] ?? ''), $name, $token]);
out(['play_id' => (int)$pdo->lastInsertId(), 'token' => $token]);