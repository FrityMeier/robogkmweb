<?php
require_once __DIR__ . '/../includes/layout.php';
require_login(['admin','organisator','lehrer']);
$db = db(); $p = DB_PREFIX;
$team_id = (int)($_GET['team_id'] ?? $_POST['team_id'] ?? 0);

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    if ($action === 'add' && $team_id) {
        $name = trim($_POST['name'] ?? '');
        if ($name) {
            $st = $db->prepare("INSERT INTO {$p}participants (team_id, name) VALUES (?,?)");
            $st->bind_param('is', $team_id, $name);
            $st->execute();
            $msg = 'Teilnehmer hinzugefügt.';
        }
    } elseif ($action === 'delete') {
        $id = (int)$_POST['id'];
        $db->query("DELETE FROM {$p}participants WHERE id=$id");
        $msg = 'Teilnehmer gelöscht.';
    }
}

$teams = $db->query("SELECT * FROM {$p}teams ORDER BY name")->fetch_all(MYSQLI_ASSOC);
$team  = null;
$participants = [];
if ($team_id) {
    foreach ($teams as $t) { if ($t['id'] == $team_id) { $team = $t; break; } }
    $st = $db->prepare("SELECT * FROM {$p}participants WHERE team_id=? ORDER BY name");
    $st->bind_param('i', $team_id);
    $st->execute();
    $participants = $st->get_result()->fetch_all(MYSQLI_ASSOC);
}

page_header('Teilnehmer');
?>
<h1>Teilnehmer</h1>
<?php if ($msg): ?><div class="alert alert-success"><?= h($msg) ?></div><?php endif; ?>

<div class="card" style="max-width:400px">
  <h2>Team auswählen</h2>
  <form method="get">
    <div class="form-group">
      <select name="team_id" onchange="this.form.submit()">
        <option value="">– Team wählen –</option>
        <?php foreach ($teams as $t): ?>
          <option value="<?= $t['id'] ?>" <?= $t['id']==$team_id?'selected':'' ?>><?= h($t['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  </form>
</div>

<?php if ($team): ?>
<div class="card">
  <h2>Teilnehmer: <?= h($team['name']) ?></h2>
  <form method="post" style="display:flex;gap:10px;margin-bottom:16px">
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
    <input type="hidden" name="action" value="add">
    <input type="hidden" name="team_id" value="<?= $team_id ?>">
    <input name="name" placeholder="Name" required style="width:auto;flex:1">
    <button class="btn btn-primary" type="submit">Hinzufügen</button>
  </form>
  <table>
    <thead><tr><th>Name</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($participants as $part): ?>
    <tr>
      <td><?= h($part['name']) ?></td>
      <td>
        <form method="post" style="display:inline" onsubmit="return confirm('Wirklich löschen?')">
          <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?= $part['id'] ?>">
          <input type="hidden" name="team_id" value="<?= $team_id ?>">
          <button class="btn btn-danger btn-sm" type="submit">Löschen</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$participants): ?>
      <tr><td colspan="2" style="color:#888">Noch keine Teilnehmer.</td></tr>
    <?php endif; ?>
    </tbody>
  </table>
</div>
<?php endif; ?>
<?php page_footer(); ?>
