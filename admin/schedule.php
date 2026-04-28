<?php
require_once __DIR__ . '/../includes/layout.php';
require_login(['admin','organisator','lehrer']);
$db = db(); $p = DB_PREFIX;
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $name  = trim($_POST['name'] ?? '');
        $did   = (int)$_POST['discipline_id'];
        $time  = $_POST['scheduled_at'] ?: null;
        if ($name && $did) {
            $st = $db->prepare("INSERT INTO {$p}rounds (discipline_id, name, scheduled_at) VALUES (?,?,?)");
            $st->bind_param('iss', $did, $name, $time);
            $st->execute();
            $msg = 'Runde angelegt.';
        }
    } elseif ($action === 'delete') {
        $id = (int)$_POST['id'];
        $db->query("DELETE FROM {$p}rounds WHERE id=$id");
        $msg = 'Runde gelöscht.';
    }
}

$disciplines = $db->query("SELECT * FROM {$p}disciplines ORDER BY name")->fetch_all(MYSQLI_ASSOC);
$rounds = $db->query("SELECT r.*, d.name AS dname FROM {$p}rounds r
                      LEFT JOIN {$p}disciplines d ON d.id=r.discipline_id
                      ORDER BY r.scheduled_at, r.id")->fetch_all(MYSQLI_ASSOC);

page_header('Spielplan');
?>
<h1>Spielplan</h1>
<?php if ($msg): ?><div class="alert alert-success"><?= h($msg) ?></div><?php endif; ?>

<div class="card">
  <h2>Runde hinzufügen</h2>
  <form method="post" style="display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end">
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
    <input type="hidden" name="action" value="add">
    <div class="form-group" style="flex:2 1 160px"><label>Name</label><input name="name" required placeholder="z.B. Qualifikation 1"></div>
    <div class="form-group" style="flex:1 1 160px"><label>Disziplin</label>
      <select name="discipline_id" required>
        <option value="">– wählen –</option>
        <?php foreach ($disciplines as $d): ?>
          <option value="<?= $d['id'] ?>"><?= h($d['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group" style="flex:1 1 180px"><label>Zeitplan</label><input type="datetime-local" name="scheduled_at"></div>
    <div><button class="btn btn-primary" type="submit">Hinzufügen</button></div>
  </form>
</div>

<div class="card">
  <h2>Alle Runden</h2>
  <table>
    <thead><tr><th>Name</th><th>Disziplin</th><th>Zeitplan</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($rounds as $r): ?>
    <tr>
      <td><?= h($r['name']) ?></td>
      <td><?= h($r['dname'] ?? '–') ?></td>
      <td><?= $r['scheduled_at'] ? date('d.m.Y H:i', strtotime($r['scheduled_at'])) : '–' ?></td>
      <td>
        <a href="results.php?round_id=<?= $r['id'] ?>" class="btn btn-secondary btn-sm">Ergebnisse</a>
        <form method="post" style="display:inline" onsubmit="return confirm('Runde löschen?')">
          <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?= $r['id'] ?>">
          <button class="btn btn-danger btn-sm" type="submit">Löschen</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$rounds): ?><tr><td colspan="4" style="color:#888">Noch keine Runden.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
<?php page_footer(); ?>
