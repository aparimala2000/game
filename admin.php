<?php
session_start();
require __DIR__ . '/db.php';
if (isset($_GET['logout'])) { session_destroy(); header('Location: admin.php'); exit; }
if (isset($_POST['pw']) && hash_equals(ADMIN_PASSWORD, (string)$_POST['pw'])) { $_SESSION['ok'] = 1; header('Location: admin.php'); exit; }
if (empty($_SESSION['ok'])) { ?>
<!DOCTYPE html><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin login</title>
<body style="font-family:system-ui;display:grid;place-items:center;height:100vh;margin:0;background:#0b1030;color:#fff">
<form method="post" style="display:grid;gap:10px;width:260px"><h2 style="margin:0">Santa game admin</h2>
<input type="password" name="pw" placeholder="Password" autofocus style="padding:10px;border-radius:8px;border:0">
<button style="padding:10px;border:0;border-radius:8px;background:#e63946;color:#fff;font-weight:700">Login</button></form></body>
<?php exit; }

$pdo = db();
$n   = fn($sql) => (int)$pdo->query($sql)->fetchColumn();
$all = fn($sql) => $pdo->query($sql)->fetchAll();
$e   = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');

$clicks        = $n('SELECT COUNT(*) FROM visits');
$clicksToday   = $n('SELECT COUNT(*) FROM visits WHERE DATE(created_at)=CURDATE()');
$uniqueVisitors= $n('SELECT COUNT(DISTINCT visitor_id) FROM visits');
$plays         = $n('SELECT COUNT(*) FROM plays');
$finished      = $n('SELECT COUNT(*) FROM plays WHERE finished_at IS NOT NULL');
$players       = $n('SELECT COUNT(DISTINCT visitor_id) FROM plays');
$phones        = $n('SELECT COUNT(*) FROM plays WHERE phone IS NOT NULL');
$best          = $all('SELECT player_name, score, finished_at FROM plays WHERE finished_at IS NOT NULL ORDER BY score DESC, finished_at ASC LIMIT 1')[0] ?? null;
$latest        = $all('SELECT player_name, score, phone, finished_at FROM plays WHERE finished_at IS NOT NULL ORDER BY finished_at DESC LIMIT 10');
$top10         = $all('SELECT player_name, score, phone, finished_at FROM plays WHERE finished_at IS NOT NULL ORDER BY score DESC, finished_at ASC LIMIT 10');

function table($rows, $e) {
  echo '<table><tr><th>#</th><th>Name</th><th>Phone</th><th>Score</th><th>Time</th></tr>';
  foreach ($rows as $i => $r) {
    $ph = $r['phone'] ? '<a href="tel:+91' . $e($r['phone']) . '">' . $e($r['phone']) . '</a>' : '-';
    echo '<tr><td>' . ($i + 1) . '</td><td>' . $e($r['player_name']) . '</td><td>' . $ph . '</td><td><b>' . (int)$r['score'] . '</b></td><td>' . $e($r['finished_at']) . '</td></tr>';
  }
  if (!$rows) echo '<tr><td colspan="5">No scores yet</td></tr>';
  echo '</table>';
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta http-equiv="refresh" content="30"><title>Santa game stats</title>
<style>
body{font-family:system-ui,sans-serif;background:#0b1030;color:#fff;margin:0;padding:20px}
.wrap{max-width:1000px;margin:auto}.cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:12px;margin:16px 0}
.card{background:#151c4d;border-radius:12px;padding:14px}.card span{color:#b9c2ee;font-size:13px}.card b{display:block;font-size:30px;color:#ffd166}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(420px,1fr));gap:16px}
table{width:100%;border-collapse:collapse;background:#151c4d;border-radius:12px;overflow:hidden}
th,td{padding:9px 12px;text-align:left;border-bottom:1px solid #232c6b;font-size:14px}th{color:#b9c2ee}a{color:#ffd166}
</style></head><body><div class="wrap">
<h1>🎅 Santa Gift Catch – stats <small style="font-size:14px"><a href="players.php">All players</a> · <a href="players.php?phone=1">Phone numbers</a> · <a href="?logout=1">Logout</a></small></h1>
<div class="cards">
  <div class="card"><span>Link clicks (total)</span><b><?= $clicks ?></b></div>
  <div class="card"><span>Clicks today</span><b><?= $clicksToday ?></b></div>
  <div class="card"><span>Unique visitors</span><b><?= $uniqueVisitors ?></b></div>
  <div class="card"><span>Games started</span><b><?= $plays ?></b></div>
  <div class="card"><span>Games finished</span><b><?= $finished ?></b></div>
  <div class="card"><span>People who played</span><b><?= $players ?></b></div>
  <div class="card"><span>Phone numbers collected</span><b><?= $phones ?></b></div>
  <div class="card"><span>Highest score</span><b><?= $best ? (int)$best['score'] : '-' ?></b><span><?= $best ? $e($best['player_name']) : '' ?></span></div>
</div>
<div class="grid">
  <div><h3>Latest 10 scores</h3><?php table($latest, $e); ?></div>
  <div><h3>Top 10 scores</h3><?php table($top10, $e); ?></div>
</div></div></body></html>