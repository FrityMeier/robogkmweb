<?php
require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../includes/helpers.php';
require_login(['admin','organisator','lehrer']);
$db = db(); $p = DB_PREFIX;

$msg = $err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $name   = trim($_POST['name'] ?? '');
        $school = trim($_POST['school'] ?? '');
        $did    = (int)($_POST['discipline_id'] ?? 0) ?: null;
        $code   = trim($_POST['access_code'] ?? '') ?: generate_access_code();
        if ($name) {
            $st = $db->prepare("INSERT INTO {$p}teams (name, school, discipline_id, access_code) VALUES (?,?,?,?)");
            $st->bind_param('ssis', $name, $school, $did, $code);
            $st->execute() ? $msg = 'Team angelegt.' : $err = $db->error;
        }
    } elseif ($action === 'delete') {
        $id = (int)$_POST['id'];
        $db->query("DELETE FROM {$p}teams WHERE id = $id");
        $msg = 'Team gelöscht.';
    } elseif ($action === 'regen') {
        $id = (int)$_POST['id'];
        $code = generate_access_code();
        $db->query("UPDATE {$p}teams SET access_code='$code' WHERE id=$id");
        $msg = "Neuer Code: $code";
    }
}

$disciplines = $db->query("SELECT * FROM {$p}disciplines ORDER BY name")->fetch_all(MYSQLI_ASSOC);
$teams = $db->query("SELECT t.*, d.name AS dname FROM {$p}teams t
                     LEFT JOIN {$p}disciplines d ON d.id=t.discipline_id
                     ORDER BY t.name")->fetch_all(MYSQLI_ASSOC);

page_header('Teams');
?>
<h1>Teams</h1>
<?php if ($msg): ?><div class="alert alert-success"><?= h($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-error"><?= h($err) ?></div><?php endif; ?>

<div class="card">
  <h2>Team hinzufügen</h2>
  <form method="post" style="display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end">
    <input type="hidden" name="csrf"   value="<?= csrf_token() ?>">
    <input type="hidden" name="action" value="add">
    <div class="form-group" style="flex:2 1 160px"><label>Teamname</label><input name="name" required></div>
    <div class="form-group" style="flex:2 1 160px"><label>Schule</label><input name="school"></div>
    <div class="form-group" style="flex:1 1 140px"><label>Disziplin</label>
      <select name="discipline_id">
        <option value="">– keine –</option>
        <?php foreach ($disciplines as $d): ?>
          <option value="<?= $d['id'] ?>"><?= h($d['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group" style="flex:1 1 140px"><label>Code (leer = auto)</label><input name="access_code" placeholder="wort-wort"></div>
    <div><button class="btn btn-primary" type="submit">Hinzufügen</button></div>
  </form>
</div>

<div class="card">
  <h2>Alle Teams (<?= count($teams) ?>)</h2>
  <table>
    <thead><tr><th>Name</th><th>Schule</th><th>Disziplin</th><th>Schüler-Code</th><th>Aktionen</th></tr></thead>
    <tbody>
    <?php foreach ($teams as $t): ?>
    <tr>
      <td><?= h($t['name']) ?></td>
      <td><?= h($t['school'] ?? '–') ?></td>
      <td><?= h($t['dname'] ?? '–') ?></td>
      <td><code><?= h($t['access_code']) ?></code>
        <form method="post" style="display:inline">
          <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
          <input type="hidden" name="action" value="regen">
          <input type="hidden" name="id" value="<?= $t['id'] ?>">
          <button class="btn btn-secondary btn-sm" type="submit" title="Code neu generieren">↻</button>
        </form>
      </td>
      <td>
        <a href="participants.php?team_id=<?= $t['id'] ?>" class="btn btn-secondary btn-sm">Teilnehmer</a>
        <form method="post" style="display:inline" onsubmit="return confirm('Team wirklich löschen?')">
          <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?= $t['id'] ?>">
          <button class="btn btn-danger btn-sm" type="submit">Löschen</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php page_footer(); ?>
