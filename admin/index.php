<?php
require_once __DIR__ . '/../includes/layout.php';
$user = require_login(['admin','organisator','lehrer']);
$db   = db();
$p    = DB_PREFIX;

$stats = [
    'Teams'        => $db->query("SELECT COUNT(*) FROM {$p}teams")->fetch_row()[0],
    'Teilnehmer'   => $db->query("SELECT COUNT(*) FROM {$p}participants")->fetch_row()[0],
    'Runden'       => $db->query("SELECT COUNT(*) FROM {$p}rounds")->fetch_row()[0],
    'Ergebnisse'   => $db->query("SELECT COUNT(*) FROM {$p}results")->fetch_row()[0],
];

page_header('Verwaltung');
?>
<h1>Verwaltung</h1>

<div style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:20px">
<?php foreach ($stats as $label => $n): ?>
  <div class="card" style="flex:1 1 140px;text-align:center;padding:16px">
    <div style="font-size:2rem;font-weight:700;color:#1a3a5c"><?= $n ?></div>
    <div style="font-size:.85rem;color:#666"><?= $label ?></div>
  </div>
<?php endforeach; ?>
</div>

<div class="card">
  <h2>Navigation</h2>
  <div style="display:flex;gap:10px;flex-wrap:wrap">
    <a href="teams.php"        class="btn btn-primary">Teams</a>
    <a href="participants.php" class="btn btn-primary">Teilnehmer</a>
    <a href="disciplines.php"  class="btn btn-primary">Disziplinen</a>
    <a href="schedule.php"     class="btn btn-primary">Spielplan</a>
    <a href="results.php"      class="btn btn-primary">Ergebnisse</a>
    <?php if ($user['role'] === 'admin'): ?>
    <a href="users.php"        class="btn btn-secondary">Benutzer</a>
    <?php endif; ?>
  </div>
</div>
<?php page_footer(); ?>
