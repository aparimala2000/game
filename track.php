<?php
// called once each time the game link is opened
require __DIR__ . '/db.php';
$b = body();
db()->prepare('INSERT INTO visits (visitor_id, ip, user_agent) VALUES (?,?,?)')
    ->execute([vid($b['vid'] ?? ''), $_SERVER['REMOTE_ADDR'] ?? '', substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255)]);
out(['ok' => true]);
