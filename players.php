<?php
session_start();
require __DIR__ . '/db.php';
if (empty($_SESSION['ok'])) { header('Location: admin.php'); exit; }   // must be logged in via admin.php

$pdo = db();
$e = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
$cols  = 'id, player_name, score, phone, started_at, finished_at, visitor_id';
$onlyP = isset($_GET['phone']);                                        // players.php?phone=1 = only people who gave a number
$where = $onlyP ? 'WHERE phone IS NOT NULL' : '';
$q     = $onlyP ? '&phone=1' : '';

// ---- CSV download: players.php?csv=1 (add &phone=1 for numbers only) ----
if (isset($_GET['csv'])) {
  header('Content-Type: text/csv; charset=utf-8');
  header('Content-Disposition: attachment; filename="santa-players-' . date('Y-m-d') . '.csv"');
  $out = fopen('php://output', 'w');
  fwrite($out, "\xEF\xBB\xBF");   // so Tamil/Hindi names show correctly in Excel
  fputcsv($out, ['ID', 'Name', 'Phone', 'Score', 'Status', 'Started', 'Finished', 'Device ID']);
  foreach ($pdo->query("SELECT $cols FROM plays $where ORDER BY score DESC, id DESC") as $r) {
    fputcsv($out, [$r['id'], $r['player_name'], $r['phone'], $r['score'], $r['finished_at'] ? 'Finished' : 'Not finished', $r['started_at'], $r['finished_at'], substr($r['visitor_id'], 0, 8)]);
  }
  exit;
}

// ---- page with 50 rows per page ----
$per   = 50;
$total = (int)$pdo->query("SELECT COUNT(*) FROM plays $where")->fetchColumn();
$pages = max(1, (int)ceil($total / $per));
$page  = min($pages, max(1, (int)($_GET['p'] ?? 1)));
$off   = ($page - 1) * $per;
$rows  = $pdo->query("SELECT $cols FROM plays $where ORDER BY id DESC LIMIT $per OFFSET $off")->fetchAll();
?>
<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>All players</title>
<style>
body{font-family:system-ui,sans-serif;background:#0b1030;color:#fff;margin:0;padding:20px}.wrap{max-width:1000px;margin:auto}
a{color:#ffd166}table{width:100%;border-collapse:collapse;background:#151c4d;border-radius:12px;overflow:hidden;margin:14px 0}
th,td{padding:9px 12px;text-align:left;border-bottom:1px solid #232c6b;font-size:14px}th{color:#b9c2ee}.no{color:#ff9aa5}
.btn{display:inline-block;background:#e63946;color:#fff;padding:8px 14px;border-radius:8px;text-decoration:none;font-weight:700}
.scroll{overflow-x:auto}
</style></head><body><div class="wrap">
<h1><?= $onlyP ? 'Players with phone numbers' : 'All players' ?> (<?= $total ?>)</h1>
<p><a href="admin.php">&larr; Dashboard</a> &nbsp;
<?php if ($onlyP): ?><a href="players.php">Show all</a><?php else: ?><a href="?phone=1">Only with phone</a><?php endif; ?>
&nbsp; <a class="btn" href="?csv=1<?= $q ?>">Download CSV</a></p>
<div class="scroll"><table><tr><th>#</th><th>Name</th><th>Phone</th><th>Score</th><th>Status</th><th>Started</th><th>Device</th></tr>
<?php foreach ($rows as $r): ?>
<tr><td><?= (int)$r['id'] ?></td><td><?= $e($r['player_name']) ?></td>
<td><?= $r['phone'] ? '<a href="tel:+91' . $e($r['phone']) . '">' . $e($r['phone']) . '</a>' : '-' ?></td>
<td><b><?= $r['score'] === null ? '-' : (int)$r['score'] ?></b></td>
<td class="<?= $r['finished_at'] ? '' : 'no' ?>"><?= $r['finished_at'] ? 'Finished' : 'Not finished' ?></td>
<td><?= $e($r['started_at']) ?></td><td><?= $e(substr($r['visitor_id'], 0, 8)) ?></td></tr>
<?php endforeach; if (!$rows) echo '<tr><td colspan="7">No games yet</td></tr>'; ?>
</table></div>
<p>Page <?= $page ?> of <?= $pages ?>
<?php if ($page > 1): ?> &nbsp; <a href="?p=<?= $page - 1 . $q ?>">&larr; Newer</a><?php endif; ?>
<?php if ($page < $pages): ?> &nbsp; <a href="?p=<?= $page + 1 . $q ?>">Older &rarr;</a><?php endif; ?></p>
</div></body></html>