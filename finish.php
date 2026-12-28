<?php
// called when the game ends: saves the score (one time only per play)
require __DIR__ . '/db.php';
$b     = body();
$id    = (int)($b['play_id'] ?? 0);
$score = (int)($b['score'] ?? -1);
$pdo   = db();

$st = $pdo->prepare('SELECT TIMESTAMPDIFF(SECOND, started_at, NOW()) AS secs FROM plays WHERE id=? AND token=? AND finished_at IS NULL');
$st->execute([$id, (string)($b['token'] ?? '')]);
$p = $st->fetch();
if (!$p) out(['ok' => false, 'error' => 'unknown play'], 400);

// basic anti-cheat
// - negative score or a game shorter than 3 seconds = rejected
// - a very high score is NOT rejected any more: it is limited to what is possible in the time played
//   (35 points per second + 30), so real players always get saved and fake huge scores are cut down.
$maxAllowed = defined('MAX_SCORE') ? (int)MAX_SCORE : 5000;
if ($score < 0 || (int)$p['secs'] < 3) out(['ok' => false, 'error' => 'invalid score'], 422);
$limit = min($maxAllowed, 35 * (int)$p['secs'] + 30);
if ($score > $limit) $score = $limit;

$pdo->prepare('UPDATE plays SET score=?, finished_at=NOW() WHERE id=? AND finished_at IS NULL')->execute([$score, $id]);

$top = $pdo->query('SELECT player_name, score FROM plays WHERE finished_at IS NOT NULL ORDER BY score DESC, finished_at ASC LIMIT 1')->fetch();
out(['ok' => true, 'score' => $score, 'top' => $top]);