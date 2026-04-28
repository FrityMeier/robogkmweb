<?php
require_once __DIR__ . '/includes/layout.php';

$team = $results = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = strtolower(trim($_POST['code'] ?? ''));
    if ($code) {
        $db = db();
        $st = $db->prepare('SELECT t.*, d.name AS discipline_name FROM ' . DB_PREFIX . 'teams t
                            LEFT JOIN ' . DB_PREFIX . 'disciplines d ON d.id = t.discipline_id
                            WHERE t.access_code = ?');
        $st->bind_param('s', $code);
        $st->execute();
        $team = $st->get_result()->fetch_assoc();

        if ($team) {
            $rs = $db->prepare('SELECT r.name AS round_name, r.scheduled_at, res.score, res.notes
                                FROM ' . DB_PREFIX . 'results res
                                JOIN ' . DB_PREFIX . 'rounds r ON r.id = res.round_id
                                WHERE res.team_id = ?
                                ORDER BY r.scheduled_at');
            $rs->bind_param('i', $team['id']);
            $rs->execute();
            $results = $rs->get_result()->fetch_all(MYSQLI_ASSOC);

            $ps = $db->prepare('SELECT name FROM ' . DB_PREFIX . 'participants WHERE team_id = ?');
            $ps->bind_param('i', $team['id']);
            $ps->execute();
            $participants = $ps->get_result()->fetch_all(MYSQLI_ASSOC);
        } else {
            $error = 'Code nicht gefunden. Bitte prüfe die Schreibweise.';
        }
    }
}

page_header('Schüler-Ergebnisse');
?>
<h1>Ergebnisse abrufen</h1>
<div class="card" style="max-width:460px">
  <p style="margin-bottom:12px;font-size:.9rem">Gib deinen Team-Code ein (z.B. <em>banane-brot</em>):</p>
  <?php if ($error): ?><div class="alert alert-error"><?= h($error) ?></div><?php endif; ?>
  <form method="post">
    <div class="form-group">
      <label>Team-Code</label>
      <input name="code" placeholder="wort-wort" value="<?= h($_POST['code'] ?? '') ?>" autofocus>
    </div>
    <button class="btn btn-primary" type="submit">Anzeigen</button>
  </form>
</div>

<?php if ($team): ?>
<div class="card">
  <h2>Team: <?= h($team['name']) ?></h2>
  <p style="font-size:.9rem;color:#555;margin-bottom:12px">
    Schule: <?= h($team['school'] ?? '–') ?> &nbsp;|&nbsp; Disziplin: <?= h($team['discipline_name'] ?? '–') ?>
  </p>

  <?php if (!empty($participants)): ?>
  <p style="margin-bottom:12px;font-size:.9rem"><strong>Teilnehmer:</strong>
    <?= h(implode(', ', array_column($participants, 'name'))) ?></p>
  <?php endif; ?>

  <?php if ($results): ?>
  <table>
    <thead><tr><th>Runde</th><th>Zeitplan</th><th>Punkte</th><th>Notizen</th></tr></thead>
    <tbody>
    <?php foreach ($results as $r): ?>
      <tr>
        <td><?= h($r['round_name']) ?></td>
        <td><?= $r['scheduled_at'] ? date('d.m.Y H:i', strtotime($r['scheduled_at'])) : '–' ?></td>
        <td><?= $r['score'] !== null ? h($r['score']) : '–' ?></td>
        <td><?= h($r['notes'] ?? '') ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <?php else: ?>
    <div class="alert alert-info">Noch keine Ergebnisse für dieses Team.</div>
  <?php endif; ?>
</div>
<?php endif; ?>
<?php page_footer(); ?>
