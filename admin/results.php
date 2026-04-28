<?php
require_once __DIR__ . '/../includes/layout.php';
require_login(['admin','organisator','lehrer']);
$db = db(); $p = DB_PREFIX;
$round_id = (int)($_GET['round_id'] ?? $_POST['round_id'] ?? 0);
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach ($_POST['score'] ?? [] as $team_id => $score) {
        $team_id = (int)$team_id;
        $notes   = $_POST['notes'][$team_id] ?? '';
        $score   = $score === '' ? null : (float)$score;
        $st = $db->prepare("INSERT INTO {$p}results (round_id, team_id, score, notes)
                            VALUES (?,?,?,?)
                            ON DUPLICATE KEY UPDATE score=VALUES(score), notes=VALUES(notes)");
        $st->bind_param('iids', $round_id, $team_id, $score, $notes);
        $st->execute();
    }
    $msg = 'Ergebnisse gespeichert.';
}

$rounds = $db->query("SELECT r.*, d.name AS dname FROM {$p}rounds r
                      LEFT JOIN {$p}disciplines d ON d.id=r.discipline_id
                      ORDER BY r.scheduled_at, r.name")->fetch_all(MYSQLI_ASSOC);
$round = null;
$entries = [];
if ($round_id) {
    foreach ($rounds as $r) { if ($r['id'] == $round_id) { $round = $r; break; } }
    if ($round) {
        $st = $db->prepare("SELECT t.id, t.name, t.school,
                                   res.score, res.notes
                            FROM {$p}teams t
                            LEFT JOIN {$p}results res ON res.team_id=t.id AND res.round_id=?
                            WHERE t.discipline_id = (SELECT discipline_id FROM {$p}rounds WHERE id=?)
                            ORDER BY t.name");
        $st->bind_param('ii', $round_id, $round_id);
        $st->execute();
        $entries = $st->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}

page_header('Ergebnisse eintragen');
?>
<h1>Ergebnisse eintragen</h1>
<?php if ($msg): ?><div class="alert alert-success"><?= h($msg) ?></div><?php endif; ?>

<div class="card" style="max-width:380px">
  <h2>Runde wählen</h2>
  <form method="get">
    <div class="form-group">
      <select name="round_id" onchange="this.form.submit()">
        <option value="">– Runde wählen –</option>
        <?php foreach ($rounds as $r): ?>
          <option value="<?= $r['id'] ?>" <?= $r['id']==$round_id?'selected':'' ?>>
            <?= h($r['name']) ?> (<?= h($r['dname'] ?? '') ?>)
          </option>
        <?php endforeach; ?>
      </select>
    </div>
  </form>
</div>

<?php if ($round && $entries): ?>
<div class="card">
  <h2><?= h($round['name']) ?> – <?= h($round['dname'] ?? '') ?></h2>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
    <input type="hidden" name="round_id" value="<?= $round_id ?>">
    <table>
      <thead><tr><th>Team</th><th>Schule</th><th>Punkte</th><th>Notizen</th></tr></thead>
      <tbody>
      <?php foreach ($entries as $e): ?>
      <tr>
        <td><?= h($e['name']) ?></td>
        <td><?= h($e['school'] ?? '–') ?></td>
        <td><input type="number" step="0.01" name="score[<?= $e['id'] ?>]"
                   value="<?= $e['score'] !== null ? h($e['score']) : '' ?>"
                   style="width:100px"></td>
        <td><input name="notes[<?= $e['id'] ?>]" value="<?= h($e['notes'] ?? '') ?>"></td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <div style="margin-top:12px">
      <button class="btn btn-primary" type="submit">Speichern</button>
    </div>
  </form>
</div>
<?php elseif ($round): ?>
  <div class="alert alert-info">Keine Teams für diese Disziplin gefunden.</div>
<?php endif; ?>
<?php page_footer(); ?>
